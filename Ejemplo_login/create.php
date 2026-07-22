<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Crear usuario</title>
  </head>
  <body>
    <?php
      require_once("helpers.php");
      renderError([
        0 => "Usuario creado correctamente",
        1 => "Rellene todos los campos",
        2 => "El nombre de usuario ya existe",
        3 => "El correo electrónico ya está registrado",
        4 => "Los correos no coinciden",
        5 => "Error al crear el usuario, inténtelo de nuevo",
      ]);
    ?>
    <form action="verif_create.php" method="post">
      <p>ID usuario: <input type="text" name="user"></p>
      <p>Contraseña: <input type="password" name="password"></p>
      <p>Nombre: <input type="text" name="name"></p>
      <p>Correo electrónico: <input type="text" name="email"></p>
      <p>Repita correo: <input type="text" name="email2"></p>
      <p><input type="submit" name="crear" value="Crear usuario">
          <input type="reset" name="borrar" value="Borrar datos"></p>
    </form>
  </body>
</html>
