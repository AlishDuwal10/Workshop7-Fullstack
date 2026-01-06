<?php
session_start();


if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $value = $_POST['theme'];
    setcookie('theme', $value, time() + 86400 * 30);
    header("Location: dashboard.php");
    exit;
}


$current = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Preference</title>
</head>
<body>

<h3>Change Theme</h3>

<form method="POST">
    <select name="theme">
        <option value="light" <?php if($current=="light") echo "selected"; ?>>Light Mode</option>
        <option value="dark" <?php if($current=="dark") echo "selected"; ?>>Dark Mode</option>
    </select>
    <br><br>
    <button type="submit">Save</button>
</form>

</body>
</html>
