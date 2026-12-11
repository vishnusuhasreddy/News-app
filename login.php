
<?php

session_start();

include 'db.php';

$message = "";
$type = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Invalid email or password.";
            $type = "error";

        }

    } else {

        $message = "Invalid email or password.";
        $type = "error";

    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>NewsHub - Login</title>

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
    font-size: 34px;
    font-weight: normal;
    color: #17202a;
    margin: 0 0 48px;
}

label {
    display: block;
    font-size: 22px;
    margin-bottom: 14px;
    color: #17202a;
}

input {
    width: 100%;
    padding: 15px 18px;
    font-size: 19px;
    border: 1px solid #d5dce3;
    border-radius: 10px;
    margin-bottom: 28px;
    outline: none;
}

input:focus {
    border-color: #2563eb;
}

button {
    width: 100%;
    padding: 15px;
    background: #212529;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 21px;
    cursor: pointer;
    margin-top: 5px;
}

button:hover {
    background: #343a40;
}

.message {
    padding: 14px;
    margin-bottom: 24px;
    border-radius: 9px;
    font-size: 18px;
}

.error {
    background: #f8d7da;
    border: 1px solid #f5aeb5;
    color: #842029;
}

.success {
    background: #d1e7dd;
    border: 1px solid #a3cfbb;
    color: #0f5132;
}

.footer {
    text-align: center;
    margin-top: 42px;
    font-size: 20px;
}

.footer a {
    color: #0866ff;
    text-decoration: underline;
}

</style>

</head>

<body>

<div class="container">

    <h1>NewsHub</h1>

    <h2>Admin Login</h2>

    <?php if ($message != "") { ?>

        <div class="message <?php echo $type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <form method="POST">

        <label>Email ID</label>

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               placeholder="Enter password"
               required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <div class="footer">

        New user?
        <a href="register.php">Register Here</a>

    </div>

</div>

</body>
</html>
