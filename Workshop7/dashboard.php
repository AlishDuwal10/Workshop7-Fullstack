<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}


$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';


if ($theme === 'dark') {
    $bg = "#000";
    $color = "#fff";
} else {
    $bg = "#fff";
    $color = "#000";
}


if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $bg; ?>;
            color: <?php echo $color; ?>;
            font-family: Arial;
            margin: 40px;
        }
        a {
            margin-right: 15px;
        }
    </style>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<p>Current Theme: <strong><?php echo $theme; ?></strong></p>

<a href="preference.php">Change Theme</a>
<a href="dashboard.php?logout=true">Logout</a>

</body>
</html>
