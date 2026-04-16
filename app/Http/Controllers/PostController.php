<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user'])->withTrashed()->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('posts.create', compact('users'));
    }

    public function store(StorePostRequest $request)
    {
        Post::create($request->validated());

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user']);
        $users = User::orderBy('name')->get();

        return view('posts.show', compact('post', 'users'));
    }

    public function edit(Post $post)
    {
        $users = User::orderBy('name')->get();
        return view('posts.edit', compact('post', 'users'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    public function restore(int $post)
    {
        $restored = Post::withTrashed()->findOrFail($post);
        $restored->restore();

        return redirect()->route('posts.index')->with('success', 'Post restored successfully.');
    }
}
