<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostCommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'min:3'],
        ]);

        $post->comments()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Comment added successfully.');
    }
}
