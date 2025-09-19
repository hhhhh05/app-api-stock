@extends('layout')

@section('content')
<h1> Create Post</h1>
<form action="{{ route('update',$post) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="=mb-3">
        <label for="title">Title</label>
        <input type="text" name="title" value="{{$post->title}}" class="form-control" required>
    </div>
    <div class="=mb-3">
        <label for="title">Content</label>
        <textarea name="content" class="form-control" rows="5" required>{{$post->content}}</textarea>
    </div>
    <br>
    <button type="submit" class="btn btn-primary">update</button>
    <a href="{{ route('index')}}" class="btn btn-secondary">Back</a>
</form>

@endsection