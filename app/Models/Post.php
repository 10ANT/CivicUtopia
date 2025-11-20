<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // FIX: Added 'image_path' to this list so it saves to the database!
    protected $fillable = [
        'user_id', 
        'community_id', 
        'content', 
        'type', 
        'ai_context', 
        'image_path'
    ];
    
    protected $casts = [
        'ai_context' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    
    public function votes()
    {
        return $this->morphMany(Vote::class, 'votable');
    }
}