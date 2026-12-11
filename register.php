
<?php

include 'db.php';

$message = "";
$type = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password != $confirm) {

        $message = "Passwords do not match.";
        $type = "error";

    } else {

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {

            $message = "Email already registered.";
            $type = "error";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, username, email, password)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt, "ssss",
                $name, $username, $email, $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful! Please login.";
                $type = "success";

            } else {

                $message = "Registration failed.";
                $type = "error";

            }

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>NewsHub - Registration</title>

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

    <h2>Admin Registration</h2>

    <?php if ($message != "") { ?>

        <div class="message <?php echo $type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text"
               name="name"
               placeholder="Enter your full name"
               required>

        <label>Username</label>
        <input type="text"
               name="username"
               placeholder="Choose a username"
               required>

        <label>Email ID</label>
        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Create password"
               required>

        <label>Confirm Password</label>
        <input type="password"
               name="confirm"
               placeholder="Confirm password"
               required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <div class="footer">
        Already registered?
        <a href="login.php">Login Here</a>
    </div>

</div>

</body>
</html>
