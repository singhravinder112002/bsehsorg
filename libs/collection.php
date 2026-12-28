<?php
session_start(); 
include'auth.php';
include'config.php';
include'database.php';
$obj=new Database();
include'insert.php';
include'edit.php';
include'delete.php';

?>