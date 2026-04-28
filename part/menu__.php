<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
    <li class=" navigation-header">
        <span>Retail Pro</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="General"></i>
    </li>



    <li class="nav-item">
        <a href="<?php echo ($p == 'Administrador') ? 'home' : 'vendedor'; ?>">
            <i class="ft-home"></i>
            <span class="menu-title" data-i18n="">Home</span>
        </a>
    </li>





    <?php if ($p == 'Administrador'): ?>
    <li class="nav-item">
        <a href='vendedor'>
            <i class="ft-home"></i>
            <span class="menu-title" data-i18n="">Home Vendedor</span>
        </a>
    </li>
    </a>

    <?php endif; ?>



<?php if ($p == 'Administrador' || $p == 'Retail'): ?>

    <li class=" navigation-header">
        <span>Envios Retail</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title" data-i18n="">Retail</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="CrearEnvioRetail">Registrar Envio</a>
            <li><a class="menu-item" href="BuscarEnviosActivos">Buscar Envios Activos</a>
                <!--     <li><a class="menu-item" href="BuscarEnviosDesactivos">Buscar Envios Desactivos</a> -->

            </li>
        </ul>
    </li>
<?php endif; ?>

<?php if (in_array($p, ['Administrador', 'Agentes'])): ?>
    <li class=" navigation-header">
        <span>Retail</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title" data-i18n="">Retail</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="retailcrear">Registrar Envio</a>
            <li><a class="menu-item" href="BuscarEnviosActivos">Buscar Envios Activos</a>
                <!--     <li><a class="menu-item" href="BuscarEnviosDesactivos">Buscar Envios Desactivos</a> -->

            </li>
        </ul>
    </li>
   <?php endif; ?>



    <?php if ($p == ''): ?>
    <li class=" navigation-header">
        <span>Productos</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title" data-i18n="">Administrar
                Productos</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="RegistroProductos">Registrar producto</a>
                <!--<li><a class="menu-item" href="BuscarEnviosActivos">Buscar Producto</a>


            </li> -->
        </ul>
    </li>

    <?php endif; ?>



    <?php if ($p == 'Administrador'): ?>
    <li class=" navigation-header">
        <span>PROMOCIONES</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title" data-i18n="">Admin.
                Promociones</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="promociones">Registrar Promoción</a>


        </ul>
    </li>

    <?php endif; ?>




    <?php if ($p == 'Administrador'): ?>
    <li class=" navigation-header">
        <span>TECHOS</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title"
                data-i18n="">Administrar</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="techo">Asignar techo</a></li>

            <li><a class="menu-item" href="techosasignados">Techos asignados</a></li>
        </ul>
    </li>


    <?php endif; ?>

    <?php if ($p == 'Administrador'): ?>
    <li class=" navigation-header">
        <span>REPORTERÍA</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>

    <li class=" nav-item"><a href="#"><i class="icon-note"></i><span class="menu-title" data-i18n="">Generar</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="repoteventas">Reporte de ventas</a></li>

        </ul>
    </li>


    <?php endif; ?>


    <?php if ($p == 'Administrador'): ?>
    <li class=" navigation-header">
        <span>Administración</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Apps"></i>
    </li>


    <li class=" nav-item"><a href="#"><i class="ft-user"></i><span class="menu-title" data-i18n="">Usuarios</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="CreacionUsuario">Crear usuario Retail</a>
            </li>
            <li><a class="menu-item" href="UsuarioVendedor">Crear Usuario</a>
            </li>
            <li><a class="menu-item" href="PerfilUsurios">Perfil de Usuario</a>
            </li>
        </ul>
    </li>


    <li class=" nav-item"><a href="#"><i class="ft-user"></i><span class="menu-title" data-i18n="">Clientes</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="clientes">Crear Cliente</a>
            </li>

        </ul>
    </li>




    <li class=" nav-item"><a href="under-maintenance.html"><i class="ft-settings"></i><span class="menu-title"
                data-i18n="">Mantenimiento</span></a>
    </li>

    <?php endif; ?>


    <li class=" navigation-header">
        <span>Otros</span><i class=" ft-minus" data-toggle="tooltip" data-placement="right"
            data-original-title="Others"></i>
    </li>


    <li class=" nav-item"><a
            href="mailto:soporte@dplushn.com?subject=Solicitud%20de%20Soporte&body=Hola,%20necesito%20ayuda%20con...">
            <i class="ft-life-buoy"></i><span class="menu-title" data-i18n="">Soporte</span></a>
    </li>
    <!--   <li class=" nav-item">
            <a href="#"><i class="ft-folder"></i>
                <span class="menu-title"  data-i18n="">Documentación</span>
            </a>
        </li> -->


    <li class=" nav-item">
        <a href="cerrar"><i class="ft-log-out"></i>
            <b> <span class="menu-title" data-i18n="">Cerra Sesión</span></b>
        </a>
    </li>

</ul>