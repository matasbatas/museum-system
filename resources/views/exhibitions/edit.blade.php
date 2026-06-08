<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Exhibition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h1 class="mb-4">Edit Exhibition</h1>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('exhibitions.update', $exhibition) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $exhibition->title) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Artist</label>
                    <input type="text" name="artist" class="form-control" value="{{ old('artist', $exhibition->artist) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Start date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $exhibition->start_date) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">End date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $exhibition->end_date) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $exhibition->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Museum</label>
                    <select name="museum_id" class="form-select">
                        @foreach($museums as $museum)
                            <option value="{{ $museum->id }}" {{ old('museum_id', $exhibition->museum_id) == $museum->id ? 'selected' : '' }}>
                                {{ $museum->name }} - {{ $museum->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
