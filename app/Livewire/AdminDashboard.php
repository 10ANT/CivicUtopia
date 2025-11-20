<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Community;

class AdminDashboard extends Component
{
    public $name = '';
    public $slug = '';
    public $icon = '';

    public function saveCommunity()
    {
        $this->validate([
            'name' => 'required|min:3',
            'slug' => 'required|unique:communities,slug',
            'icon' => 'nullable|string'
        ]);

        Community::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $this->icon ?? 'ri-hashtag'
        ]);

        $this->reset();
        session()->flash('success', 'Topic created successfully.');
    }

    public function deleteCommunity($id)
    {
        Community::destroy($id);
        session()->flash('success', 'Topic deleted.');
    }

    public function render()
    {
        return view('livewire.admin-dashboard', [
            'communities' => Community::withCount('posts')->get()
        ])->extends('layouts.vertical', ['title' => 'Admin Panel']);
    }
}