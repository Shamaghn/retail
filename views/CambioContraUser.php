<?php session_start();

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
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2">
                    <h3 class="content-header-title mb-0">Cambio de contraseña</h3>

                </div>
                <div class="content-header-right text-md-right col-md-6 col-12">
                    <div class="form-group">
                        <button class="btn-icon btn btn-secondary btn-round" type="button"><i
                                class="ft-bell"></i></button>
                        <button class="btn-icon btn btn-secondary btn-round" type="button"><i
                                class="ft-life-buoy"></i></button>
                        <button class="btn-icon btn btn-secondary btn-round" type="button"><i
                                class="ft-settings"></i></button>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Zero configuration table -->
                <section class="multiple-input-with-labels" id="multiple-input-with-labels">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                            <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                            <li><a data-action="close"><i class="ft-x"></i></a></li>
                                        </ul>
                                    </div>
                                </div>



                                <div class="card-content collapse show">
                                    <div class="card-body">


                                        <?php
                                        include_once 'models/CargarPromociones.php';

                                    

                                        ?>
                                            <form enctype="multipart/form-data" method="post" action="CambioUserC">
                                                <section class="basic-elements">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h4 class="card-title"></h4>
                                                                </div>
                                                                <div class="card-content">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-xl-4 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="palta">Nueva contraseña</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="contrasena" name="contrasena">
                                                                                </fieldset>
                                                                            </div>

                                                                      
                                                                            <div class="col-xl-4 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="contrato">Confirmar contraseña:
                                                                                    </label>
                                                                                    <input type="number" class="form-control"
                                                                                        id="contrasena2"
                                                                                        name="contrasena2" value="">
                                                                                </fieldset>
                                                                            </div>
   <div class="col-xl-4 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                  
                                                                                    <input type="text" class="form-control"
                                                                                        id="user"
                                                                                        name="user" value="<?php echo $n; ?>" hidden>
                                                                                </fieldset>
                                                                            </div>

                                                                         


                                                    

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </section>






                                                <div class="form-body">

                                                    <div class="form-actions">
                                                        <div class="text-right">
                                                            <button type="submit" class="btn btn-primary">Cambiar
                                                                <i class="ft-thumbs-up position-right"></i></button>
                                                        </div>
                                                    </div>
                                            </form>
                                       
                                    </div>
                                </div>






                            </div>
                        </div>
                    </div>
                </section>



               
            </div>
        </div>
    </div>
    <!-- ////////////////////////////////////////////////////////////////////////////-->

    <?php
    include_once "part/footer.php";
    include_once "part/js.php"; ?>
</body>

</html>