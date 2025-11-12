<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Training Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div id="appContainer"></div>
  <script>
    function loadPage(page) {
      fetch(page)
        .then(r => r.text())
        .then(html => {
          document.getElementById('appContainer').innerHTML = html;
          rebindAll();
        });
    }

    function rebindAll() {
      document.querySelectorAll('[data-load]').forEach(el => {
        el.onclick = e => {
          e.preventDefault();
          loadPage(el.getAttribute('data-load'));
        };
      });

      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.onclick = () => {
          const f = btn.dataset.field;
          document.getElementById('heading').textContent = f === 'All' ? 'Training of All' : 'Training of ' + f;
          fetch(`fetch_data.php?field=${f}`)
            .then(r => r.text())
            .then(table => {
              document.getElementById('tableContainer').innerHTML = table;
              rebindAll();
            });
        };
      });

      const form = document.getElementById('trainingForm');
      if (form) {
        form.onsubmit = e => {
          e.preventDefault();
          if (confirm("Are you sure you want to submit?")) {
            fetch('submit.php', {
              method: 'POST',
              body: new FormData(form)
            })
            .then(r => r.text())
            .then(html => {
              document.getElementById('appContainer').innerHTML = html;
              rebindAll();
            });
          }
        };

        form.oninput = autoUpdateTotals;
      }

      const searchInput = document.getElementById('searchInput');
      if (searchInput) {
        searchInput.addEventListener('keyup', function () {
          const filter = this.value.toLowerCase();
          const rows = document.querySelectorAll('tbody tr');
          rows.forEach(row => {
            const match = row.textContent.toLowerCase().includes(filter);
            row.style.display = match ? '' : 'none';
          });
        });
      }
    }

    function autoUpdateTotals() {
      document.querySelectorAll('.training-block').forEach(block => {
        const compiledInput = block.querySelector('input[name$="_compiled"]');
        const dueInput = block.querySelector('input[name$="_due"]');
        const totalInput = block.querySelector('input[name$="_total"]');
        if (compiledInput && dueInput && totalInput) {
          const compiled = parseInt(compiledInput.value) || 0;
          const due = parseInt(dueInput.value) || 0;
          totalInput.value = compiled + due;
        }
      });
    }

    window.onload = () => loadPage('form.php');
  </script>
</body>
</html>
