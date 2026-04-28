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
                                    <h4 class="card-title" id="horz-layout-basic">Creación de Clientes</h4>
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
                                        <form class="form form-horizontal" method="post" action="CrearCliente">
                                            <div class="form-body">
                                                <h4 class="form-section"><i class="ft-user"></i> Información del Cliente
                                                </h4>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Identidad:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="id" class="form-control"
                                                            placeholder="id del Cliente" name="id">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Nombre del cliente:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Nombre" class="form-control"
                                                            placeholder="Nombre de Cliente" name="Nombre">
                                                    </div>
                                                </div>

                                         
  <div class="form-group row">
                                                    <label class="col-md-3 label-control" for="projectinput1">Teléfono:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Telefono" class="form-control"
                                                            placeholder="Telefono de Cliente" name="Telefono">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="Perfil">Departamento</label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" id="Departamento"
                                                            name="Departamento">
                                                            <option Value="">Elegir departamento</option>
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
                                                        for="projectinput1">Municipio:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Municipio" class="form-control"
                                                            placeholder="Municipio" name="Municipio">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput1">Dirección:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="Direccion" class="form-control"
                                                            placeholder="Dirección" name="Direccion">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-md-3 label-control"
                                                        for="projectinput3">E-mail:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" id="email" class="form-control"
                                                            placeholder="Correo Electrónico" name="email">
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


                
                <section id="configuration">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">

                                        <?php

include_once 'models/CargarClientes.php';
                                        try {
                                            if (isset($results2) && count($results2) > 0) {
                                        ?>

                                                <table class="table table-striped table-bordered zero-configuration">
                                                    <thead>
                                                        <tr>
                                                           
                                               
                                                            <th>Identidad</th>
                                                            <th>Cliente</th>
                                                            <th>Departamento</th>
                                                            <th>Dirección</th>
                                                             <th>Municipio</th>
                                                            <th>Teléfono</th>
                                                         
                                                   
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
                                                                        <?php echo isset($row['Identidad']) ? htmlspecialchars($row['Identidad']) : 'No hay datos'; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php echo isset($row['NombreCliente']) ? htmlspecialchars($row['NombreCliente']) : 'No hay datos'; ?>
                                                                    </td>
                                                           

                                                                    <td>
                                                                        <?php echo isset($row['Departamento']) ? htmlspecialchars($row['Departamento']) : 'No hay datos'; ?>
                                                                    </td>
                                                                           <td>
                                                                        <?php echo isset($row['Municipio']) ? htmlspecialchars($row['Municipio']) : 'No hay datos'; ?>
                                                                    </td>
                                                                           <td>
                                                                        <?php echo isset($row['Direccion']) ? htmlspecialchars($row['Direccion']) : 'No hay datos'; ?>
                                                                    </td>
                                                                           <td>
                                                                        <?php echo isset($row['Telefono']) ? htmlspecialchars($row['Telefono']) : 'No hay datos'; ?>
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
                                                                                        value="<?php echo htmlspecialchars($row['contador']); ?>">
                                                                                    <button type="submit" class="dropdown-item">Editar</button>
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