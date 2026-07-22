<?php

//Constantes necesarias para la conexión de la BD.
//Se leen de variables de entorno para no dejar credenciales en el código.
//Los valores por defecto son solo para el entorno de desarrollo local.
define('SERVER_DB', getenv('DB_HOST') ?: '127.0.0.1');
define('USER_DB', getenv('DB_USER') ?: 'root');
define('PASS_DB', getenv('DB_PASS') ?: '');
define('NAME_DB', getenv('DB_NAME') ?: 'test');

function getConnection(){
  $db = mysqli_connect(SERVER_DB, USER_DB, PASS_DB, NAME_DB);
  if (!$db) {
    // No exponer detalles de la conexión al usuario final.
    error_log('Error de conexión a la base de datos: ' . mysqli_connect_error());
    return null;
  }
  return $db;
}

function login($user, $password){
  $db = getConnection();
  if (!$db) {
    return -2;
  }
  $stmt = mysqli_prepare($db, "SELECT password FROM usuarios WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "s", $user);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($password, $row['password'])) {
      //Todo correcto
      $return = 0;
    }else{
      //Contraseña no válida
      $return = -1;
    }
  }else{
    //Usuario no válido
    $return = -2;
  }
  mysqli_stmt_close($stmt);
  mysqli_close($db);

  return $return;
}

function createUser($user, $password, $name, $email){
  $db = getConnection();
  if (!$db) {
    return -1;
  }
  $hashpass = password_hash($password, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($db,
    "INSERT INTO usuarios (id, password, nombre, correo) VALUES(?, ?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "ssss", $user, $hashpass, $name, $email);
  $ok = mysqli_stmt_execute($stmt);
  if ($ok) {
    $return = 0;
  }else{
    //Se produjo un eror en la creación del usuario
    $return = -1;
  }
  mysqli_stmt_close($stmt);
  mysqli_close($db);

  return $return;
}

function checkUserId($user){
  $db = getConnection();
  if (!$db) {
    return 0;
  }
  $stmt = mysqli_prepare($db, "SELECT id FROM usuarios WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "s", $user);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  if($result && mysqli_num_rows($result) == 1){
    //El usuario ya existe
    $return = -1;
  }else{
    //El usuario no existe, todo correcto
    $return = 0;
  }
  mysqli_stmt_close($stmt);
  mysqli_close($db);

  return $return;
}

function checkEmail($email){
  $db = getConnection();
  if (!$db) {
    return 0;
  }
  $stmt = mysqli_prepare($db, "SELECT correo FROM usuarios WHERE correo = ?");
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  if($result && mysqli_num_rows($result) == 1){
    //El correo ya está registrado
    $return = -1;
  }else{
    //El usuario no existe, todo correcto
    $return = 0;
  }
  mysqli_stmt_close($stmt);
  mysqli_close($db);

  return $return;
}

?>
