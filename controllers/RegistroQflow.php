<?php session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location:login");
    exit();
}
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
                    <h3 class="content-header-title mb-0">ASIGNACIÓN</h3>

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
                                        include_once 'models/CarcarPerfilCliente.php';

                                        foreach ($results as $row) {


                                        ?>
                                            <form enctype="multipart/form-data" method="post" action="GuardarQflow">
                                                <section class="basic-elements">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h4 class="card-title">Información del cliente</h4>
                                                                </div>
                                                                <div class="card-content">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="palta"># Q-Flow</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="qflow" name="qflow">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="contrato"> Contrato </label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="contrato" name="contrato">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="id">Identidad</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="id" name="id">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="nombre">Nombre de
                                                                                        Cliente</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="nombre" name="nombre">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="IdCliente">IdCliente
                                                                                    </label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="IdCliente" name="IdCliente">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Servicio">Servicio</label>
                                                                                    <select class="form-control"
                                                                                        id="servicio" name="servicio">
                                                                                        <option selected>Elige una opción
                                                                                        </option>
                                                                                        <option value="MOVIL">MÓVIL
                                                                                        </option>
                                                                                        <option value="FIJA">FIJA
                                                                                        </option>

                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="categoria">Motivo</label>
                                                                                    <select class="form-control" id="motivo"
                                                                                        name="motivo">
                                                                                        <option selected>Elige una opción
                                                                                        </option>
                                                                                        <option value="Limpieza por Fraude">
                                                                                            Limpieza por Fraude
                                                                                        </option>
                                                                                        <option
                                                                                            value="Penalizacion por Fraude">
                                                                                            Penalización por Fraude
                                                                                        </option>
                                                                                        <option
                                                                                            value="Limpieza por mal proceso de venta">
                                                                                            Limpieza por mal proceso de
                                                                                            venta
                                                                                        </option>
                                                                                        <option
                                                                                            value="Penalizacion por mal proceso de venta">
                                                                                            Penalizacón por mal proceso de
                                                                                            venta
                                                                                        </option>
                                                                                        <option
                                                                                            value="No procede como fraude">
                                                                                            No procede como fraude
                                                                                        </option>
                                                                                        <option
                                                                                            value="Caso procede como fraudes sin saldos">
                                                                                            Caso procede como fraudes sin
                                                                                            saldos
                                                                                        </option>
                                                                                        <option
                                                                                            value="Caso no corresponde al área de fraudes">
                                                                                            Caso no corresponde al área de
                                                                                            fraudes

                                                                                        </option>




                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="monto">Monto Limpieza
                                                                                        (Lps.)</label>
                                                                                    <input type="text" id="monto"
                                                                                        name="monto"
                                                                                        class="form-control square">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="pmonto">Monto Penalización
                                                                                        (Lps.)</label>
                                                                                    <input type="text" id="pmonto"
                                                                                        name="pmonto"
                                                                                        class="form-control square">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="sistema">Sistema</label>
                                                                                    <select class="form-control"
                                                                                        id="sistema" name="sistema">
                                                                                        <option selected>Elige una opción
                                                                                        </option>
                                                                                        <option value="Facturador">
                                                                                            Facturador
                                                                                        </option>
                                                                                        <option value="Titan">Titan
                                                                                        </option>

                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="CodigoDistribuidor">Código
                                                                                        Distribuidor</label>
                                                                                    <input type="text"
                                                                                        id="CodigoDistribuidor"
                                                                                        name="CodigoDistribuidor"
                                                                                        class="form-control">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="CanalVenta">Canal
                                                                                        Venta</label>
                                                                                    <input type="text" id="CanalVenta"
                                                                                        class="form-control"
                                                                                        name="CanalVenta">
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Centrocosto">Centro de
                                                                                        costo</label>
                                                                                    <input type="text" id="Centrocosto"
                                                                                        class="form-control"
                                                                                        name="Centrocosto">
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Vendedor">Vendedor</label>
                                                                                    <input type="text" id="Vendedor"
                                                                                        class="form-control"
                                                                                        name="Vendedor">
                                                                                </fieldset>
                                                                            </div>


                                                                            <script>
                                                                                let segundos = 0,
                                                                                    minutos = 0,
                                                                                    horas = 0;

                                                                                function agregarCero(numero) {
                                                                                    return numero < 10 ? '0' + numero : numero;
                                                                                }

                                                                                function actualizarCronometro() {
                                                                                    segundos++;
                                                                                    if (segundos === 60) {
                                                                                        segundos = 0;
                                                                                        minutos++;
                                                                                        if (minutos === 60) {
                                                                                            minutos = 0;
                                                                                            horas++;
                                                                                        }
                                                                                    }
                                                                                    document.getElementById('cronometro')
                                                                                        .value =
                                                                                        `${agregarCero(horas)}:${agregarCero(minutos)}:${agregarCero(segundos)}`;
                                                                                }

                                                                                setInterval(actualizarCronometro, 1000);
                                                                            </script>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fqflow">Fecha Asignación
                                                                                        Qflow </label>
                                                                                    <input type="date" id="qflow"
                                                                                        name="Fqflow" class="form-control">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fcqflow">Fecha Cierre
                                                                                        Qflow </label>
                                                                                    <input type="date" id="Fcqflow"
                                                                                        name="Fcqflow" class="form-control">


                                                                                    <input type="text" id="user" name="user"
                                                                                        value=" <?php echo $n; ?>"
                                                                                        readonly="readonly" hidden
                                                                                        class="form-control">
                                                                                </fieldset>
                                                                            </div>






                                                                            <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label
                                                                                        for="comentario">Comentario</label>
                                                                                    <textarea class="form-control"
                                                                                        id="comentario" name="comentario"
                                                                                        rows="5"></textarea>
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
                                                            <button type="submit" class="btn btn-primary">Guardar Gestión <i
                                                                    class="ft-thumbs-up position-right"></i></button>
                                                        </div>
                                                    </div>
                                            </form>
                                        <?php } ?>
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