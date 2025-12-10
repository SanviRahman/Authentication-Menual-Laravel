<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<h1>Registration Form:</h1>
<body>
    <form action="{{ route('signupcheck') }}" method="post">
        @csrf
        <Label>Name:</Label>
        <input type="name" name="name" placeholder="Enter your name" required>

        <pre></pre>
        <Label>Email:</Label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <pre></pre>
        <Label>Password:</Label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <pre></pre>
        <button stype="submit">Sign Up</button>
    </form>
</body>

</html>