@extends('layouts.landing')

@section('title', 'Manage Animes')

@section('content')

<div class="container mt-4 text-white">

    <h2>Manage Animes</h2>

    <a href="{{ route('animes.create') }}" class="btn btn-success mb-4">
        + Add Anime
    </a>

    <div class="row g-4">
        @foreach($animes as $anime)
            <div class="col-md-4">
                <div class="card card-anime p-3">
                    <h5>{{ $anime->title }}</h5>

                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('animes.edit', $anime->id) }}" 
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('animes.destroy', $anime->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection