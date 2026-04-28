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
                                    <h4 class="card-title" id="horz-layout-basic">Techo mensual de ventas</h4>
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

                                        
                                        <?php
                                        include_once 'models/CargarUserTecho.php';

                                        foreach ($results as $row) {


                                        ?>
                                        <form class="form form-horizontal" method="post" action="GuardarTecho">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i> 
                                                </h4>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Codigo de Vendedor</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Codigo" class="form-control"
                                                            name="Codigo" value="<?php echo $row['CodigoVendedor']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre del
                                                        Vendedor</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Nombre" class="form-control"
                                                             name="Nombre"  value="<?php echo $row['Nombre']; ?>" readonly>
                                                    </div>
                                                </div>


                                                     <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Ingresar Techo Lps.</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Techo" class="form-control"
                                                             name="Techo">
                                                    </div>
                                                </div>



                                                <div class="form-actions">
                                                
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-check-square-o"></i> Guardar
                                                    </button>
                                                </div>
                                        </form>

                                        <?php } ?>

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