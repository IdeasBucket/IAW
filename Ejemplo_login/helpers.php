<?php

//Redirige el navegador a la ubicación indicada
function redirect($location){
  header("location:" . $location);
}

//Muestra el mensaje asociado al código de error recibido por GET
function renderError(array $messages){
  if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    echo "<h2>" . $messages[$_GET['error']] . "</h2>";
  }
}

?>
