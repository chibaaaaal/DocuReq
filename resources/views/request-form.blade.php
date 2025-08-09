<!DOCTYPE html>
<html>
<head>
    <title>Document Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4>Request a Document</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('request.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Document</label>
                    <select name="document_id" class="form-select">
                        <option value="">-- Select Document --</option>
                        @foreach($documents as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->title }}</option>
                        @endforeach
                    </select>
                    @error('document_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">Submit Request</button>
                <a href="/admin" class="btn btn-secondary">View All Requests</a>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>