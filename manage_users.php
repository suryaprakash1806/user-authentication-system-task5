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

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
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

<div class="container">

    <h2 style="text-align:center; margin-bottom:20px;">
        Manage Users
    </h2>

    <div class="table-responsive">

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <tr>
                <th>ID</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td>
                    <img src="uploads/<?php echo $row['profile_pic']; ?>"
                         width="60"
                         height="60"
                         style="border-radius:50%;">
                </td>

                <td><?php echo htmlspecialchars($row['name']); ?></td>

                <td><?php echo htmlspecialchars($row['email']); ?></td>

                <td><?php echo htmlspecialchars($row['phone']); ?></td>

                <td><?php echo htmlspecialchars($row['role']); ?></td>

                <td>

                    <a class="edit"
                       href="edit_user.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a>

                    &nbsp;

                    <a class="delete"
                       href="delete_user.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this user?');">
                        Delete
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

    <br>

    <a href="dashboard.php">
        <button style="max-width:220px;">
            Back to Dashboard
        </button>
    </a>

</div>

</body>
</html>