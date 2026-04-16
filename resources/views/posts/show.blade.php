<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .actions {
            margin-top: 20px;
        }

        .comment-box {
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        textarea,
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
            font-family: Arial;
        }

        a {
            color: #0066cc;
            text-decoration: none;
            margin-right: 15px;
        }

        a:hover {
            text-decoration: underline;
        }

        button {
            padding: 8px 15px;
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <h1>{{ $post->title }}</h1>

    <p><strong>Post ID:</strong> {{ $post->id }}</p>
    <p><strong>Creator:</strong> {{ $post->user?->name ?? 'N/A' }}</p>
    <p><strong>Created At:</strong> {{ $post->created_at?->format('M d, Y h:i A') }}</p>
    <p>{{ $post->description }}</p>

    <div class="actions">
        <a href="{{ route('posts.edit', $post) }}">Edit</a>
        <a href="{{ route('posts.index') }}">Back to All Posts</a>
        <form method="POST" action="{{ route('posts.destroy', $post) }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>

    <div class="comment-box">
        <h2>Comments</h2>

        @if(session('success'))
        <p style="color: #0a7a0a;">{{ session('success') }}</p>
        @endif

        @forelse($post->comments as $comment)
        <div style="padding: 8px; border-bottom: 1px solid #eee;">
            <p style="margin: 0;"><strong>{{ $comment->user?->name ?? 'Unknown User' }}:</strong> {{ $comment->body }}</p>
            <small>{{ $comment->created_at?->diffForHumans() }}</small>
        </div>
        @empty
        <p>No comments yet.</p>
        @endforelse

        <h3 style="margin-top: 16px;">Add Comment</h3>
        <form method="POST" action="{{ route('posts.comments.store', $post) }}">
            @csrf
            <label for="user_id">User</label>
            <select id="user_id" name="user_id" required>
                <option value="">Select user</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>

            <label for="body">Comment</label>
            <textarea id="body" name="body" rows="4" placeholder="Write your comment" required>{{ old('body') }}</textarea>

            @error('user_id')
            <p style="color: #dc3545;">{{ $message }}</p>
            @enderror
            @error('body')
            <p style="color: #dc3545;">{{ $message }}</p>
            @enderror

            <button type="submit" style="background: #0d6efd;">Add Comment</button>
        </form>
    </div>
</body>

</html>