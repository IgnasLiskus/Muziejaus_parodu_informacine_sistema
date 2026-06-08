@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="d-flex justify-content-between mb-3">
            <h2>Museum exhibitions</h2>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('exhibitions.create') }}" class="btn btn-primary">Add exhibition</a>
            @endif
        </div>

        <div class="mb-3">
            <form method="GET" action="{{ route('exhibitions.index') }}" class="d-flex align-items-center gap-2">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <label class="form-label mb-0">Filter by museum:</label>
                <select name="museum_id" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">— All museums —</option>
                    @foreach($museums as $museum)
                        <option value="{{ $museum->id }}" {{ $selectedMuseum == $museum->id ? 'selected' : '' }}>
                            {{ $museum->name }}
                        </option>
                    @endforeach
                </select>
                @if($selectedMuseum)
                    <a href="{{ route('exhibitions.index', ['sort' => $sort, 'direction' => $direction]) }}"
                       class="btn btn-outline-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        @php
            function sortUrl(string $column, string $currentSort, string $currentDirection, $museumId): string {
                $newDirection = ($currentSort === $column && $currentDirection === 'asc') ? 'desc' : 'asc';
                $params = ['sort' => $column, 'direction' => $newDirection];
                if ($museumId) $params['museum_id'] = $museumId;
                return route('exhibitions.index', $params);
            }

            function sortIcon(string $column, string $currentSort, string $currentDirection): string {
                if ($currentSort !== $column) return '↕';
                // ↕ ; ↑ ; ↓
                return $currentDirection === 'asc' ? '↑' : '↓';
            }
        @endphp

        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                    <tr>
                        <th>
                            <a href="{{ sortUrl('id', $sort, $direction, $selectedMuseum) }}" class="text-white text-decoration-none">
                                ID {{ sortIcon('id', $sort, $direction) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{ sortUrl('title', $sort, $direction, $selectedMuseum) }}" class="text-white text-decoration-none">
                                Title {{ sortIcon('title', $sort, $direction) }}
                            </a>
                        </th>
                        <th>Description</th>
                        <th>
                            <a href="{{ sortUrl('date', $sort, $direction, $selectedMuseum) }}" class="text-white text-decoration-none">
                                Date {{ sortIcon('date', $sort, $direction) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{ sortUrl('museum_id', $sort, $direction, $selectedMuseum) }}" class="text-white text-decoration-none">
                                Museum {{ sortIcon('museum_id', $sort, $direction) }}
                            </a>
                        </th>
                        @if(Auth::user()->isAdmin())
                            <th>Actions</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($exhibitions as $exhibition)
                        <tr>
                            <td>{{ $exhibition->id }}</td>
                            <td>{{ $exhibition->title }}</td>
                            <td>{{ $exhibition->description }}</td>
                            <td>{{ $exhibition->date->format('Y-m-d') }}</td>
                            <td>{{ $exhibition->museum->name }}</td>
                            @if(Auth::user()->isAdmin())
                                <td>
                                    <a href="{{ route('exhibitions.edit', $exhibition->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('exhibitions.destroy', $exhibition->id) }}" method="POST" style="display:inline"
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
