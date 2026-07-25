<?php

namespace App\Services;

use App\Enums\PriceRuleType;
use App\Enums\RuleActionTargetType;
use App\Enums\RuleActionType;
use App\Enums\RuleConditionMatchType;
use App\Models\ConfigurationRule;
use App\Models\OptionValue;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use Illuminate\Support\Collection;

class ConfigurationRuleService
{
    public function getForProduct(Product $product): Collection
    {
        return $product->configurationRules()
            ->with('conditionGroups.conditions.optionValue', 'actions')
            ->orderByDesc('priority')
            ->get();
    }

    public function create(Product $product, array $data, array $conditionGroups, array $actions): ConfigurationRule
    {
        $rule = ConfigurationRule::create([
            'product_id' => $product->id,
            'name' => $data['name'],
            'priority' => $data['priority'],
            'is_active' => $data['is_active'],
        ]);

        $this->syncConditionGroups($rule, $conditionGroups);
        $this->syncActions($rule, $actions);

        return $rule;
    }

    public function update(ConfigurationRule $rule, array $data, array $conditionGroups, array $actions): ConfigurationRule
    {
        $rule->update([
            'name' => $data['name'],
            'priority' => $data['priority'],
            'is_active' => $data['is_active'],
        ]);

        $rule->conditionGroups()->delete(); // cascades to conditions
        $rule->actions()->delete();

        $this->syncConditionGroups($rule, $conditionGroups);
        $this->syncActions($rule, $actions);

        return $rule;
    }

    protected function syncConditionGroups(ConfigurationRule $rule, array $conditionGroups): void
    {
        foreach ($conditionGroups as $groupIndex => $group) {
            $conditionGroup = $rule->conditionGroups()->create(['sort_order' => $groupIndex]);

            foreach ($group['conditions'] as $condition) {
                if (empty($condition['option_value_id'])) {
                    continue;
                }

                $conditionGroup->conditions()->create([
                    'option_value_id' => $condition['option_value_id'],
                    'match_type' => $condition['match_type'] ?? RuleConditionMatchType::IsSelected->value,
                ]);
            }
        }
    }

    protected function syncActions(ConfigurationRule $rule, array $actions): void
    {
        foreach ($actions as $action) {
            if (empty($action['target_id']) || empty($action['action_type'])) {
                continue;
            }

            if ($action['action_type'] === 'set_price') {
                $amount = $action['action_value'] ?? '0';

                $rule->actions()->create([
                    'target_type' => $action['target_type'],
                    'target_id' => $action['target_id'],
                    'action_type' => RuleActionType::SetPriceType->value,
                    'action_value' => PriceRuleType::Fixed->value,
                ]);

                $rule->actions()->create([
                    'target_type' => $action['target_type'],
                    'target_id' => $action['target_id'],
                    'action_type' => RuleActionType::SetPriceAmount->value,
                    'action_value' => $amount,
                ]);

                continue;
            }

            $actionValue = $action['action_value'] ?? null;

            if ($action['action_type'] === 'set_price_type' && ! PriceRuleType::tryFrom((string) $actionValue)) {
                $actionValue = PriceRuleType::Fixed->value;
            } elseif (in_array($action['action_type'], ['set_price_amount', 'set_min_selections', 'set_max_selections']) && ($actionValue === null || $actionValue === '')) {
                $actionValue = '0';
            }

            $rule->actions()->create([
                'target_type' => $action['target_type'],
                'target_id' => $action['target_id'],
                'action_type' => $action['action_type'],
                'action_value' => $actionValue,
            ]);
        }
    }

    public function delete(ConfigurationRule $rule): void
    {
        $rule->delete();
    }

    /**
     * Human-readable summary of a rule, generated from its actual data —
     * e.g. "IF Size = 8" THEN set price of 2 Layers, disable 4 Layers"
     */
    public function describeRule(ConfigurationRule $rule): string
    {
        $conditionParts = [];

        foreach ($rule->conditionGroups as $group) {
            $andParts = $group->conditions->map(function ($condition) {
                $prefix = $condition->match_type === RuleConditionMatchType::IsNotSelected ? 'NOT ' : '';
                return $prefix . ($condition->optionValue?->name ?? 'Unknown');
            })->implode(' AND ');

            if ($andParts) {
                $conditionParts[] = $andParts;
            }
        }

        $conditionText = empty($conditionParts) ? 'always' : implode(' OR ', $conditionParts);

        $actionParts = $rule->actions->map(function ($action) {
            $targetName = $this->resolveTargetName($action->target_type, $action->target_id);

            return match ($action->action_type) {
                RuleActionType::Enable => "enable {$targetName}",
                RuleActionType::Disable => "disable {$targetName}",
                RuleActionType::Require => "require {$targetName}",
                RuleActionType::SetPriceType => "set price type of {$targetName} to " . PriceRuleType::tryFrom($action->action_value)?->label(),
                RuleActionType::SetPriceAmount => "set price of {$targetName} to ₦" . number_format((float) $action->action_value, 2),
                RuleActionType::SetMinSelections => "set min selections of {$targetName} to {$action->action_value}",
                RuleActionType::SetMaxSelections => "set max selections of {$targetName} to {$action->action_value}",
            };
        })->implode(', ');

        return "IF {$conditionText} THEN {$actionParts}";
    }

    protected function resolveTargetName(RuleActionTargetType $targetType, int $targetId): string
    {
        if ($targetType === RuleActionTargetType::OptionValue) {
            $pov = ProductOptionValue::with('optionValue')->find($targetId);
            return $pov?->optionValue?->name ?? 'Unknown value';
        }

        $pog = ProductOptionGroup::with('optionGroup')->find($targetId);
        return $pog?->optionGroup?->name ?? 'Unknown group';
    }

    /**
     * Scans all active rules for a product and finds cases where two+ rules
     * both produce an action for the same (target_type, target_id, action_type).
     * Returns warning strings for display — does not block rule creation.
     */
    public function detectConflicts(Product $product): array
    {
        $rules = $this->getForProduct($product)->where('is_active', true)->values();

        // Build a condition "signature" per rule: for each OR-term (condition group),
        // a map of [option_group_id => option_value_id] for is_selected conditions.
        // is_not_selected conditions are treated as non-restrictive here — a known
        // simplification, since compatibility for "not selected" is harder to prove
        // false, so we conservatively assume they don't rule out compatibility.
        $signatures = $rules->mapWithKeys(function ($rule) {
            $terms = $rule->conditionGroups->map(function ($group) {
                $map = [];
                foreach ($group->conditions as $condition) {
                    if ($condition->match_type === \App\Enums\RuleConditionMatchType::IsSelected) {
                        $map[$condition->optionValue->option_group_id] = $condition->option_value_id;
                    }
                }
                return $map;
            })->all();

            return [$rule->id => $terms];
        });

        // Group actions by (target_type, target_id, action_type)
        $byTarget = [];
        foreach ($rules as $rule) {
            foreach ($rule->actions as $action) {
                $key = "{$action->target_type->value}:{$action->target_id}:{$action->action_type->value}";
                $byTarget[$key][] = $rule;
            }
        }

        $warnings = [];

        foreach ($byTarget as $key => $conflictingRules) {
            if (count($conflictingRules) < 2) {
                continue;
            }

            [$targetType, $targetId, $actionType] = explode(':', $key);
            $targetName = $this->resolveTargetName(RuleActionTargetType::from($targetType), (int) $targetId);

            // Check every pair — only warn about pairs whose conditions could actually both be true
            for ($i = 0; $i < count($conflictingRules); $i++) {
                for ($j = $i + 1; $j < count($conflictingRules); $j++) {
                    $ruleA = $conflictingRules[$i];
                    $ruleB = $conflictingRules[$j];

                    if (! $this->conditionsCanCoOccur($signatures[$ruleA->id], $signatures[$ruleB->id])) {
                        continue; // mutually exclusive conditions — not a real conflict
                    }

                    $winner = $ruleA->priority >= $ruleB->priority ? $ruleA : $ruleB;
                    $loser = $ruleA->priority >= $ruleB->priority ? $ruleB : $ruleA;

                    $warnings[] = "\"{$winner->name}\" (priority {$winner->priority}) will win over \"{$loser->name}\" (priority {$loser->priority}) when setting {$actionType} on \"{$targetName}\".";
                }
            }
        }

        return array_unique($warnings);
    }

    /**
     * Two rules' conditions "can co-occur" if there's at least one OR-term from each
     * rule that doesn't contradict each other — i.e. they don't require different
     * values from the same option group (e.g. Size=6" vs Size=8").
     */
    protected function conditionsCanCoOccur(array $termsA, array $termsB): bool
    {
        if (empty($termsA) || empty($termsB)) {
            return true; // no restrictive conditions to compare — assume compatible
        }

        foreach ($termsA as $termA) {
            foreach ($termsB as $termB) {
                if ($this->termsCompatible($termA, $termB)) {
                    return true;
                }
            }
        }

        return false;
    }

    protected function termsCompatible(array $termA, array $termB): bool
    {
        foreach ($termA as $groupId => $valueId) {
            if (isset($termB[$groupId]) && $termB[$groupId] !== $valueId) {
                return false; // same group, different required value — contradiction
            }
        }

        return true;
    }
}