<nav style="background-color: #064976 !important;"
    class="header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-dark  custom-navbar">
    <div class="navbar-wrapper">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mobile-menu d-md-none mr-auto"><a
                        class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i
                            class="ft-menu font-large-1"></i></a></li>
                <li class="nav-item">
                    <a class="navbar-brand" href="home">
                        <img src="asset/img/logoIcono.png" width="35">
                        <h4 class="brand-text">MULTIBOX</h4> | Tu empresa confiable de envíos
                    </a>
                </li>
                <li class="nav-item d-md-none">
                    <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i
                            class="fa fa-ellipsis-v"></i></a>
                </li>
            </ul>
        </div>
        <div class="navbar-container content">
            <div class="collapse navbar-collapse" id="navbar-mobile">
                <ul class="nav navbar-nav mr-auto float-left">



                </ul>


                <ul class="nav navbar-nav float-right">

                    <li class="dropdown dropdown-user nav-item">
                        <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                            <span class="avatar avatar-online">
                                <img src="asset/app-assets/images/portrait/small/avatar-s-1.png"
                                    alt="avatar"><i></i></span>
                            <?php include_once "models/UserActivos.php"; ?>
                            <span class="user-name">
                                <?php echo $n; ?>


                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item"
                                href="CambioContraseña"><i class="ft-user"></i> Cambiar Contraseña</a>

                            <a class="dropdown-item" href="cerrar"><i class="ft-power"></i>
                                Cerrar Sesión</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>