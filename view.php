<?php
$conn = new mysqli('localhost', 'root', '', 'training');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<h2 id="heading">Training of All</h2>

<div class="navbar">
  <button class="filter-btn" data-field="All">All</button>
  <button class="filter-btn" data-field="Heera">Heera</button>
  <button class="filter-btn" data-field="Neelam">Neelam</button>
  <button class="filter-btn" data-field="Ratna">Ratna</button>
</div>

<input type="text" id="searchInput" placeholder="Search...">

<div id="tableContainer">
  <?php
  $sql = "SELECT * FROM training_hse ORDER BY Insert_Date DESC, Insert_Time DESC";
  $result = $conn->query($sql);
  if ($result->num_rows > 0):
  ?>
  <table>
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
      <?php while ($row = $result->fetch_assoc()): ?>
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
  <?php else: ?>
    <p style="text-align:center;">No training data found.</p>
  <?php endif; ?>
</div>

<div style="text-align:center;">
  <a class="back-button" href="#" data-load="form.php">⬅ Back to Form</a>
</div>

<script>
 
  document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
      const text = row.innerText.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });
</script> 