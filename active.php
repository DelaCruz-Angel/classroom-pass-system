<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Active Passes</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Active Passes</h2>

<table border="1" cellpadding="6">
    <tr><th>Student</th><th>Pass</th><th>Reason</th><th>Time Out</th><th>Minutes Out</th><th>Action</th></tr>
    <?php
    $sql = "SELECT l.id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                   p.pass_number, l.reason, l.time_out,
                   TIMESTAMPDIFF(MINUTE, l.time_out, NOW()) AS mins
            FROM pass_logs l
            JOIN students s ON l.student_id = s.id
            JOIN passes p ON l.pass_id = p.id
            WHERE l.status = 'active'
            ORDER BY l.time_out ASC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='6'>No active passes.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . htmlspecialchars($row['student_name']) . "</td>
                <td>Pass #{$row['pass_number']}</td>
                <td>{$row['reason']}</td>
                <td>{$row['time_out']}</td>
                <td>{$row['mins']}</td>
                <td>
                    <form method='POST' action='return.php'>
                        <input type='hidden' name='log_id' value='{$row['id']}'>
                        <button type='submit'>Mark as Returned</button>
                    </form>
                </td>
              </tr>";
    }
    ?>
</table>

</body>
</html>