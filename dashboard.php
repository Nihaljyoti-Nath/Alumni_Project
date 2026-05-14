<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN -->
<div class="container">

<h2>Dashboard</h2>

<?php
$res1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM alumni");
$a = mysqli_fetch_assoc($res1);

$res2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM events");
$e = mysqli_fetch_assoc($res2);

$res3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs");
$j = mysqli_fetch_assoc($res3);
?>

<div class="dashboard">

<div class="card stat-card">
    <h3>Total Alumni</h3>
    <p><?php echo $a['total']; ?></p>
</div>

<div class="card stat-card">
    <h3>Total Events</h3>
    <p><?php echo $e['total']; ?></p>
</div>

<div class="card stat-card">
    <h3>Jobs Posted</h3>
    <p><?php echo $j['total']; ?></p>
</div>

</div>

</div>

</body>
</html>