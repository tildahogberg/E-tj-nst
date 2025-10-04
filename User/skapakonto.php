<!DOCTYPE html>
<html> 
<head> 
    <title>Receptbanken</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../CSS/main.css">
</head>
<body>

<?php

?>

    <div id="wrapper">
    <fieldset>    
    <div class="header" id="header">
        <h1>Receptbanken </h1></div>
        <div class="introduktion">
        <p class= "introduktion"> 
                Hej och välkommen till Receptbanken! <br> Din plattform för billiga matlådor <br><br> Välkommen att skapa ett konto! </p>  </fieldset>
        <div class="center-flex">          
                <form method="POST" action="../User/sparakonto.php">
                 <fieldset>
                            <label for="namn">Namn:</label>
                            <input type="text" id="name" name = "name" placeholder="Namn" required>
                            <br>
                            <label for="email">Email:</label>
                            <input type="email" id="email" name = "email" placeholder="Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$">
                            <br>
                            <label for="lösenord">Lösenord:</label>
                            <input type="lösenord" id="password" name= "password" placeholder="Ange lösenord" 
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required style="-webkit-text-security: circle;">
                            <br>
                            <label for="submit"></label>
                            <input type="submit" id="submit" value="Skapa konto">
                </fieldset>
                </form>
        </div>
    </div>
    </body> 
        </html>


