<?php
$ruta = isset($_GET['ruta']) ? $_GET['ruta'] : 'CrearEnvioRetail';
//var_dump($_GET);

if ($ruta  == 'home') {
  require_once "controllers/home.controllers.php";
  $plantilla = new controladorhome();
  $plantilla->ctrhome();
} elseif ($ruta  == 'asignacion') {
  require_once "controllers/asignacion.controllers.php";
  $plantilla = new controladorasignacion();
  $plantilla->ctrasignacion();
} elseif ($ruta  == 'CreacionUsuario') {
  require_once "controllers/CreacionUsuario.controllers.php";
  $plantilla = new controladorCreacionUsuario();
  $plantilla->ctrCreacionUsuario();
} elseif ($ruta  == 'GuardarUser') {
  require_once "controllers/GuardarUsuario.controllers.php";
  $plantilla = new controladorSaveUsuario();
  $plantilla->ctrSaveUsuario();
} elseif ($ruta  == 'login') {
  require_once "controllers/login.controllers.php";
  $plantilla = new controladorLogin();
  $plantilla->ctrLogin();
} elseif ($ruta  == 'acceso') {
  require_once "controllers/acceso.controllers.php";
  $plantilla = new controladorAcceso();
  $plantilla->ctrAcceso();
} elseif ($ruta  == 'cerrar') {
  require_once "controllers/cerrar.controllers.php";
  $plantilla = new controladorcerrar();
  $plantilla->ctrcerrar();
} elseif ($ruta  == 'importdata') {
  require_once "controllers/ImportAltas.controllers.php";
  $plantilla = new controladorImport();
  $plantilla->ctrImport();
} elseif ($ruta  == 'importid') {
  require_once "controllers/ImportId.controllers.php";
  $plantilla = new controladorId();
  $plantilla->ctrId();
} elseif ($ruta  == 'importdepto') {
  require_once "controllers/ImportDepto.controllers.php";
  $plantilla = new controladorImportDepto();
  $plantilla->ctrImportDepto();
} elseif ($ruta  == 'importmuni') {
  require_once "controllers/ImportMuni.controllers.php";
  $plantilla = new controladorMuni();
  $plantilla->ctrMuni();
} elseif ($ruta  == 'importemail') {
  require_once "controllers/ImportEmail.controllers.php";
  $plantilla = new controladorImportEmail();
  $plantilla->ctrImportEmail();
} elseif ($ruta  == 'AltasHistoricas') {
  require_once "controllers/altasHistoricas.controllers.php";
  $plantilla = new controladorAltasHistoricas();
  $plantilla->ctrAltasHistoricas();
} elseif ($ruta  == 'ImportarAltasHistoricas') {
  require_once "controllers/ImportAltasHistoricas.controllers.php";
  $plantilla = new controladorImportAltasHistoricas();
  $plantilla->ctrImportAltasHistoricas();
} elseif ($ruta  == 'PerfilCliente') {
  require_once "controllers/PerfilClientes.controllers.php";
  $plantilla = new controladorPerfilClientes();
  $plantilla->ctrPerfilClientes();
} elseif ($ruta  == 'gestion') {
  require_once "controllers/Gestion.controllers.php";
  $plantilla = new controladorGestion();
  $plantilla->ctrGestion();
} elseif ($ruta  == 'Pendientes') {
  require_once "controllers/Pendientes.controllers.php";
  $plantilla = new controladorPendientes();
  $plantilla->ctrPendientes();
} elseif ($ruta  == 'SegundaGestion') {
  require_once "controllers/SegundaGestion.controllers.php";
  $plantilla = new controladorSegundaGestion();
  $plantilla->ctrSegundaGestion();
} elseif ($ruta  == 'RegistroQflow') {
  require_once "controllers/RegistroQflow.controlles.php";
  $plantilla = new controladorRegistroQflow();
  $plantilla->ctrRegistroQflow();
} elseif ($ruta  == 'GuardarQflow') {
  require_once "controllers/GuaradrQflow.controllers.php";
  $plantilla = new controladorCrearQflow();
  $plantilla->ctrCrearQflow();
} elseif ($ruta  == 'cpmovil') {
  require_once "controllers/cpmovil.controllers.php";
  $plantilla = new controladorCpMovil();
  $plantilla->ctrCpMovil();
} elseif ($ruta  == 'cpmoviltmk') {
  require_once "controllers/cpmoviltmk.controllers.php";
  $plantilla = new controladorCpMoviltmk();
  $plantilla->ctrCpMoviltmk();
} elseif ($ruta  == 'cpfijatmk') {
  require_once "controllers/cpfijatmk.controllers.php";
  $plantilla = new controladorCpfijatmk();
  $plantilla->ctrCpfijatmk();
} elseif ($ruta  == 'cpfija') {
  require_once "controllers/cpfija.controllers.php";
  $plantilla = new controladorCpFija();
  $plantilla->ctrCpFija();
} elseif ($ruta  == 'Comercial') {
  require_once "controllers/Comercial.controllers.php";
  $plantilla = new controladorComercial();
  $plantilla->ctrComercial();
} elseif ($ruta  == 'ReporteriaCobros') {
  require_once "controllers/Cobros.controllers.php";
  $plantilla = new controladorCobros();
  $plantilla->ctrCobros();
} elseif ($ruta  == 'BuscarQflow') {
  require_once "controllers/BuscarQflow.controllers.php";
  $plantilla = new controladorBuscarQflow();
  $plantilla->ctrBucarQflow();
} elseif ($ruta  == 'VerQflow') {
  require_once "controllers/VerQflow.controllers.php";
  $plantilla = new controladorVerQflow();
  $plantilla->ctrVerQflow();
} elseif ($ruta  == 'SeguimientoQflow') {
  require_once "controllers/SeguimientoQflow.controllers.php";
  $plantilla = new controladorSeguimientoQflow();
  $plantilla->ctrSeguimientoQflow();
} elseif ($ruta  == 'BuscarSeguimientoQflow') {
  require_once "controllers/BuscarSeguimientoQflow.controllers.php";
  $plantilla = new controladorBuscarSeguimientoQflow();
  $plantilla->ctrBuscarSeguimientoQflow();
} elseif ($ruta  == 'ActualizarQflow') {
  require_once "controllers/ActualizarQflow.controllers.php";
  $plantilla = new controladorActualizarQflow();
  $plantilla->ctrActualizarQflow();
} elseif ($ruta  == 'CambioContraseña') {
  require_once "controllers/CambioContrasenaUsuario.controllers.php";
  $plantilla = new controladorCambioContraseña();
  $plantilla->ctrCambioContraseña();
} elseif ($ruta  == 'ActualizacionContrasena') {
  require_once "controllers/ActualizarContrasena.controllers.php";
  $plantilla = new controladorActualizarContraseña();
  $plantilla->ctrActualizarContraseña();
} elseif ($ruta  == 'AltasArchivo') {
  require_once "controllers/AltasArchivo.controllers.php";
  $plantilla = new controladorAltasArchivo();
  $plantilla->ctrAltasArchivo();
} elseif ($ruta  == 'ImportarAltasArchivo') {
  require_once "controllers/ImportarAltasArchivo.controllers.php";
  $plantilla = new controladorImportarAltasArchivo();
  $plantilla->ctrImportarAltasArchivo();
} elseif ($ruta  == 'AltasRevision') {
  require_once "controllers/AltasRevision.controllers.php";
  $plantilla = new controladorAltasRevision();
  $plantilla->ctrAltasRevision();
} elseif ($ruta  == 'VerClienteArchivo') {
  require_once "controllers/VerClienteArchivo.controllers.php";
  $plantilla = new controladorVerClienteArchivo();
  $plantilla->ctrVerClienteArchivo();
} elseif ($ruta  == 'CrearRegistroArchivo') {
  require_once "controllers/CrearRegistroArchivo.controllers.php";
  $plantilla = new controladorCrearRegistroArchivo();
  $plantilla->ctrCrearRegistroArchivo();
} elseif ($ruta  == 'ReporteComisiones') {
  require_once "controllers/ReporteComisiones.controllers.php";
  $plantilla = new controladorReporteComisiones();
  $plantilla->ctrReporteComisiones();
} elseif ($ruta  == 'CrearEnvioRetail') {
  require_once "controllers/CrearEnvioRetailvista.controllers.php";
  $plantilla = new controladorCrearEnvioRetailvista();
  $plantilla->ctrCrearEnvioRetailvista();
} elseif ($ruta  == 'GuardarEnvioRetail') {
  require_once "controllers/CrearEnvioRetail.controllers.php";
  $plantilla = new controladorCrearEnvioRetail();
  $plantilla->ctrCrearEnvioRetail();
} elseif ($ruta  == 'UsuarioVendedor') {
  require_once "controllers/UsuarioVendedor.controllers.php";
  $plantilla = new controladorUsuarioVendedor();
  $plantilla->ctrUsuarioVendedor();
} elseif ($ruta  == 'GuardarVendedor') {
  require_once "controllers/GuardarVendedor.controllers.php";
  $plantilla = new controladorVendedor();
  $plantilla->ctrVendedor();
} elseif ($ruta  == 'BuscarEnviosActivos') {
  require_once "controllers/BuscarEnviosActivos.controllers.php";
  $plantilla = new controladorEnviosActivos();
  $plantilla->ctrEnviosActivos();
} elseif ($ruta  == 'factura') {
  require_once "controllers/Factura.controllers.php";
  $plantilla = new controladorfactura();
  $plantilla->ctrfactura();
} elseif ($ruta  == 'seguimiento') {
  require_once "controllers/seguimiento.controllers.php";
  $plantilla = new controladorSeguimiento();
  $plantilla->ctrSeguimiento();
} elseif ($ruta  == 'RegistroProductos') {
  require_once "controllers/RegistrosProductos.controllers.php";
  $plantilla = new controladorRegistroProductos();
  $plantilla->ctrRegistroProductos();
} elseif ($ruta  == 'guardarproducto') {
  require_once "controllers/guardarproducto.controllers.php";
  $plantilla = new controladorGuardarProducto();
  $plantilla->ctrGuardarProducto();
} elseif ($ruta  == 'promociones') {
  require_once "controllers/Promociones.controllers.php";
  $plantilla = new controladorPromociones();
  $plantilla->ctrPromociones();
} elseif ($ruta  == 'guardarpromocion') {
  require_once "controllers/GuardarPromo.controllers.php";
  $plantilla = new controladorGuardarPromo();
  $plantilla->ctrGuardarPromo();
} elseif ($ruta  == 'VerPromo') {
  require_once "controllers/Verpromo.controllers.php";
  $plantilla = new controladorVerPromo();
  $plantilla->ctrVerPromo();
} elseif ($ruta  == 'Editarpromocion') {
  require_once "controllers/EditarPromocion.controllers.php";
  $plantilla = new controladorEditarPromocion();
  $plantilla->ctrEditarPromocion();
} elseif ($ruta  == 'clientes') {
  require_once "controllers/Clientes.controllers.php";
  $plantilla = new controladorClientes();
  $plantilla->ctrClientes();
} elseif ($ruta  == 'CrearCliente') {
  require_once "controllers/GuardarCliente.controllers.php";
  $plantilla = new controladorGuardarCliente();
  $plantilla->ctrGuardarCliente();
} elseif ($ruta  == 'techo') {
  require_once "controllers/techo.controllers.php";
  $plantilla = new controladorTecho();
  $plantilla->ctrTecho();
} elseif ($ruta  == 'CrearTecho') {
  require_once "controllers/CrearTecho.controllers.php";
  $plantilla = new controladorCrearTecho();
  $plantilla->ctrCrearTecho();
} elseif ($ruta  == 'GuardarTecho') {
  require_once "controllers/GuardarTecho.controllers.php";
  $plantilla = new controladorGuardarTecho();
  $plantilla->ctrGuardarTecho();
} elseif ($ruta  == 'techosasignados') {
  require_once "controllers/ListarTechos.controllers.php";
  $plantilla = new controladorListarTechos();
  $plantilla->ctrListarTechos();
} elseif ($ruta  == 'vendedor') {
  require_once "controllers/VendedorHome.controllers.php";
  $plantilla = new controladorVendedorHome();
  $plantilla->ctrVendedorHome();
} elseif ($ruta  == 'repoteventas') {
  require_once "controllers/ReproteVentas.controllers.php";
  $plantilla = new controladorReporteVentas();
  $plantilla->ctrReporteVentas();
} elseif ($ruta  == 'generarventas') {
  require_once "controllers/generarventas.controllers.php";
  $plantilla = new controladorGenerarVentas();
  $plantilla->ctrGenerarVentas();
} elseif ($ruta  == 'techovventas') {
  require_once "controllers/TechoVventas.controllers.php";
  $plantilla = new controladorTechoVventas();
  $plantilla->ctrTechoVventas();
} elseif ($ruta  == 'promoseguimiento') {
  require_once "controllers/PromoSeguimiento.controllers.php";
  $plantilla = new controladorPromoSeguimiento();
  $plantilla->ctrPromoSeguimiento();
} elseif ($ruta  == 'CambioUserC') {
  require_once "controllers/Cambiouser.controllers.php";
  $plantilla = new controladorCambioUserC();
  $plantilla->ctrCambioUserC();
} elseif ($ruta  == 'PerfilUsurios') {
  require_once "controllers/PerfilUsuario.controllers.php";
  $plantilla = new controladorPerfilUsuario();
  $plantilla->ctrPerfilUsuario();
} elseif ($ruta  == 'VerPerfil') {
  require_once "controllers/VerPerfil.controllers.php";
  $plantilla = new controladorVerPerfil();
  $plantilla->ctrVerPerfil();
} elseif ($ruta  == 'GuardarPerfilCliente') {
  require_once "controllers/GuardarPerfilCliente.controllers.php";
  $plantilla = new controladorGuardarPerfilCliente();
  $plantilla->ctrGuardarPerfilCliente();
} elseif ($ruta  == 'retailcrear') {
  require_once "controllers/RetailCrear.controllers.php";
  $plantilla = new controladorRetailCrear();
  $plantilla->ctrRetailCrear();
}
else {
  require_once "controllers/error.controllers.php";
  $plantilla = new controladorError();
  $plantilla->ctrError();
}