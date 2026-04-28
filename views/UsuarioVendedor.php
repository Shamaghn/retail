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
                                    <h4 class="card-title" id="horz-layout-basic">Creación de Usuarios Retail</h4>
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
                                        <form class="form form-horizontal" method="post" action="GuardarVendedor">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i> Información de usuario
                                                </h4>




                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Identidad</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="id" class="form-control" name="id"
                                                            maxlength="15" placeholder="####-####-#######">

                                                        <script>
                                                        document.getElementById("id").addEventListener("input",
                                                            function(
                                                                e) {
                                                                let value = e.target.value.replace(/\D/g,
                                                                    ""); // Elimina caracteres no numéricos
                                                                let formattedValue = "";

                                                                if (value.length > 4) {
                                                                    formattedValue += value.substring(0, 4) + "-";
                                                                    if (value.length > 8) {
                                                                        formattedValue += value.substring(4, 8) +
                                                                            "-";
                                                                        formattedValue += value.substring(8, 15);
                                                                    } else {
                                                                        formattedValue += value.substring(4);
                                                                    }
                                                                } else {
                                                                    formattedValue = value;
                                                                }

                                                                e.target.value = formattedValue;
                                                            });
                                                        </script>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre del
                                                        Retail</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Nombre" class="form-control"
                                                            placeholder="Nombre de Ratail" name="Nombre">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="Perfil">Sexo</label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" id="Sexo" name="Sexo">
                                                            <option selected>Elige una opción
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
                                                    <label class="col-md-3 label-control" for="projectinput1">Fecha de
                                                        nacimiento</label>
                                                    <div class="col-md-9">
                                                        <input type="date" id="fnacimiento" class="fnacimiento-control"
                                                            placeholder="Fecha de nacimiento" name="fnacimiento">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="Perfil">Departamento</label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" id="Departamento"
                                                            name="Departamento">
                                                            <option Value="">Elegir departamento de usuario</option>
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
                                                    <div class="col-md-9">
                                                        <input type="text" id="Ciudad" class="form-control"
                                                            placeholder="Ciudad de Usuario" name="Ciudad">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Dirección</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Direccion" class="form-control"
                                                            placeholder="Dirección de Usuario" name="Direccion">
                                                    </div>
                                                </div>


                                                <script>
                                                document.getElementById("id").addEventListener("input", function() {
                                                    let identidad = this.value
                                                        .trim(); // Obtiene el valor del campo de identidad
                                                    let ultimos5 = identidad.slice(-
                                                        5); // Extrae los últimos 5 dígitos
                                                    document.getElementById("CodigoVendedor").value = ultimos5 ?
                                                        "RP" +
                                                        ultimos5 : "";
                                                });
                                                </script>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Código de
                                                        vendedor</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="CodigoVendedor" class="form-control"
                                                            placeholder="Código de vendedor" name="CodigoVendedor"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Código de
                                                        Maestro</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="CodigoMaestro" class="form-control"
                                                            placeholder="<?php echo $c; ?>" value="<?php echo $c; ?>"
                                                            name="CodigoMaestro" readonly>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre de
                                                        usuario</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Usuario" class="form-control"
                                                            placeholder="Nombre de Usuario" name="Usuario">
                                                    </div>
                                                </div>


                                                <script>
                                                document.getElementById("id").addEventListener("input", function() {
                                                    let identidad = this.value
                                                        .trim(); // Obtiene el valor del campo de identidad
                                                    let ultimos5 = identidad.slice(-
                                                        5); // Extrae los últimos 5 dígitos
                                                    document.getElementById("pass").value = ultimos5 ? "RP" +
                                                        ultimos5 + "%2025" : "";
                                                });
                                                </script>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput2">Contraseña</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="pass" class="form-control" placeholder=""
                                                            name="pass" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput3">E-mail</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="email" class="form-control"
                                                            placeholder="Correo Electrónico" name="email">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="Perfil">Perfil</label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" id="perfil" name="perfil">
                                                            <option selected>Elige una opción
                                                            </option>


                                                            <option value="Administrador">
                                                                Administrador
                                                            </option>
                                                            <option value="Retail">
                                                                Retail
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>


                                                <div class="form-actions">
                                                    <button type="button" class="btn btn-warning mr-1">
                                                        <i class="ft-x"></i> Cancelar
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa fa-check-square-o"></i> Guardar
                                                    </button>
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