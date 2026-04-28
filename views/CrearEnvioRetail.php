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
                    <h3 class="content-header-title mb-0">Formulario de envío</h3>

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
                                            <form enctype="multipart/form-data" method="post" action="GuardarEnvioRetail">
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
                                                                                        value="<?php echo $c ?>" readonly>
                                                                                        <input type="text" class="form-control"
                                                                                        id="CodRetail2" name="CodRetail2"
                                                                                        value="<?php echo $c ?>"  style="display: none;">
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="palta">Código
                                                                                        maestro</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="CodRetail" name="CodRetail"
                                                                                        value="<?php echo $m ?>" readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="contrato"> Número Guia:
                                                                                    </label>


                                                                                    <?php
                                                                                    // Definir la función antes de llamarla
                                                                                    function generarNumeroSerie2($longitud = 2)
                                                                                    {
                                                                                        $caracteres = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                                                                                        $numeroSerie = '';

                                                                                        for ($i = 0; $i < $longitud; $i++) {
                                                                                            $numeroSerie .= $caracteres[rand(0, strlen($caracteres) - 1)];
                                                                                        }

                                                                                        return $numeroSerie;
                                                                                    }

                                                                                    // Generar el valor antes de mostrar el input
                                                                                    $fechaActual = date("Ymd-"); // Formato de fecha sin guiones
                                                                                    $numeroSerie = generarNumeroSerie2();
                                                                                    $serieCompleta = $fechaActual . $numeroSerie;
                                                                                    ?>


                                                                                    <input type="text" class="form-control"
                                                                                        id="random" name="random"
                                                                                        value="<?php echo htmlspecialchars($serieCompleta); ?>"
                                                                                        readonly>
                                                                                </fieldset>
                                                                            </div>



<div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="id">Fecha de
                                                                                        Registro:</label>
                                                                                    <input type="date" class="form-control"
                                                                                        id="FechaRegistro"
                                                                                        name="FechaRegistro">
                                                                                </fieldset>
                                                                            </div>

                                                                  


<script>
document.addEventListener("DOMContentLoaded", function () {

    function montoExpress(lbs) {
        if (!lbs || lbs <= 0 || isNaN(lbs)) return 0;
        if (lbs <= 1) return 3996;
        if (lbs <= 2) return 4212/2;
          if (lbs <= 3) return 4428/3;
            if (lbs <= 4) return 4725/4;
        if (lbs <= 5) return 5076/5;
          if (lbs <= 6) return 5292/6;
            if (lbs <= 7) return 5535/7;
              if (lbs <= 8) return 5886/8;
                if (lbs <= 9) return 6156/9;
        if (lbs <= 10) return 6399/10;
          if (lbs <= 11) return 6480/11;
            if (lbs <= 12) return 6696/12;
              if (lbs <= 13) return 6399/13;
                if (lbs <= 14) return 6966/14;  
                    if (lbs <= 15) return 7101/15;
                        if (lbs <= 16) return 7803/16;
                                if (lbs <= 17) return 7938/17;
                                if (lbs <= 18) return 8073/18;
                                    if (lbs <= 19) return 8208/19;
                                    if (lbs <= 20) return 8478/20;
                                        if (lbs <= 21) return 8613/21;
                                        if (lbs <= 22) return 8748/22;
                                            if (lbs <= 23) return 8883/23;
                                            if (lbs <= 24) return 8964/24;
                                                if (lbs <= 25) return 9072/25;
                                                if (lbs <= 26) return 9153/26;
                                                    if (lbs <= 27) return 9288/27;
                                                    if (lbs <= 28) return 9396/28;
                                                        if (lbs <= 29) return 9477/29;
                            return 9477;
    }

    function montoEstandar(lbs) {
        if (!lbs || lbs <= 0 || isNaN(lbs)) return 0;
           if (lbs >= 1 && lbs <= 1.99) return 2200;
          if (lbs >= 2 && lbs <= 2.99) return 2510/2;
            if (lbs >= 3 && lbs <= 3.99) return 2664/3;
              if (lbs >= 4 && lbs <= 4.99) return 2872/4;
              if (lbs >= 5 && lbs <= 5.99) return 3450/5;
                if (lbs >= 6 && lbs <= 6.99) return 3538/6;
                 if (lbs >= 7 && lbs <= 7.99) return 3796/7;
                  if (lbs >= 8 && lbs <= 8.99) return 4004/8;
                   if (lbs >= 9 && lbs <= 9.99) return 4212/9;
                   if (lbs >= 10 && lbs <= 10.99) return 4420/10;
        if (lbs >= 11 && lbs <= 15) return 297;
        if (lbs >= 16 && lbs <= 19) return 283.5;
        if (lbs >= 20 && lbs <= 24) return 270;
        if (lbs >= 25 && lbs <= 29) return 256.5;
        if (lbs >= 30 && lbs <= 34) return 243;
        if (lbs >= 35 && lbs <= 49) return 216;
        if (lbs >= 50) return 202.5;
        return 0;
    }

    function descuentoPorVolumen(lbs) {
        if (lbs >= 2260) return 0.15;
        if (lbs >= 2240) return 0.10;
        if (lbs >= 2220) return 0.05;
        return 0;
    }

    function promocionCliente(lbs, tipo) {
        if (tipo === "Estandar") {
            if (lbs >= 2250) return 0.10;
            if (lbs >= 2230) return 0.05;
        }
        return 0;
    }

    function calcular() {
        let lbs = parseFloat(document.getElementById("TotalLibras").value);
        let tipo = document.getElementById("Cliente").value;

        let badge = document.getElementById("badgePromo");
        let detalle = document.getElementById("detalleDescuento");

        badge.style.display = "none";
        detalle.innerHTML = "";

        if (!lbs || lbs <= 0 || isNaN(lbs) || !tipo) {
            document.getElementById("MontoLbs2").value = "0.00";
            document.getElementById("Pr").value = "0.00";
            return;
        }

        let precioLb = (tipo === "Express")
            ? montoExpress(lbs)
            : montoEstandar(lbs);

        let subtotal = lbs * precioLb;

        let descVol = descuentoPorVolumen(lbs);
        let descPromo = promocionCliente(lbs, tipo);

        let descuentoTotal = descVol + descPromo;
        let montoDescuento = subtotal * descuentoTotal;
        let totalFinal = subtotal - montoDescuento;

        // Mostrar valores
        document.getElementById("MontoLbs2").value = precioLb.toFixed(2);
        document.getElementById("Pr").value = totalFinal.toFixed(2);

        // Mostrar detalle
        let mensajes = [];

        if (descVol > 0) {
            mensajes.push(`✔ Descuento por volumen: ${descVol * 100}%`);
        }

        if (descPromo > 0) {
            mensajes.push(`🎁 Promoción ${tipo}: ${descPromo * 100}%`);
        }

        if (mensajes.length > 0) {
            badge.style.display = "inline-block";
            detalle.innerHTML = `
                <strong>Descuento aplicado:</strong><br>
                ${mensajes.join("<br>")}
                <br><strong>Total descontado:</strong> L. ${montoDescuento.toFixed(2)}
            `;
        }
    }

    document.getElementById("TotalLibras").addEventListener("input", calcular);
    document.getElementById("Cliente").addEventListener("change", calcular);

});
</script>





                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="nombre">Total Libras</label>
                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        name="TotalLibras" id="TotalLibras">

                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        id="TotalLibras2" hidden>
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
                                                                                        id="MontoLbs2" value=""
                                                                                        class="form-control" readonly>
                                                                                    <input type="text" name="TotalLbs"
                                                                                        id="TotalLbs" value=""
                                                                                        class="form-control" hidden>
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
                                                                                        Lps:</label>


                                                                                    <input type="text" name="Pr" id="Pr"
                                                                                        value="" class="form-control"
                                                                                        readonly>
                                                                                    <input type="text" name="tm" id="tm"
                                                                                        class="form-control" hidden>
                                                                                    <input type="text" name="TotalMonto"
                                                                                        id="TotalMonto" class="form-control"
                                                                                        hidden>
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Operador">Operador Logístico</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="Operador"
                                                                                        name="Operador" required>
                                                                                        <option Value="">Seleccione un Operador
                                                                                        </option>
                                                                                        <option Value="PGHN">PGHN
                                                                                        </option>
                                                                                        <option Value="Zoe-Logistic">Zoe-Logistic
                                                                                       
                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>




                                                                            
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Banco">Método de pago</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="MetodoPago"
                                                                                        name="MetodoPago" required>
                                                                                        <option Value="">Seleccione un Metodo de pago
                                                                                        </option>
                                                                                        <option Value="Transferencia">Transferencia
                                                                                        </option>
                                                                                        <option Value="Deposito">Depósito
                                                                                        </option>
                                                                                        <option Value="Bpago">Botón de pago
                                                                                        </option>
                                                                                        <option Value="Efectivo">Efectivo
                                                                                        </option>
                                                                                        <option Value="POS">POS
                                                                                        </option>
                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>



                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Banco">Banco</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="Banco"
                                                                                        name="Banco">
                                                                                        <option Value="">Seleccione
                                                                                        </option>
                                                                                        <option Value="Atlántida">Banco Atlántida
                                                                                        </option>
                                                                                        <option Value="Occidente">Banco Occidente
                                                                                        </option>
                                                                                        <option Value="BAC">BAC
                                                                                        </option>
                                                                                        <option Value="Ficohsa">Ficohsa
                                                                                        </option>
                                                                                        <option Value="Banpais">Banpaís
                                                                                        </option>
                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>


   <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="TipoCliente">Cliente:</label>
                                                                                    <input type="text" id="TipoCliente"
                                                                                        name="TipoCliente"
                                                                                        class="form-control"ñ
                                                                                        style="color: green;"
                                                                                        readonly
                                                                                        >
                                                                                </fieldset>
                                                                            </div>



                                                                            
           <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="Banco">Tipo de cliente</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="Cliente"
                                                                                        name="Cliente" required>
                                                                                        <option Value="">Seleccione
                                                                                        </option>
                                                                                        <option Value="Estandar">Estandar
                                                                                        </option>
                                                                                        <option Value="Express">Express
                                                                                        </option>
                                                                
                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>
                                                                           
       <div class="col-xl-2 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
<div class="col-xl-12 mb-1 text-center">
    <span id="badgePromo" class="badge badge-success" style="display:none; font-size:14px;">
        🎉 Promoción aplicada
    </span>
</div>

<div class="col-xl-12 mb-1">
    <small id="detalleDescuento" class="text-success"></small>
</div>
 </fieldset>
                                                                            </div>
                                                                            


                                                                            <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="comentario">Descripción del
                                                                                        producto:</label>
                                                                                    <textarea class="form-control"
                                                                                        id="descripcionProducto"
                                                                                        name="descripcionProducto"
                                                                                        rows="3"></textarea>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="sistema">Departamento de
                                                                                        envio</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="DeptpDestino"
                                                                                        name="DeptpDestino" required>
                                                                                        <option Value="">Departamento
                                                                                        </option>
                                                                                        <option Value="Atlantida">Atlantida
                                                                                        </option>
                                                                                        <option Value="Choluteca">Choluteca
                                                                                        </option>
                                                                                        <option Value="Colon">Colon
                                                                                        </option>
                                                                                        <option Value="Comayagua">Comayagua
                                                                                        </option>
                                                                                        <option Value="Copan">Copan</option>
                                                                                        <option Value="Cortes">Cortes
                                                                                        </option>
                                                                                        <option Value="El Paraiso">El
                                                                                            Paraiso </option>
                                                                                        <option Value="Francisco Morazan">
                                                                                            Francisco Morazan </option>
                                                                                        <option Value="Gracias a Dios">
                                                                                            Gracias a Dios</option>
                                                                                        <option Value="Intibuca">Intibuca
                                                                                        </option>
                                                                                        <option Value="Islas de la Bahia">
                                                                                            Islas de la Bahia</option>
                                                                                        <option Value="La Paz">La Paz
                                                                                        </option>
                                                                                        <option Value="Lempira">Lempira
                                                                                        </option>
                                                                                        <option Value="Ocotepeque">
                                                                                            Ocotepeque</option>
                                                                                        <option Value="Olancho">Olancho
                                                                                        </option>
                                                                                        <option Value="Santa Barbara">Santa
                                                                                            Barbara</option>
                                                                                        <option Value="Valle">Valle</option>
                                                                                        <option Value="Yoro">Yoro</option>
                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="MunicipioDestino">Municipio
                                                                                        Destino:</label>
                                                                                    <input type="text" id="MunicipioDestino"
                                                                                        name="MunicipioDestino"
                                                                                        class="form-control">
                                                                                </fieldset>
                                                                            </div>

                                                                     <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
  <fieldset class="form-group">
    <label for="IdentidadEnvia">Identidad (Envía):</label>
    <input type="text" id="IdentidadEnvia" class="form-control" name="IdentidadEnvia">
    <small id="clienteStatus" class="form-text text-muted"></small>
  </fieldset>
</div>


<script>
document.getElementById('IdentidadEnvia').addEventListener('input', function () {
  let identidad = this.value;

  if (identidad.length >= 5) {
    fetch('models/BuscarCliente.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'IdentidadEnvia=' + encodeURIComponent(identidad)
    })
    .then(response => response.text())
    .then(data => {
      document.querySelector('input[name="TipoCliente"]').value = data;
    });
  } else {
    document.querySelector('input[name="TipoCliente"]').value = '';
  }
});

</script>



                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="NombreEnvia">Nombre
                                                                                        (Envía)</label>
                                                                                    <input type="text" id="NombreEnvia"
                                                                                        class="form-control"
                                                                                        name="NombreEnvia">
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="CelularEnvia">Celular
                                                                                        (Envía):</label>
                                                                                    <input type="text" id="CelularEnvia"
                                                                                        class="form-control"
                                                                                        name="CelularEnvia">
                                                                                </fieldset>
                                                                            </div>




                                                                            <div class="col-xl-6 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="NombreRecibe">Nombre
                                                                                        (Recibe):</label>
                                                                                    <input type="text" id="NombreRecibe"
                                                                                        name="NombreRecibe"
                                                                                        class="form-control">
                                                                                </fieldset>
                                                                            </div>



                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="CelularRecibe">Celular
                                                                                        (Recibe):</label>
                                                                                    <input type="text" id="CelularRecibe"
                                                                                        name="CelularRecibe"
                                                                                        class="form-control">
                                                                                </fieldset>
                                                                            </div>





                                                                            <div class="col-xl-12 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="DireccionDestino">Dirección
                                                                                        destino:</label>
                                                                                    <textarea class="form-control"
                                                                                        id="DireccionDestino"
                                                                                        name="DireccionDestino"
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