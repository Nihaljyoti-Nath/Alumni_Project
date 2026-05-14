<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company'];
    $role = $_POST['role'];
    $link = $_POST['link'];

    mysqli_query($conn, "INSERT INTO jobs (company, role, link)
    VALUES ('$company', '$role', '$link')");

    header("Location: view_jobs.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Job</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN -->
<div class="container">
<div class="card">

<h2>Add Job</h2>

<form method="POST">
    Company:
    <input name="company" required>

    Role:
    <input name="role">

    Job Link:
    <input name="link" placeholder="https://...">

    <button type="submit">Add Job</button>
</form>

</div>
</div>

</body>
</html>