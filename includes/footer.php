  </main>

  <footer class="text-center text-secondary small py-3 border-top">
    &copy; <?= date('Y') ?> Cash Flow App. Seluruh hak cipta dilindungi.
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/theme.js"></script>
<script src="<?= BASE_URL ?>/assets/js/currency-input.js"></script>
<script>
  document.getElementById('sidebarToggle')?.addEventListener('click', function () {
    document.getElementById('appSidebar').classList.toggle('show');
  });
</script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
