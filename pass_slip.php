<?php
include "db.php";

$id = (int)$_GET['id'];

$sql = "SELECT l.id, l.reason, l.time_out, l.time_in, l.status,
               s.id AS student_id, s.first_name, s.last_name,
               p.pass_number,
               TIMESTAMPDIFF(MINUTE, l.time_out, COALESCE(l.time_in, NOW())) AS mins
        FROM pass_logs l
        JOIN students s ON l.student_id = s.id
        JOIN passes p ON l.pass_id = p.id
        WHERE l.id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Pass slip not found. <a href='index.php'>Back to dashboard</a>");
}
$slip = mysqli_fetch_assoc($result);
$name = htmlspecialchars($slip['first_name'] . " " . $slip['last_name']);
?>
<!DOCTYPE html>
<html>
<head><title>Pass Slip</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Pass Slip</h2>

<table border="1" cellpadding="8">
    <tr>
        <th align="left">Pass</th>
        <td><b>Pass #<?php echo $slip['pass_number']; ?></b></td>
    </tr>
    <tr>
        <th align="left">Student</th>
        <td><a href="student_profile.php?id=<?php echo $slip['student_id']; ?>"><?php echo $name; ?></a></td>
    </tr>
    <tr>
        <th align="left">Reason</th>
        <td><?php echo htmlspecialchars($slip['reason']); ?></td>
    </tr>
    <tr>
        <th align="left">Time Out</th>
        <td><?php echo $slip['time_out']; ?></td>
    </tr>
    <tr>
        <th align="left">Time In</th>
        <td><?php echo $slip['time_in'] ? $slip['time_in'] : "Not yet returned"; ?></td>
    </tr>
    <tr>
        <th align="left">Minutes Out</th>
        <td><?php echo $slip['mins']; ?></td>
    </tr>
    <tr>
        <th align="left">Status</th>
        <td><b><?php echo strtoupper($slip['status']); ?></b></td>
    </tr>
</table>

<br>

<?php if ($slip['status'] == 'active') { ?>
    <form method="POST" action="return.php" style="display:inline">
        <input type="hidden" name="log_id" value="<?php echo $slip['id']; ?>">
        <button type="submit">I'm Back - Return Pass</button>
    </form>
<?php } else { ?>
    <p>This pass has been returned and is available again.</p>
<?php } ?>

<button onclick="window.print()">Print Slip</button>

</body>
</html>