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
    <?php include_once "part/nav.php";

    ?>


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

                <!--stats-->
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media">
                                        <div class="media-body text-left w-100">
                                            <?php
                                            include_once 'models/EstadisticasVendedor.php';
                                            foreach ($results as $row) {
                                            ?>
                                            <h3 class="primary"> <?php echo $row['tech']; ?></h3>


                                            <?php } ?>
                                            <span>Techo mensual | <?php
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
                                                                    ?></span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-graph primary font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"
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
                                            <h3 class="warning"><?php

                                                                foreach ($results4 as $row4) {
                                                                ?>
                                                <h3 class="success"><?php echo $row4['tmonto']; ?></h3>
                                            </h3><?php } ?>

                                            <span>Ventas mensual | <?php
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
                                                                ?></span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-bar-chart warning font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"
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

                                            <?php

                                            foreach ($results10 as $row10) {
                                            ?>
                                            <h3 class="success"><?php echo $row10['comision_total']; ?></h3>


                                            <span>Comisión Total | <?php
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
                                                                        ?></span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-wallet danger font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 100%"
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

                                            <h3 class="success"><?php echo $row10['cant_total']; ?></h3>
                                            <?php } ?>
                                            <span>Ventas Totales | <?php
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
                                                                ?></span>
                                        </div>
                                        <div class="media-right media-middle">
                                            <i class="icon-basket-loaded success font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm mt-1 mb-0">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!--/stats-->
                <!-- Audience by country & users visit-->
                <div class="row match-height">
                    <div class="col-xl-6 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Métodos de pago | <?php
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
                                    if (isset($results5) && count($results5) > 0) {
                                ?>

                                <table class="table table-striped table-bordered zero-configuration">
                                    <thead>
                                        <tr>

                                            <th>Método de pago</th>
                                            <th>Monto Lps.</th>

                                    </thead>
                                    <tbody>
                                        <?php
                                                if (!empty($results5) && is_array($results5)) {
                                                    foreach ($results5 as $row5) {
                                                ?>
                                        <tr>

                                            <td>
                                                <?php echo isset($row5['mpago']) ? htmlspecialchars($row5['mpago']) : 'No hay datos'; ?>
                                            </td>

                                            <td>
                                                <?php echo isset($row5['tmonto']) ? htmlspecialchars($row5['tmonto']) : 'No hay datos'; ?>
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
                    <div class="col-xl-6 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Bancos | <?php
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
                                        if (isset($results6) && count($results6) > 0) {
                                    ?>

                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>

                                                <th>Banco</th>
                                                <th>Monto</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                    if (!empty($results6) && is_array($results6)) {
                                                        foreach ($results6 as $row6) {
                                                    ?>
                                            <tr>

                                                <td>
                                                    <?php echo isset($row6['Ba']) ? htmlspecialchars($row6['Ba']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row6['tmonto']) ? htmlspecialchars($row6['tmonto']) : 'No hay datos'; ?>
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

                                <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-content">
                                <div id="goal-list-scroll" class="table-responsive height-250 position-relative">


                                    <center>


                                        <?php

                                        foreach ($results7 as $row7) {
                                        ?>


                                        <p class="success" style="font-size: 80px;"><?php echo $row7['mon']; ?>/100</p>


                                        <div class="progress progress-sm mt-1 mb-0">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: <?php echo $row7['mon'] . '%'; ?>" aria-valuenow="25"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>


                                        <?php } ?>
                                        <br>
                                        <h4 class="card-title">% Meta mensual | <?php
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
                                    </center>


                                </div>
                            </div>
                        </div>
                    </div>





                    <div class="col-xl-6 col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h4 class="card-title">Tipo de venta | <?php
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
                                                                        ?> </h4>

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
                                        if (isset($results6) && count($results6) > 0) {
                                    ?>

                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>

                                                <th>Tipo de venta</th>
                                                <th>Comisión</th>
                                                <th>Ventas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                    if (!empty($results9) && is_array($results9)) {
                                                        foreach ($results9 as $row9) {
                                                    ?>
                                            <tr>

                                                <td>
                                                    <?php echo isset($row9['TipoCliente']) ? htmlspecialchars($row9['TipoCliente']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row9['comision']) ? htmlspecialchars($row9['comision']) : 'No hay datos'; ?>
                                                </td>

                                                <td>
                                                    <?php echo isset($row9['cant']) ? htmlspecialchars($row9['cant']) : 'No hay datos'; ?>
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
                <!-- Analytics map based session -->

                <!-- Analytics map based session -->
                <!-- Bounce Rate & List -->

                <!--/ Bounce Rate & List -->
            </div>
        </div>
    </div>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <?php include_once "part/footer.php"; ?>
    <!-- BEGIN VENDOR JS-->
    <?php include_once "part/js.php"; ?>
</body>

</html>