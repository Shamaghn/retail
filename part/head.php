<script>
let timeout;

function resetTimeout() {
    clearTimeout(timeout);
    // Establece un nuevo temporizador de 10 minutos (600000 milisegundos)
    timeout = setTimeout(() => {
        window.location.href = 'cerrar'; // Redirige a la página de cierre de sesión
    }, 600000); // 10 minutos en milisegundos
}

// Reinicia el temporizador cuando el usuario interactúe con la página
window.onload = resetTimeout;
document.onmousemove = resetTimeout;
document.onkeypress = resetTimeout;
document.onscroll = resetTimeout;
</script>



<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Sisretail">
    <meta name="keywords" content="Sisretail">
    <meta name="author" content="David Valeriano">
    <title>MultiBox</title>
    <link rel="apple-touch-icon" href="../asset/img/img.png">
    <link rel="shortcut icon" type="image/x-icon" href="../asset/img/img.png">
    <link
        href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i%7COpen+Sans:300,300i,400,400i,600,600i,700,700i"
        rel="stylesheet">
    <!-- BEGIN VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/vendors.css">
    <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/charts/jquery-jvectormap-2.0.3.css">
    <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/charts/morris.css">
    <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/extensions/unslider.css">
    <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/weather-icons/climacons.min.css">
    <!-- END VENDOR CSS-->
    <!-- BEGIN STACK CSS-->
    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/app.css">
    <!-- END STACK CSS-->
    <!-- BEGIN Page Level CSS-->
    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/core/colors/palette-gradient.css">

    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/pages/timeline.css">
    <!-- link(rel='stylesheet', type='text/css', href=app_assets_path+'/css'+rtl+'/pages/users.css')-->
    <!-- END Page Level CSS-->
    <!-- BEGIN Custom CSS-->
    <link rel="stylesheet" type="text/css" href="asset/assets/css/style.css">
    <!-- END Custom CSS-->


    <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/pickers/daterange/daterangepicker.css">
  <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/pickers/datetime/bootstrap-datetimepicker.css">
  <link rel="stylesheet" type="text/css" href="asset/app-assets/vendors/css/pickers/pickadate/pickadate.css">



    <link rel="stylesheet" type="text/css" href="asset/app-assets/css/core/menu/menu-types/vertical-menu.css">
  <link rel="stylesheet" type="text/css" href="asset/app-assets/css/plugins/pickers/daterange/daterange.css">
</head>


 <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Empuja el estado actual al historial para manipularlo
            window.history.pushState(null, "", window.location.href);
            
            // Detecta el evento de popstate para evitar la navegación hacia atrás
            window.onpopstate = function() {
                window.history.pushState(null, "", window.location.href);
            };
        });
    </script>