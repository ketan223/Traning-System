<?php
$conn = new mysqli('localhost', 'root', '', 'training');
?>
<link rel="stylesheet" href="style.css">
<form id="trainingForm" method="POST" action="submit.php" oninput="autoUpdateTotals()">
  <h2>Submit Training Data</h2>

  <label>Username:</label>
  <input type="text" name="username" required>

  <label>Select Field:</label>
  <select name="field" required>
    <option value="Heera">Heera</option>
    <option value="Neelam">Neelam</option>
    <option value="Ratna">Ratna</option>
  </select>

  <?php
  $res = $conn->query("SELECT t_name FROM training_types");
  $training_ids = [];
  while ($row = $res->fetch_assoc()):
    $t = htmlspecialchars($row['t_name'], ENT_QUOTES);
    $id_safe = preg_replace('/[^a-zA-Z0-9_]/', '_', $t);
    $training_ids[] = $id_safe;
  ?>
    <div class="training-block">
      <div class="training-type"><?= $t ?></div>
      <div class="input-row">
        <div class="input-group">
          <label>Compiled</label>
          <input name="<?= $t ?>_compiled" id="<?= $id_safe ?>_compiled" type="number" min="0" required>
        </div>
        <div class="input-group">
          <label>Due</label>
          <input name="<?= $t ?>_due" id="<?= $id_safe ?>_due" type="number" min="0" required>
        </div>
        <div class="input-group">
          <label>Total</label>
          <input id="<?= $id_safe ?>_total" name="<?= $t ?>_total" type="number" readonly>
        </div>
      </div>
    </div>
  <?php endwhile; ?>

  <button type="submit">Submit</button>
</form>

<div style="text-align:center;">
  <a class="back-button" href="#" data-load="view.php">⬅ View Training Data</a>
</div>

<script>
function autoUpdateTotals() {
  const ids = <?php echo json_encode($training_ids); ?>;
  ids.forEach(idBase => {
    const compiledEl = document.getElementById(idBase + '_compiled');
    const dueEl = document.getElementById(idBase + '_due');
    const totalEl = document.getElementById(idBase + '_total');
    if (compiledEl && dueEl && totalEl) {
      const compiled = parseInt(compiledEl.value) || 0;
      const due = parseInt(dueEl.value) || 0;
      totalEl.value = compiled + due;
    }
  });
}
</script>
