<div class="grid lg:grid-cols-4 gap-6 pt-4" x-data="{ speaking: false }">

    {{-- LEFT SIDEBAR --}}
    <div class="lg:col-span-1 hidden lg:block">
        <div class="card sticky top-24 border-0 shadow-sm bg-white dark:!bg-slate-800 rounded-xl overflow-hidden">
            <div class="p-5">
                <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">
                    {{ $isArchiveMode ? 'History Mode' : 'Live Feeds' }}
                </h4>
                
                <div class="space-y-2">
                    <button wire:click="setFeed('', false)" class="w-full flex items-center px-3 py-2.5 rounded-lg transition-all group {{ !$isArchiveMode && !$activeCommunitySlug ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                        <div class="w-8 h-8 rounded-md flex items-center justify-center mr-3 {{ !$isArchiveMode && !$activeCommunitySlug ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                            <i class="ri-broadcast-line"></i>
                        </div>
                        <span class="font-bold text-sm">Live Feed</span>
                    </button>

                    <button wire:click="setFeed('', true)" class="w-full flex items-center px-3 py-2.5 rounded-lg transition-all group {{ $isArchiveMode ? 'bg-yellow-50 text-yellow-700 dark:bg-yellow-900/20 dark:text-yellow-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                        <div class="w-8 h-8 rounded-md flex items-center justify-center mr-3 {{ $isArchiveMode ? 'bg-yellow-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                            <i class="ri-time-line"></i>
                        </div>
                        <span class="font-bold text-sm">Archives</span>
                    </button>

                    <hr class="my-2 border-gray-100 dark:border-gray-700">
                    
                    @foreach($communities as $c)
                        <button wire:click="setFeed('{{ $c->slug }}', false)" class="w-full flex items-center px-3 py-2.5 rounded-lg transition-all group {{ !$isArchiveMode && $activeCommunitySlug == $c->slug ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                           <div class="w-8 h-8 rounded-md flex items-center justify-center mr-3 transition-colors {{ !$isArchiveMode && $activeCommunitySlug == $c->slug ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                               <i class="{{ $c->icon ?? 'ri-hashtag' }}"></i>
                           </div>
                           <span class="font-semibold text-sm">{{ $c->name }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- CENTER FEED --}}
    <div class="lg:col-span-2 space-y-6">

        @if($isArchiveMode)
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-xl p-4 flex items-center gap-4 relative">
                <div class="bg-yellow-100 dark:bg-yellow-800 p-2 rounded-full text-yellow-600 dark:text-yellow-300"><i class="ri-archive-line text-xl"></i></div>
                <div class="flex-grow">
                    <h5 class="font-bold text-yellow-800 dark:text-yellow-200">Archive Mode</h5>
                    <input type="text" wire:model.live.debounce.500ms="searchQuery" class="mt-1 w-full form-input rounded-lg border-yellow-300 text-sm dark:bg-slate-900 dark:border-slate-700 p-1 px-2" placeholder="Search history...">
                </div>
                <button wire:click="setFeed('', false)" class="absolute top-2 right-2 text-yellow-600 hover:text-yellow-800"><i class="ri-close-circle-fill text-xl"></i></button>
            </div>
        @else
            <div class="bg-white dark:!bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                <form wire:submit.prevent="savePost">
                    @error('content')
                        <div class="mb-4 bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 rounded-r">
                            <p class="text-sm text-red-700 dark:text-red-300 font-bold">{{ $message }}</p>
                        </div>
                    @enderror

                    <div class="flex gap-4">
                        <img src="/images/users/avatar-1.jpg" class="h-10 w-10 rounded-full object-cover">
                        <textarea wire:model="content" rows="2" class="w-full border-none focus:ring-0 text-gray-700 dark:text-gray-200 bg-transparent p-0 resize-none placeholder-gray-400" placeholder="What's happening?"></textarea>
                    </div>
                    
                    @if ($image) <div class="mt-3"><img src="{{ $image->temporaryUrl() }}" class="h-32 rounded-lg border dark:border-gray-600"></div> @endif

                    <div class="border-t border-gray-100 dark:border-gray-700 my-3"></div>

                    <div class="flex justify-between items-center">
                        <div class="flex gap-2">
                            <label class="cursor-pointer text-blue-600 hover:bg-blue-50 dark:hover:bg-slate-700 px-3 py-1 rounded-full transition text-xs font-bold flex items-center gap-2">
                                <i class="ri-image-2-fill"></i> Photo <input type="file" wire:model="image" class="hidden">
                            </label>
                            <select wire:model="community_id" class="border-none bg-gray-100 dark:bg-slate-700 dark:text-gray-300 rounded-full text-xs font-bold py-1 px-3">
                                <option value="">🌍 National</option>
                                @foreach($communities as $c) <option value="{{ $c->id }}"># {{ $c->name }}</option> @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-black hover:bg-gray-800 dark:bg-white dark:text-black dark:hover:bg-gray-200 text-white px-6 py-2 rounded-full text-sm font-bold shadow-lg">
                            <span wire:loading.remove wire:target="savePost">Post</span>
                            <span wire:loading wire:target="savePost"><i class="ri-loader-4-line animate-spin"></i></span>
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <div class="space-y-5">
            @foreach($posts as $post)
                <div class="bg-white dark:!bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" wire:key="post-{{ $post->id }}">
                    <div class="p-5">
                        <div class="flex items-start">
                            <img src="/images/users/avatar-1.jpg" class="h-10 w-10 rounded-full mr-4">
                            <div class="flex-grow w-full">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h5 class="text-sm font-bold text-gray-900 dark:text-white">{{ $post->user->name ?? 'User' }}</h5>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                                            <span class="text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-300 px-2 py-0.5 rounded-md">{{ $post->community->name ?? 'National' }}</span>
                                        </div>
                                    </div>
                                    <button @click="speak({{ json_encode($post->content) }})" class="text-gray-400 hover:text-primary transition" title="Read Aloud">
                                        <i class="ri-mic-line text-lg"></i>
                                    </button>
                                </div>

                                <p class="mt-3 text-gray-800 dark:text-gray-200 text-[15px] leading-relaxed">{{ $post->content }}</p>
                                
                                @if($post->image_path) 
                                    <img src="{{ asset('storage/'.$post->image_path) }}" class="mt-3 rounded-xl w-full max-h-96 object-cover border dark:border-gray-700"> 
                                @endif

                                @if(isset($aiResponse[$post->id]))
                                    <div class="mt-4 bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800 rounded-xl p-4">
                                        <div class="flex items-center gap-2 mb-2"><span class="bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">ELI5 Insight</span></div>
                                        <p class="text-sm text-indigo-900 dark:text-indigo-200">{!! str_replace("\n", "<br>", $aiResponse[$post->id]) !!}</p>
                                    </div>
                                @endif

                                <div class="mt-4 pt-3 border-t border-gray-50 dark:border-gray-700 flex justify-between items-center">
                                    <div class="flex gap-6">
                                        <button wire:click="vote({{ $post->id }})" class="flex items-center gap-1 text-gray-500 dark:text-gray-400 hover:text-red-500"><i class="ri-heart-3-line text-lg"></i> <span class="text-xs font-bold">{{ $post->votes_count }}</span></button>
                                        <button class="flex items-center gap-1 text-gray-500 dark:text-gray-400"><i class="ri-chat-1-line text-lg"></i> <span class="text-xs font-bold">{{ $post->comments_count }}</span></button>
                                    </div>
                                    <button wire:click="askAI({{ $post->id }})" class="text-xs font-bold text-indigo-600 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50 px-3 py-1 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-800 transition" wire:loading.class="opacity-50">
                                        <span wire:loading.remove wire:target="askAI({{ $post->id }})"><i class="ri-magic-line"></i> Explain Like I'm 5</span>
                                        <span wire:loading wire:target="askAI({{ $post->id }})">Thinking...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $posts->links() }}
    </div>

    {{-- RIGHT SIDEBAR: NEW WIDGETS --}}
    <div class="lg:col-span-1 space-y-6 hidden lg:block">
        
        {{-- 1. CIVIC PULSE WIDGET (AI MOOD) --}}
        <div class="card border-0 shadow-sm bg-gradient-to-br from-{{ $stats['color'] }}-600 to-{{ $stats['color'] }}-800 text-white rounded-xl overflow-hidden relative">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full"></div>
            <div class="p-6 relative z-10">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-bold text-lg flex items-center gap-2"><i class="ri-pulse-line"></i> Civic Pulse</h4>
                    <span class="text-xs bg-white/20 px-2 py-0.5 rounded">Live</span>
                </div>
                <div class="text-3xl font-bold">{{ $stats['mood'] }}</div>
                <p class="text-xs text-white/80 mt-1">Based on recent community discussions.</p>
            </div>
        </div>

        {{-- 2. EYES ON THE STREET (PHOTO GRID) --}}
        <div class="card border-0 shadow-sm bg-white dark:!bg-slate-800 rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Eyes on the Street</h4>
                <a href="#" class="text-xs text-primary hover:underline">View All</a>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach($stats['photos'] as $photo)
                    <a href="{{ asset('storage/'.$photo->image_path) }}" class="glightbox block relative group overflow-hidden rounded-lg aspect-square">
                        <img src="{{ asset('storage/'.$photo->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition"></div>
                    </a>
                @endforeach
                @if($stats['photos']->isEmpty())
                    <div class="col-span-2 text-center py-4 text-gray-400 text-xs border border-dashed rounded-lg">No photos yet</div>
                @endif
            </div>
        </div>

        {{-- 3. IMPACT SCORE --}}
        <div class="card bg-white dark:!bg-slate-800 rounded-xl p-6 border-0 shadow-sm">
            <h4 class="font-bold text-lg text-gray-800 dark:text-white">Your Impact</h4>
            <div class="text-3xl font-bold mt-2 text-blue-600">Top 5%</div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">You are a verified contributor.</p>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('speech', () => ({
                speaking: false,
                speak(text) {
                    window.speechSynthesis.cancel();
                    const utterance = new SpeechSynthesisUtterance(text);
                    window.speechSynthesis.speak(utterance);
                }
            }))
        });
    </script>
</div>