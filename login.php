<?php
session_start();
include 'db.php';

$message = "";
$messageClass = "";

if(isset($_POST['login']))
{
    try
    {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if(empty($email))
        {
            throw new Exception("Email is required");
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            throw new Exception("Invalid email format");
        }

        if(empty($password))
        {
            throw new Exception("Password is required");
        }

        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password']))
            {
                $_SESSION['id'] = $user['id'];
                $_SESSION['user'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit();
            }
            else
            {
                throw new Exception("Wrong Password");
            }
        }
        else
        {
            throw new Exception("User Not Found");
        }
    }
    catch(Exception $e)
    {
        $message = $e->getMessage();
        $messageClass = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Login</title>

<link rel="stylesheet" href="style.css">

<script>

function validateLogin()
{
    let email = document.forms["loginForm"]["email"].value;
    let password = document.forms["loginForm"]["password"].value;

    if(email.trim() == "")
    {
        alert("Email is required");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email))
    {
        alert("Enter a valid email");
        return false;
    }

    if(password.trim() == "")
    {
        alert("Password is required");
        return false;
    }

    return true;
}

</script>

</head>

<body>

<div class="card">

<h2>User Login</h2>

<?php

if($message != "")
{
    echo "<div class='$messageClass'>$message</div>";
}

?>

<form method="POST" name="loginForm" onsubmit="return validateLogin()">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button
type="submit"
name="login">
Login
</button>

</form>

<p>

Don't have an account?

<a href="register.php">

Register

</a>

</p>

</div>

</body>
</html>