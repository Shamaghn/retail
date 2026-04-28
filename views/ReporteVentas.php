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
                                    <h4 class="card-title" id="horz-layout-basic">Reporte de ventas</h4>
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


                                        
                                      
                                        <form class="form form-horizontal" method="post" action="generarventas">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i> 
                                                </h4>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Fecha Inicio</label>
                                                    <div class="col-md-6">
                                                        <input type="date" id="FechaI" class="form-control"
                                                            name="FechaI" value="" >
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Fecha Fin</label>
                                                    <div class="col-md-6">
                                                        <input type="date" id="FechaF" class="form-control"
                                                             name="FechaF"  value="">
                                                    </div>
                                                </div>


                                                    



                                                <div class="form-actions">
                                                
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-check-square-o"></i> Generar Reporte
                                                    </button>
                                                </div>
                                        </form>

                                   

                                    </div>
                                </div>
                            </div>
                        </div>




                </section>



                <section id="horizontal-form-layouts">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title" id="horz-layout-basic">Reporte de Ventas vs Techo | Comisión</h4>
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


                                        
                                      
                                        <form class="form form-horizontal" method="post" action="techovventas">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i> 
                                                </h4>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Fecha Inicio</label>
                                                    <div class="col-md-6">
                                                        <input type="date" id="FechaI" class="form-control"
                                                            name="FechaI" value="" >
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Fecha Fin</label>
                                                    <div class="col-md-6">
                                                        <input type="date" id="FechaF" class="form-control"
                                                             name="FechaF"  value="">
                                                    </div>
                                                </div>


                                                    



                                                <div class="form-actions">
                                                
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-check-square-o"></i> Generar Reporte
                                                    </button>
                                                </div>
                                        </form>

                                   

                                    </div>
                                </div>
                            </div>
                        </div>




                </section>


<section id="configuration">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">

                                                        <div class="card-content collapse show">
                                                            <div class="card-body card-dashboard">


                                                                <?php
                                                                try {
                                                                    if (count($results) > 0) {
                                                                        include_once "models/CargarReportesGenerados.php";
                                                                ?>

                                                                        <table
                                                                            class="table table-striped table-bordered zero-configuration">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Id</th>
                                                                                    <th>Fecha Inicio</th>
                                                                                    <th>Fecha Fin</th>
                                                                                    <th>Fecha Generación</th>
                                                                        

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php
                                                                                if (!empty($results)) {
                                                                                    foreach ($results as $row) { ?>
                                                                                        <tr>
                                                                                            <td><?php echo isset($row['id']) ? htmlspecialchars($row['id']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['FechaInicio']) ? htmlspecialchars($row['FechaInicio']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['FechaFinal']) ? htmlspecialchars($row['FechaFinal']) : 'No hay datos'; ?>
                                                                                            </td>
                                                                                            <td><?php echo isset($row['FechaGeneracion']) ? htmlspecialchars($row['FechaGeneracion']) : 'No hay datos'; ?>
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




                <!-- // Basic form layout section end -->
            </div>
        </div>
    </div>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <?php include_once "part/footer.php"; ?>

    <?php include_once "part/js.php"; ?>
</body>

</html>