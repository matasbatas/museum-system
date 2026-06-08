<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exhibitions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Exhibitions</h1>

        <div class="d-flex gap-2">
            <a href="{{ route('museums.index') }}" class="btn btn-secondary">Museums</a>
            <a href="{{ route('exhibitions.create') }}" class="btn btn-primary">Add Exhibition</a>
            <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('exhibitions.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Filter by museum</label>
                    <select name="museum_id" class="form-select">
                        <option value="">All museums</option>
                        @foreach($museums as $museum)
                            <option value="{{ $museum->id }}" {{ request('museum_id') == $museum->id ? 'selected' : '' }}>
                                {{ $museum->name }} - {{ $museum->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Artist</th>
                    <th>Start date</th>
                    <th>End date</th>
                    <th>Museum</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($exhibitions as $exhibition)
                    <tr>
                        <td>{{ $exhibition->id }}</td>
                        <td>{{ $exhibition->title }}</td>
                        <td>{{ $exhibition->artist }}</td>
                        <td>{{ $exhibition->start_date }}</td>
                        <td>{{ $exhibition->end_date }}</td>
                        <td>{{ $exhibition->museum->name ?? '' }}</td>
                        <td>
                            <a href="{{ route('exhibitions.edit', $exhibition) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('exhibitions.destroy', $exhibition) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this exhibition?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No exhibitions found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
