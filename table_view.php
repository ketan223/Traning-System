<?php
 
?>
<h2 id="heading">Training of All</h2>
<link rel="stylesheet" href="./style.css">

<div class="navbar">
  <button class="filter-btn active" data-field="All">All</button>
  <button class="filter-btn" data-field="Heera">Heera</button>
  <button class="filter-btn" data-field="Neelam">Neelam</button>
  <button class="filter-btn" data-field="Ratna">Ratna</button>
</div>

<div id="tableContainer">
  <?php
 
  $_GET['field'] = 'All';
  include 'fetch_data.php';  
  ?>
</div>

<div style="text-align:center;">
  <a class="back-button" href="#" data-load="form.php">⬅ Back to Form</a>
</div>

<script>
 
if (typeof bindFilterButtons === 'function') bindFilterButtons();
if (typeof bindAjaxLinks === 'function') bindAjaxLinks();
</script>