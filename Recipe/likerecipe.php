<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$recipe_id = $_POST['recipe'];
$user_id = $_SESSION['userid'];
$like = $_POST['submit'];

if($like == 'Like')
{
    
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $sql = 'INSERT INTO Rating (user_id, recipe_id, rating) VALUES(:user_id,:recipe_id,:rating)';

    $stmt = $db->prepare($sql);


    $stmt->bindParam(':user_id',$user_id);
    $stmt->bindParam(':recipe_id',$recipe_id);
    $stmt->bindValue(':rating',1);

    $stmt->execute();

    $db->close();
    header("Location: http://localhost:8888/Projektarbete/login.php");

}
else
{
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $sql = 'INSERT INTO Rating (user_id, recipe_id, rating) VALUES(:user_id,:recipe_id,:rating)';

    $stmt = $db->prepare($sql);


    $stmt->bindParam(':user_id',$user_id);
    $stmt->bindParam(':recipe_id',$recipe_id);
    $stmt->bindValue(':rating',-1);

    $stmt->execute();

    $db->close();
    header("Location: http://localhost:8888/Projektarbete/login.php");

}

?>