<?php
include 'auth.php';

requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<p>User ID: <?php echo $_SESSION['user_id']; ?></p>

<p>Role: <?php echo $_SESSION['role']; ?></p>

<?php if(isAdmin()) { ?>
    <h3>Admin Access Granted</h3>
<?php } ?>

<p><a href="logout.php">Logout</a></p>

</body>
</html>