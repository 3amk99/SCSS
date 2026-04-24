<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<form method="POST">
    <label for="" id="">Email:</label>
    <input type="text" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="button_loggin">Login</button>
</form>

</body>
</html>

<?php
require "config.php";

if (isset($_POST['button_loggin']))
{
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["username" => $username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user)
    {
        if (password_verify($password, $user["password"]))
        {
            echo "Login successful";
        }
        else
        {
            echo "Wrong password";
        }
    }
    else
    {
        echo "User not found";
    }
}
?>