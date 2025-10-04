<?php  
  
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$invalidpsw=false;
$invaliduser= false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['lösenord']);



    $db = new SQLite3 ('/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db');
    $stmt = $db-> prepare ("SELECT * FROM User WHERE email = '$email'");
    $stmt -> bindValue(':email', $email, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result -> fetchArray();
    if ($user)
    {
       /* echo"personfinns"; */
        if(password_verify($password, $user["password"])){
            session_start();
            session_regenerate_id();
            $_SESSION['userid'] = $user["id"];
            $_SESSION['user'] = $user["name"];
            header("Location: http://localhost:8888/Projektarbete/login.php");
            exit;
        } 

        else{
           /*  echo '<script type="text/javascript"> alert("Fel lösen"); </script>'; */
            
            /* echo"fel lösen";*/
            $invalidpsw = true; 
            header("Location: http://localhost:8888/Projektarbete/index.php");
            
        }

    }

    else {
        header("Location: http://localhost:8888/Projektarbete/index.php");
        $invaliduser= true;
    }

    $db-> close();
}



?>