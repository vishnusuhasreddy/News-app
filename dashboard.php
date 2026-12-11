
<?php

session_start();

if (!isset($_SESSION['username'])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html>
<head>

<title>NewsHub - Dashboard</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 40px 15px;
    font-family: Arial, sans-serif;
    background: #f7f8fa;
}

.container {
    max-width: 645px;
    margin: 14px auto;
    padding: 40px 36px;
    background: white;
    border: 1px solid #343a40;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    font-size: 46px;
    color: #17202a;
    margin: 0 0 12px;
}

h2 {
    text-align: center;
    font-size: 32px;
    font-weight: normal;
    color: #17202a;
    margin-bottom: 35px;
}

.welcome {
    text-align: center;
    font-size: 23px;
    margin: 30px 0;
}

.info {
    background: #f7f8fa;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 18px;
}

.button {
    display: block;
    width: 100%;
    padding: 15px;
    background: #212529;
    color: white;
    text-align: center;
    text-decoration: none;
    border-radius: 9px;
    font-size: 20px;
    margin-top: 18px;
}

.button:hover {
    background: #343a40;
}

.logout {
    background: #dc3545;
}

.logout:hover {
    background: #bb2d3b;
}

</style>

</head>

<body>

<div class="container">

    <h1>NewsHub</h1>

    <h2>Admin Dashboard</h2>

    <div class="welcome">

        Welcome,
        <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>!

    </div>

    <div class="info">

        <p>
            <b>Username:</b>
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </p>

        <p>
            <b>Email ID:</b>
            <?php echo htmlspecialchars($_SESSION['email']); ?>
        </p>

    </div>

    <h3>Dashboard Options</h3>

    <a href="manage_news.php" class="button">
        Manage News
    </a>

    <a href="logout.php" class="button logout">
        Logout
    </a>

</div>

</body>
</html>
