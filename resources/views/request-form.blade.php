<!DOCTYPE html>
<html>
<head>
    <title>Document Request</title>
</head>
<body>
    <h1>Request a Document</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('request.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Document Type:</label>
        <input type="text" name="document_type" value="{{ old('document_type') }}">
        @error('document_type') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Remarks:</label>
        <textarea name="remarks">{{ old('remarks') }}</textarea>
        <br><br>

        <button type="submit">Submit Request</button>
    </form>

    <br>
    <a href="/admin">Go to Admin Page</a>
    <a href="/dashboard">Go to Dashboard</a>
</body>
</html>