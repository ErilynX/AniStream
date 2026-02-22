@extends('layouts.landing')

@section('content')

<div class="container mt-4 text-white">

    <h2>User Management</h2>

    <table class="table table-dark table-striped mt-3">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="d-flex gap-2">

                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-warning">
                                Toggle Role
                            </button>
                        </form>

                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection