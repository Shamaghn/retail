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
                    <h3 class="content-header-title mb-0">Registro de Productos</h3>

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
                                            <form enctype="multipart/form-data" method="post" action="guardarproducto">
                                                <section class="basic-elements">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h4 class="card-title">Agregar nuevo producto</h4>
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
                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="palta">Código
                                                                                        maestro</label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="CodMaestro" name="CodMaestro"
                                                                                        value="<?php echo $m ?>" readonly>
                                                                                </fieldset>
                                                                            </div>
                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="contrato"> Nombre Producto:
                                                                                    </label>
                                                                                    <input type="text" class="form-control"
                                                                                        id="NombreProducto"
                                                                                        name="NombreProducto" value="">
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="id">Precio Venta:</label>
                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        id="PrecioVenta" name="PrecioVenta">
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="id">Precio Compra:</label>
                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        id="PrecioCompra"
                                                                                        name="PrecioCompra">
                                                                                </fieldset>
                                                                            </div>






                                                                            <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label
                                                                                        for="IdCliente">Categoría:</label>
                                                                                    <select
                                                                                        class="custom-select form-control-border"
                                                                                        id="Categoria" name="Categoria"
                                                                                        required>
                                                                                        <option value="">Elegir categoría
                                                                                        </option>
                                                                                        <option value="Bocadillos">
                                                                                            Bocadillos</option>
                                                                                        <option value="Golosinas">Golosinas
                                                                                        </option>
                                                                                        <option value="Panaderia">Panaderia
                                                                                        </option>
                                                                                        <option value="Refrescos">Refrescos
                                                                                        </option>


                                                                                    </select>
                                                                                </fieldset>
                                                                            </div>


                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="nombre">Peso (g):</label>
                                                                                    <input type="number"
                                                                                        class="form-control" name="Peso"
                                                                                        id="Peso">


                                                                                </fieldset>
                                                                            </div>

                                                                            <div class="col-xl-3 col-lg-6 col-md-12 mb-1">
                                                                                <fieldset class="form-group">
                                                                                    <label for="categoria">Stock</label>


                                                                                    <input type="number" name="Stock"
                                                                                        id="Stock" value=""
                                                                                        class="form-control">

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
                                                            <button type="submit" class="btn btn-primary">Guardar Producto
                                                                <i class="ft-thumbs-up position-right"></i></button>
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



                <section id="configuration">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">

                                        <?php


                                        try {
                                            if (isset($results2) && count($results2) > 0) {
                                        ?>

                                                <table class="table table-striped table-bordered zero-configuration">
                                                    <thead>
                                                        <tr>
                                                            <th>Código Retail</th>
                                                            <th>Código Maestro</th>
                                                            <th>Producto</th>
                                                            <th>Precio de venta</th>
                                                            <th>Stock</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        if (!empty($results2) && is_array($results2)) {
                                                            foreach ($results2 as $row) {
                                                        ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo isset($row['CodigoRetail']) ? htmlspecialchars($row['CodigoRetail']) : 'No hay datos'; ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php echo isset($row['CodigoMaestro']) ? htmlspecialchars($row['CodigoMaestro']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row['NombreProducto']) ? htmlspecialchars($row['NombreProducto']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row['PrecioVenta']) ? htmlspecialchars($row['PrecioVenta']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row['Stock']) ? htmlspecialchars($row['Stock']) : 'No hay datos'; ?>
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
                                                                                <form method="POST" action="seguimiento">
                                                                                    <input type="hidden" name="seguimiento"
                                                                                        value="<?php echo htmlspecialchars($row['CodigoRetail']); ?>">
                                                                                    <button type="submit" class="dropdown-item">Dar
                                                                                        seguimiento</button>
                                                                                </form>
                                                                                <form method="POST" target="_blank" action="factura">
                                                                                    <input type="hidden" name="factura"
                                                                                        value="<?php echo htmlspecialchars($row['CodigoRetail']); ?>">
                                                                                    <button type="submit" class="dropdown-item">Imprimir
                                                                                        factura</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                        <?php
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='6'>No se encontraron productos</td></tr>";
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>

                                        <?php
                                            } else {
                                                echo "<p>No hay productos disponibles.</p>";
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