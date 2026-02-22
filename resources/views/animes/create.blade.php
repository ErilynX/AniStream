@extends('layouts.landing')

@section('title', 'Add Anime')

@section('content')

<div class="container">
    <h2>Add Anime</h2>

    <form method="POST" action="{{ route('animes.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Title" class="form-control mb-2">

        <input type="file" name="image" placeholder="Image File" class="form-control mb-2">

        <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>

        <button class="btn btn-primary">Save</button>
    </form>
</div>

@endsection