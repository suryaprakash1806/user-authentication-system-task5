<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

$id=$_SESSION['id'];
$msg="";
$type="";

$stmt=$conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();

if(isset($_POST['update'])){
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['phone']);
    $pic=$user['profile_pic'];

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error']==0){
        if(!is_dir("uploads")){
            mkdir("uploads",0777,true);
        }
        $ext=strtolower(pathinfo($_FILES["profile_pic"]["name"],PATHINFO_EXTENSION));
        if(in_array($ext,["jpg","jpeg","png","gif"])){
            $filename=time()."_".basename($_FILES["profile_pic"]["name"]);
            move_uploaded_file($_FILES["profile_pic"]["tmp_name"],"uploads/".$filename);
            $pic=$filename;
        }
    }

    $up=$conn->prepare("UPDATE users SET name=?,email=?,phone=?,profile_pic=? WHERE id=?");
    $up->bind_param("ssssi",$name,$email,$phone,$pic,$id);

    if($up->execute()){
        $_SESSION['user']=$name;
        $msg="Profile updated successfully.";
        $type="message";
        $stmt=$conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $user=$stmt->get_result()->fetch_assoc();
    }else{
        $msg="Update failed.";
        $type="error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
<h2>User Management System</h2>
<div>
<a href="dashboard.php">Dashboard</a>
<?php if($_SESSION['role']=="Admin"){ ?>
<a href="manage_users.php">Manage Users</a>
<?php } ?>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="card">
<h2>My Profile</h2>

<?php if($msg!=""){ ?>
<div class="<?php echo $type; ?>"><?php echo $msg; ?></div>
<?php } ?>

<div style="text-align:center;margin-bottom:20px;">
<?php
$img="uploads/".$user['profile_pic'];
if(!empty($user['profile_pic']) && file_exists($img)){
echo "<img src='$img' width='150' height='150' style='border-radius:50%;object-fit:cover;'>";
}else{
echo "<div style='width:150px;height:150px;border-radius:50%;background:#ddd;display:inline-flex;align-items:center;justify-content:center;'>No Image</div>";
}
?>
</div>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
<input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
<input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" maxlength="10" required>
<input type="file" name="profile_pic" accept=".jpg,.jpeg,.png,.gif">
<button type="submit" name="update">Update Profile</button>
</form>

<br>
<a href="dashboard.php"><button>Back to Dashboard</button></a>
</div>
</body>
</html>