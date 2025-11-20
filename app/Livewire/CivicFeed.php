<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Models\Post;
use App\Models\Community;
use App\Services\AzureAgentService;
use App\Services\ContentSafetyService;
use Illuminate\Support\Facades\Auth;
use App\Events\PostCreated;

class CivicFeed extends Component
{
    use WithFileUploads, WithPagination;

    public $content = '';
    public $image;
    public $community_id = '';

    #[Url(as: 'community', history: true)]
    public $activeCommunitySlug = '';

    #[Url(as: 'archive', history: true)]
    public $isArchiveMode = false;

    public $searchQuery = '';
    public $aiResponse = [];

    protected $listeners = ['echo:civic-feed,.post.created' => '$refresh'];

    public function setFeed($slug, $archive = false)
    {
        $this->activeCommunitySlug = $slug;
        $this->isArchiveMode = $archive;
        $this->resetPage();
    }

    public function savePost(ContentSafetyService $safety)
    {
        $this->validate(['content' => 'required|max:500', 'image' => 'nullable|image|max:10240']);

        if (!$safety->isSafe($this->content)) {
            $this->addError('content', '🚫 Content Safety: Post rejected.');
            return;
        }

        $imagePath = $this->image ? $this->image->store('posts', 'public') : null;

        $post = Post::create([
            'user_id' => Auth::id(),
            'community_id' => $this->community_id ?: null,
            'content' => $this->content,
            'image_path' => $imagePath,
            'type' => 'discussion'
        ]);

        event(new PostCreated($post));
        $this->reset(['content', 'image']);
        session()->flash('success', 'Post published!');
    }

    public function vote($postId)
    {
        $post = Post::find($postId);
        if (!$post) return;
        $vote = $post->votes()->where('user_id', Auth::id())->first();
        $vote ? $vote->delete() : $post->votes()->create(['user_id' => Auth::id(), 'type' => 'up']);
    }

    public function askAI($postId, AzureAgentService $ai)
    {
        $this->aiResponse[$postId] = "🤔 Explain Like I'm 5...";
        try {
            $post = Post::find($postId);
            $agentId = $ai->createCivicAgent();
            $threadId = $ai->createThread();
            $ai->addMessage($threadId, "Explain this simply: \"{$post->content}\"");
            $runId = $ai->runAgent($threadId, $agentId);
            $this->aiResponse[$postId] = $ai->getAgentResponse($threadId, $runId);
        } catch (\Exception $e) {
            $this->aiResponse[$postId] = "Error: " . $e->getMessage();
        }
    }

    // --- NEW WIDGET LOGIC ---
    public function getStatsProperty()
    {
        // 1. Get recent photos for "Eyes on Street"
        $photos = Post::whereNotNull('image_path')->latest()->take(4)->get();

        // 2. Calculate "Mood" based on simple keyword analysis of last 20 posts
        // In Phase 5, we connect this to Azure Language Sentiment API
        $recentPosts = Post::latest()->take(20)->pluck('content')->join(' ');
        $mood = 'Neutral';
        $color = 'blue';
        
        if (preg_match('/(angry|bad|fail|slow|hate)/i', $recentPosts)) {
            $mood = 'Heated';
            $color = 'red';
        } elseif (preg_match('/(good|great|thanks|happy|progress)/i', $recentPosts)) {
            $mood = 'Optimistic';
            $color = 'green';
        }

        return [
            'mood' => $mood,
            'color' => $color,
            'photos' => $photos
        ];
    }

    public function render()
    {
        $query = Post::with(['user', 'community'])->withCount(['votes', 'comments'])->latest();

        if ($this->activeCommunitySlug) {
            $c = Community::where('slug', $this->activeCommunitySlug)->first();
            if ($c) $query->where('community_id', $c->id);
        }

        if ($this->isArchiveMode) {
            if ($this->searchQuery) $query->where('content', 'like', '%' . $this->searchQuery . '%');
        } else {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        return view('livewire.civic-feed', [
            'posts' => $query->paginate(10),
            'communities' => Community::all(),
            'stats' => $this->stats // Pass stats to view
        ])->extends('layouts.vertical', ['title' => 'Town Square']);
    }
}