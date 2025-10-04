<!DOCTYPE html>
<html> 
<head>
    <title>Receptbanken</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/main.css">
</head>
<body>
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
       
        if(password_verify($password, $user["password"])){
            session_start();
            session_regenerate_id();
            $_SESSION['userid'] = $user["id"];
            $_SESSION['user'] = $user["name"];
            $_SESSION['useremail'] = $user["email"];
            if ( $user["id"]> 14 && $user["id"]<19){
                header("Location: http://localhost:8888/Projektarbete/login.php");

            }
            else{
                header("Location: http://localhost:8888/Projektarbete/login.php");

            }
           
            exit;
        } 

        else{
         
            $invalidpsw = true; 
            
        }

    }

    else {
       
        $invaliduser= true;
    }

    $db-> close();
}
?>


    <div id="wrapper">
    <fieldset>    
    <div class="header" id="header">
        <h1>Receptbanken </h1></div>
        <div class="introduktion">
        <p id = "content1"> 
                Hej och välkommen till Receptbanken! <br> Din plattform för billiga matlådor </p> </div> </fieldset>
        <div class="center-flex" id="content">    
                <?php if ($invalidpsw):?>
                <div> Fel lösenord</div>
                <?php endif;?>  
                <?php if ($invaliduser):?>
                <div> Fel Email</div>
                <?php endif;?>        
                <form id ="loginform" method="POST">
                 <fieldset>
                            <label for="email">Email:</label>
                            <input type="email" id="email" name = "email" placeholder="Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$">
                            <br>
                            <label for="lösenord">Lösenord:</label>
                            <input type="lösenord" id="lösenord" name= "lösenord" placeholder="Ange lösenord" 
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required style="-webkit-text-security: circle;">
                            <br>
                            <label for="submit"></label>
                            <input type="submit" id="submit" value="Logga in">
                </fieldset>
                </form>
              
        </div>
        <h7>
                <form action="./User/skapakonto.php" method="POST">
           
                            <br>
                            <label for="submit"></label>
                            <input type="submit" id="submit" value="Skapa Konto">
       
                </form>
                </h7> 
    </div>
    <div>
    <?php
   /*  $apiKey = '2e07bb352d3d4a71a8b7da1dfcf66c33'; $recipeCount = 1; 
    for ($i = 0; $i < $recipeCount; $i++) {

    $apiUrl = 'https://api.spoonacular.com/recipes/random?apiKey=' . $apiKey;
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $apiUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($curl);
    
    if ($response === false) {
        $error = curl_error($curl);
        echo 'API Call Error: ' . $error;
    } else {
      
        $responseData = json_decode($response, true);

        $recipeId = $responseData['recipes'][0]['id'];
        $recipeImageUrl = $responseData['recipes'][0]['image'];

        echo "<a target=\"_blank\"><img src=\"$recipeImageUrl\" alt=\"$recipeImageUrl\"></a><br>";
    }
   
    curl_close($curl);
} */


  ?>
    </div>
    
    
</body>
</html>