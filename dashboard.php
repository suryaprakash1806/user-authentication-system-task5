<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<h2>User Management System</h2>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="profile.php">Profile</a>

<?php
if($_SESSION['role']=="Admin")
{
?>
<a href="manage_users.php">Manage Users</a>
<?php
}
?>

<a href="weather.php">Weather</a>

<a href="logout.php">Logout</a>

</div>

</div>

<div class="container">

<div class="card">

<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>

<br>

<h3>
Role :
<?php echo $_SESSION['role']; ?>
</h3>

<br>

<p>

You have successfully logged in.

</p>

<br>

<?php
if($_SESSION['role']=="Admin")
{
?>

<a href="manage_users.php">

<button>

Manage Users

</button>

</a>

<br><br>

<?php
}
?>

<a href="profile.php">

<button>

My Profile

</button>

</a>

<br><br>

<a href="weather.php">

<button>

Weather Information

</button>

</a>

<br><br>

<a href="logout.php">

<button>

Logout

</button>

</a>

</div>

</div>

</body>

</html>