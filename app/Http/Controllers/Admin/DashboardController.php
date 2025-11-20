<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch real data for the admin view
        $communities = Community::withCount('posts')->get();
        return view('admin.dashboard', compact('communities'));
    }

    public function storeCommunity(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'slug' => 'required|string|unique:communities,slug',
            'icon' => 'nullable|string'
        ]);

        Community::create($request->all());

        return redirect()->back()->with('success', 'Topic created successfully.');
    }
    
    public function deleteCommunity($id)
    {
        Community::destroy($id);
        return redirect()->back()->with('success', 'Topic removed.');
    }
}