
<?php
$conn = new mysqli("localhost", "root", "", "training");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$field = $_GET['field'] ?? 'All';
$where = ($field !== 'All') ? "WHERE Field = '" . $conn->real_escape_string($field) . "'" : "";

$sql = "SELECT * FROM training_hse $where ORDER BY Insert_Date DESC, Insert_Time DESC";
$res = $conn->query($sql);
?>

<table id="dataTable">
  <thead>
    <tr>
      <th>Username</th>
      <th>Field</th>
      <th>Training</th>
      <th>Total</th>
      <th>Compiled</th>
      <th>Due</th>
      <th>Date</th>
      <th>Time</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['Username']) ?></td>
        <td><?= htmlspecialchars($row['Field']) ?></td>
        <td><?= htmlspecialchars($row['t_name']) ?></td>
        <td><?= (int)$row['total'] ?></td>
        <td><?= (int)$row['compiled'] ?></td>
        <td><?= (int)$row['due'] ?></td>
        <td><?= htmlspecialchars($row['Insert_Date']) ?></td>
        <td><?= htmlspecialchars($row['Insert_Time']) ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
