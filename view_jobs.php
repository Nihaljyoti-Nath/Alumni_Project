<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Jobs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card">

<h2>Job Opportunities</h2>

<?php
if (isset($_GET['msg'])) {
    echo "<p class='success-msg'>Deleted successfully</p>";
}
?>

<table class="styled-table">
<thead>
<tr>
<th>Company</th>
<th>Role</th>
<th>Apply</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$result = mysqli_query($conn, "SELECT * FROM jobs");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['company']}</td>
    <td>{$row['role']}</td>
    <td><a class='apply-btn' href='{$row['link']}' target='_blank'>Apply</a></td>
    <td>
        <a class='delete-btn' 
        href='delete.php?id={$row['id']}&type=job'
        onclick=\"return confirm('Delete this job?')\">
        Delete
        </a>
    </td>
    </tr>";
}
?>
</tbody>
</table>

</div>
</div>

</body>
</html>