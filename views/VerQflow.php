<?php session_start();

if (!isset($_SESSION['nombre_usuario']) || !isset($_SESSION['session_id'])) {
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
                                        include_once 'models/CargarVerQflow.php';

                                        foreach ($results as $row) {


                                        ?>
                                            <form enctype="multipart/form-data" method="post" action="ActualizarQflow">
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
                                                                                        id="qflow" name="qflow"
                                                                                        value="<?php echo $row['QFlow']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="contrato"> Contrato </label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="contrato" name="contrato"
                                                                                        value="<?php echo $row['Contrato']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="id">Identidad</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="id" name="id"
                                                                                        value="<?php echo $row['Identidad']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="nombre">Nombre de
                                                                                        Cliente</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="nombre" name="nombre"
                                                                                        value="<?php echo $row['NombreCliente']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="IdCliente">IdCliente
                                                                                    </label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="IdCliente" name="IdCliente"
                                                                                        value="<?php echo $row['IdCliente']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>



                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Servicio">Servicio</label>
                                                                                    <select readonly class="form-control"
                                                                                        id="servicio" name="servicio">
                                                                                        <option selected>
                                                                                            <?php echo $row['Servicio']; ?>

                                                                                        </option>


                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="categoria">Motivo</label>
                                                                                    <select class="form-control" id="Motivo"
                                                                                        name="Motivo">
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

                                                                                        <option value="Seguimiento">
                                                                                            Seguimiento

                                                                                        </option>




                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="monto">Monto Limpieza
                                                                                        (Lps.)</label>
                                                                                    <input type="text" id="montol"
                                                                                        name="montol"
                                                                                        class="form-control square"
                                                                                        value="<?php echo $row['Monto']; ?>">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="pmonto">Monto Penalización
                                                                                        (Lps.)</label>
                                                                                    <input type="text" id="pmonto"
                                                                                        name="pmonto"
                                                                                        class="form-control square"
                                                                                        value="<?php echo $row['MontoPenalizacion']; ?>">
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="sistema">Sistema</label>
                                                                                    <select class="form-control"
                                                                                        id="sistema" name="sistema"
                                                                                        readonly>
                                                                                        <option selected>
                                                                                            <?php echo $row['Sistema']; ?>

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
                                                                                        class="form-control"
                                                                                        value="<?php echo $row['CodigoDistribuidor']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="CanalVenta">Canal
                                                                                        Venta</label>
                                                                                    <input type="text" id="CanalVenta"
                                                                                        class="form-control"
                                                                                        name="CanalVenta"
                                                                                        value="<?php echo $row['CanalVenta']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Centrocosto">Centro de
                                                                                        costo</label>
                                                                                    <input type="text" id="Centrocosto"
                                                                                        class="form-control"
                                                                                        name="Centrocosto"
                                                                                        value="<?php echo $row['CentroCosto']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Vendedor">Vendedor</label>
                                                                                    <input type="text" id="Vendedor"
                                                                                        class="form-control" name="Vendedor"
                                                                                        value="<?php echo $row['Vendedor']; ?>"
                                                                                        readonly>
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
                                                                                        name="Fqflow" class="form-control"
                                                                                        value="<?php echo $row['FechaAsignacionQ']; ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fcqflow">Fecha Cierre
                                                                                        Qflow </label>
                                                                                    <input type="date" id="Fcqflow"
                                                                                        name="Fcqflow" class="form-control"
                                                                                        value="<?php echo $row['FechaCierreQ']; ?>">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fcqflow">Usuario </label>

                                                                                    <input type="text" id="user" name="user"
                                                                                        value="<?php echo $row['Usuario']; ?>"
                                                                                        readonly="readonly"
                                                                                        class="form-control" readonly>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fcqflow">Fecha Registro En
                                                                                        sistema </label>

                                                                                    <input type="text" id="user" name="user"
                                                                                        value="<?php echo $row['FechaRegistroSistema']; ?>"
                                                                                        readonly="readonly"
                                                                                        class="form-control" readonly>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Fcqflow">Fecha
                                                                                        Instalación del Servicio </label>

                                                                                    <input type="text" id="user" name="user"
                                                                                        value="<?php echo $row['FechaInstalacion']; ?>"
                                                                                        readonly="readonly"
                                                                                        class="form-control" readonly>
                                                                                </fieldset>
                                                                            </div>




                                                                            <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label
                                                                                        for="comentario">Comentario</label>
                                                                                    <textarea class="form-control"
                                                                                        id="comentario" name="comentario"
                                                                                        rows="5"> <?php echo $row['Comentario']; ?></textarea>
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
                                                    if (count($results2) > 0) {

                                                ?>

                                                        <table class="table table-striped table-bordered zero-configuration">
                                                            <thead>
                                                                <tr>
                                                                    <th>Qflow</th>
                                                                    <th>Identidad</th>
                                                                    <th>Contrato</th>
                                                                    <th>Comentario</th>
                                                                    <th>Fecha último Seguimiento</th>


                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                if (!empty($results2)) {
                                                                    foreach ($results2 as $row) { ?>
                                                                        <tr>
                                                                            <td><?php echo isset($row['QFlow']) ? htmlspecialchars($row['QFlow']) : 'No hay datos'; ?>
                                                                            </td>
                                                                            <td><?php echo isset($row['Identidad']) ? htmlspecialchars($row['Identidad']) : 'No hay datos'; ?>
                                                                            </td>
                                                                            <td><?php echo isset($row['Contrato']) ? htmlspecialchars($row['Contrato']) : 'No hay datos'; ?>
                                                                            </td>
                                                                            <td><?php echo isset($row['Comentario']) ? htmlspecialchars($row['Comentario']) : 'No hay datos'; ?>
                                                                            </td>
                                                                            <td><?php echo isset($row['FechaRegistroComentatio']) ? htmlspecialchars($row['FechaRegistroComentatio']) : 'No hay datos'; ?>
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
            <!-- ////////////////////////////////////////////////////////////////////////////-->

            <?php
            include_once "part/footer.php";
            include_once "part/js.php"; ?>
</body>

</html>