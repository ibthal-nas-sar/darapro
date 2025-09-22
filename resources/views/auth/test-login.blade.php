<!DOCTYPE html>
<html lang="en">
<head>
    <title>Test Login</title>
</head>
<body>
    <div style="max-width: 400px; margin: 50px auto;">
        @if ($errors->any())
            <div style="color: red;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/test-login">
            @csrf
            <div>
                <label>ID Number:</label>
                <input type="text" name="id_number" value="{{ old('id_number') }}" required>
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
