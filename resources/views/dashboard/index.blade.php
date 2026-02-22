@extends('layouts.landing')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container mt-4 text-white">

    <h2>Admin Dashboard</h2>

    <div class="row g-4 mt-3">

        <div class="col-md-4">
            <div class="card card-anime p-3">
                <h5>Total Animes</h5>
                <h3>{{ $totalAnimes }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-anime p-3">
                <h5>Total Users</h5>
                <h3>{{ $totalUsers }}</h3>
            </div>
        </div>

    </div>

    <div class="mt-4 d-flex gap-3">
        <a href="{{ route('animes.index') }}" class="btn btn-primary">
            Manage Animes
        </a>

        <a href="{{ route('admin.users') }}" class="btn btn-warning">
            Manage Users
        </a>
    </div>

</div>

@endsection