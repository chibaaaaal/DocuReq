<!DOCTYPE html>
<html>
<head>
    <title>Admin - Document Requests</title>
</head>
<body>
    <h1>All Document Requests</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Document Type</th>
            <th>Remarks</th>
            <th>Date</th>
        </tr>
        @foreach($requests as $req)
        <tr>
            <td>{{ $req->id }}</td>
            <td>{{ $req->name }}</td>
            <td>{{ $req->email }}</td>
            <td>{{ $req->document_type }}</td>
            <td>{{ $req->remarks }}</td>
            <td>{{ $req->created_at->format('Y-m-d') }}</td>
        </tr>
        @endforeach
    </table>

    <br>
    <a href="/create">Go to Request Form</a>
    <a href="/dashboard">Go to Dashboard</a>
</body>
</html>