<!DOCTYPE html>
<html>
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

  <button class="btn btn-primary mon-bouton">Ouvrir Modal 1</button>

  <!-- Le Modal -->
<div class="modal fade" id="monModal">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      Bonjour ! 👋
    </div>
  </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const modal = new bootstrap.Modal(document.getElementById('monModal'));

    document.querySelectorAll('.mon-bouton').forEach(btn => {
      btn.addEventListener('click', () => modal.show());
    });
  </script>

</body>
</html>