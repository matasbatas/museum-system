<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museums</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Museums</h1>

        <div class="d-flex gap-2">
            <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">Exhibitions</a>
            <a href="{{ route('museums.create') }}" class="btn btn-primary">Add Museum</a>
            <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Description</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($museums as $museum)
                    <tr>
                        <td>{{ $museum->id }}</td>
                        <td>{{ $museum->name }}</td>
                        <td>{{ $museum->city }}</td>
                        <td>{{ $museum->description }}</td>
                        <td>
                            <a href="{{ route('museums.edit', $museum) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('museums.destroy', $museum) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this museum?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No museums found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
