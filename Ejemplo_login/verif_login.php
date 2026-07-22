<?php
  require_once("bd.php");
  if (isset($_POST['user']) &&
      isset($_POST['password'])) {
          switch (login($_POST['user'], $_POST['password'])) {
            case 0:
              //Todo correcto
              session_start();
              $_SESSION['user'] = $_POST['user'];
              header("location:index.php");
              exit;
            case -1:
              //Error 2, Contraseña no válida
              header("location:login.php?error=2");
              exit;
            case -2:
              //Error 3, Ususario no válido
              header("location:login.php?error=3");
              exit;
            case DB_ERROR:
            default:
              //Error 5, error de base de datos u código inesperado
              header("location:login.php?error=5");
              exit;
          }
  }else{
    //Error 1, Hay que rellenar ambos campos
    header("location:login.php?error=1");
    exit;
  }
?>
