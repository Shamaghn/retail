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

<?php include_once "part/head.php"; ?>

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

            <div class="content-body">
                <!-- Basic form layout section start -->
                <section id="horizontal-form-layouts">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title" id="horz-layout-basic">Envios Activos</h4>
                                    <a class="heading-elements-toggle"><i
                                            class="fa fa-ellipsis-v font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                            <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                            <li><a data-action="close"><i class="ft-x"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-content collpase show">
                                    <div class="card-body">
                                        <div class="card-text">

                                        </div>

                                        <section id="configuration">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">

                                                        <div class="card-content collapse show">
                                                            <div class="card-body card-dashboard">


                                                                <?php
                                                                try {
                                                                    if (count($results) > 0) {
                                                                        include_once "models/CargarEnviosActivos.php";
                                                                ?>

                                                                        <table
                                                                            class="table table-striped table-bordered zero-configuration">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Código Retail</th>
                                                                                    <th>Código Maestro</th>
                                                                                    <th>Número Guia</th>
                                                                                    <th>Total Libras</th>
                                                                                    <th>Total Monto</th>
                                                                                    <th>Acciones</th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php
                                                                                if (!empty($results)) {
                                                                                    foreach ($results as $row) { ?>
                                                                                        <tr>
                                                                                            <td><?php echo isset($row['CodigoRetail']) ? htmlspecialchars($row['CodigoRetail']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['CodigoMaestro']) ? htmlspecialchars($row['CodigoMaestro']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['NueroGuia']) ? htmlspecialchars($row['NueroGuia']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['TotalLibras']) ? htmlspecialchars($row['TotalLibras']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['TotalMonto']) ? htmlspecialchars($row['TotalMonto']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td>
                                                                                                <div class="btn-group mr-1 mb-1">
                                                                                                    <button type="button"
                                                                                                        class="btn btn-warning">
                                                                                                        <i class="fa ft-edit"></i>
                                                                                                    </button>
                                                                                                    <button type="button"
                                                                                                        class="btn btn-warning dropdown-toggle"
                                                                                                        data-toggle="dropdown"
                                                                                                        aria-haspopup="true"
                                                                                                        aria-expanded="false">
                                                                                                        <span class="sr-only">Toggle
                                                                                                            Dropdown</span>
                                                                                                    </button>
                                                                                                    <div class="dropdown-menu">
                                                                                                        <form method="POST"
                                                                                                            action="seguimiento">
                                                                                                            <input type="hidden"
                                                                                                                name="seguimiento"
                                                                                                                value="<?php echo htmlspecialchars($row['NueroGuia']); ?>">
                                                                                                            <button type="submit"
                                                                                                                class="dropdown-item">Dar
                                                                                                                seguimiento</button>
                                                                                                        </form>

                                                                                                        <form method="POST"
                                                                                                            target="_blank"
                                                                                                            action="factura">
                                                                                                            <input type="hidden"
                                                                                                                name="factura"
                                                                                                                value="<?php echo htmlspecialchars($row['NueroGuia']); ?>">
                                                                                                            <button type="submit"
                                                                                                                class="dropdown-item">Imprimir
                                                                                                                factura</button>
                                                                                                        </form>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </td>
                                                                                        </tr>
                                                                                <?php
                                                                                    }
                                                                                } else {
                                                                                    echo "<tr><td colspan='5'>No se encontraron municipios</td></tr>";
                                                                                }
                                                                                ?>
                                                                            </tbody>

                                                                        </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                <?php
                                                                    }
                                                                } catch (PDOException $e) {
                                                                    echo "Error: " . $e->getMessage();
                                                                }
                                ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                </section>
                <!-- // Basic form layout section end -->
            </div>
        </div>
    </div>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <?php include_once "part/footer.php"; ?>

    <?php include_once "part/js.php"; ?>
</body>

</html>