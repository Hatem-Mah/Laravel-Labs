<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        a {
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        button {
            padding: 5px 10px;
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <h1>All Posts</h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <p>
        <a href="{{ route('posts.create') }}" style="background: #28a745; color: white; padding: 10px 15px; border-radius: 3px; display: inline-block;">+ Create New Post</a>
    </p>

    @if($posts->count())
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Creator</th>
                <th>Created At</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td>
                    @if($post->trashed())
                    {{ $post->title }}
                    @else
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                    @endif
                </td>
                <td>{{ $post->user?->name ?? 'N/A' }}</td>
                <td>{{ $post->created_at?->format('M d, Y h:i A') }}</td>
                <td>{{ $post->trashed() ? 'Deleted' : 'Active' }}</td>
                <td>
                    @if($post->trashed())
                    <form method="POST" action="{{ route('posts.restore', $post->id) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background: #0d6efd;">Restore</button>
                    </form>
                    @else
                    <a href="{{ route('posts.edit', $post) }}">Edit</a> |
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $posts->links() }}
    </div>
    @else
    <p>No posts yet. <a href="{{ route('posts.create') }}">Create one now!</a></p>
    @endif
</body>

</html>