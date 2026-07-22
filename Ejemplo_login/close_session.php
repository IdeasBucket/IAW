<?php

  require_once("helpers.php");
  session_start();
  unset($_SESSION);
  session_destroy();
  redirect("login.php");
?>
