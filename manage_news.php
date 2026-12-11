
<?php

session_start();

include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$type = "";

// ADD NEWS

if (isset($_POST['add_news'])) {

    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);

    if ($title == "" || $category == "" || $description == "") {

        $message = "Please fill all the fields.";
        $type = "error";

    } else {

        $sql = "INSERT INTO news (title, category, description)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "sss",
            $title, $category, $description
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "News added successfully!";
            $type = "success";

        } else {

            $message = "Unable to add news.";
            $type = "error";

        }

        mysqli_stmt_close($stmt);
    }
}

// DELETE NEWS

if (isset($_POST['delete_news'])) {

    $id = (int) $_POST['news_id'];

    $sql = "DELETE FROM news WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {

        $message = "News deleted successfully!";
        $type = "success";

    } else {

        $message = "News could not be deleted.";
        $type = "error";

    }

    mysqli_stmt_close($stmt);
}

// DISPLAY NEWS

$sql = "SELECT * FROM news ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>NewsHub - Manage News</title>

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
    max-width: 750px;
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
    font-size: 30px;
    font-weight: normal;
    color: #17202a;
    margin-bottom: 30px;
}

h3 {
    color: #17202a;
    margin-top: 35px;
}

label {
    display: block;
    font-size: 18px;
    margin-bottom: 10px;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    margin-bottom: 20px;
    border: 1px solid #d5dce3;
    border-radius: 8px;
    font-size: 16px;
    font-family: Arial;
}

textarea {
    height: 120px;
    resize: vertical;
}

button {
    padding: 13px;
    background: #212529;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    cursor: pointer;
}

button:hover {
    background: #343a40;
}

.add-button {
    width: 100%;
}

.delete-button {
    background: #dc3545;
    padding: 9px 16px;
}

.delete-button:hover {
    background: #bb2d3b;
}

.message {
    padding: 14px;
    margin-bottom: 22px;
    border-radius: 8px;
    font-size: 17px;
}

.success {
    background: #d1e7dd;
    color: #0f5132;
}

.error {
    background: #f8d7da;
    color: #842029;
}

.news-card {
    border: 1px solid #d5dce3;
    border-radius: 9px;
    padding: 20px;
    margin-bottom: 18px;
}

.news-card h3 {
    margin-top: 0;
    font-size: 22px;
}

.category {
    color: #2563eb;
    font-weight: bold;
}

.date {
    color: #777;
    font-size: 14px;
}

.back-button {
    display: block;
    text-align: center;
    text-decoration: none;
    padding: 14px;
    margin-top: 20px;
    background: #212529;
    color: white;
    border-radius: 8px;
}

.logout {
    background: #dc3545;
}

.empty {
    text-align: center;
    color: #777;
    padding: 20px;
}

</style>

</head>

<body>

<div class="container">

    <h1>NewsHub</h1>

    <h2>Manage News</h2>

    <p style="text-align:center;">
        Welcome,
        <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>!
    </p>

    <?php if ($message != "") { ?>

        <div class="message <?php echo $type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <!-- ADD NEWS FORM -->

    <h3>Add New Article</h3>

    <form method="POST">

        <label>News Title</label>

        <input type="text"
               name="title"
               placeholder="Enter news title"
               required>

        <label>Category</label>

        <select name="category" required>

            <option value="">Select Category</option>
            <option value="Politics">Politics</option>
            <option value="Sports">Sports</option>
            <option value="Technology">Technology</option>
            <option value="Entertainment">Entertainment</option>
            <option value="Business">Business</option>
            <option value="Education">Education</option>

        </select>

        <label>News Description</label>

        <textarea name="description"
                  placeholder="Enter news description"
                  required></textarea>

        <button type="submit"
                name="add_news"
                class="add-button">

            Add News

        </button>

    </form>


    <hr style="margin:35px 0;">

    <!-- DISPLAY NEWS -->

    <h3>Published News</h3>

    <?php

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <div class="news-card">

            <h3>
                <?php echo htmlspecialchars($row['title']); ?>
            </h3>

            <p class="category">
                <?php echo htmlspecialchars($row['category']); ?>
            </p>

            <p>
                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
            </p>

            <p class="date">
                Published:
                <?php echo htmlspecialchars($row['created_at']); ?>
            </p>

            <form method="POST">

                <input type="hidden"
                       name="news_id"
                       value="<?php echo (int)$row['id']; ?>">

                <button type="submit"
                        name="delete_news"
                        class="delete-button">

                    Delete News

                </button>

            </form>

        </div>

    <?php

        }

    } else {

        echo "<p class='empty'>No news articles available.</p>";

    }

    mysqli_close($conn);

    ?>

    <a href="dashboard.php" class="back-button">
        Back to Dashboard
    </a>

    <a href="logout.php" class="back-button logout">
        Logout
    </a>

</div>

</body>
</html>
