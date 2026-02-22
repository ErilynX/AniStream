@extends('layouts.landing')

@section('content')

<div class="container mt-4">
    <h2 class="text-white mb-4">Edit Anime</h2>

    <form method="POST" action="{{ route('animes.update', $anime->id) }}" enctype="multipart/form-data">
         @csrf
         @method('PUT')

        <div class="mb-3">
            <label class="text-white">Title</label>
            <input type="text"
                   name="title"
                   value="{{ $anime->title }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="text-white">Image (File)</label>
            <input type="file"
                   name="image"
                   value="{{ $anime->image }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="text-white">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ $anime->description }}</textarea>
        </div>

        <button class="btn btn-primary">
            Save Changes
        </button>
    </form>
</div>

@endsection