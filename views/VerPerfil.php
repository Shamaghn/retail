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
                                    <h4 class="card-title" id="horz-layout-basic">Perfil de usuarios</h4>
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
                                        include_once 'models/CargarPerfilUsuario.php';

                                        foreach ($results as $row) {


                                        ?>
                                        <form class="form form-horizontal" method="post" action="GuardarPerfilCliente">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i>
                                                </h4>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Codigo de
                                                        Usuario</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Codigo" class="form-control"
                                                            name="Codigo" value="<?php echo $row['CodigoVendedor']; ?>">


                                                        <input type="text" id="contador" class="form-control"
                                                            name="contador" value="<?php echo $row['contador']; ?>"
                                                            hidden>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre de
                                                        Usuario</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Usuario" class="form-control"
                                                            name="Usuario" value="<?php echo $row['Usuario']; ?>">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre del
                                                        Vendedor</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Nombre" class="form-control"
                                                            name="Nombre" value="<?php echo $row['Nombre']; ?>">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Identidad</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Identidad" class="form-control"
                                                            name="Identidad" value="<?php echo $row['Identidad']; ?>">
                                                    </div>
                                                </div>






                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="Perfil">Sexo</label>
                                                    <div class="col-md-6">
                                                        <select class="form-control" id="Sexo" name="Sexo">
                                                            <option selected><?php echo $row['Sexo']; ?>
                                                            </option>


                                                            <option value="M">
                                                                Masculino
                                                            </option>
                                                            <option value="F">
                                                                Femenino
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Fecha
                                                        Nacimiento</label>
                                                    <div class="col-md-6">
                                                        <input type="date" id="FechaNacimiento" class="form-control"
                                                            name="FechaNacimiento"
                                                            value="<?php echo $row['FechaNacimiento']; ?>">
                                                    </div>
                                                </div>










                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="Perfil">Departamento</label>
                                                    <div class="col-md-6">
                                                        <select class="form-control" id="Departamento"
                                                            name="Departamento">
                                                            <option Value="<?php echo $row['Departamento']; ?>">
                                                                <?php echo $row['Departamento']; ?>
                                                            </option>
                                                            <option Value="Francisco Morazan">Francisco Morazan</option>
                                                            <option Value="Atlantida">Atlántida</option>
                                                            <option Value="Choluteca">Choluteca</option>
                                                            <option Value="Colon">Colón</option>
                                                            <option Value="Comayagua">Comayagua</option>
                                                            <option Value="Copan">Copan</option>
                                                            <option Value="Cortes">Cortes</option>
                                                            <option Value="El Paraiso">El Paraiso</option>
                                                            <option Value="Gracias a Dios">Gracias a Dios</option>
                                                            <option Value="Intibuca">Intibuca</option>
                                                            <option Value="Islas de la Bahia">Islas de la Bahia</option>
                                                            <option Value="La Paz">La Paz</option>
                                                            <option Value="Lempira">Lempira</option>
                                                            <option Value="Ocotepeque">Ocotepeque</option>
                                                            <option Value="Olancho">Olancho</option>
                                                            <option Value="Santa Barbara">Santa Bárbara</option>
                                                            <option Value="Valle">Valle</option>
                                                            <option Value="Yoro">Yoro</option>
                                                        </select>
                                                    </div>
                                                </div>




                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Ciudad</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Ciudad" class="form-control"
                                                            name="Ciudad" value="<?php echo $row['Ciudad']; ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Correo
                                                        Electrónico</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Email" class="form-control" name="Email"
                                                            value="<?php echo $row['Email']; ?>">
                                                    </div>
                                                </div>



                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Perfil</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Perfil" class="form-control"
                                                            name="Perfil" value="<?php echo $row['Perfil']; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Dirección</label>
                                                    <div class="col-md-6">
                                                        <input type="text" id="Direccion" class="form-control"
                                                            name="Direccion" value="<?php echo $row['Direccion']; ?>">
                                                    </div>
                                                </div>


                                                <div class="form-actions">

                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-check-square-o"></i> Editar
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