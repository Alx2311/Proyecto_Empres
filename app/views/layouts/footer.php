</div> <!-- cierre container -->

<style>
  /* Sticky footer: el body se organiza en columna y el .container ocupa el espacio disponible */
  html, body { height: 100%; }
  body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin: 0;
  }
  /* El contenedor principal (el que cierras arriba) se expande para empujar el footer abajo */
  .container { flex: 1 0 auto; }

  /* Asegura que el footer no se encoja */
  footer { flex-shrink: 0; }
</style>

<footer class="bg-dark text-white text-center py-3 mt-5">
  <p>&copy; <?php echo date("Y"); ?> CADE - Todos los derechos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
