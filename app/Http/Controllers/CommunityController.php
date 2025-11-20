<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Events\PostCreated; 
use App\Services\ContentSafetyService;
use Illuminate\Support\Facades\Storage;

// 👇 THIS WAS MISSING: It tells the controller where to find the Service
use App\Services\AzureAgentService; 

class CommunityController extends Controller
{
    /**
     * Display the Social Feed
     */
    public function index(Request $request)
    {
        $query = Post::with(['user', 'community', 'comments'])
            ->withCount('votes'); // We will need this for sorting

        // 1. Filtering by Community
        if ($request->has('community')) {
            $community = Community::where('slug', $request->community)->first();
            if ($community) $query->where('community_id', $community->id);
        }

        // 2. Sorting/Filtering Options
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'trending':
                $query->orderBy('votes_count', 'desc');
                break;
            case 'controversial':
                // Complex logic, simplified here: lots of comments
                $query->withCount('comments')->orderBy('comments_count', 'desc');
                break;
            default:
                $query->latest();
        }

        $posts = $query->paginate(10);
        $communities = Community::all();

        return view('community.feed', compact('posts', 'communities'));
    }


   public function storePost(Request $request, ContentSafetyService $safety)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'image' => 'nullable|image|max:2048', // 2MB Max
            'community_id' => 'nullable|exists:communities,id',
        ]);

        // 1. Check Content Safety
        if (!$safety->isSafe($request->content)) {
            return redirect()->back()->withErrors(['content' => 'Your post was flagged as inappropriate by our safety filters.']);
        }

        // 2. Handle Image Upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => Auth::id() ?? 1,
            'community_id' => $request->community_id,
            'content' => $request->content,
            'image_path' => $imagePath, // Ensure you add this to Post $fillable
            'type' => 'discussion'
        ]);

        event(new PostCreated($post));

        return redirect()->back()->with('success', 'Post published!');
    }
    
     // New method for Likes/Votes
    public function vote(Request $request, $postId)
    {
        $post = Post::findOrFail($postId);
        // Simple toggle logic (Like/Unlike)
        // In a real app, check if user already voted in `votes` table
        $post->votes()->create([
            'user_id' => Auth::id() ?? 1,
            'type' => 'up'
        ]);
        
        return response()->json(['success' => true, 'count' => $post->votes()->count()]);
    }
    /**
     * Real Azure AI Integration
     * 
     * Laravel automatically "injects" the AzureAgentService here because 
     * we added the 'use App\Services\AzureAgentService;' line at the top.
     */
    public function askAgent(Request $request, AzureAgentService $ai)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        try {
            // 1. Get the post content
            $post = Post::findOrFail($request->post_id);
            
            // Context for the AI
            $context = "Analyze this civic post from the community '{$post->community->name}': \"{$post->content}\"";

            // 2. Create Agent (In a real app, we'd reuse the ID)
            $agentId = $ai->createCivicAgent();
            
            // 3. Create Thread & Message
            $threadId = $ai->createThread();
            $ai->addMessage($threadId, $context);
            
            // 4. Run Agent & Get Reply
            $runId = $ai->runAgent($threadId, $agentId);
            $answer = $ai->getAgentResponse($threadId, $runId);

            return response()->json([
                'answer' => $answer
            ]);

        } catch (\Exception $e) {
            Log::error("AI Error: " . $e->getMessage());
            
            // Send the actual error to the frontend for debugging
            return response()->json([
                'message' => "System Error: " . $e->getMessage()
            ], 500);
        }
    }
}