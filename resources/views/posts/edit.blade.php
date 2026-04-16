<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: Arial;
        }

        button {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }

        .text-danger {
            color: #dc3545;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <h1>Edit Post</h1>

    @if ($errors->any())
    <div style="background: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
            <li class="text-danger">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="Enter post title" value="{{ old('title', $post->title) }}" required>
            @error('title')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6" placeholder="Write your post description" required>{{ old('description', $post->description) }}</textarea>
            @error('description')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="user_id">Creator</label>
            <select id="user_id" name="user_id" required>
                <option value="">Select a user</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ (int) old('user_id', $post->user_id) === $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
            @error('user_id')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Update Post</button>
    </form>

    <p><a href="{{ route('posts.show', $post) }}">Back to Post</a></p>
</body>

</html>