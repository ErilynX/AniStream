@extends('layouts.landing')

@section('title', $anime->title)

@section('content')

<div class="container mt-5 text-white">

    <div class="row align-items-start g-5">

        <div class="col-lg-4 col-md-5">

            <img 
                src="{{ $anime->image 
                    ? asset('storage/' . $anime->image) 
                    : asset('images/placeholder.jpg') }}"
                class="img-fluid rounded shadow"
                style="max-height: 520px; object-fit: cover;"
                alt="{{ $anime->title }}">

        </div>

        <div class="col-lg-8 col-md-7">

            <h1 class="mb-3">{{ $anime->title }}</h1>

            <p class="text-light fs-5">
                {{ $anime->description }}
            </p>

            <div class="mt-4 d-flex gap-3">

                <button class="btn btn-danger px-4 py-2">
                    ▶ Watch Now
                </button>

                <a href="{{ route('catalog') }}" 
                   class="btn btn-outline-light px-4 py-2">
                    ← Back to Catalog
                </a>

            </div>

        </div>

    </div>

    @if($anime->video)
        <div class="mt-5">

            <h4 class="mb-3">Preview</h4>

            <video controls class="w-100 rounded shadow">
                <source src="{{ asset('storage/' . $anime->video) }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>

        </div>
    @endif

</div>

@endsection