  <footer class="text-center text-white bg-dark py-3 mt-4">
    © <?php echo date('Y'); ?> COMPUALFA. Todos los derechos reservados.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
  
  <?php if(isset($scripts)): ?>
    <?php echo $scripts; ?>
  <?php endif; ?>
</body>
</html>