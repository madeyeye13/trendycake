<?php

namespace App\Livewire\Admin\OptionGroups;

use App\Enums\OptionDisplayType;
use App\Models\OptionGroup;
use App\Models\OptionValue;
use App\Services\OptionGroupService;
use App\Services\OptionValueService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    // Filters
    public string $search = '';
    public string $statusFilter = 'all';
    public bool $showTrashed = false;
    public array $selected = [];

    // Group slide-over
    public bool $showGroupPanel = false;
    public ?int $editingGroupId = null;
    public string $name = '';
    public string $slug = '';
    public ?string $description = '';
    public string $display_type = 'radio';
    public bool $is_required = false;
    public bool $is_active = true;
    public ?int $min_selections = null;
    public ?int $max_selections = null;
    public ?int $min_characters = null;
    public ?int $max_characters = null;
    public ?int $max_file_size_kb = null;
    public array $accepted_file_types = [];

    // Values panel
    public bool $showValuesPanel = false;
    public ?OptionGroup $activeGroup = null;
    public string $newValueName = '';
    public $newValueSwatch = null;
    public ?int $editingValueId = null;
    public string $editValueName = '';

    // Delete modals
    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;
    public bool $isBulkDelete = false;
    public int $deleteValueCountWarning = 0;

    public bool $showForceDeleteModal = false;
    public ?int $forceDeleteTargetId = null;

    public bool $showValueDeleteModal = false;
    public ?int $valueDeleteTargetId = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'display_type' => ['required', 'string'],
            'is_required' => ['boolean'],
            'is_active' => ['boolean'],
            'min_selections' => ['nullable', 'integer', 'min:0'],
            'max_selections' => ['nullable', 'integer', 'min:0'],
            'min_characters' => ['nullable', 'integer', 'min:0'],
            'max_characters' => ['nullable', 'integer', 'min:0'],
            'max_file_size_kb' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function getDisplayTypesProperty()
    {
        return OptionDisplayType::cases();
    }

    public function getCurrentDisplayTypeProperty(): OptionDisplayType
    {
        return OptionDisplayType::from($this->display_type);
    }

    public function updatedName()
    {
        if (! $this->editingGroupId || $this->slug === '') {
            $this->slug = Str::slug($this->name);
        }
    }

    public function getGroupsProperty()
    {
        return app(OptionGroupService::class)->getList($this->search ?: null, $this->statusFilter, $this->showTrashed);
    }

    public function getActiveGroupValuesProperty()
    {
        if (! $this->activeGroup) {
            return collect();
        }

        return app(OptionValueService::class)->getForGroup($this->activeGroup);
    }

    public function toggleSelect(int $id)
    {
        if (in_array($id, $this->selected)) {
            $this->selected = array_values(array_diff($this->selected, [$id]));
        } else {
            $this->selected[] = $id;
        }
    }

    public function toggleSelectAll()
    {
        $ids = $this->groups->pluck('id')->all();
        $this->selected = count($this->selected) === count($ids) ? [] : $ids;
    }

    // ============ GROUP CRUD ============

    public function openCreateGroup()
    {
        $this->resetGroupForm();
        $this->showGroupPanel = true;
    }

    public function openEditGroup(int $id)
    {
        $group = OptionGroup::findOrFail($id);

        $this->editingGroupId = $group->id;
        $this->name = $group->name;
        $this->slug = $group->slug;
        $this->description = $group->description;
        $this->display_type = $group->display_type->value;
        $this->is_required = $group->is_required;
        $this->is_active = $group->is_active;
        $this->min_selections = $group->min_selections;
        $this->max_selections = $group->max_selections;
        $this->min_characters = $group->min_characters;
        $this->max_characters = $group->max_characters;
        $this->max_file_size_kb = $group->max_file_size_kb;
        $this->accepted_file_types = $group->accepted_file_types ?? [];

        $this->showGroupPanel = true;
    }

    public function closeGroupPanel()
    {
        $this->showGroupPanel = false;
        $this->resetGroupForm();
    }

    protected function resetGroupForm()
    {
        $this->reset([
            'editingGroupId', 'name', 'slug', 'description',
            'min_selections', 'max_selections', 'min_characters', 'max_characters',
            'max_file_size_kb', 'accepted_file_types',
        ]);
        $this->display_type = 'radio';
        $this->is_required = false;
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function saveGroup()
    {
        $this->validate();

        $service = app(OptionGroupService::class);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'display_type' => $this->display_type,
            'is_required' => $this->is_required,
            'is_active' => $this->is_active,
            'min_selections' => $this->min_selections,
            'max_selections' => $this->max_selections,
            'min_characters' => $this->min_characters,
            'max_characters' => $this->max_characters,
            'max_file_size_kb' => $this->max_file_size_kb,
            'accepted_file_types' => $this->accepted_file_types ?: null,
        ];

        if ($this->editingGroupId) {
            $service->update(OptionGroup::findOrFail($this->editingGroupId), $data);
            $message = "\"{$this->name}\" was updated.";
        } else {
            $service->create($data);
            $message = "\"{$this->name}\" was created.";
        }

        $this->closeGroupPanel();
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDeleteGroup(int $id)
    {
        $this->deleteValueCountWarning = OptionGroup::findOrFail($id)->values()->count();
        $this->deleteTargetId = $id;
        $this->isBulkDelete = false;
        $this->showDeleteModal = true;
    }

    public function confirmBulkDeleteGroups()
    {
        if (empty($this->selected)) return;

        $this->deleteValueCountWarning = OptionValue::whereIn('option_group_id', $this->selected)->count();
        $this->isBulkDelete = true;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        $service = app(OptionGroupService::class);

        if ($this->isBulkDelete) {
            $count = $service->bulkDelete($this->selected);
            $this->selected = [];
            $message = "{$count} option groups moved to trash.";
        } else {
            $service->delete(OptionGroup::findOrFail($this->deleteTargetId));
            $message = 'Option group moved to trash.';
        }

        $this->showDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function restoreGroup(int $id)
    {
        $group = app(OptionGroupService::class)->restore($id);
        $this->dispatch('toast-now', type: 'success', message: "\"{$group->name}\" was restored.");
    }

    public function confirmForceDeleteGroup(int $id)
    {
        $this->forceDeleteTargetId = $id;
        $this->showForceDeleteModal = true;
    }

    public function performForceDeleteGroup()
    {
        app(OptionGroupService::class)->forceDelete($this->forceDeleteTargetId);
        $this->showForceDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Option group permanently deleted.');
    }

    public function moveGroupUp(int $id)
    {
        app(OptionGroupService::class)->moveUp(OptionGroup::findOrFail($id));
    }

    public function moveGroupDown(int $id)
    {
        app(OptionGroupService::class)->moveDown(OptionGroup::findOrFail($id));
    }

    // ============ VALUES PANEL ============

    public function openValuesPanel(int $groupId)
    {
        $this->activeGroup = OptionGroup::findOrFail($groupId);
        $this->newValueName = '';
        $this->newValueSwatch = null;
        $this->showValuesPanel = true;
    }

    public function closeValuesPanel()
    {
        $this->showValuesPanel = false;
        $this->activeGroup = null;
    }

    public function addValue()
    {
        $this->validate(['newValueName' => ['required', 'string', 'max:255']], [], ['newValueName' => 'value name']);

        app(OptionValueService::class)->create(
            $this->activeGroup,
            ['name' => $this->newValueName, 'slug' => '', 'is_active' => true],
            $this->newValueSwatch
        );

        $this->newValueName = '';
        $this->newValueSwatch = null;
        $this->dispatch('toast-now', type: 'success', message: 'Value added.');
    }

    public function startEditValue(int $id)
    {
        $value = OptionValue::findOrFail($id);
        $this->editingValueId = $id;
        $this->editValueName = $value->name;
    }

    public function saveValueEdit()
    {
        $value = OptionValue::findOrFail($this->editingValueId);
        app(OptionValueService::class)->update($value, ['name' => $this->editValueName, 'slug' => '']);
        $this->editingValueId = null;
        $this->dispatch('toast-now', type: 'success', message: 'Value updated.');
    }

    public function cancelEditValue()
    {
        $this->editingValueId = null;
    }

    public function toggleValueActive(int $id)
    {
        $value = OptionValue::findOrFail($id);
        $value->update(['is_active' => ! $value->is_active]);
    }

    public function confirmDeleteValue(int $id)
    {
        $this->valueDeleteTargetId = $id;
        $this->showValueDeleteModal = true;
    }

    public function performDeleteValue()
    {
        app(OptionValueService::class)->delete(OptionValue::findOrFail($this->valueDeleteTargetId));
        $this->showValueDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Value deleted.');
    }

    public function moveValueUp(int $id)
    {
        app(OptionValueService::class)->moveUp(OptionValue::findOrFail($id));
    }

    public function moveValueDown(int $id)
    {
        app(OptionValueService::class)->moveDown(OptionValue::findOrFail($id));
    }

    #[Layout('components.layouts.admin', ['title' => 'Option Groups'])]
    public function render()
    {
        return view('livewire.admin.option-groups.index');
    }
}