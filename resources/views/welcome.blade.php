<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Buttons</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="button-container">
        <!-- Registration Button -->
        <button class="btn btn-register">
            <a href="{{  route('signup') }}" style="color: inherit; text-decoration: none;">
                <i class="fas fa-user-plus"></i> Registration
            </a>
        </button>

        <!-- Login Button -->
        <button class="btn btn-login">
            <a href="{{  route('login') }}" style="color: inherit; text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </button>
    </div>

</body>
</html>