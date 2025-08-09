<!DOCTYPE html>
<html>
<head>
    <title>Admin - Document Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4>All Document Requests</h4>
        </div>
        <div class="card-body">
            @if($requests->isEmpty())
                <div class="alert alert-warning">No document requests yet.</div>
            @else
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Document</th>
                            <th>Remarks</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                        <tr>
                            <td>{{ $req->id }}</td>
                            <td>{{ $req->name }}</td>
                            <td>{{ $req->email }}</td>
                            <td>{{ $req->document->title ?? 'N/A' }}</td>
                            <td>{{ $req->remarks }}</td>
                            <td>{{ $req->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <a href="/create" class="btn btn-primary">Request Form</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>