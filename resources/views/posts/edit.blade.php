@extends('layouts.app')

@section('content')
    <div class="post-card">
        <h2 class="form-title">Edit Post</h2>

        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $post->title }}" required>

            <label for="body">Body</label>
            <textarea name="body" id="body" rows="5" required>{{ $post->body }}</textarea>

            <button type="submit">Update</button>
        </form>
    </div>
@endsection
