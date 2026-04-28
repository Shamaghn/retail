<?php
session_start();
if (!isset($_SESSION['Usuario']) || !isset($_SESSION['session_id'])) {
    header("Location: login");
    exit();
}


include_once 'models/SesionAbierta.php';

?>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<?php
include_once "part/head.php";
?>

<body class="vertical-layout vertical-menu 2-columns   menu-expanded fixed-navbar" data-open="click"
    data-menu="vertical-menu" data-col="2-columns">
    <!-- fixed-top-->
    <?php include_once "part/nav.php"; ?>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="main-menu-content">
            <?php include_once "part/menu.php"; ?>
        </div>
    </div>
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Analytics spakline & chartjs  -->
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12">
                        <div class="card">
                            <div class="card-header border-0-bottom">
                                <h4 class="card-title"></h4>
                                <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    </ul>
                                </div>
                            </div>


                            <?php
                            include_once 'models/EstadisticasAdmin.php';



                            foreach ($results2 as $row2) {


                            ?>

                            <div class="card-content">
                                <div class="card-body">
                                    <div class="row my-1">
                                        <div class="col-lg-4 col-12">
                                            <div class="text-center">
                                                <h3><?php echo isset($row2['Tolt']) ? htmlspecialchars($row2['Tolt']) : 'No hay datos'; ?>
                                                </h3>
                                                <p class="text-muted">Total techos | <?php
                                                                                            $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                                            $formatter = new IntlDateFormatter(
                                                                                                'es_ES',                      // Idioma español
                                                                                                IntlDateFormatter::LONG,      // Formato largo
                                                                                                IntlDateFormatter::NONE,
                                                                                                'America/Tegucigalpa',        // Zona horaria
                                                                                                IntlDateFormatter::GREGORIAN,
                                                                                                'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                                            );

                                                                                            echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                                            ?>
                                                    <span class="success"><i class="ft-arrow-up"></i></span>
                                                </p>
                                                <div id="sp-tristate-bar-total-revenue"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12">
                                            <div class="text-center">
                                                <h3><?php echo isset($row2['Tol']) ? htmlspecialchars($row2['Tol']) : 'No hay datos'; ?>
                                                </h3>
                                                <p class="text-muted">Total Ventas | <?php
                                                                                            $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                                            $formatter = new IntlDateFormatter(
                                                                                                'es_ES',                      // Idioma español
                                                                                                IntlDateFormatter::LONG,      // Formato largo
                                                                                                IntlDateFormatter::NONE,
                                                                                                'America/Tegucigalpa',        // Zona horaria
                                                                                                IntlDateFormatter::GREGORIAN,
                                                                                                'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                                            );

                                                                                            echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                                            ?>
                                                    <span class="danger"><i class="ft-arrow-up"></i> <span>
                                                </p>
                                                <div id="sp-stacked-bar-total-sales"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12">
                                            <div class="text-center">
                                                <h3><?php echo isset($row2['LB']) ? htmlspecialchars($row2['LB']) : 'No hay datos'; ?>
                                                </h3>
                                                <p class="text-muted">Total Lb enviadas | <?php
                                                                                                $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                                                $formatter = new IntlDateFormatter(
                                                                                                    'es_ES',                      // Idioma español
                                                                                                    IntlDateFormatter::LONG,      // Formato largo
                                                                                                    IntlDateFormatter::NONE,
                                                                                                    'America/Tegucigalpa',        // Zona horaria
                                                                                                    IntlDateFormatter::GREGORIAN,
                                                                                                    'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                                                );

                                                                                                echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                                                ?>
                                                    <span class="warning"><i class="ft-arrow-up"></i> </span>
                                                </p>
                                                <div id="sp-bar-total-cost"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Analytics spakline & chartjs  -->
                <!--stats-->

                <?php } ?>




                <div class="row match-height">
                    <div class="col-xl-12 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Top Vendedores | <?php
                                                                    $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                    $formatter = new IntlDateFormatter(
                                                                        'es_ES',                      // Idioma español
                                                                        IntlDateFormatter::LONG,      // Formato largo
                                                                        IntlDateFormatter::NONE,
                                                                        'America/Tegucigalpa',        // Zona horaria
                                                                        IntlDateFormatter::GREGORIAN,
                                                                        'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                    );

                                                                    echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                    ?></h4>
                                <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-content">
                                <?php
                            try {
                                if (isset($results) && count($results) > 0) {
                            ?>

                                <table class="table table-striped table-bordered zero-configuration">
                                    <thead>
                                        <tr>

                                            <th>Codigo vendedor</th>
                                            <th>Nombre</th>
                                            <th>Monto Lps.</th>

                                    </thead>
                                    <tbody>
                                        <?php
                                            if (!empty($results) && is_array($results)) {
                                                foreach ($results as $row) {
                                            ?>
                                        <tr>

                                            <td>
                                                <?php echo isset($row['CodigoRetail']) ? htmlspecialchars($row['CodigoRetail']) : 'No hay datos'; ?>
                                            </td>

                                            <td>
                                                <?php echo isset($row['Nombre']) ? htmlspecialchars($row['Nombre']) : 'No hay datos'; ?>
                                            </td>

                                            <td>
                                                <?php echo isset($row['Tol']) ? htmlspecialchars($row['Tol']) : 'No hay datos'; ?>
                                            </td>

                                        </tr>
                                        <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='6'>No se encontraron promociones</td></tr>";
                                            }
                                            ?>
                                    </tbody>
                                </table>

                                <?php
                                } else {
                                    echo "<p>No hay promociones disponibles.</p>";
                                }
                            } catch (Exception $e) {
                                echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
                            }
                            ?>
                            </div>
                        </div>
                    </div>

                </div>
                <?php


            foreach ($results2 as $row2) {
            ?>

                <!--
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media">
                                        <div class="media-body text-left w-100">
                                            <h3 class="warning">78%</h3>
                                            <span>Ventas Mes Anterior</span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-user-follow warning font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 80%"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media">
                                        <div class="media-body text-left w-100">
                                            <h3 class="success">423</h3>
                                            <span>Ventas mes actual</span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-social-dropbox success font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 40%"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media">
                                        <div class="media-body text-left w-100">
                                            <h3 class="success">64.89 %</h3>
                                            <span>Cantidad Vendedores</span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-layers success font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 60%"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media">
                                        <div class="media-body text-left w-100">
                                            <h3 class="warning">02.12</h3>
                                            <span>Cantidad de ventas</span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-globe warning font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 35%"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                                        -->
                <?php } ?>
                <!--/stats-->
                <!-- Audience by country & users visit-->
                <div class="row match-height">
                    <div class="col-xl-6 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Ventas por tipo de cliente | <?php
                                                                                $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                                $formatter = new IntlDateFormatter(
                                                                                    'es_ES',                      // Idioma español
                                                                                    IntlDateFormatter::LONG,      // Formato largo
                                                                                    IntlDateFormatter::NONE,
                                                                                    'America/Tegucigalpa',        // Zona horaria
                                                                                    IntlDateFormatter::GREGORIAN,
                                                                                    'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                                );

                                                                                echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                                ?></h4>
                                <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-content">
                                <div id="goal-list-scroll" class="table-responsive height-250 position-relative">
                                    <?php
                                try {
                                    if (isset($results3) && count($results3) > 0) {
                                ?>

                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>

                                                <th>Tipo cliente</th>
                                                <th>Cantidad</th>
                                                <th>Monto Lps.</th>

                                        </thead>
                                        <tbody>
                                            <?php
                                                if (!empty($results3) && is_array($results3)) {
                                                    foreach ($results3 as $row3) {
                                                ?>
                                            <tr>

                                                <td>
                                                    <?php echo isset($row3['Cc']) ? htmlspecialchars($row3['Cc']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row3['Cantidad']) ? htmlspecialchars($row3['Cantidad']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row3['TotalM']) ? htmlspecialchars($row3['TotalM']) : 'No hay datos'; ?>
                                                </td>

                                            </tr>
                                            <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6'>No se encontraron promociones</td></tr>";
                                                }
                                                ?>
                                        </tbody>
                                    </table>

                                    <?php
                                    } else {
                                        echo "<p>No hay promociones disponibles.</p>";
                                    }
                                } catch (Exception $e) {
                                    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Goals Complition | <?php
                                                                        $fecha = new DateTime(); // O new DateTime('2025-07-30');

                                                                        $formatter = new IntlDateFormatter(
                                                                            'es_ES',                      // Idioma español
                                                                            IntlDateFormatter::LONG,      // Formato largo
                                                                            IntlDateFormatter::NONE,
                                                                            'America/Tegucigalpa',        // Zona horaria
                                                                            IntlDateFormatter::GREGORIAN,
                                                                            'MMMM yyyy'                   // Formato: mes en letras y año en números
                                                                        );

                                                                        echo $formatter->format($fecha);  // Ejemplo: "julio 2025" 
                                                                        ?></h4>
                                <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-content">
                                <div id="goal-list-scroll" class="table-responsive height-250 position-relative">
                                    <?php
                                try {
                                    if (isset($results) && count($results) > 0) {
                                ?>

                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>

                                                <th>Codigo vendedor</th>
                                                <th>Nombre</th>
                                                <th>Monto Lps.</th>

                                        </thead>
                                        <tbody>
                                            <?php
                                                if (!empty($results) && is_array($results)) {
                                                    foreach ($results as $row) {
                                                ?>
                                            <tr>

                                                <td>
                                                    <?php echo isset($row['CodigoRetail']) ? htmlspecialchars($row['CodigoRetail']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row['Nombre']) ? htmlspecialchars($row['Nombre']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row['Tol']) ? htmlspecialchars($row['Tol']) : 'No hay datos'; ?>
                                                </td>

                                            </tr>
                                            <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6'>No se encontraron promociones</td></tr>";
                                                }
                                                ?>
                                        </tbody>
                                    </table>

                                    <?php
                                    } else {
                                        echo "<p>No hay promociones disponibles.</p>";
                                    }
                                } catch (Exception $e) {
                                    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Audience by country  & users visit -->


            </div>
        </div>
    </div>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <?php include_once "part/footer.php"; ?>
    <!-- BEGIN VENDOR JS-->
    <?php include_once "part/js.php"; ?>
</body>

</html>