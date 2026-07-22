<?php

//Constantes necesarias para la conexión de la BD
define('SERVER_DB', '127.0.0.1');
define('USER_DB', 'root');
define('PASS_DB', '');
define('NAME_DB', 'test');

//Código de error devuelto cuando falla la conexión o una consulta a la BD.
//Se mantiene separado de los códigos de negocio (-1, -2) para no confundir
//un fallo de infraestructura con un resultado válido.
define('DB_ERROR', -3);

//Abre una conexión con la BD. Devuelve el objeto mysqli o false si falla,
//registrando el motivo real en el log del servidor en lugar de ignorarlo.
function connectDb(){
  $db = mysqli_connect(SERVER_DB, USER_DB, PASS_DB, NAME_DB);
  if (!$db) {
    error_log("Error de conexión a la BD: " . mysqli_connect_error());
    return false;
  }
  return $db;
}

function login($user, $password){
  $db = connectDb();
  if (!$db) {
    return DB_ERROR;
  }
  $user = "'" . $user . "'";
  $query = "SELECT * FROM usuarios WHERE id = $user";
  //$query = mysqli_real_escape_string($db, $query);
  $result = mysqli_query($db, $query);
  if ($result === false) {
    //La consulta falló: propagamos el error en vez de tratarlo como
    //"usuario no válido".
    error_log("Error en la consulta de login: " . mysqli_error($db));
    mysqli_close($db);
    return DB_ERROR;
  }
  if (mysqli_num_rows($result) == 1) {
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
  mysqli_close($db);

  return $return;
}

function createUser($user, $password, $name, $email){
  $db = connectDb();
  if (!$db) {
    return DB_ERROR;
  }
  $user = "'" . $user . "'";
  $hashpass = "'" . password_hash($password, PASSWORD_DEFAULT) . "'";
  $name = "'" . $name . "'";
  $email = "'" . $email . "'";
  $insert = "INSERT INTO usuarios (id, password, nombre, correo)" .
            " VALUES($user, $hashpass, $name, $email)";
  //$insert = mysqli_real_escape_string($db, $insert);
  $ok = mysqli_query($db, $insert);
  if ($ok) {
    $return = 0;
  }else{
    //Se produjo un error en la creación del usuario
    error_log("Error al crear el usuario: " . mysqli_error($db));
    $return = -1;
  }
  mysqli_close($db);

  return $return;
}

function checkUserId($user){
  $db = connectDb();
  if (!$db) {
    return DB_ERROR;
  }
  $user = "'" . $user . "'";
  $query = "SELECT * FROM usuarios WHERE id = $user";
  //$query = mysqli_real_escape_string($db, $query);
  $result = mysqli_query($db, $query);
  if ($result === false) {
    //La consulta falló: no debemos asumir que el usuario no existe.
    error_log("Error al comprobar el usuario: " . mysqli_error($db));
    mysqli_close($db);
    return DB_ERROR;
  }
  if(mysqli_num_rows($result) == 1){
    //El usuario ya existe
    $return = -1;
  }else{
    //El usuario no existe, todo correcto
    $return = 0;
  }
  mysqli_close($db);

  return $return;
}

function checkEmail($email){
  $db = connectDb();
  if (!$db) {
    return DB_ERROR;
  }
  $email = "'" . $email . "'";
  $query = "SELECT * FROM usuarios WHERE correo = $email";
  //$query = mysqli_real_escape_string($db, $query);
  $result = mysqli_query($db, $query);
  if ($result === false) {
    //La consulta falló: no debemos asumir que el correo no está registrado.
    error_log("Error al comprobar el correo: " . mysqli_error($db));
    mysqli_close($db);
    return DB_ERROR;
  }
  if(mysqli_num_rows($result) == 1){
    //El correo ya está registrado
    $return = -1;
  }else{
    //El usuario no existe, todo correcto
    $return = 0;
  }
  mysqli_close($db);

  return $return;
}

?>
