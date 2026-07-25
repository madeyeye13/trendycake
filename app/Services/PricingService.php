<?php

namespace App\Services;

use App\Enums\PriceRuleType;
use App\Enums\RuleActionTargetType;
use App\Enums\RuleActionType;
use App\Enums\RuleConditionMatchType;
use App\Models\Product;
use App\Models\ProductOptionValue;
use App\Services\ValueObjects\ConfigurationResult;

class PricingService
{
    /**
     * Evaluate a product configuration: apply rules, auto-repair invalid
     * selections, and calculate the final price. This is the single
     * source of truth — called identically by the frontend configurator
     * and the backend cart/checkout flow.
     *
     * @param array $selections [option_group_id => option_value_id]
     */
    public function evaluate(Product $product, array $selections): ConfigurationResult
    {
        $productOptionGroups = $product->optionGroups()->with('optionValues.optionValue', 'optionGroup')->get();

        // 1. Resolve effective rule actions given the CURRENT selection set
        $effectiveActions = $this->resolveEffectiveActions($product, $selections);

        // 2. Build a lookup of every product-option-value, keyed by option_value_id,
        //    annotated with whatever rule actions currently apply to it.
        $allProductOptionValues = $productOptionGroups->flatMap(fn ($pog) => $pog->optionValues)
            ->keyBy('option_value_id');

        $corrections = [];
        $resolvedSelections = $selections;

        // 3. For each option group, validate the current selection is still valid;
        //    auto-repair if not, per the hybrid rule.
        foreach ($productOptionGroups as $productOptionGroup) {
            $groupId = $productOptionGroup->option_group_id;
            $selectedValueId = $selections[$groupId] ?? null;

            $availableValues = $productOptionGroup->optionValues->filter(function (ProductOptionValue $pov) use ($effectiveActions) {
                return $this->isEffectivelyEnabled($pov, $effectiveActions);
            });

            $stillValid = $selectedValueId && $availableValues->firstWhere('option_value_id', $selectedValueId);

            if (! $stillValid) {
                $previousLabel = $selectedValueId
                    ? optional($allProductOptionValues->get($selectedValueId)?->optionValue)->name
                    : null;

                $replacement = $availableValues->firstWhere('is_default', true) ?? $availableValues->first();

                if ($replacement) {
                    $resolvedSelections[$groupId] = $replacement->option_value_id;

                    if ($previousLabel) {
                        $corrections[] = "{$previousLabel} is no longer available with your current selection — we've selected {$replacement->optionValue->name} instead.";
                    }
                } else {
                    unset($resolvedSelections[$groupId]);

                    if ($previousLabel) {
                        $corrections[] = "{$previousLabel} is no longer available with your current selection. Please choose a new option for {$productOptionGroup->optionGroup->name}.";
                    }
                }
            }
        }

        // 4. If selections changed as a result of repair, re-resolve actions
        //    once more against the corrected set (a repair could itself
        //    change which rules match — e.g. falling back to a default
        //    Layers value could trigger a different rule).
        if ($resolvedSelections !== $selections) {
            $effectiveActions = $this->resolveEffectiveActions($product, $resolvedSelections);
        }

        // 5. Validate required groups are satisfied
        $isValid = true;
        foreach ($productOptionGroups as $productOptionGroup) {
            $required = $productOptionGroup->isRequired();
            if ($required && empty($resolvedSelections[$productOptionGroup->option_group_id])) {
                $isValid = false;
            }
        }

        // 6. Calculate price + build line items using resolved selections
        [$lineItems, $totalPrice] = $this->calculatePrice($product, $resolvedSelections, $allProductOptionValues, $effectiveActions);

        return new ConfigurationResult(
            resolvedSelections: $resolvedSelections,
            corrections: $corrections,
            isValid: $isValid,
            lineItems: $lineItems,
            totalPrice: $totalPrice,
        );
    }

    /**
     * Walk every active rule for this product, check which ones currently match
     * the given selections, and collect their actions. Where multiple matching
     * rules act on the same (target, action_type), the highest-priority rule wins.
     *
     * @return array keyed by "target_type:target_id:action_type" => ['value' => mixed, 'priority' => int]
     */
    public function resolveEffectiveActions(Product $product, array $selections): array
    {
        $selectedOptionValueIds = array_values(array_filter($selections));

        $rules = $product->configurationRules()
            ->active()
            ->with('conditionGroups.conditions', 'actions')
            ->orderBy('priority') // ascending — we overwrite as we go, so higher priority (later) wins
            ->get();

        $winning = [];

        foreach ($rules as $rule) {
            if (! $this->ruleMatches($rule, $selectedOptionValueIds)) {
                continue;
            }

            foreach ($rule->actions as $action) {
                $key = "{$action->target_type->value}:{$action->target_id}:{$action->action_type->value}";

                $existing = $winning[$key] ?? null;

                // Overwrite only if this rule's priority is >= the current winner's priority
                // (ascending order means later iterations are equal-or-higher priority already,
                // but we guard explicitly for clarity and safety against ordering assumptions)
                if (! $existing || $rule->priority >= $existing['priority']) {
                    $winning[$key] = [
                        'value' => $action->action_value,
                        'priority' => $rule->priority,
                    ];
                }
            }
        }

        return $winning;
    }

    /**
     * A rule matches if ANY of its condition groups fully match (OR across groups),
     * where a group fully matches if ALL of its conditions are satisfied (AND within group).
     */
    protected function ruleMatches($rule, array $selectedOptionValueIds): bool
    {
        if ($rule->conditionGroups->isEmpty()) {
            return false; // a rule with no conditions never matches — prevents accidental blanket rules
        }

        foreach ($rule->conditionGroups as $group) {
            if ($group->conditions->isEmpty()) {
                continue;
            }

            $allConditionsMet = $group->conditions->every(function ($condition) use ($selectedOptionValueIds) {
                $isSelected = in_array($condition->option_value_id, $selectedOptionValueIds);

                return $condition->match_type === RuleConditionMatchType::IsSelected
                    ? $isSelected
                    : ! $isSelected;
            });

            if ($allConditionsMet) {
                return true; // OR — first fully-matching group is enough
            }
        }

        return false;
    }

    protected function isEffectivelyEnabled(ProductOptionValue $pov, array $effectiveActions): bool
    {
        if (! $pov->is_active || ! $pov->isCurrentlyAvailable()) {
            $key = "option_value:{$pov->id}:" . RuleActionType::Enable->value;
            if (! isset($effectiveActions[$key])) {
                return false;
            }
        }

        $disableKey = "option_value:{$pov->id}:" . RuleActionType::Disable->value;

        return ! isset($effectiveActions[$disableKey]);
    }

    /**
     * @return array [lineItems[], totalPrice]
     */
    protected function calculatePrice(Product $product, array $resolvedSelections, $allProductOptionValues, array $effectiveActions): array
    {
        $lineItems = [];
        $runningTotal = (float) ($product->base_price ?? 0);

        $overridesToApply = [];
        $additiveContributions = [];
        $multipliers = [];

        foreach ($resolvedSelections as $groupId => $optionValueId) {
            $pov = $allProductOptionValues->get($optionValueId);

            if (! $pov) {
                continue;
            }

            $priceType = $pov->price_type;
            $priceAmount = (float) ($pov->price_amount ?? 0);

            // Apply rule-driven overrides to this option value's pricing, if any
            $typeOverrideKey = "option_value:{$pov->id}:" . RuleActionType::SetPriceType->value;
            $amountOverrideKey = "option_value:{$pov->id}:" . RuleActionType::SetPriceAmount->value;

            if (isset($effectiveActions[$typeOverrideKey])) {
                $priceType = PriceRuleType::from($effectiveActions[$typeOverrideKey]['value']);
            }
            if (isset($effectiveActions[$amountOverrideKey])) {
                $priceAmount = (float) $effectiveActions[$amountOverrideKey]['value'];
            }

            $lineItems[] = [
                'option_value_id' => $optionValueId,
                'label' => $pov->optionValue->name,
                'price_type' => $priceType,
                'price_amount' => $priceAmount,
            ];

            match ($priceType) {
                PriceRuleType::Override => $overridesToApply[] = $priceAmount,
                PriceRuleType::Multiply => $multipliers[] = $priceAmount,
                PriceRuleType::Fixed => $additiveContributions[] = $priceAmount,
                PriceRuleType::PercentageIncrease => $additiveContributions[] = fn ($base) => $base * ($priceAmount / 100),
                PriceRuleType::PercentageDiscount => $additiveContributions[] = fn ($base) => -($base * ($priceAmount / 100)),
                PriceRuleType::NoCharge => null,
            };
        }

        // Documented precedence: overrides first, then additive (fixed + percentage), then multiply last.
        if (! empty($overridesToApply)) {
            $runningTotal = end($overridesToApply);
        }

        foreach ($additiveContributions as $contribution) {
            $runningTotal += is_callable($contribution) ? $contribution($runningTotal) : $contribution;
        }

        foreach ($multipliers as $multiplier) {
            $runningTotal *= $multiplier;
        }

        return [$lineItems, round($runningTotal, 2)];
    }
}