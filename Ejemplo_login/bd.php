<?php

//Constantes necesarias para la conexión de la BD
define('SERVER_DB', '127.0.0.1');
define('USER_DB', 'root');
define('PASS_DB', '');
define('NAME_DB', 'test');

function dbConnect(){
  return mysqli_connect(SERVER_DB, USER_DB, PASS_DB, NAME_DB);
}

function quoteValue($value){
  return "'" . $value . "'";
}

function findUserBy($db, $field, $value){
  $query = "SELECT * FROM usuarios WHERE $field = " . quoteValue($value);
  $result = mysqli_query($db, $query);
  if ($result && mysqli_num_rows($result) == 1) {
    return mysqli_fetch_assoc($result);
  }
  return null;
}

function login($user, $password){
  $db = dbConnect();
  $row = findUserBy($db, 'id', $user);
  if ($row !== null) {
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
  $db = dbConnect();
  $insert = "INSERT INTO usuarios (id, password, nombre, correo)" .
            " VALUES(" . quoteValue($user) . ", " .
            quoteValue(password_hash($password, PASSWORD_DEFAULT)) . ", " .
            quoteValue($name) . ", " . quoteValue($email) . ")";
  $ok = mysqli_query($db, $insert);
  if ($ok) {
    $return = 0;
  }else{
    //Se produjo un eror en la creación del usuario
    $return = -1;
  }
  mysqli_close($db);

  return $return;
}

function checkUserId($user){
  $db = dbConnect();
  //El usuario ya existe (-1) o no existe, todo correcto (0)
  $return = findUserBy($db, 'id', $user) !== null ? -1 : 0;
  mysqli_close($db);

  return $return;
}

function checkEmail($email){
  $db = dbConnect();
  //El correo ya está registrado (-1) o no lo está, todo correcto (0)
  $return = findUserBy($db, 'correo', $email) !== null ? -1 : 0;
  mysqli_close($db);

  return $return;
}

?>
