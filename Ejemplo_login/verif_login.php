<?php
  require_once("bd.php");
  require_once("helpers.php");
  if (isset($_POST['user']) &&
      isset($_POST['password'])) {
          switch (login($_POST['user'], $_POST['password'])) {
            case 0:
              //Todo correcto
              session_start();
              $_SESSION['user'] = $_POST['user'];
              redirect("index.php");
              break;
            case -1:
              //Error 2, Contraseña no válida
              redirect("login.php?error=2");
              break;
            case -2:
            //Error 3, Ususario no válido
            redirect("login.php?error=3");
              break;
          }
  }else{
    //Error 1, Hay que rellenar ambos campos
    redirect("login.php?error=1");
  }
?>
