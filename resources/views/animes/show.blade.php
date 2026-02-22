@extends('layouts.landing')

@section('title', $anime->title)

@section('content')

<div class="row">

    <div class="col-md-8">
        <div class="card card-anime p-3">
            <img src="{{ $anime->image }}" class="img-fluid mb-3">
            <h2>{{ $anime->title }}</h2>
            <p>{{ $anime->description }}</p>

            <a href="{{ route('index') }}" class="btn btn-light">
                ← Return
            </a>
        </div>
    </div>

</div>

@endsection