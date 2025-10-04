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
  <?php ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL); ?>

  
    <div id="header">
      <h6> <a id="mainheader" href="/Projektarbete/login.php"> Receptbanken</a> </h6>
      <a>
        <?php
        if (($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19)) {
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
                                  
                                </form>
                            </li>
                        </ul>
                    
            </div>
        </nav>
 
  <div class="container">

    <div id="inställningar" class="minsida">
      <fieldset>
        <h3>
          Användaruppgifter <br>
          <?php echo "Namn: " . $_SESSION["user"];?> <br>
          <?php echo "Email: " . $_SESSION['useremail'];?>
        </h3>
      </fieldset>
      <h3>
        <form action="" method="POST">
          <label for="submit"></label>
          <input type="submit" name="logout" id="logoutsubmit" value="Logga ut">
          <?php if (isset($_POST['logout'])) {
            session_destroy();
            header("Location: ../index.php");
          }
          ?>
        </form>
      </h3>


    </div>


</html>