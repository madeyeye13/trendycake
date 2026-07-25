<?php

namespace Database\Seeders;

use App\Enums\OptionDisplayType;
use App\Enums\PriceRuleType;
use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\InventoryMode;
use App\Enums\RuleActionTargetType;
use App\Enums\RuleActionType;
use App\Enums\RuleConditionMatchType;
use App\Models\Category;
use App\Models\ConfigurationRule;
use App\Models\ConfigurationRuleAction;
use App\Models\ConfigurationRuleCondition;
use App\Models\ConfigurationRuleConditionGroup;
use App\Models\OptionGroup;
use App\Models\OptionValue;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogDemoSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Category ----------
        $category = Category::updateOrCreate(
            ['slug' => 'birthday-cakes'],
            ['name' => 'Birthday Cakes', 'description' => 'Custom cakes for birthday celebrations.', 'is_active' => true, 'sort_order' => 1]
        );

        // ---------- Option Group: Size ----------
        $sizeGroup = OptionGroup::updateOrCreate(
            ['slug' => 'size'],
            [
                'name' => 'Size', 'display_type' => OptionDisplayType::Radio->value,
                'is_required' => true, 'is_active' => true, 'sort_order' => 1,
            ]
        );

        $size6 = OptionValue::updateOrCreate(['option_group_id' => $sizeGroup->id, 'slug' => '6-inch'], ['name' => '6"', 'sort_order' => 1, 'is_active' => true]);
        $size8 = OptionValue::updateOrCreate(['option_group_id' => $sizeGroup->id, 'slug' => '8-inch'], ['name' => '8"', 'sort_order' => 2, 'is_active' => true]);
        $size12 = OptionValue::updateOrCreate(['option_group_id' => $sizeGroup->id, 'slug' => '12-inch'], ['name' => '12"', 'sort_order' => 3, 'is_active' => true]);

        // ---------- Option Group: Layers ----------
        $layersGroup = OptionGroup::updateOrCreate(
            ['slug' => 'layers'],
            [
                'name' => 'Layers', 'display_type' => OptionDisplayType::Radio->value,
                'is_required' => true, 'is_active' => true, 'sort_order' => 2,
            ]
        );

        $layer1 = OptionValue::updateOrCreate(['option_group_id' => $layersGroup->id, 'slug' => '1-layer'], ['name' => '1 Layer', 'sort_order' => 1, 'is_active' => true]);
        $layer2 = OptionValue::updateOrCreate(['option_group_id' => $layersGroup->id, 'slug' => '2-layers'], ['name' => '2 Layers', 'sort_order' => 2, 'is_active' => true]);
        $layer3 = OptionValue::updateOrCreate(['option_group_id' => $layersGroup->id, 'slug' => '3-layers'], ['name' => '3 Layers', 'sort_order' => 3, 'is_active' => true]);
        $layer4 = OptionValue::updateOrCreate(['option_group_id' => $layersGroup->id, 'slug' => '4-layers'], ['name' => '4 Layers', 'sort_order' => 4, 'is_active' => true]);

        // ---------- Option Group: Flavor ----------
        $flavorGroup = OptionGroup::updateOrCreate(
            ['slug' => 'flavor'],
            [
                'name' => 'Flavor', 'display_type' => OptionDisplayType::Radio->value,
                'is_required' => true, 'is_active' => true, 'sort_order' => 3,
            ]
        );

        $vanilla = OptionValue::updateOrCreate(['option_group_id' => $flavorGroup->id, 'slug' => 'vanilla'], ['name' => 'Vanilla', 'sort_order' => 1, 'is_active' => true]);
        $chocolate = OptionValue::updateOrCreate(['option_group_id' => $flavorGroup->id, 'slug' => 'chocolate'], ['name' => 'Chocolate', 'sort_order' => 2, 'is_active' => true]);
        $redVelvet = OptionValue::updateOrCreate(['option_group_id' => $flavorGroup->id, 'slug' => 'red-velvet'], ['name' => 'Red Velvet', 'sort_order' => 3, 'is_active' => true]);

        // ---------- Product ----------
        $product = Product::updateOrCreate(
            ['slug' => 'custom-birthday-cake'],
            [
                'name' => 'Custom Birthday Cake',
                'short_description' => 'A fully customizable birthday cake — choose your size, layers, and flavor.',
                'description' => 'Design your own birthday cake from scratch. Pick a size, decide how many layers, and choose your favorite flavor — baked fresh and finished by hand.',
                'product_type' => ProductType::Configurable->value,
                'inventory_mode' => InventoryMode::Unlimited->value,
                'status' => ProductStatus::Published->value,
                'base_price' => 15000,
                'is_featured' => true,
                'sort_order' => 1,
            ]
        );

        $product->categories()->syncWithoutDetaching([$category->id => ['is_primary' => true]]);

        // ---------- Attach Option Groups to Product ----------
        $productSizeGroup = ProductOptionGroup::updateOrCreate(
            ['product_id' => $product->id, 'option_group_id' => $sizeGroup->id],
            ['is_active' => true]
        );

        $productLayersGroup = ProductOptionGroup::updateOrCreate(
            ['product_id' => $product->id, 'option_group_id' => $layersGroup->id],
            ['is_active' => true]
        );

        $productFlavorGroup = ProductOptionGroup::updateOrCreate(
            ['product_id' => $product->id, 'option_group_id' => $flavorGroup->id],
            ['is_active' => true]
        );

        // ---------- Product Option Values: Size (fixed upcharge per size) ----------
        $pov6 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productSizeGroup->id, 'option_value_id' => $size6->id],
            ['price_type' => PriceRuleType::NoCharge->value, 'is_default' => true, 'is_active' => true]
        );
        $pov8 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productSizeGroup->id, 'option_value_id' => $size8->id],
            ['price_type' => PriceRuleType::Fixed->value, 'price_amount' => 3000, 'is_active' => true]
        );
        $pov12 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productSizeGroup->id, 'option_value_id' => $size12->id],
            ['price_type' => PriceRuleType::Fixed->value, 'price_amount' => 8000, 'is_active' => true]
        );

        // ---------- Product Option Values: Layers (baseline — rules below override per size) ----------
        $povLayer1 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productLayersGroup->id, 'option_value_id' => $layer1->id],
            ['price_type' => PriceRuleType::NoCharge->value, 'is_default' => true, 'is_active' => true]
        );
        $povLayer2 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productLayersGroup->id, 'option_value_id' => $layer2->id],
            ['price_type' => PriceRuleType::NoCharge->value, 'is_active' => true]
        );
        $povLayer3 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productLayersGroup->id, 'option_value_id' => $layer3->id],
            ['price_type' => PriceRuleType::NoCharge->value, 'is_active' => true]
        );
        $povLayer4 = ProductOptionValue::updateOrCreate(
            ['product_option_group_id' => $productLayersGroup->id, 'option_value_id' => $layer4->id],
            ['price_type' => PriceRuleType::NoCharge->value, 'is_active' => true]
        );

        // ---------- Product Option Values: Flavor (all free for now) ----------
        foreach ([$vanilla, $chocolate, $redVelvet] as $i => $flavorValue) {
            ProductOptionValue::updateOrCreate(
                ['product_option_group_id' => $productFlavorGroup->id, 'option_value_id' => $flavorValue->id],
                ['price_type' => PriceRuleType::NoCharge->value, 'is_default' => $i === 0, 'is_active' => true]
            );
        }

        // ======================================================
        // Configuration Rules: Size → Layers pricing & availability
        // ======================================================

        // ---- Rule: 6" Layer Pricing ----
        $this->buildSizeLayerRule(
            product: $product,
            name: '6-inch Layer Pricing',
            sizeOptionValueId: $size6->id,
            actions: [
                ['target' => $povLayer2->id, 'price' => 5000],
            ],
            disable: [$povLayer3->id, $povLayer4->id],
        );

        // ---- Rule: 8" Layer Pricing ----
        $this->buildSizeLayerRule(
            product: $product,
            name: '8-inch Layer Pricing',
            sizeOptionValueId: $size8->id,
            actions: [
                ['target' => $povLayer2->id, 'price' => 8000],
                ['target' => $povLayer3->id, 'price' => 15000],
            ],
            disable: [$povLayer4->id],
        );

        // ---- Rule: 12" Layer Pricing ----
        $this->buildSizeLayerRule(
            product: $product,
            name: '12-inch Layer Pricing',
            sizeOptionValueId: $size12->id,
            actions: [
                ['target' => $povLayer2->id, 'price' => 0],
                ['target' => $povLayer3->id, 'price' => 12000],
                ['target' => $povLayer4->id, 'price' => 25000],
            ],
            disable: [$povLayer1->id], // 12" minimum is 2 layers
        );
    }

    /**
     * Helper: builds one ConfigurationRule keyed on a Size selection,
     * with a set_price_type + set_price_amount action pair per priced layer,
     * plus disable actions for layers not offered at that size.
     */
    protected function buildSizeLayerRule(Product $product, string $name, int $sizeOptionValueId, array $actions, array $disable = []): void
    {
        $rule = ConfigurationRule::updateOrCreate(
            ['product_id' => $product->id, 'name' => $name],
            ['priority' => 1, 'is_active' => true]
        );

        // Clear previous condition groups/actions on re-seed to avoid duplicates
        $rule->conditionGroups()->delete();
        $rule->actions()->delete();

        $group = ConfigurationRuleConditionGroup::create([
            'configuration_rule_id' => $rule->id,
            'sort_order' => 1,
        ]);

        ConfigurationRuleCondition::create([
            'configuration_rule_condition_group_id' => $group->id,
            'option_value_id' => $sizeOptionValueId,
            'match_type' => RuleConditionMatchType::IsSelected->value,
        ]);

        foreach ($actions as $action) {
            ConfigurationRuleAction::create([
                'configuration_rule_id' => $rule->id,
                'target_type' => RuleActionTargetType::OptionValue->value,
                'target_id' => $action['target'],
                'action_type' => RuleActionType::SetPriceType->value,
                'action_value' => PriceRuleType::Fixed->value,
            ]);

            ConfigurationRuleAction::create([
                'configuration_rule_id' => $rule->id,
                'target_type' => RuleActionTargetType::OptionValue->value,
                'target_id' => $action['target'],
                'action_type' => RuleActionType::SetPriceAmount->value,
                'action_value' => (string) $action['price'],
            ]);
        }

        foreach ($disable as $targetId) {
            ConfigurationRuleAction::create([
                'configuration_rule_id' => $rule->id,
                'target_type' => RuleActionTargetType::OptionValue->value,
                'target_id' => $targetId,
                'action_type' => RuleActionType::Disable->value,
                'action_value' => null,
            ]);
        }
    }
}