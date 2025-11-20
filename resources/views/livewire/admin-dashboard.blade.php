<div class="grid lg:grid-cols-3 gap-6">
    {{-- Creator Card --}}
    <div class="card h-fit">
        <div class="card-header p-6 border-b border-gray-100 dark:border-gray-700">
            <h4 class="font-bold text-gray-700 dark:text-gray-200">Create New Topic</h4>
        </div>
        <div class="p-6">
            @if (session()->has('success'))
                <div class="bg-green-100 text-green-700 p-2 rounded mb-4 text-sm">{{ session('success') }}</div>
            @endif

            <form wire:submit.prevent="saveCommunity">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Name</label>
                    <input type="text" wire:model="name" class="form-input w-full rounded border-gray-200 dark:bg-gray-800 dark:border-gray-700" placeholder="e.g. Hurricane Prep">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Slug (URL)</label>
                    <input type="text" wire:model="slug" class="form-input w-full rounded border-gray-200 dark:bg-gray-800 dark:border-gray-700" placeholder="e.g. hurricane-prep">
                    @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Icon (RemixIcon Class)</label>
                    <input type="text" wire:model="icon" class="form-input w-full rounded border-gray-200 dark:bg-gray-800 dark:border-gray-700" placeholder="ri-shield-line">
                </div>

                <button class="btn bg-primary text-white w-full py-2 rounded-lg hover:bg-primary-700 transition">
                    Create Topic
                </button>
            </form>
        </div>
    </div>

    {{-- List Card --}}
    <div class="lg:col-span-2 card">
        <div class="card-header p-6 border-b border-gray-100 dark:border-gray-700">
            <h4 class="font-bold text-gray-700 dark:text-gray-200">Manage Communities</h4>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3">Activity</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($communities as $c)
                        <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="{{ $c->icon }} text-lg text-primary"></i> {{ $c->name }}
                            </td>
                            <td class="px-4 py-3">{{ $c->slug }}</td>
                            <td class="px-4 py-3"><span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $c->posts_count }} Posts</span></td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="deleteCommunity({{ $c->id }})" 
                                        wire:confirm="Are you sure? This will delete all posts in this topic."
                                        class="text-red-600 hover:text-red-900 font-bold text-xs">
                                    DELETE
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>