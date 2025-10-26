<script src="<?php echo APP_URL; ?>app/views/js/ajax.js" ></script>
<script src="<?php echo APP_URL; ?>app/views/js/main.js" ></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Inicializa todos los carruseles
  var carousels = bulmaCarousel.attach('.carousel', {
    slidesToScroll: 1,
    slidesToShow: 1,
    autoplay: true,
    loop: true,
    pauseOnHover: true,
    infinite: true
  });

  // Si quieres acceder a la instancia:
  // if (carousels.length > 0) { var first = carousels[0]; }
});
</script>


