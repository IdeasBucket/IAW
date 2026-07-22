<?php
  require_once("bd.php");
  if (isset($_POST['user']) &&
      isset($_POST['password']) &&
      isset($_POST['name']) &&
      isset($_POST['email']) &&
      isset($_POST['email2']) ) {
        $userCheck = checkUserId($_POST['user']);
        $emailCheck = checkEmail($_POST['email']);
        if ($userCheck === DB_ERROR || $emailCheck === DB_ERROR) {
          //Error 6, error de base de datos al validar los datos
          header("location:create.php?error=6");
          exit;
        }elseif ($userCheck == -1) {
          //Error 2, el nombre de usuario ya existe
          header("location:create.php?error=2");
          exit;
        }elseif($emailCheck == -1){
          //Error 3, correo electrónico ya está registrado
          header("location:create.php?error=3");
          exit;
        }elseif($_POST['email'] != $_POST['email2']){
          //Error 4, los correos no coinciden
          header("location:create.php?error=4");
          exit;
        }else{
          $created = createUser($_POST['user'], $_POST['password'],
                                $_POST['name'], $_POST['email']);
          if ($created !== 0) {
            //Error 5, Error en la creación del usuario, inténtelo más tarde
            //Incluye tanto un fallo de la consulta (-1) como un error de BD.
            header("location:create.php?error=5");
            exit;
          }
          // Error 0, el usuario se ha creado correctamente
          //header("location:create.php?error=0");
          header("location:login.php");
          exit;
        }
  }else{
    // Error 1, falta rellenar algún campo
    header("location:create.php?error=1");
    exit;
  }

?>
