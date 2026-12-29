<?php

$host = "localhost";
$user = "root";
$password = "";
$baseName = "smartstock";

try {
    $base = new PDO ("mysql:host=$host;dbname=$baseName;charset=utf8",
    $user,
    $password
);
    // echo"boujour et bienvenue dans $baseName !!";

} catch (PDOException $e) {
   echo"Erreur .$e";
   die;
}