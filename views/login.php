<!DOCTYPE html>
<html lang="en">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MULTIBOX | RETAIL PRO</title>
<link rel="stylesheet" href="part/CssLogin.css">

</head>

<body>



    <div class="container">
        <div class="left">
            <img src="asset/img/LogoNuevo.png" width="1200">

        </div>
        <div class="right">
            <div class="login-form">
                <h2>ACCESO</h2>
                <form action="acceso" method="post">
                    <div class="form-group">
                        <label for="username">Usuario:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit">Entrar</button>
                </form>
                <div class="options">
                    <a href="forgot-password.php">Olvide mi contraseña?</a>
                    <a href="">Solicitar Acceso</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>