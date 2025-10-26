<?php
// ✅ Iniciar sesión de forma segura
require_once "./app/views/inc/session_start.php";

// ✅ Evitar acceso si no hay sesión iniciada
if(!isset($_SESSION['id'])){
    header("Location: ".APP_URL."login/");
    exit();
}
?>

<nav class="navbar is-primary" role="navigation" aria-label="main navigation">
    <div class="navbar-brand">
        <a class="navbar-item" href="<?php echo APP_URL; ?>dashboard/">
            <img src="<?php echo APP_URL; ?>app/views/img/bulma.png" alt="Bulma" width="112" height="28">
        </a>

        <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarMain">
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
        </a>
    </div>

    <div id="navbarMain" class="navbar-menu">
        

     <!-- 👥 USUARIOS -->
            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">
                    Usuarios
                </a>
                <div class="navbar-dropdown is-boxed">
                    <a class="navbar-item" href="<?php echo APP_URL; ?>userNew/">
                        Nuevo
                    </a>
                    <a class="navbar-item" href="<?php echo APP_URL; ?>userList/">
                        Lista
                    </a>
                    <a class="navbar-item" href="<?php echo APP_URL; ?>userSearch/">
                        Buscar
                    </a>
                    
                </div>
            </div>

            <!-- 👥 CREDITOS -->
            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Créditos</a>
                <div class="navbar-dropdown">
                    <a class="navbar-item" href="<?php echo APP_URL; ?>creditosNew/">Nuevo</a>
                    <a class="navbar-item" href="<?php echo APP_URL; ?>creditosSchedule/">Mis pagos</a>
                </div>
            </div>
        </div>

        <!-- 👤 USUARIO LOGUEADO -->
        <div class="navbar-end">
            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">
                    Soy, <?php echo htmlspecialchars($_SESSION['usuario']); ?>
                </a>
                <div class="navbar-dropdown is-boxed">
                    <a class="navbar-item" href="<?php echo APP_URL."userUpdate/".$_SESSION['id']."/"; ?>">
                        Mi cuenta
                    </a>
                    <a class="navbar-item" href="<?php echo APP_URL."userPhoto/".$_SESSION['id']."/"; ?>">
                        Mi foto
                    </a>
                    <hr class="navbar-divider">
                    <a class="navbar-item" href="<?php echo APP_URL."logOut/"; ?>" id="btn_exit">
                        Salir
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>




