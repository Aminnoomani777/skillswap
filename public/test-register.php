<!DOCTYPE html>
<html>
<head>
    <title>Register Test</title>
</head>
<body>

<h2>Test Register</h2>

<form action="../api/register.php" method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>