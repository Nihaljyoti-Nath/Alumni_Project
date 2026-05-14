<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $batch = (int) $_POST['batch'];
    $dept = $_POST['department'];
    $company = $_POST['company'];
    $role = $_POST['role'];

    $sql = "INSERT INTO alumni 
    (name, email, phone, batch_year, department, company, job_role)
    VALUES ('$name', '$email', '$phone', '$batch', '$dept', '$company', '$role')";

    mysqli_query($conn, $sql);

    header("Location: view_alumni.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN CONTENT -->
<div class="container">
<div class="card">

<h2>Add Alumni</h2>

<form method="POST">
    Name:
    <input name="name" required>

    Email:
    <input name="email">

    Phone:
    <input name="phone">

    Batch:
    <input type="number" name="batch" required>

    Department:
    <input name="department">

    Company:
    <input name="company">

    Role:
    <input name="role">

    <button type="submit">Add Alumni</button>
</form>

</div>
</div>

</body>
</html>