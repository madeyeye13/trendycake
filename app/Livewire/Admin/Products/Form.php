<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Enums\PriceRuleType;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use App\Services\ProductOptionGroupService;
use App\Models\ConfigurationRule;
use App\Services\ConfigurationRuleService;
use App\Models\ProductVariant;
use App\Services\ProductVariantService;

class Form extends Component
{
    use WithFileUploads;

    public ?Product $product = null;
    public string $activeTab = 'basic';

    // Basic Info fields
    public string $name = '';
    public string $slug = '';
    public ?string $short_description = '';
    public ?string $description = '';
    public string $product_type = 'simple';
    public string $inventory_mode = 'unlimited';
    public string $status = 'draft';
    public ?float $base_price = null;
    public bool $is_featured = false;
    public array $selectedCategoryIds = [];
    public ?int $primaryCategoryId = null;

    // Media
    public $featuredUpload = null;
    public $galleryUploads = [];

    // SEO
    public ?string $meta_title = '';
    public ?string $meta_description = '';

    public bool $showDeleteImageModal = false;
    public ?int $deleteMediaId = null;

    // Inline category creation
    public bool $showCategoryModal = false;
    public string $newCategoryName = '';
    public string $newCategorySlug = '';

    // Options tab
    public array $expandedGroups = [];
    public bool $showAttachGroupModal = false;

    // Group override editing
    public ?int $editingOverrideGroupId = null;
    public ?bool $override_is_required = null;
    public ?int $override_min_selections = null;
    public ?int $override_max_selections = null;

    // Value pricing editing — keyed by product_option_value id
    public array $valuePricing = [];

    public bool $showDetachGroupModal = false;
    public ?int $detachTargetGroupId = null;

    // Pricing Rules tab
    public bool $showRuleEditor = false;
    public ?int $editingRuleId = null;
    public string $rule_name = '';
    public int $rule_priority = 0;
    public bool $rule_is_active = true;
    public array $ruleConditionGroups = []; // [['conditions' => [['option_group_id' => x, 'option_value_id' => y, 'match_type' => 'is_selected']]]]
    public array $ruleActions = []; // [['target_type' => x, 'target_id' => y, 'action_type' => z, 'action_value' => v]]

    public bool $showDeleteRuleModal = false;
    public ?int $deleteRuleId = null;

    // Variants tab
    public bool $showVariantEditor = false;
    public ?int $editingVariantId = null;
    public string $variant_sku = '';
    public ?string $variant_barcode = '';
    public ?float $variant_price_override = null;
    public ?float $variant_weight = null;
    public bool $variant_is_active = true;
    public array $variantOptionValueSelections = []; // [product_option_group_id => product_option_value_id]

    public bool $showDeleteVariantModal = false;
    public ?int $deleteVariantId = null;

    public function mount(?Product $product = null)
    {
        if ($product && $product->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->slug = $product->slug;
            $this->short_description = $product->short_description;
            $this->description = $product->description;
            $this->product_type = $product->product_type->value;
            $this->inventory_mode = $product->inventory_mode->value;
            $this->status = $product->status->value;
            $this->base_price = $product->base_price;
            $this->is_featured = $product->is_featured;
            $this->selectedCategoryIds = $product->categories->pluck('id')->all();
            $this->primaryCategoryId = $product->categories->firstWhere('pivot.is_primary', true)?->id;
            $this->meta_title = $product->meta_title;
            $this->meta_description = $product->meta_description;
        } else {
            $this->product = new Product();
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'product_type' => ['required', 'string'],
            'inventory_mode' => ['required', 'string'],
            'status' => ['required', 'string'],
            'base_price' => ['nullable', 'numeric', 'min:0'],
            'is_featured' => ['boolean'],
            'selectedCategoryIds' => ['array'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function updatedName()
    {
        if (! $this->product->exists || $this->slug === '') {
            $this->slug = Str::slug($this->name);
        }
    }

    public function updatedNewCategoryName()
    {
        $this->newCategorySlug = Str::slug($this->newCategoryName);
    }

    public function toggleCategory(int $categoryId)
    {
        if (in_array($categoryId, $this->selectedCategoryIds)) {
            $this->selectedCategoryIds = array_values(array_diff($this->selectedCategoryIds, [$categoryId]));
            if ($this->primaryCategoryId === $categoryId) {
                $this->primaryCategoryId = $this->selectedCategoryIds[0] ?? null;
            }
        } else {
            $this->selectedCategoryIds[] = $categoryId;
            if (! $this->primaryCategoryId) {
                $this->primaryCategoryId = $categoryId;
            }
        }
    }

    public function setPrimaryCategory(int $categoryId)
    {
        if (in_array($categoryId, $this->selectedCategoryIds)) {
            $this->primaryCategoryId = $categoryId;
        }
    }

    public function getCategoryOptionsProperty()
    {
        return app(CategoryService::class)->getList(null, 'active', false);
    }

    // ============ Inline category creation ============

    public function openCategoryModal()
    {
        $this->newCategoryName = '';
        $this->newCategorySlug = '';
        $this->resetErrorBag('newCategoryName');
        $this->showCategoryModal = true;
    }

    public function closeCategoryModal()
    {
        $this->showCategoryModal = false;
    }

    public function createCategoryInline()
    {
        $this->validate([
            'newCategoryName' => ['required', 'string', 'max:255'],
        ], [], ['newCategoryName' => 'category name']);

        $category = app(CategoryService::class)->create([
            'name' => $this->newCategoryName,
            'slug' => $this->newCategorySlug,
            'description' => null,
            'parent_id' => null,
            'is_active' => true,
            'sort_order' => 0,
            'meta_title' => null,
            'meta_description' => null,
        ]);

        $this->selectedCategoryIds[] = $category->id;
        if (! $this->primaryCategoryId) {
            $this->primaryCategoryId = $category->id;
        }

        $this->showCategoryModal = false;

        $this->dispatch('toast-now', type: 'success', message: "\"{$category->name}\" category created and selected.");
    }

    // ============ Save (no reload on edit) ============

    public function save()
    {
        $this->validate();

        $service = app(ProductService::class);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'product_type' => $this->product_type,
            'inventory_mode' => $this->inventory_mode,
            'status' => $this->status,
            'base_price' => $this->product_type === 'quote' ? null : $this->base_price,
            'is_featured' => $this->is_featured,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];

        $wasNew = ! $this->product->exists;

        if (! $wasNew) {
            $service->update($this->product, $data, $this->selectedCategoryIds, $this->primaryCategoryId);
            $this->dispatch('toast-now', type: 'success', message: "\"{$this->name}\" was updated.");
            return; // stay put — no navigation, no reload
        }

        $this->product = $service->create($data, $this->selectedCategoryIds, $this->primaryCategoryId);

        $this->dispatch('toast-now', type: 'success', message: "\"{$this->name}\" was created.");

        // Only a brand-new product needs its URL to change (create -> edit/{id}).
        // navigate: true uses Livewire's SPA-style visit — no full page reload.
        $this->redirect(route('admin.products.edit', $this->product->id), navigate: true);
    }

    // ============ Lightweight image-only saves (skip full form validation) ============

    public function saveFeaturedImage()
    {
        if (! $this->featuredUpload) {
            return;
        }

        app(ProductService::class)->setFeaturedImage($this->product, $this->featuredUpload);
        $this->featuredUpload = null;

        $this->dispatch('toast-now', type: 'success', message: 'Featured image updated.');
    }

    public function saveGalleryImages()
    {
        if (empty($this->galleryUploads)) {
            return;
        }

        $service = app(ProductService::class);

        foreach ($this->galleryUploads as $upload) {
            $service->addGalleryImage($this->product, $upload);
        }

        $this->galleryUploads = [];

        $this->dispatch('toast-now', type: 'success', message: 'Gallery images added.');
    }

    public function confirmDeleteImage(int $mediaId)
    {
        $this->deleteMediaId = $mediaId;
        $this->showDeleteImageModal = true;
    }

    public function performDeleteImage()
    {
        app(ProductService::class)->removeGalleryImage($this->deleteMediaId);
        $this->showDeleteImageModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Image removed.');
    }

    public function moveGalleryImage(int $mediaId, string $direction)
    {
        app(ProductService::class)->reorderGalleryImage($this->product, $mediaId, $direction);
    }

    public function getAttachedOptionGroupsProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return app(ProductOptionGroupService::class)->getAttached($this->product);
    }

    public function getAvailableOptionGroupsProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return app(ProductOptionGroupService::class)->getAvailableToAttach($this->product);
    }

    public function toggleGroupExpanded(int $productOptionGroupId)
    {
        if (in_array($productOptionGroupId, $this->expandedGroups)) {
            $this->expandedGroups = array_values(array_diff($this->expandedGroups, [$productOptionGroupId]));
        } else {
            $this->expandedGroups[] = $productOptionGroupId;
            $this->loadValuePricingForGroup($productOptionGroupId);
        }
    }

    protected function loadValuePricingForGroup(int $productOptionGroupId)
    {
        $pog = ProductOptionGroup::with('optionValues')->findOrFail($productOptionGroupId);

        foreach ($pog->optionValues as $pov) {
            $this->valuePricing[$pov->id] = [
                'price_type' => $pov->price_type->value,
                'price_amount' => $pov->price_amount,
                'is_default' => $pov->is_default,
                'is_active' => $pov->is_active,
            ];
        }
    }

    public function openAttachGroupModal()
    {
        $this->showAttachGroupModal = true;
    }

    public function attachGroup(int $optionGroupId)
    {
        $pog = app(ProductOptionGroupService::class)->attach($this->product, $optionGroupId);

        $this->showAttachGroupModal = false;
        $this->expandedGroups[] = $pog->id;
        $this->loadValuePricingForGroup($pog->id);

        $this->dispatch('toast-now', type: 'success', message: 'Option group attached.');
    }

    public function confirmDetachGroup(int $productOptionGroupId)
    {
        $this->detachTargetGroupId = $productOptionGroupId;
        $this->showDetachGroupModal = true;
    }

    public function performDetachGroup()
    {
        app(ProductOptionGroupService::class)->detach(ProductOptionGroup::findOrFail($this->detachTargetGroupId));

        $this->showDetachGroupModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Option group detached.');
    }

    public function startEditOverrides(int $productOptionGroupId)
    {
        $pog = ProductOptionGroup::findOrFail($productOptionGroupId);

        $this->editingOverrideGroupId = $productOptionGroupId;
        $this->override_is_required = $pog->is_required_override;
        $this->override_min_selections = $pog->min_selections_override;
        $this->override_max_selections = $pog->max_selections_override;
    }

    public function saveOverrides()
    {
        $pog = ProductOptionGroup::findOrFail($this->editingOverrideGroupId);

        app(ProductOptionGroupService::class)->updateOverrides($pog, [
            'is_required_override' => $this->override_is_required,
            'min_selections_override' => $this->override_min_selections,
            'max_selections_override' => $this->override_max_selections,
        ]);

        $this->editingOverrideGroupId = null;
        $this->dispatch('toast-now', type: 'success', message: 'Settings updated.');
    }

    public function saveValuePricing(int $productOptionGroupId)
    {
        $pog = ProductOptionGroup::with('optionValues')->findOrFail($productOptionGroupId);
        $service = app(ProductOptionGroupService::class);

        foreach ($pog->optionValues as $pov) {
            if (! isset($this->valuePricing[$pov->id])) {
                continue;
            }

            $service->updateValuePricing($pov, $this->valuePricing[$pov->id]);
        }

        $this->loadValuePricingForGroup($productOptionGroupId);

        $this->dispatch('toast-now', type: 'success', message: 'Pricing updated.');
    }

    public function setDefaultValue(int $productOptionValueId, int $productOptionGroupId)
    {
        foreach ($this->valuePricing as $povId => &$row) {
            $row['is_default'] = false;
        }
        unset($row);

        if (isset($this->valuePricing[$productOptionValueId])) {
            $this->valuePricing[$productOptionValueId]['is_default'] = true;
        }
    }

    public function syncNewValues(int $productOptionGroupId)
    {
        $pog = ProductOptionGroup::findOrFail($productOptionGroupId);
        $count = app(ProductOptionGroupService::class)->syncNewValues($pog);

        $this->loadValuePricingForGroup($productOptionGroupId);

        $this->dispatch('toast-now', type: 'success', message: $count > 0 ? "{$count} new value(s) added." : 'No new values to sync.');
    }

    public function getRulesProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return app(ConfigurationRuleService::class)->getForProduct($this->product);
    }

    public function getRuleDescriptions()
    {
        $service = app(ConfigurationRuleService::class);
        return $this->rules->mapWithKeys(fn ($rule) => [$rule->id => $service->describeRule($rule)]);
    }

    public function getRuleConflictsProperty()
    {
        if (! $this->product->exists) {
            return [];
        }

        return app(ConfigurationRuleService::class)->detectConflicts($this->product);
    }

    /** All option values across this product's attached groups, for condition/action pickers */
    public function getProductOptionValuesProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return $this->attachedOptionGroups->flatMap(function ($pog) {
            return $pog->optionValues->map(function ($pov) use ($pog) {
                return [
                    'product_option_value_id' => $pov->id,
                    'option_value_id' => $pov->option_value_id,
                    'group_name' => $pog->optionGroup->name,
                    'value_name' => $pov->optionValue->name,
                ];
            });
        });
    }

    public function getProductOptionGroupsForActionsProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return $this->attachedOptionGroups->map(fn ($pog) => [
            'product_option_group_id' => $pog->id,
            'name' => $pog->optionGroup->name,
        ]);
    }

    public function openCreateRule()
    {
        $this->editingRuleId = null;
        $this->rule_name = '';
        $this->rule_priority = 0;
        $this->rule_is_active = true;
        $this->ruleConditionGroups = [['conditions' => [['option_value_id' => null, 'match_type' => 'is_selected']]]];
        $this->ruleActions = [['target_type' => 'option_value', 'target_id' => null, 'action_type' => 'disable', 'action_value' => null]];
        $this->showRuleEditor = true;
    }

    public function openEditRule(int $ruleId)
    {
        $rule = ConfigurationRule::with('conditionGroups.conditions', 'actions')->findOrFail($ruleId);

        $this->editingRuleId = $rule->id;
        $this->rule_name = $rule->name;
        $this->rule_priority = $rule->priority;
        $this->rule_is_active = $rule->is_active;

        $this->ruleConditionGroups = $rule->conditionGroups->map(function ($group) {
            return [
                'conditions' => $group->conditions->map(fn ($c) => [
                    'option_value_id' => $c->option_value_id,
                    'match_type' => $c->match_type->value,
                ])->all(),
            ];
        })->all();

        $this->ruleActions = $rule->actions->map(fn ($a) => [
            'target_type' => $a->target_type->value,
            'target_id' => $a->target_id,
            'action_type' => $a->action_type->value,
            'action_value' => $a->action_value,
        ])->all();

        $this->showRuleEditor = true;
    }

    public function closeRuleEditor()
    {
        $this->showRuleEditor = false;
    }

    public function addConditionGroup()
    {
        $this->ruleConditionGroups[] = ['conditions' => [['option_value_id' => null, 'match_type' => 'is_selected']]];
    }

    public function removeConditionGroup(int $groupIndex)
    {
        unset($this->ruleConditionGroups[$groupIndex]);
        $this->ruleConditionGroups = array_values($this->ruleConditionGroups);
    }

    public function addCondition(int $groupIndex)
    {
        $this->ruleConditionGroups[$groupIndex]['conditions'][] = ['option_value_id' => null, 'match_type' => 'is_selected'];
    }

    public function removeCondition(int $groupIndex, int $conditionIndex)
    {
        unset($this->ruleConditionGroups[$groupIndex]['conditions'][$conditionIndex]);
        $this->ruleConditionGroups[$groupIndex]['conditions'] = array_values($this->ruleConditionGroups[$groupIndex]['conditions']);
    }

    public function addAction()
    {
        $this->ruleActions[] = ['target_type' => 'option_value', 'target_id' => null, 'action_type' => 'disable', 'action_value' => null];
    }

   public function updatedRuleActions($value, $key)
{
    // $key looks like "3.action_type" when the action_type dropdown changes for row index 3
    if (! str_ends_with($key, '.action_type')) {
        return;
    }

    $index = (int) explode('.', $key)[0];

    if (! isset($this->ruleActions[$index])) {
        return;
    }

    $actionType = $this->ruleActions[$index]['action_type'];

    if ($actionType === 'set_price_type' && empty($this->ruleActions[$index]['action_value'])) {
        $this->ruleActions[$index]['action_value'] = \App\Enums\PriceRuleType::Fixed->value;
    } elseif (in_array($actionType, ['set_price', 'set_price_amount', 'set_min_selections', 'set_max_selections']) && empty($this->ruleActions[$index]['action_value'])) {
        $this->ruleActions[$index]['action_value'] = '0';
    } elseif (in_array($actionType, ['enable', 'disable', 'require'])) {
        $this->ruleActions[$index]['action_value'] = null;
    }
}

    public function removeAction(int $actionIndex)
    {
        unset($this->ruleActions[$actionIndex]);
        $this->ruleActions = array_values($this->ruleActions);
    }

    public function saveRule()
    {
        $this->validate([
            'rule_name' => ['required', 'string', 'max:255'],
            'rule_priority' => ['required', 'integer'],
        ]);

        $service = app(ConfigurationRuleService::class);

        $data = [
            'name' => $this->rule_name,
            'priority' => $this->rule_priority,
            'is_active' => $this->rule_is_active,
        ];

        if ($this->editingRuleId) {
            $service->update(ConfigurationRule::findOrFail($this->editingRuleId), $data, $this->ruleConditionGroups, $this->ruleActions);
            $message = 'Rule updated.';
        } else {
            $service->create($this->product, $data, $this->ruleConditionGroups, $this->ruleActions);
            $message = 'Rule created.';
        }

        $this->showRuleEditor = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDeleteRule(int $ruleId)
    {
        $this->deleteRuleId = $ruleId;
        $this->showDeleteRuleModal = true;
    }

    public function performDeleteRule()
    {
        app(ConfigurationRuleService::class)->delete(ConfigurationRule::findOrFail($this->deleteRuleId));
        $this->showDeleteRuleModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Rule deleted.');
    }

    public function getVariantsProperty()
    {
        if (! $this->product->exists) {
            return collect();
        }

        return app(ProductVariantService::class)->getForProduct($this->product);
    }

    /** Attached option groups with their values, for the variant combination picker */
    public function getVariantOptionGroupChoicesProperty()
    {
        return $this->attachedOptionGroups->map(function ($pog) {
            return [
                'product_option_group_id' => $pog->id,
                'group_name' => $pog->optionGroup->name,
                'values' => $pog->optionValues->map(fn ($pov) => [
                    'product_option_value_id' => $pov->id,
                    'name' => $pov->optionValue->name,
                ])->all(),
            ];
        });
    }

    public function openCreateVariant()
    {
        $this->editingVariantId = null;
        $this->variant_sku = '';
        $this->variant_barcode = '';
        $this->variant_price_override = null;
        $this->variant_weight = null;
        $this->variant_is_active = true;
        $this->variantOptionValueSelections = [];
        $this->resetErrorBag();
        $this->showVariantEditor = true;
    }

    public function openEditVariant(int $variantId)
    {
        $variant = ProductVariant::with('optionValues')->findOrFail($variantId);

        $this->editingVariantId = $variant->id;
        $this->variant_sku = $variant->sku;
        $this->variant_barcode = $variant->barcode;
        $this->variant_price_override = $variant->price_override;
        $this->variant_weight = $variant->weight;
        $this->variant_is_active = $variant->is_active;

        $this->variantOptionValueSelections = [];
        foreach ($variant->optionValues as $pov) {
            $this->variantOptionValueSelections[$pov->product_option_group_id] = $pov->id;
        }

        $this->resetErrorBag();
        $this->showVariantEditor = true;
    }

    public function closeVariantEditor()
    {
        $this->showVariantEditor = false;
    }

    public function saveVariant()
    {
        $this->validate([
            'variant_sku' => ['required', 'string', 'max:255'],
            'variant_barcode' => ['nullable', 'string', 'max:255'],
            'variant_price_override' => ['nullable', 'numeric', 'min:0'],
            'variant_weight' => ['nullable', 'numeric', 'min:0'],
        ]);

        $optionValueIds = array_values(array_filter($this->variantOptionValueSelections));

        if (count($optionValueIds) !== $this->attachedOptionGroups->count()) {
            $this->addError('variant_sku', 'Please select one value from every attached option group to define this variant.');
            return;
        }

        $service = app(ProductVariantService::class);

        if ($service->combinationExists($this->product, $optionValueIds, $this->editingVariantId)) {
            $this->addError('variant_sku', 'A variant with this exact combination already exists.');
            return;
        }

        $data = [
            'sku' => $this->variant_sku,
            'barcode' => $this->variant_barcode ?: null,
            'price_override' => $this->variant_price_override,
            'weight' => $this->variant_weight,
            'is_active' => $this->variant_is_active,
        ];

        if ($this->editingVariantId) {
            $service->update(ProductVariant::findOrFail($this->editingVariantId), $data, $optionValueIds);
            $message = 'Variant updated.';
        } else {
            $service->create($this->product, $data, $optionValueIds);
            $message = 'Variant created.';
        }

        $this->showVariantEditor = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDeleteVariant(int $variantId)
    {
        $this->deleteVariantId = $variantId;
        $this->showDeleteVariantModal = true;
    }

    public function performDeleteVariant()
    {
        app(ProductVariantService::class)->delete(ProductVariant::findOrFail($this->deleteVariantId));
        $this->showDeleteVariantModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Variant deleted.');
    }

    public function moveVariantUp(int $variantId)
    {
        app(ProductVariantService::class)->moveUp(ProductVariant::findOrFail($variantId));
    }

    public function moveVariantDown(int $variantId)
    {
        app(ProductVariantService::class)->moveDown(ProductVariant::findOrFail($variantId));
    }

    #[Layout('components.layouts.admin', ['title' => 'Products'])]
    public function render()
    {
        return view('livewire.admin.products.form');
    }
}