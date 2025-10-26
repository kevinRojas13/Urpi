<div class="container is-fluid">
  <h1 class="title"></h1>

  <div class="columns is-flex is-justify-content-center">
    <figure class="image is-128x128">
      <?php
        if(is_file("./app/views/fotos/".$_SESSION['foto'])){
          echo '<img class="is-rounded" src="'.APP_URL.'app/views/fotos/'.$_SESSION['foto'].'">';
        }else{
          echo '<img class="is-rounded" src="'.APP_URL.'app/views/fotos/default.png">';
        }
      ?>
    </figure>
  </div>

  <div class="columns is-flex is-justify-content-center">
    <h2 class="subtitle">¡Bienvenido <?php echo $_SESSION['nombre']." ".$_SESSION['apellido']; ?>!</h2>
  </div>

  <!-- ===== Carrusel Bulma ===== -->
  <div class="container mt-5">
    <div class="carousel carousel-animated carousel-animate-slide" data-autoplay="true">
      <div class="carousel-container">
        <div class="carousel-item has-background is-active">
          <img class="is-background" src="<?php echo APP_URL; ?>app/views/img/carro1.jpg.png" alt="Auto 1" />
          <div class="title">Vehículo nuevo</div>
          <div class="subtitle">Oferta especial</div>
        </div>

        <div class="carousel-item has-background">
          <img class="is-background" src="<?php echo APP_URL; ?>app/views/img/carro2.jpg" alt="Auto 2" />
          <div class="title">Modelos destacados</div>
        </div>

        <div class="carousel-item has-background">
          <img class="is-background" src="<?php echo APP_URL; ?>app/views/img/carro3.jpg" alt="Auto 3" />
          <div class="title">Promociones</div>
        </div>
      </div>

      <div class="carousel-navigation is-centered">
        <div class="carousel-nav-left">
          <i class="fa fa-chevron-left" aria-hidden="true"></i>
        </div>
        <div class="carousel-nav-right">
          <i class="fa fa-chevron-right" aria-hidden="true"></i>
        </div>
      </div>
    </div>
  </div>
  <!-- ===== Fin Carrusel ===== -->

</div>
