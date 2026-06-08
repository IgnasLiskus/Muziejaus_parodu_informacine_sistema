@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card">

            <div class="card-header">
                <h3>Edit exhibition</h3>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('exhibitions.update', $exhibition->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" value="{{ old('title', $exhibition->title) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $exhibition->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" value="{{ old('date', $exhibition->date) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Museum</label>
                        <select name="museum_id" class="form-select">
                            <option value="">— Select museum —</option>
                            @foreach($museums as $museum)
                                <option value="{{ $museum->id }}" {{ old('museum_id', $exhibition->museum_id) == $museum->id ? 'selected' : '' }}>
                                    {{ $museum->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-success">
                        Update
                    </button>

                    <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>
        </div>

    </div>

@endsection
