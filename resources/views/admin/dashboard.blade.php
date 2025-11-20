@extends('layouts.vertical', ['title' => 'Admin Dashboard'])

@section('content')
@include("layouts.shared/page-title", ["subtitle" => "Admin", "title" => "Civic Control Panel"])

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Create New Topic Card --}}
    <div class="card">
        <div class="card-header border-b border-gray-100 p-6">
            <h4 class="card-title uppercase font-bold text-gray-600">Create Topic</h4>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.communities.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Topic Name</label>
                    <input type="text" name="name" class="form-input w-full rounded border-gray-200" placeholder="e.g. Hurricane Prep">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Slug (URL)</label>
                    <input type="text" name="slug" class="form-input w-full rounded border-gray-200" placeholder="e.g. hurricane-prep">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Icon Class (Remix Icon)</label>
                    <input type="text" name="icon" class="form-input w-full rounded border-gray-200" placeholder="ri-shield-line">
                    <small class="text-gray-400">Use standard Remix Icons</small>
                </div>
                <button class="btn bg-primary text-white w-full">Create Topic</button>
            </form>
        </div>
    </div>

    {{-- Existing Topics List --}}
    <div class="lg:col-span-2 card">
        <div class="card-header border-b border-gray-100 p-6">
            <h4 class="card-title uppercase font-bold text-gray-600">Active Communities</h4>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Posts</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($communities as $c)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-2">
                                <i class="{{ $c->icon ?? 'ri-hashtag' }} text-primary"></i> {{ $c->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $c->slug }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold">{{ $c->posts_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span class="text-red-500 cursor-pointer hover:underline">Delete</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection