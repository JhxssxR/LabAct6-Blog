@extends('layouts.app')

@section('content')
    <div class="post-card">
        <h2 class="form-title">Create New Post</h2>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <label for="title">Title</label>
            <input type="text" name="title" id="title" placeholder="Enter title" required>

            <label for="body">Body</label>
            <textarea name="body" id="body" rows="5" placeholder="Write your post here..." required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>
@endsection
