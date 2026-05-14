<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- MAIN -->
<div class="container">
    <div class="card">

        <h2>Events</h2>

        <table class="styled-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Action</th> <!-- Added Action column -->
                </tr>
            </thead>

            <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM events ORDER BY date ASC");

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['title']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['date']}</td>
                    <td>
                        <a class='delete-btn' 
                           href='delete.php?id={$row['id']}&type=event' 
                           onclick=\"return confirm('Delete this event?')\">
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