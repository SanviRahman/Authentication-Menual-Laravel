<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<h1>Login Form:</h1>
<body>
    <form action="{{ route('logincheck') }}" method="post">
        @csrf
        <Label>Email:</Label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <pre></pre>
        <Label>Password:</Label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <pre></pre>
        <button type="submit">Login</button>
    </form>
</body>

</html>