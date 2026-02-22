@extends('layouts.landing')

@section('title', 'Anime Catalog')

@section('content')

<div class="container mt-4">

    <h2 class="text-white mb-4">Anime Catalog</h2>

    @if($animes->isEmpty())
        <div class="text-center text-white mt-5">
            <h4>No animes found</h4>
            <p class="text-light">Try searching for something else.</p>
        </div>
    @else

        <div class="row g-4">

            @foreach($animes as $anime)
                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div class="card card-anime h-100 shadow-sm">

                        <img 
                            src="{{ $anime->image 
                                ? asset('storage/' . $anime->image) 
                                : asset('images/placeholder.jpg') }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                            alt="{{ $anime->title }}">

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">
                                {{ $anime->title }}
                            </h5>

                            <p class="card-text small text-light">
                                {{ Str::limit($anime->description, 90) }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('anime.show', $anime->id) }}" 
                                   class="btn btn-outline-light btn-sm w-100">
                                    View Details
                                </a>
                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    @endif

</div>

@endsection