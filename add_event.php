<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];

    mysqli_query($conn, "INSERT INTO events (title, description, date)
    VALUES ('$title', '$desc', '$date')");

    header("Location: view_events.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN CONTENT -->
<div class="container">
<div class="card">

<h2>Add Event</h2>

<form method="POST">
    Title:
    <input name="title" required>

    Description:
    <input name="description">

    Date:
    <input type="date" name="date">

    <button type="submit">Add Event</button>
</form>

</div>
</div>

</body>
</html>