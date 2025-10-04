<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Lägg upp recept</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../CSS/main.css">
</head>

<body>
    <div>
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
    <div class="postrecipepage">

        <div id="postform">
            <form id ="postrecipeform" action="spararecept.php" method="POST" enctype="multipart/form-data">
                <input type="text" id="recipename" name="recipename" placeholder="Skriv namnet på ditt recept här"
                    required>
                <input type="text" id="recipe" name="recipe" placeholder="Skriv ditt recept här" required>
                <br>
                <input type="checkbox" id="vegetariskt" name="vegetariskt" value="1">
                <label for="vegetariskt"> Vegetariskt </label><br>
                <input type="checkbox" id="veganskt" name="veganskt" value="1">
                <label for="veganskt"> Veganskt </label><br>
                <input type="checkbox" id="mjölkfritt" name="mjölkfritt" value="1">
                <label for="mjölkfritt"> Mjölkfritt </label><br>
                <input type="checkbox" id="glutenfritt" name="glutenfritt" value="1">
                <label for="glutenfritt"> Glutenfritt </label><br>
                <input type="checkbox" id="snabbt" name="snabbt" value="1">
                <label for="Snabbt"> Snabbt </label><br>
                <input type="file" name="image" id="image">
                <input type="hidden" name="approved" id="approved" value=1>
                <input type="submit" id="submitpostarec" value="Lägg upp recept">
        </div>

</body>


</html>