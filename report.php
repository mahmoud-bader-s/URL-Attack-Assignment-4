<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "lecture02";

$conn = new mysqli($host, $username, $password, $database_name);

if (!isset($_GET["username"]) || !isset($_GET["type"])) {
    echo "Access Denied";
    exit();
}

$username_form = $_GET["username"];
$type_form = $_GET["type"];

$sql = "SELECT type FROM users WHERE username='$username_form'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($row["type"] == "admin" && $type_form == "admin") {
        echo "<h2>Admin Report</h2>";
        echo "<p>This is admin level report.</p>";
    } elseif ($row["type"] == "user" && $type_form == "user") {
        echo "<h2>User Report</h2>";
        echo "<p>This is user level report.</p>";
    } else {
        echo "Access Denied";
    }
} else {
    echo "Access Denied";
}
?>
