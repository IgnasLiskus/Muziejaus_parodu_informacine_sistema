@extends('layouts.app')

@section('content')

    <div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Museums</h2>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('museums.create') }}" class="btn btn-primary">Add museum</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    @if(Auth::user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
                </thead>
                <tbody>
                @foreach($museums as $museum)
                    <tr>
                        <td>{{ $museum->id }}</td>
                        <td>{{ $museum->name }}</td>
                        @if(Auth::user()->isAdmin())
                            <td>
                                <a href="{{ route('museums.edit', $museum->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('museums.destroy', $museum->id) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    </div>

@endsection
