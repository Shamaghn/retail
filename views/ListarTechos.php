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
                                    <h4 class="card-title" id="horz-layout-basic">Techos Asignados</h4>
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
                                        <form class="form form-horizontal" method="post" action="CrearTecho">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i>Techos
                                                </h4>
                                               

                                                <div class="form-group row">
                                                  
                                                    <div class="col-md-12">
                                                     <div class="card">
                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">

                                      <?php

include_once 'models/CargarTechos.php';
                                        try {
                                            if (isset($results2) && count($results2) > 0) {
                                        ?>

                                                <table class="table table-striped table-bordered zero-configuration">
                                                    <thead>
                                                        <tr>
                                                           
                                               
                                                            <th>Identificador</th>
                                                            <th>Código del vendedor</th>
                                                            <th>Nombre vendedor</th>
                                                            <th>Techo LPS.</th>
                                                            <th>Fecha asignación</th>
                                                      
                                                         
                                                   
                                                             <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        if (!empty($results2) && is_array($results2)) {
                                                            foreach ($results2 as $row2) {
                                                        ?>
                                                                <tr>
                                                                   
                                                                  

                                                                    <td>
                                                                        <?php echo isset($row2['contador']) ? htmlspecialchars($row2['contador']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row2['CodigoVendedor']) ? htmlspecialchars($row2['CodigoVendedor']) : 'No hay datos'; ?>
                                                                    </td>
                                                             <td>
                                                                        <?php echo isset($row2['Nombre']) ? htmlspecialchars($row2['Nombre']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row2['Techo']) ? htmlspecialchars($row2['Techo']) : 'No hay datos'; ?>
                                                                    </td>
                                                                           <td>
                                                                        <?php echo isset($row2['fecha']) ? htmlspecialchars($row2['fecha']) : 'No hay datos'; ?>
                                                                    </td>
                                                               


                                                      

                                                                    <td>
                                                                        <div class="btn-group mr-1 mb-1">
                                                                            <button type="button" class="btn btn-warning">
                                                                                <i class="fa ft-edit"></i>
                                                                            </button>
                                                                            <button type="button"
                                                                                class="btn btn-warning dropdown-toggle"
                                                                                data-toggle="dropdown" aria-haspopup="true"
                                                                                aria-expanded="false">
                                                                                <span class="sr-only">Toggle
                                                                                    Dropdown</span>
                                                                            </button>
                                                                            <div class="dropdown-menu">
                                                                                <form method="POST" action="VerPromo">
                                                                                    <input type="hidden" name="id"
                                                                                        value="<?php echo htmlspecialchars($row2['contador']); ?>">
                                                                                    <button type="submit" class="dropdown-item">Editar Techo</button>
                                                                                </form>
                                                                            
                                                                        </div>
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


                                              
                                        </form>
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