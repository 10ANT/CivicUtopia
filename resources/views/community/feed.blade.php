@extends('layouts.vertical', ['title' => 'Civic Town Square'])

@section('css')
    @vite(['node_modules/glightbox/dist/css/glightbox.min.css'])
    <style>
        .new-post { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
@endsection

@section('content')

    <div class="grid lg:grid-cols-4 gap-6 pt-4">

        {{-- ================= LEFT SIDEBAR: NAVIGATION ================= --}}
        <div class="lg:col-span-1">
            <div class="card sticky top-24 border-0 shadow-sm">
                <div class="p-5">
                    <h4 class="text-gray-500 uppercase text-xs font-bold tracking-widest mb-4">Feeds</h4>
                    
                    <div class="space-y-2">
                        {{-- National Feed --}}
                        <a href="{{ route('feed') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition-all group {{ !request('community') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ !request('community') ? 'bg-primary text-white' : 'bg-gray-100 text-gray-500 group-hover:bg-white group-hover:text-primary group-hover:shadow-sm' }}">
                                <i class="ri-global-line"></i>
                            </div>
                            <span class="font-bold text-sm">National Feed</span>
                        </a>

                        {{-- Dynamic Communities Loop --}}
                        @foreach($communities as $c)
                            <a href="{{ route('feed', ['community' => $c->slug]) }}" 
                               class="flex items-center px-3 py-2.5 rounded-xl transition-all group {{ request('community') == $c->slug ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50' }}">
                               
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 transition-colors {{ request('community') == $c->slug ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-white group-hover:text-primary group-hover:shadow-sm' }}">
                                   <i class="{{ $c->icon ?? 'ri-hashtag' }}"></i>
                                </div>
                                
                                <span class="font-semibold text-sm">{{ $c->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Admin Link --}}
                @if(auth()->user()->email === 'tnt528722@gmail.com') 
                <div class="px-5 pb-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center w-full py-2 text-xs font-bold text-gray-400 border border-dashed border-gray-300 rounded-lg hover:border-primary hover:text-primary transition">
                        <i class="ri-settings-3-line mr-1"></i> Manage Topics
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- ================= CENTER: FEED STREAM ================= --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- 1. POST CREATOR --}}
            <div class="card border-0 shadow-sm">
                <div class="p-5">
                    <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <img src="/images/users/avatar-1.jpg" class="h-11 w-11 rounded-full object-cover ring-2 ring-gray-100">
                            </div>
                            <div class="flex-grow">
                                <textarea name="content" rows="2" 
                                    class="w-full border-0 focus:ring-0 text-gray-700 text-base bg-transparent p-0 resize-none placeholder-gray-400" 
                                    placeholder="What's happening in {{ $activeCommunity->name ?? 'Jamaica' }}?"></textarea>
                            </div>
                        </div>

                        {{-- Image Preview --}}
                        <div id="image-preview" class="hidden mt-3 ml-14 relative w-fit">
                            <img id="preview-img" src="" class="h-32 w-auto rounded-xl border border-gray-100 shadow-sm object-cover">
                            <button type="button" onclick="clearImage()" class="absolute -top-2 -right-2 bg-gray-800 text-white rounded-full p-1 h-6 w-6 flex items-center justify-center hover:bg-black transition">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>

                        <div class="border-t border-gray-100 my-3 ml-14"></div>

                        <div class="flex justify-between items-center ml-14">
                            <div class="flex gap-3">
                                {{-- Image Upload --}}
                                <label class="cursor-pointer flex items-center gap-2 px-3 py-1.5 rounded-full hover:bg-blue-50 text-blue-600 transition text-xs font-bold">
                                    <i class="ri-image-2-fill text-lg"></i>
                                    <span>Photo</span>
                                    <input type="file" name="image" id="post-image" class="hidden" accept="image/*" onchange="showPreview(this)">
                                </label>
                                
                                {{-- Context Aware Dropdown --}}
                                <div class="relative">
                                    <select name="community_id" class="appearance-none bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold py-1.5 pl-3 pr-8 rounded-full cursor-pointer border-0 focus:ring-0">
                                        <option value="">🌍 National Feed</option>
                                        @foreach($communities as $c)
                                            <option value="{{ $c->id }}" 
                                                {{ (request('community') == $c->slug) ? 'selected' : '' }}>
                                                # {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                        <i class="ri-arrow-down-s-line"></i>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="bg-gray-900 hover:bg-black text-white px-6 py-2 rounded-full text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                Post
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 2. FEED STREAM --}}
            <div id="feed-container" class="space-y-5">
                @forelse($posts as $post)
                    <div class="card border-0 shadow-sm post-card hover:shadow-md transition-shadow" id="post-{{ $post->id }}">
                        <div class="p-5">
                            <div class="flex items-start">
                                <img src="/images/users/avatar-1.jpg" class="h-10 w-10 rounded-full object-cover mr-3">
                                <div class="flex-grow">
                                    
                                    {{-- Header --}}
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h5 class="text-sm font-bold text-gray-900">{{ $post->user->name ?? 'Civic User' }}</h5>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                {{ $post->created_at->diffForHumans() }} 
                                                <span class="mx-1">•</span> 
                                                <span class="text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded font-semibold">
                                                    {{ $post->community->name ?? 'National' }}
                                                </span>
                                            </p>
                                        </div>
                                        <button class="text-gray-300 hover:text-gray-600"><i class="ri-more-fill text-xl"></i></button>
                                    </div>

                                    {{-- Text --}}
                                    <p class="mt-3 text-gray-700 text-[15px] leading-relaxed">{{ $post->content }}</p>

                                    {{-- Image --}}
                                    @if($post->image_path)
                                        <div class="mt-3">
                                            <a href="{{ asset('storage/' . $post->image_path) }}" class="glightbox">
                                                <img src="{{ asset('storage/' . $post->image_path) }}" class="rounded-xl w-full h-auto border border-gray-100 max-h-[400px] object-cover">
                                            </a>
                                        </div>
                                    @endif

                                    {{-- AI Box --}}
                                    <div id="ai-box-{{ $post->id }}" class="hidden mt-4 p-4 bg-indigo-50 border border-indigo-100 rounded-xl relative">
                                        <div class="absolute -top-3 left-4 bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                            AI INSIGHT
                                        </div>
                                        <p id="ai-text-{{ $post->id }}" class="text-sm text-indigo-900 leading-relaxed mt-1">Processing...</p>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between">
                                        <div class="flex gap-6">
                                            <button onclick="likePost({{ $post->id }})" class="flex items-center gap-2 text-gray-500 hover:text-red-500 transition group">
                                                <i class="ri-heart-3-line text-lg group-hover:text-red-500"></i>
                                                <span id="likes-{{$post->id}}" class="text-xs font-bold">{{ $post->votes_count ?? 0 }}</span>
                                            </button>
                                            <button class="flex items-center gap-2 text-gray-500 hover:text-blue-500 transition">
                                                <i class="ri-chat-1-line text-lg"></i>
                                                <span class="text-xs font-bold">{{ $post->comments_count ?? 0 }}</span>
                                            </button>
                                        </div>

                                        <button onclick="triggerAI({{ $post->id }})" class="flex items-center gap-1.5 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
                                            <i class="ri-sparkling-fill"></i>
                                            <span>Analyze</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-200">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                            <i class="ri-discuss-line text-3xl text-gray-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">It's quiet here.</h3>
                        <p class="text-gray-500 text-sm mt-1">Be the first to post in {{ $activeCommunity->name ?? 'the Town Square' }}.</p>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $posts->withQueryString()->links() }}
                </div>
            </div>

        </div>

        {{-- ================= RIGHT SIDEBAR: WIDGETS ================= --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- 1. Engagement Widget (FIXED TEXT VISIBILITY) --}}
            <div class="card border-0 shadow-sm bg-white text-gray-800 overflow-hidden">
                <div class="p-5 relative">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">My Impact</p>
                            <h3 class="text-2xl font-bold mt-1 text-gray-900">Top 5%</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-yellow-50 flex items-center justify-center text-yellow-500">
                            <i class="ri-trophy-fill text-xl"></i>
                        </div>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5 mb-2">
                        <div class="bg-primary h-1.5 rounded-full" style="width: 85%"></div>
                    </div>
                    <p class="text-xs text-gray-500">You are a highly active citizen!</p>
                </div>
            </div>

            {{-- 2. Official Docs (Colorful Icons) --}}
            <div class="card border-0 shadow-sm">
                <div class="p-5">
                    <h4 class="text-gray-500 uppercase text-xs font-bold tracking-widest mb-4">Quick Access</h4>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center group">
                            <div class="w-10 h-10 rounded-xl bg-red-50 text-red-500 flex items-center justify-center mr-3 group-hover:bg-red-100 transition">
                                <i class="ri-file-pdf-fill text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 group-hover:text-red-600 transition">2025 Budget</p>
                                <p class="text-xs text-gray-500">Ministry of Finance</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center group">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition">
                                <i class="ri-map-pin-user-fill text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 group-hover:text-blue-600 transition">Find My MP</p>
                                <p class="text-xs text-gray-500">Electoral Commission</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center group">
                            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-500 flex items-center justify-center mr-3 group-hover:bg-green-100 transition">
                                <i class="ri-phone-fill text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 group-hover:text-green-600 transition">Emergency</p>
                                <p class="text-xs text-gray-500">Police & Fire</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection

@section('script')
    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/js/pages/gallery.js']) 

    <script>
        // Image Preview
        function showPreview(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                    document.getElementById('image-preview').classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function clearImage() {
            document.getElementById('post-image').value = '';
            document.getElementById('image-preview').classList.add('hidden');
        }

        // Voting
        async function likePost(postId) {
            const countSpan = document.getElementById('likes-' + postId);
            let current = parseInt(countSpan.innerText);
            countSpan.innerText = current + 1;
            countSpan.parentElement.classList.add('text-red-500');

            try {
                let res = await axios.post('/feed/vote/' + postId);
                if(res.data.success) {
                    countSpan.innerText = res.data.count;
                }
            } catch(e) {
                countSpan.innerText = current;
            }
        }

        // AI
        async function triggerAI(postId) {
            const box = document.getElementById(`ai-box-${postId}`);
            const text = document.getElementById(`ai-text-${postId}`);
            
            box.classList.remove('hidden');
            text.innerHTML = '<span class="flex items-center gap-2"><i class="ri-loader-4-line animate-spin"></i> Thinking...</span>';

            try {
                let res = await axios.post('{{ route("ai.ask") }}', {
                    question: "Analyze this post",
                    post_id: postId
                });
                let formatted = res.data.answer.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                text.innerHTML = formatted;
            } catch (error) {
                text.innerHTML = '<span class="text-red-500">System Error. Try again later.</span>';
            }
        }
        
        // Global CSRF
        document.addEventListener('DOMContentLoaded', () => {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (window.axios && token) window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        });
    </script>
@endsection