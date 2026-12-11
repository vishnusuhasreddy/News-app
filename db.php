<?php

$conn = mysqli_connect("localhost", "root", "", "news_app");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>