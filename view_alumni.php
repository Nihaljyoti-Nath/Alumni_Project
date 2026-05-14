<?php
include 'config.php';
session_start(); // start session to read flash message
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN CONTENT -->
<div class="container">
<div class="card">

<h2>Alumni List</h2>

<!-- SUCCESS MESSAGE -->
<?php
if (isset($_SESSION['success_msg'])) {
    echo "<p class='success-msg'>" . $_SESSION['success_msg'] . "</p>";
    unset($_SESSION['success_msg']); // remove it so it shows only once
}
?>

<table class="styled-table">
<thead>
<tr>
<th>Name</th>
<th>Batch</th>
<th>Department</th>
<th>Company</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$result = mysqli_query($conn, "SELECT * FROM alumni");

if (!$result) {
    echo "<tr><td colspan='5'>Error fetching alumni: " . mysqli_error($conn) . "</td></tr>";
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>" . htmlspecialchars($row['name']) . "</td>
            <td>" . htmlspecialchars($row['batch_year']) . "</td>
            <td>" . htmlspecialchars($row['department']) . "</td>
            <td>" . htmlspecialchars($row['company']) . "</td>
            <td>
                <a class='delete-btn' 
                   href='delete.php?id={$row['id']}&type=alumni' 
                   onclick=\"return confirm('Are you sure you want to delete this alumni?')\">
                   Delete
                </a>
            </td>
        </tr>";
    }
}
?>
</tbody>
</table>

</div>
</div>

</body>
</html>