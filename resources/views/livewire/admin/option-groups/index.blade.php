<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Option Groups</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Reusable choices like Size, Flavor, or Color — attach them to any product.</p>
        </div>
        <button wire:click="openCreateGroup" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Option Group
        </button>
    </div>

    {{-- ============ DISMISSIBLE INFO BANNER ============ --}}
    <div x-data="{ dismissed: localStorage.getItem('tca_option_groups_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
        <div class="flex-1 text-sm text-[var(--color-ink)]">
            <p class="font-semibold mb-1">What are Option Groups?</p>
            <p class="text-[var(--color-ink-muted)]">
                An Option Group is a reusable set of choices — like <strong>Size</strong> (6", 8", 12") or <strong>Flavor</strong> (Vanilla, Chocolate, Red Velvet). Create a group once, then attach it to any product. Prices for each choice are set per-product, so the same "Flavor" group can cost differently on different cakes.
            </p>
        </div>
        <button @click="dismissed = true; localStorage.setItem('tca_option_groups_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition" aria-label="Dismiss">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search option groups..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
        </div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm flex items-center gap-2">
                <span>{{ ['all' => 'All Status', 'active' => 'Active', 'inactive' => 'Inactive'][$statusFilter] }}</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 mt-2 w-40 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-30">
                <button @click="open = false; $wire.set('statusFilter', 'all')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">All Status</button>
                <button @click="open = false; $wire.set('statusFilter', 'active')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Active</button>
                <button @click="open = false; $wire.set('statusFilter', 'inactive')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Inactive</button>
            </div>
        </div>

        <button wire:click="$toggle('showTrashed')" type="button" class="px-3 py-2 rounded-lg border text-sm transition {{ $showTrashed ? 'bg-red-50 border-red-300 text-red-600' : 'border-[var(--color-border)] bg-[var(--color-surface)]' }}">
            {{ $showTrashed ? 'Viewing Trash' : 'View Trash' }}
        </button>

        @if(count($selected) > 0)
            <button wire:click="confirmBulkDeleteGroups" type="button" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">
                Delete Selected ({{ count($selected) }})
            </button>
        @endif
    </div>

    {{-- Desktop table --}}
    <div class="hidden md:block bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[var(--color-border)] bg-[var(--color-surface-alt)]">
                    <th class="w-10 px-4 py-3">
                        <button
                            x-data="{ checked: {{ count($selected) > 0 && count($selected) === $this->groups->count() ? 'true' : 'false' }} }"
                            x-effect="checked = {{ count($selected) > 0 && count($selected) === $this->groups->count() ? 'true' : 'false' }}"
                            @click="checked = !checked; $wire.toggleSelectAll()"
                            type="button"
                            class="w-5 h-5 rounded border flex items-center justify-center transition"
                            :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                        >
                            <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </button>
                    </th>
                    <th class="text-left px-4 py-3 font-semibold">Name</th>
                    <th class="text-left px-4 py-3 font-semibold">Display Type</th>
                    <th class="text-left px-4 py-3 font-semibold">Values</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-left px-4 py-3 font-semibold">Sort</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->groups as $group)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface-alt)] transition">
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <button
                                    x-data="{ checked: {{ in_array($group->id, $selected) ? 'true' : 'false' }} }"
                                    @click="checked = !checked; $wire.toggleSelect({{ $group->id }})"
                                    type="button"
                                    class="w-5 h-5 rounded border flex items-center justify-center transition"
                                    :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                                >
                                    <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </button>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $group->name }}</p>
                            @if($group->is_required)
                                <span class="text-xs text-[var(--color-primary)]">Required</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)]">{{ $group->display_type->label() }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <button wire:click="openValuesPanel({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)] hover:underline">
                                    {{ $group->values_count }} {{ $group->values_count === 1 ? 'value' : 'values' }}
                                </button>
                            @else
                                <span class="text-sm text-[var(--color-ink-muted)]">{{ $group->values_count }}</span>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @elseif($group->is_active)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <div class="flex items-center gap-1">
                                    <button wire:click="moveGroupUp({{ $group->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg></button>
                                    <button wire:click="moveGroupDown({{ $group->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></button>
                                </div>
                            @endunless
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($showTrashed)
                                <button wire:click="restoreGroup({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)] hover:underline mr-3">Restore</button>
                                <button wire:click="confirmForceDeleteGroup({{ $group->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete Forever</button>
                            @else
                                <button wire:click="openEditGroup({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline mr-3">Edit</button>
                                <button wire:click="confirmDeleteGroup({{ $group->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12">
                            <div class="text-center max-w-md mx-auto">
                                <svg class="w-10 h-10 mx-auto text-[var(--color-ink-muted)] mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/></svg>
                                <p class="font-medium text-[var(--color-ink)]">{{ $showTrashed ? 'No trashed option groups.' : 'No option groups yet' }}</p>
                                @unless($showTrashed)
                                    <p class="text-sm text-[var(--color-ink-muted)] mt-1">
                                        Try creating a <strong>"Size"</strong> group with values like 6", 8", 12" — or a <strong>"Flavor"</strong> group with Vanilla, Chocolate, Red Velvet.
                                    </p>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile cards --}}
    <div class="md:hidden space-y-3">
        @forelse($this->groups as $group)
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium truncate">{{ $group->name }}</p>
                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-surface-alt)]">{{ $group->display_type->label() }}</span>
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @elseif($group->is_active)
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-[var(--color-border)] flex-wrap">
                    @if($showTrashed)
                        <button wire:click="restoreGroup({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)]">Restore</button>
                        <button wire:click="confirmForceDeleteGroup({{ $group->id }})" type="button" class="text-sm font-medium text-red-600">Delete Forever</button>
                    @else
                        <button wire:click="openValuesPanel({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)]">{{ $group->values_count }} values</button>
                        <button wire:click="openEditGroup({{ $group->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                        <button wire:click="confirmDeleteGroup({{ $group->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10 px-4 text-[var(--color-ink-muted)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl">
                <p class="font-medium text-[var(--color-ink)]">{{ $showTrashed ? 'No trashed option groups.' : 'No option groups yet' }}</p>
                @unless($showTrashed)
                    <p class="text-sm mt-1">Try a "Size" group with 6", 8", 12" — or "Flavor" with Vanilla, Chocolate, Red Velvet.</p>
                @endunless
            </div>
        @endforelse
    </div>

    {{-- ============ GROUP SLIDE-OVER ============ --}}
    <div x-data="{ open: @entangle('showGroupPanel') }" x-show="open" x-cloak class="fixed inset-0 z-50">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.closeGroupPanel()" class="absolute inset-0 bg-black/50"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-md bg-[var(--color-surface)] flex flex-col">

            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">{{ $editingGroupId ? 'Edit Option Group' : 'New Option Group' }}</h2>
                <button @click="open = false; $wire.closeGroupPanel()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="saveGroup" class="flex-1 overflow-y-auto p-5 space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Name</label>
                    <input type="text" wire:model.live="name" placeholder="e.g. Size, Flavor, Color" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('name') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Slug</label>
                    <input type="text" wire:model="slug" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Description</label>
                    <textarea wire:model="description" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                </div>

                {{-- Display Type — custom dropdown + contextual hint --}}
                <div x-data="{ open: false }">
                    <label class="block text-sm font-medium mb-1.5">Display Type</label>
                    <div class="relative">
                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                            <span>{{ $this->currentDisplayType->label() }}</span>
                            <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                            @foreach($this->displayTypes as $type)
                                <button @click="open = false; $wire.set('display_type', '{{ $type->value }}')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $type->label() }}</button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Contextual hint per display type --}}
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">
                        @switch($this->currentDisplayType->value)
                            @case('radio') Customer picks exactly one option from a list of buttons. Good for Size, Flavor. @break
                            @case('dropdown') Customer picks one option from a dropdown list. Good for long lists like countries. @break
                            @case('checkbox') Customer can tick multiple options. Good for optional add-ons. @break
                            @case('multi_select') Customer picks multiple options from a searchable list. Good for long multi-choice lists. @break
                            @case('text') Customer types a short line of text. Good for a cake message or name. @break
                            @case('textarea') Customer types a longer block of text. Good for special instructions. @break
                            @case('number') Customer enters a number. Good for quantity or guest count. @break
                            @case('date') Customer picks a date. Good for delivery date. @break
                            @case('time') Customer picks a time. Good for pickup/delivery time. @break
                            @case('color') Customer picks a color, shown as a swatch. Good for icing or ribbon color. @break
                            @case('image') Customer uploads a reference image. Good for "upload inspiration photo." @break
                            @case('file') Customer uploads any file. Good for design files or documents. @break
                        @endswitch
                    </p>
                </div>

                {{-- Conditional validation fields — now with hints --}}
                @if(in_array($this->currentDisplayType->value, ['checkbox', 'multi_select']))
                    <div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Min Selections</label>
                                <input type="number" wire:model="min_selections" min="0" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Max Selections</label>
                                <input type="number" wire:model="max_selections" min="0" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            </div>
                        </div>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">Limits how many choices a customer can pick. Leave blank for no limit.</p>
                    </div>
                @endif

                @if(in_array($this->currentDisplayType->value, ['text', 'textarea']))
                    <div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Min Characters</label>
                                <input type="number" wire:model="min_characters" min="0" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Max Characters</label>
                                <input type="number" wire:model="max_characters" min="0" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            </div>
                        </div>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">Controls how short or long the customer's text entry can be. Leave blank for no limit.</p>
                    </div>
                @endif

                @if(in_array($this->currentDisplayType->value, ['image', 'file']))
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Max File Size (KB)</label>
                        <input type="number" wire:model="max_file_size_kb" min="0" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">The largest file size a customer can upload. Leave blank for no limit.</p>
                    </div>
                @endif

                <div>
                    <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('is_required') }">
                        <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                            <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </button>
                        Required
                    </label>
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1 ml-7">Customer must make a selection here before they can add the product to cart.</p>
                </div>

                <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('is_active') }">
                    <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                        <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                    Active
                </label>
            </form>

            <div class="shrink-0 p-5 border-t border-[var(--color-border)] flex gap-3">
                <button @click="open = false; $wire.closeGroupPanel()" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="saveGroup" wire:loading.attr="disabled" wire:target="saveGroup" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveGroup">{{ $editingGroupId ? 'Save Changes' : 'Create Group' }}</span>
                    <span wire:loading wire:target="saveGroup">Saving...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ============ VALUES STACKED SLIDE-OVER ============ --}}
    <div x-data="{ open: @entangle('showValuesPanel') }" x-show="open" x-cloak class="fixed inset-0 z-[55]">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.closeValuesPanel()" class="absolute inset-0 bg-black/50"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-lg bg-[var(--color-surface)] flex flex-col">

            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">Values — {{ $activeGroup?->name }}</h2>
                <button @click="open = false; $wire.closeValuesPanel()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Contextual hint for this panel --}}
            <div class="px-5 pt-4">
                <p class="text-xs text-[var(--color-ink-muted)] bg-[var(--color-surface-alt)] rounded-lg px-3 py-2">
                    These are the actual choices inside "{{ $activeGroup?->name }}" — e.g. 6", 8", 12" for a Size group. Pricing for each value is set later, per product, when you attach this group to a product.
                </p>
            </div>

            {{-- Add new value --}}
            <div class="p-5 border-b border-[var(--color-border)] space-y-3">
                <div class="flex gap-2">
                    <input type="text" wire:model="newValueName" wire:keydown.enter="addValue" placeholder="New value name..." class="flex-1 px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    <button wire:click="addValue" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition">Add</button>
                </div>
                @if($activeGroup?->display_type?->value === 'color')
                    <div>
                        <label class="flex items-center gap-2 text-sm text-[var(--color-ink-muted)] cursor-pointer">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                            <span>{{ $newValueSwatch ? 'Swatch image selected' : 'Attach swatch image (optional)' }}</span>
                            <input type="file" wire:model="newValueSwatch" class="hidden" accept="image/*">
                        </label>
                    </div>
                @endif
                @error('newValueName') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Values list --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-2">
                @forelse($this->activeGroupValues as $value)
                    <div class="flex items-center gap-3 p-3 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)]">
                        @if($value->getFirstMediaUrl('swatch', 'thumb'))
                            <img src="{{ $value->getFirstMediaUrl('swatch', 'thumb') }}" class="w-8 h-8 rounded object-cover shrink-0">
                        @endif

                        @if($editingValueId === $value->id)
                            <input type="text" wire:model="editValueName" wire:keydown.enter="saveValueEdit" class="flex-1 px-3 py-1.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
                            <button wire:click="saveValueEdit" type="button" class="text-sm font-medium text-[var(--color-secondary)]">Save</button>
                            <button wire:click="cancelEditValue" type="button" class="text-sm text-[var(--color-ink-muted)]">Cancel</button>
                        @else
                            <span class="flex-1 text-sm font-medium {{ ! $value->is_active ? 'opacity-50' : '' }}">{{ $value->name }}</span>

                            <button
                                x-data="{ active: {{ $value->is_active ? 'true' : 'false' }} }"
                                @click="active = !active; $wire.toggleValueActive({{ $value->id }})"
                                type="button"
                                class="text-xs px-2 py-1 rounded-full font-medium transition"
                                :class="active ? 'bg-green-100 text-green-700' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)]'"
                            >
                                <span x-text="active ? 'Active' : 'Inactive'"></span>
                            </button>

                            <div class="flex items-center gap-0.5">
                                <button wire:click="moveValueUp({{ $value->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition"><svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg></button>
                                <button wire:click="moveValueDown({{ $value->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition"><svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></button>
                            </div>

                            <button wire:click="startEditValue({{ $value->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                            <button wire:click="confirmDeleteValue({{ $value->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-sm text-[var(--color-ink-muted)] py-8">No values yet — add one above.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ============ DELETE GROUP MODAL ============ --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">{{ $isBulkDelete ? 'Delete selected option groups?' : 'Delete this option group?' }}</h3>
            <p class="text-sm text-[var(--color-ink-muted)] mb-1">{{ $isBulkDelete ? 'They' : 'It' }} will be moved to trash and can be restored later.</p>
            @if($deleteValueCountWarning > 0)
                <p class="text-sm text-amber-600 bg-amber-50 rounded-lg px-3 py-2 mt-3">{{ $deleteValueCountWarning }} value(s) under {{ $isBulkDelete ? 'these groups' : 'this group' }} will also be trashed.</p>
            @endif
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    {{-- ============ FORCE DELETE GROUP MODAL ============ --}}
    <div x-data="{ open: @entangle('showForceDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Permanently delete this option group?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This cannot be undone. All its values will also be permanently deleted.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performForceDeleteGroup" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete Forever</button>
            </div>
        </div>
    </div>

    {{-- ============ DELETE VALUE MODAL ============ --}}
    <div x-data="{ open: @entangle('showValueDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[65] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Delete this value?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This value will be moved to trash.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDeleteValue" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>