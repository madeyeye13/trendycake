<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Categories</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Organize your products into browsable categories.</p>
        </div>
        <button wire:click="openCreate" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Category
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search categories..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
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
            <button wire:click="confirmBulkDelete" type="button" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">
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
                            x-data="{ checked: {{ count($selected) > 0 && count($selected) === $this->categories->count() ? 'true' : 'false' }} }"
                            x-effect="checked = {{ count($selected) > 0 && count($selected) === $this->categories->count() ? 'true' : 'false' }}"
                            @click="checked = !checked; $wire.toggleSelectAll()"
                            type="button"
                            class="w-5 h-5 rounded border flex items-center justify-center transition"
                            :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                        >
                            <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </button>
                    </th>
                    <th class="text-left px-4 py-3 font-semibold">Category</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-left px-4 py-3 font-semibold">Sort</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->categories as $category)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface-alt)] transition">
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <button
                                    x-data="{ checked: {{ in_array($category->id, $selected) ? 'true' : 'false' }} }"
                                    @click="checked = !checked; $wire.toggleSelect({{ $category->id }})"
                                    type="button"
                                    class="w-5 h-5 rounded border flex items-center justify-center transition"
                                    :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                                >
                                    <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </button>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3" style="padding-left: {{ $category->depth * 20 }}px">
                                @if($category->depth > 0)
                                    <span class="text-[var(--color-ink-muted)]">↳</span>
                                @endif
                                <div class="w-9 h-9 rounded-lg bg-[var(--color-surface-alt)] overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($category->getFirstMediaUrl('image', 'thumb'))
                                        <img src="{{ $category->getFirstMediaUrl('image', 'thumb') }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium truncate">{{ $category->name }}</p>
                                    <p class="text-xs text-[var(--color-ink-muted)] truncate">/{{ $category->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @elseif($category->is_active)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <div class="flex items-center gap-1">
                                    <button wire:click="moveUp({{ $category->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition" aria-label="Move up">
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
                                    </button>
                                    <button wire:click="moveDown({{ $category->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface)] transition" aria-label="Move down">
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                    </button>
                                </div>
                            @endunless
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($showTrashed)
                                <button wire:click="restore({{ $category->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)] hover:underline mr-3">Restore</button>
                                <button wire:click="confirmForceDelete({{ $category->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete Forever</button>
                            @else
                                <button wire:click="openEdit({{ $category->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline mr-3">Edit</button>
                                <button wire:click="confirmDelete({{ $category->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[var(--color-ink-muted)]">
                            {{ $showTrashed ? 'No trashed categories.' : 'No categories yet — create your first one to get started.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile cards --}}
    <div class="md:hidden space-y-3">
        @forelse($this->categories as $category)
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-4" style="margin-left: {{ $category->depth * 12 }}px">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-lg bg-[var(--color-surface-alt)] overflow-hidden shrink-0 flex items-center justify-center">
                        @if($category->getFirstMediaUrl('image', 'thumb'))
                            <img src="{{ $category->getFirstMediaUrl('image', 'thumb') }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-5 h-5 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium truncate">{{ $category->name }}</p>
                        <p class="text-xs text-[var(--color-ink-muted)] truncate">/{{ $category->slug }}</p>
                        <div class="mt-2">
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @elseif($category->is_active)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-[var(--color-border)]">
                    @if($showTrashed)
                        <button wire:click="restore({{ $category->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)]">Restore</button>
                        <button wire:click="confirmForceDelete({{ $category->id }})" type="button" class="text-sm font-medium text-red-600">Delete Forever</button>
                    @else
                        <button wire:click="openEdit({{ $category->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                        <button wire:click="confirmDelete({{ $category->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                        <button wire:click="moveUp({{ $category->id }})" type="button" class="ml-auto p-1"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg></button>
                        <button wire:click="moveDown({{ $category->id }})" type="button" class="p-1"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></button>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-[var(--color-ink-muted)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl">
                {{ $showTrashed ? 'No trashed categories.' : 'No categories yet.' }}
            </div>
        @endforelse
    </div>

    {{-- ============ SLIDE-OVER PANEL ============ --}}
    <div x-data="{ open: @entangle('showPanel') }" x-show="open" x-cloak class="fixed inset-0 z-50">
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="open = false; $wire.closePanel()" class="absolute inset-0 bg-black/50"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-md bg-[var(--color-surface)] flex flex-col">

            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">{{ $editingId ? 'Edit Category' : 'New Category' }}</h2>
                <button @click="open = false; $wire.closePanel()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="flex-1 overflow-y-auto p-5 space-y-5">
                {{-- Image upload --}}
                <div>
                    <label class="block text-sm font-medium mb-1.5">Category Image</label>
                    <div x-data="{ dragging: false }" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="dragging = false" class="relative border-2 border-dashed rounded-lg transition" :class="dragging ? 'border-[var(--color-primary)] bg-[var(--color-surface-alt)]' : 'border-[var(--color-border)]'">
                        @if($photo)
                            <div class="relative p-3">
                                <img src="{{ $photo->temporaryUrl() }}" class="w-full h-32 object-cover rounded-lg">
                                <button wire:click="clearPhoto" type="button" class="absolute top-5 right-5 w-7 h-7 rounded-full bg-black/60 text-white flex items-center justify-center">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @elseif($existingImageUrl)
                            <div class="relative p-3">
                                <img src="{{ $existingImageUrl }}" class="w-full h-32 object-cover rounded-lg">
                                <button wire:click="clearPhoto" type="button" class="absolute top-5 right-5 w-7 h-7 rounded-full bg-black/60 text-white flex items-center justify-center">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @else
                            <label class="flex flex-col items-center justify-center gap-2 py-8 cursor-pointer text-[var(--color-ink-muted)]">
                                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3.75 3.75M12 9.75l3.75 3.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm">Click or drag an image here</span>
                                <input type="file" wire:model="photo" class="hidden" accept="image/*">
                            </label>
                        @endif
                        <div wire:loading wire:target="photo" class="absolute inset-0 flex items-center justify-center bg-[var(--color-surface)]/80 rounded-lg">
                            <span class="text-sm text-[var(--color-ink-muted)]">Uploading...</span>
                        </div>
                    </div>
                    @error('photo') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Name</label>
                    <input type="text" wire:model.live="name" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('name') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Slug</label>
                    <input type="text" wire:model="slug" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">Auto-generated from name — edit only if you need a custom URL.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Description</label>
                    <textarea wire:model="description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                </div>

                {{-- Parent category — custom dropdown --}}
                <div x-data="{ open: false }">
                    <label class="block text-sm font-medium mb-1.5">Parent Category</label>
                    <div class="relative">
                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                            <span>{{ $parent_id ? $this->parentOptions->firstWhere('id', $parent_id)?->name : 'None (top-level category)' }}</span>
                            <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                            <button @click="open = false; $wire.set('parent_id', null)" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">None (top-level category)</button>
                            @foreach($this->parentOptions as $option)
                                <button @click="open = false; $wire.set('parent_id', {{ $option->id }})" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition" style="padding-left: {{ 16 + $option->depth * 16 }}px">
                                    {{ $option->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @error('parent_id') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('is_active') }">
                    <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                        <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                    Active
                </label>

                <div class="pt-4 border-t border-[var(--color-border)] space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">SEO</p>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Meta Title</label>
                        <input type="text" wire:model="meta_title" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Meta Description</label>
                        <textarea wire:model="meta_description" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                    </div>
                </div>
            </form>

            <div class="shrink-0 p-5 border-t border-[var(--color-border)] flex gap-3">
                <button @click="open = false; $wire.closePanel()" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save Changes' : 'Create Category' }}</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ============ DELETE CONFIRMATION MODAL ============ --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">{{ $isBulkDelete ? 'Delete selected categories?' : 'Delete this category?' }}</h3>
            <p class="text-sm text-[var(--color-ink-muted)] mb-1">
                {{ $isBulkDelete ? 'They' : 'It' }} will be moved to trash and can be restored later.
            </p>
            @if($deleteChildrenWarning > 0)
                <p class="text-sm text-amber-600 bg-amber-50 rounded-lg px-3 py-2 mt-3">
                    {{ $deleteChildrenWarning }} subcategor{{ $deleteChildrenWarning === 1 ? 'y' : 'ies' }} will become top-level categories.
                </p>
            @endif
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    {{-- ============ FORCE-DELETE CONFIRMATION MODAL ============ --}}
    <div x-data="{ open: @entangle('showForceDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Permanently delete this category?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This cannot be undone. The category and its image will be permanently removed.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performForceDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete Forever</button>
            </div>
        </div>
    </div>
</div>