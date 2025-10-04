<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head> 
    <title>Receptbanken</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../CSS/main.css">
  </head>
  <body>
      <div id="header">
      <h6> <a id="mainheader" href="/Projektarbete/login.php"> Receptbanken</a> </h6>
        <a ><?php
        if(($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19 ))
    {
        echo '<a id="adminbutton" href="/Projektarbete/User/admin.php">Admin</a>';
    } ?>
        </a>
        </div>
     

        <nav>
                <div class="topnav">
                    
                        <ul class="listofnav">
                            <li id="myrecipies"> <a id="menu" href="/Projektarbete/User/minasparaderecept.php">Sparade recept</a></li>
                            <li id="postrecipies"><a id="menu" href="/Projektarbete/Recipe/postarecept.php">Lägg upp recept</a></li>
                            <li id="mypage"><a id="menu" href="/Projektarbete/User/minsida.php">Min sida</a></li>
                            <li id="logedin">
                                <form action="" method="POST" id="profile-form">
                                    <label id="logedinuser" for="submit">
                                        <?php
                                        echo "Inloggad som " . $_SESSION["user"];
                                        ?>
                                    </label>
                                    <input type="submit" name="logout" id="logoutsubmit" value="Logga ut">
                                    <?php if (isset($_POST['logout'])) {
                                        session_destroy();
                                        header("Location: http://localhost:8888/Projektarbete/index.php");
                                    }
                                    ?>
                                </form>
                            </li>
                        </ul>
                    
            </div>
        </nav>
   
    <div class="container">
    
<div>

<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
  include '/Applications/MAMP/htdocs/Projektarbete/Recipe/spararecept.php'; postLikedRecipes();


?>
   
</div>

</html>