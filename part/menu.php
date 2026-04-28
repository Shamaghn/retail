<?php
require_once "helpers/permissions.php";
$p = trim($p ?? '');
?>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

    <!-- HEADER -->
    <li class="navigation-header">
        <span>Retail Pro</span>
        <i class="ft-minus" data-toggle="tooltip"></i>
    </li>

    <!-- HOME -->
    <li class="nav-item">
        <a href="<?= isAdmin($p) ? 'home' : 'vendedor'; ?>">
            <i class="ft-home"></i>
            <span class="menu-title">Home</span>
        </a>
    </li>

    <!-- HOME VENDEDOR (SOLO ADMIN) -->
    <?php if (isAdmin($p)): ?>
    <li class="nav-item">
        <a href="vendedor">
            <i class="ft-home"></i>
            <span class="menu-title">Home Vendedor</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- ENVIOS RETAIL (ADMIN + RETAIL) -->
    <?php if (can($p, ['Administrador','Retail'])): ?>
    <li class="navigation-header">
        <span>Envios Retail</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="icon-note"></i><span class="menu-title">Retail</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="CrearEnvioRetail">Registrar Envio</a></li>
            <li><a class="menu-item" href="BuscarEnviosActivos">Buscar Envios Activos</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <!-- RETAIL (ADMIN + AGENTES) -->
    <?php if (can($p, ['Administrador','Agentes'])): ?>
    <li class="navigation-header">
        <span>Retail</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="icon-note"></i><span class="menu-title">Retail</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="retailcrear">Registrar Envio</a></li>
            <li><a class="menu-item" href="BuscarEnviosActivos">Buscar Envios Activos</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <!-- PROMOCIONES (SOLO ADMIN) -->
    <?php if (isAdmin($p)): ?>
    <li class="navigation-header">
        <span>Promociones</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="icon-note"></i><span class="menu-title">Admin. Promociones</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="promociones">Registrar Promoción</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <!-- TECHOS (SOLO ADMIN) -->
    <?php if (isAdmin($p)): ?>
    <li class="navigation-header">
        <span>Techos</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="icon-note"></i><span class="menu-title">Administrar</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="techo">Asignar techo</a></li>
            <li><a class="menu-item" href="techosasignados">Techos asignados</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <!-- REPORTERÍA (SOLO ADMIN) -->
    <?php if (isAdmin($p)): ?>
    <li class="navigation-header">
        <span>Reportería</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="icon-note"></i><span class="menu-title">Generar</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="repoteventas">Reporte de ventas</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <!-- ADMINISTRACIÓN (SOLO ADMIN) -->
    <?php if (isAdmin($p)): ?>
    <li class="navigation-header">
        <span>Administración</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="#"><i class="ft-user"></i><span class="menu-title">Usuarios</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="CreacionUsuario">Crear usuario Retail</a></li>
            <li><a class="menu-item" href="UsuarioVendedor">Crear Usuario</a></li>
            <li><a class="menu-item" href="PerfilUsurios">Perfil de Usuario</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a href="#"><i class="ft-user"></i><span class="menu-title">Clientes</span></a>
        <ul class="menu-content">
            <li><a class="menu-item" href="clientes">Crear Cliente</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a href="under-maintenance.html">
            <i class="ft-settings"></i>
            <span class="menu-title">Mantenimiento</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- OTROS -->
    <li class="navigation-header">
        <span>Otros</span>
        <i class="ft-minus"></i>
    </li>

    <li class="nav-item">
        <a href="mailto:soporte@dplushn.com">
            <i class="ft-life-buoy"></i>
            <span class="menu-title">Soporte</span>
        </a>
    </li>

    <!-- LOGOUT -->
    <li class="nav-item">
        <a href="cerrar">
            <i class="ft-log-out"></i>
            <span class="menu-title"><b>Cerrar Sesión</b></span>
        </a>
    </li>

</ul>
