@extends('layouts.landing')

@section('title', 'Inicio')

@section('content')

<h4 class="text-white mb-4">Anime Control Panel</h4>

<a href="{{ route('animes.create') }}" class="btn btn-success mb-3">
    + Add Anime
</a>

<div class="row g-4">

  @foreach ($animes as $anime)
    <div class="col-md-3">
        <div class="card card-anime">
            <img src="{{ $anime->image ? asset('storage/' . $anime->image) : asset('images/placeholder.jpg') }}"class="card-img-top"style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h6>{{ $anime->title }}</h6>

                <a href="{{ route('animes.edit', $anime->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('animes.destroy', $anime->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endforeach

</div>

@endsection
