<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if(!($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19 ))
    {
        header('Location: ../index.php');
    }
$recipe_id = $_POST['recipe'];
$user_id = $_SESSION['userid'];
    
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");


    $sql = 'DELETE FROM Rating WHERE recipe_id = :recipe_id';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':recipe_id',$recipe_id);
    $stmt->execute();


    $sql = 'DELETE FROM Recipe WHERE recipe_id = :recipe_id';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':recipe_id',$recipe_id);
    $stmt->execute();

    $db->close();
    header("Location: http://localhost:8888/Projektarbete/login.php");

?>