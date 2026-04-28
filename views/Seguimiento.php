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
                    <h3 class="content-header-title mb-0">Seguimiento</h3>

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
                                        include_once 'models/PerfilEnvioSeguimiento.php';

                                        foreach ($results as $row) {


                                        ?>
                                        <form enctype="multipart/form-data" method="post" action="promoseguimiento">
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
                                                                                <label for="palta">Código retail</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="CodRetail" name="CodRetail"
                                                                                    value="<?php echo $row['CodigoRetail']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>

                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="palta">Código
                                                                                    maestro</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="CodRetail" name="CodRetail"
                                                                                    value="<?php echo $row['CodigoMaestro']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>
                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="contrato"> Número Guia:
                                                                                </label>





                                                                                <input type="text" class="form-control"
                                                                                    id="random" name="random"
                                                                                    value="<?php echo $row['NueroGuia']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>


                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="id">Fecha de
                                                                                    Registro:</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="FechaRegistro"
                                                                                    name="FechaRegistro"
                                                                                    value="<?php echo $row['FechaRegistro']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>







                                                                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="RangoPeso">Rango Libras
                                                                                    enviadas:</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="RangoPeso" name="RangoPeso"
                                                                                    value="<?php echo $row['RangoPeso']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>


                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="nombre">Total Libras</label>
                                                                                <input type="number"
                                                                                    class="form-control"
                                                                                    name="TotalLibras" id="TotalLibras"
                                                                                    value="<?php echo $row['TotalLibras']; ?>"
                                                                                    readonly>

                                                                            </fieldset>
                                                                        </div>


                                                                        <!-- Estilo para los inputs -->
                                                                        <style>
                                                                        /* Centrar el texto dentro del input */
                                                                        #MontoLbs2,
                                                                        #tm,
                                                                        #TotalLbs,
                                                                        #Pr {
                                                                            text-align: center;
                                                                            font-size: 24px;
                                                                            color: #0aad26;
                                                                            width: 100%;
                                                                            padding: 4px;
                                                                            border: 1px solid #ccc;
                                                                            border-radius: 5px;
                                                                        }

                                                                        /* Cambiar el estilo al hacer foco en el input */
                                                                        #MontoLbs2:focus {
                                                                            border-color: #000000;
                                                                            outline: none;
                                                                        }
                                                                        </style>










                                                                        <!-- Input para mostrar el monto por Libra -->
                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="categoria">Monto por
                                                                                    LB:</label>


                                                                                <input type="text" name="MontoLbs2"
                                                                                    id="MontoLbs2"
                                                                                    value="<?php echo $row['MontoLbs']; ?>"
                                                                                    class="form-control" readonly>

                                                                            </fieldset>
                                                                        </div>




                                                                        <script>
                                                                        document.addEventListener("DOMContentLoaded",
                                                                            function() {
                                                                                function sumar() {
                                                                                    let num1 = parseFloat(document
                                                                                        .getElementById(
                                                                                            "MontoLbs2").value
                                                                                    ) || 0;
                                                                                    let num2 = parseFloat(document
                                                                                        .getElementById(
                                                                                            "TotalLibras").value
                                                                                    ) || 0;
                                                                                    document.getElementById("Pr")
                                                                                        .value = num1 * num2;
                                                                                }

                                                                                document.getElementById("MontoLbs2")
                                                                                    .addEventListener("input",
                                                                                        sumar);
                                                                                document.getElementById(
                                                                                        "TotalLibras")
                                                                                    .addEventListener("input",
                                                                                        sumar);
                                                                            });
                                                                        </script>





                                                                        <!-- Input para mostrar el Total Monto -->
                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="monto">Total monto
                                                                                    ($):</label>


                                                                                <input type="text" name="Pr" id="Pr"
                                                                                    value="<?php echo $row['TotalMonto']; ?>"
                                                                                    class="form-control" readonly>


                                                                            </fieldset>
                                                                        </div>


                                                                        <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="comentario">Descripción del
                                                                                    producto:</label>
                                                                                <textarea class="form-control"
                                                                                    id="descripcionProducto"
                                                                                    name="descripcionProducto" rows="3"
                                                                                    readonly><?php echo $row['DescripcionProducto']; ?></textarea>
                                                                            </fieldset>
                                                                        </div>
                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="sistema">Departamento de
                                                                                    envio</label>

                                                                                <input type="text" name="Pr" id=""
                                                                                    value="<?php echo $row['DepartamentoEnvio']; ?>"
                                                                                    class="form-control" readonly>
                                                                            </fieldset>
                                                                        </div>

                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="MunicipioDestino">Municipio
                                                                                    Destino:</label>
                                                                                <input type="text" id="MunicipioDestino"
                                                                                    name="MunicipioDestino"
                                                                                    class="form-control"
                                                                                    value="<?php echo $row['MunicipioDestino']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>

                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="CanalVenta">Identidad
                                                                                    (Envía):
                                                                                </label>
                                                                                <input type="text" id="IdentidadEnvia"
                                                                                    class="form-control"
                                                                                    name="IdentidadEnvia"
                                                                                    value="<?php echo $row['IdentidadEnvia']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>

                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="NombreEnvia">Nombre
                                                                                    (Envía)</label>
                                                                                <input type="text" id="NombreEnvia"
                                                                                    class="form-control"
                                                                                    name="NombreEnvia"
                                                                                    value="<?php echo $row['NombreEnvia']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>


                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="CelularEnvia">Celular
                                                                                    (Envía):</label>
                                                                                <input type="text" id="CelularEnvia"
                                                                                    class="form-control"
                                                                                    name="CelularEnvia"
                                                                                    value="<?php echo $row['CelularEnvia']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>



                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="IdentidadRecibe">Identidad
                                                                                    (Recibe):</label>
                                                                                <input type="text" id="IdentidadRecibe"
                                                                                    name="IdentidadRecibe"
                                                                                    class="form-control"
                                                                                    value="<?php echo $row['IndeitdadRecibe']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>




                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="NombreRecibe">Nombre
                                                                                    (Recibe):</label>
                                                                                <input type="text" id="NombreRecibe"
                                                                                    name="NombreRecibe"
                                                                                    class="form-control"
                                                                                    value="<?php echo $row['NombreRecibe']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>



                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="CelularRecibe">Celular
                                                                                    (Recibe):</label>
                                                                                <input type="text" id="CelularRecibe"
                                                                                    name="CelularRecibe"
                                                                                    class="form-control"
                                                                                    value="<?php echo $row['CelularRecibe']; ?>"
                                                                                    readonly>
                                                                            </fieldset>
                                                                        </div>





                                                                        <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="DireccionDestino">Dirección
                                                                                    destino:</label>
                                                                                <textarea class="form-control"
                                                                                    id="DireccionDestino"
                                                                                    name="DireccionDestino" rows="5"
                                                                                    readonly><?php echo utf8_decode(htmlspecialchars($row['DireccionDestino'])); ?></textarea>
                                                                            </fieldset>
                                                                        </div>

<?php if ($p == 'Administrador'): ?>

  <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
    <fieldset class="form-group">
        <label for="Tipificacion">Elige una opción</label>
        <select class="custom-select form-control-border" id="Tipificacion" name="Tipificacion" required>
            <option value="">Tipificación</option>
            <?php foreach ($results2 as $row2): ?>
                <option value="<?= htmlspecialchars($row2['NombrePromocion']) ?>"
                        data-porcentaje="<?= htmlspecialchars($row2['ProcentajePromocion']) ?>">
                    <?= htmlspecialchars($row2['NombrePromocion']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </fieldset>
</div>

<div class="col-xl-3 col-lg-6 col-md-12 mb-1">
    <fieldset class="form-group">
        <label for="porcen">% Descuento</label>
        <input type="text" id="porcen"
               name="porcen"
               class="form-control"
               value=""
               readonly>
    </fieldset>
</div>


<div class="col-xl-3 col-lg-6 col-md-12 mb-1">
    <fieldset class="form-group">
        <label for="descuentoTotal">Total descuento ($)</label>
        <input type="text" id="descuentoTotal"
               name="descuentoTotal"
               class="form-control"
               value=""
               readonly>
    </fieldset>
</div>

<!-- JS para actualizar el input -->
<script>
document.getElementById('Tipificacion').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const porcentaje = selected.getAttribute('data-porcentaje');
    document.getElementById('porcen').value = porcentaje || '';
});
</script>


<script>
function calcularDescuento() {
    const monto = parseFloat(document.getElementById('Pr').value) || 0;
    const porcentaje = parseFloat(document.getElementById('porcen').value) || 0;

    const descuento = monto * (porcentaje / 100);
    document.getElementById('descuentoTotal').value = descuento.toFixed(2);
}

// Llamar esta función cada vez que se actualice el porcentaje:
document.getElementById('Tipificacion').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const porcentaje = selected.getAttribute('data-porcentaje');
    document.getElementById('porcen').value = porcentaje || '';
    calcularDescuento();
});
</script>




    <?php endif; ?>


                                                                        <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label for="sistema">Elige una
                                                                                    opción</label>
                                                                                <select
                                                                                    class="custom-select form-control-border"
                                                                                    id="Tipificacion2"
                                                                                    name="Tipificacion2" required>
                                                                                    <option Value="">Tipificación
                                                                                    </option>
                                                                                    <option Value="En transito">En
                                                                                        transito
                                                                                    </option>
                                                                                    <option
                                                                                        Value="Paquete en oficina principal">
                                                                                        Paquete en oficina principal
                                                                                    </option>
                                                                                    <option
                                                                                        Value="Paquete en camino a destino">
                                                                                        Paquete en camino a destino
                                                                                    </option>
                                                                                    <option
                                                                                        Value="Paquete en oficinas de destino">
                                                                                        Paquete en oficinas de destino
                                                                                    </option>
                                                                                    <option Value="Paquete entregado">
                                                                                        Paquete entregado</option>


                                                                                </select>
                                                                            </fieldset>
                                                                        </div>

                                                                        <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                            <fieldset class="form-group">
                                                                                <label
                                                                                    for="Seguimiento">Seguimiento:</label>
                                                                                <textarea required class="form-control"
                                                                                    id="Seguimiento" name="Seguimiento"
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
                                                        <button type="submit" class="btn btn-primary">Guardar
                                                            Seguimiento<i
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