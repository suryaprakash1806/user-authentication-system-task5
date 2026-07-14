<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != "Admin")
{
    die("Access Denied");
}

include 'db.php';

$id = $_GET['id'];

$result = $conn->prepare("SELECT * FROM users WHERE id=?");
$result->bind_param("i",$id);
$result->execute();

$user = $result->get_result()->fetch_assoc();

$message = "";
$messageClass = "";

if(isset($_POST['update']))
{
    try
    {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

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

        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);

        if($stmt->execute())
        {
            header("Location: manage_users.php");
            exit();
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

<title>Edit User</title>

<link rel="stylesheet" href="style.css">

<script>
function validateForm()
{
    let name = document.forms["editForm"]["name"].value;
    let email = document.forms["editForm"]["email"].value;
    let phone = document.forms["editForm"]["phone"].value;

    if(name.trim() == "")
    {
        alert("Name is required");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email))
    {
        alert("Enter a valid email");
        return false;
    }

    let phonePattern = /^[0-9]{10}$/;

    if(!phonePattern.test(phone))
    {
        alert("Phone number must contain exactly 10 digits");
        return false;
    }

    return true;
}
</script>

</head>

<body>

<div class="navbar">

<h2>User Management System</h2>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="manage_users.php">Manage Users</a>

<a href="logout.php">Logout</a>

</div>

</div>

<div class="card">

<h2>Edit User</h2>

<?php
if($message != "")
{
    echo "<div class='$messageClass'>$message</div>";
}
?>

<form method="POST" name="editForm" onsubmit="return validateForm()">

<input
type="text"
name="name"
value="<?php echo htmlspecialchars($user['name']); ?>"
required>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user['email']); ?>"
required>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user['phone']); ?>"
maxlength="10"
required>

<button
type="submit"
name="update">
Update User
</button>

</form>

<br>

<a href="manage_users.php">
<button>
Back to Manage Users
</button>
</a>

</div>

</body>

</html>