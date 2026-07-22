<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Iniciar sesión</title>
  </head>
  <body>
    <?php
      require_once("helpers.php");
      renderError([
        0 => "Inicio de sesión correcto",
        1 => "Rellene usuario y contraseña",
        2 => "Contrseña no válida",
        3 => "Nombre de usuario no válido",
        4 => "Inicie sesión antes de entrar",
      ]);
    ?>
    <p>Introduzca nombre de usuario y contraseña</p>
    <form action="verif_login.php" method="post">
      <?php
      if (isset($_SESSION['user'])) {
        echo '<p>Usuario: <input type="text" name="user" value="' .
              $_SESSION['user'] . '"></p>';
      }else {
        echo '<p>Usuario: <input type="text" name="user" value=""></p>';
      }
      ?>
      <p>Contraseña: <input type="password" name="password" value=""></p>
      <input type="submit" name="send" value="Iniciar sesión">
    </form>
  </body>
</html>
