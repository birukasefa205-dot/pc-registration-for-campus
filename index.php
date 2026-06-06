<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Registration - Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h3 class="p">💻 PC Registration</h3>
    <br>
    <div class="login">
        <h1 class="log"><b>Log In</b></h1>
        <br>

        <?php if (!empty($_GET['error'])): ?>
            <?php if ($_GET['error'] === 'blocked'): ?>
                <div class="msg-error">Your account is blocked. Contact admin.</div>
            <?php else: ?>
                <div class="msg-error">Invalid username or password.</div>
            <?php endif; ?>
            <br>
        <?php endif; ?>

        <form action="authenticate.php" method="post">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button class="btn" type="submit">Log In</button>
        </form>

        <br>
        <div style="text-align:center;">
            <a href="registration.html" style="color:dodgerblue;">Register Your PC</a> |
            <a href="home.html" style="color:dodgerblue;">← Back to Home</a>
        </div>
    </div>

    <footer style="margin-top:30px; padding:20px; text-align:center; background-color:#f0f0f0; border-top:1px solid #ccc;">
        <p>&copy; 2026 PC Registration. All rights reserved.</p>
    </footer>
</body>

</html>