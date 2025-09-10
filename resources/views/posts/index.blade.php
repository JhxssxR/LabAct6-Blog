@extends('layouts.app')

@section('content')
    <h1>All Posts</h1>

    <a href="{{ route('posts.create') }}">Create New Post</a>

    @if ($posts->isEmpty())
        <div class="post-card">
            <p>No posts found. Create one to get started!</p>
        </div>
    @else
        @foreach ($posts as $post)
            <div class="post-card">
                <h2>{{ $post->title }}</h2>
                <p>{{ Str::limit($post->body, 100) }}</p>

                <a href="{{ route('posts.show', $post) }}">View</a>
                <a href="{{ route('posts.edit', $post) }}">Edit</a>

                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this post?')">Delete</button>
                </form>
            </div>
        @endforeach
    @endif
@endsection
