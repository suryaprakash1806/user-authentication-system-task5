<?php
include 'db.php';

$message = "";
$messageClass = "";

if(isset($_POST['register']))
{
    try
    {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password_text = $_POST['password'];

        if(empty($name))
        {
            throw new Exception("Name is required");
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            throw new Exception("Invalid email format");
        }

        if(!preg_match('/^[0-9]{10}$/', $phone))
        {
            throw new Exception("Phone number must contain exactly 10 digits");
        }

        if(strlen($password_text) < 6)
        {
            throw new Exception("Password must be at least 6 characters");
        }

        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            throw new Exception("Email already registered");
        }

        $password = password_hash($password_text,PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss",$name,$email,$phone,$password);

        if($stmt->execute())
        {
            $message = "Registration Successful";
            $messageClass = "message";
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

<title>User Registration</title>

<link rel="stylesheet" href="style.css">

<script>
function validateRegister()
{
    let name=document.forms["regForm"]["name"].value;
    let email=document.forms["regForm"]["email"].value;
    let phone=document.forms["regForm"]["phone"].value;
    let password=document.forms["regForm"]["password"].value;

    if(name.trim()=="")
    {
        alert("Name is required");
        return false;
    }

    let emailPattern=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email))
    {
        alert("Enter a valid email");
        return false;
    }

    let phonePattern=/^[0-9]{10}$/;

    if(!phonePattern.test(phone))
    {
        alert("Phone number must contain exactly 10 digits");
        return false;
    }

    if(password.length<6)
    {
        alert("Password must be at least 6 characters");
        return false;
    }

    return true;
}
</script>

</head>

<body>

<div class="card">

<h2>User Registration</h2>

<?php
if($message!="")
{
    echo "<div class='$messageClass'>$message</div>";
}
?>

<form method="POST" name="regForm" onsubmit="return validateRegister()">

<input
type="text"
name="name"
placeholder="Enter Full Name"
required>

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="text"
name="phone"
placeholder="Enter Phone Number"
maxlength="10"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button
type="submit"
name="register">
Register
</button>

</form>

<p>
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>