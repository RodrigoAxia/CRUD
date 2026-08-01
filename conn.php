<?php

$servidor = "localhost";
$user = "root";
$senha = "";
$banco = "lojadb";

$conn = new mysqli($servidor, $user, $senha, $banco);

//  if(!$conn->connect_error){
//     echo"connectado";
// }
?>