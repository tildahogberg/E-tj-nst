<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
  <title>Receptbanken</title>
  <link rel="stylesheet" href="CSS/main.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">¨
  <!-- <script src="verify.js"></script> -->

  <script>
    window.addEventListener('DOMContentLoaded', (event) => {

      const recipeItems = document.querySelectorAll('.recipe');

      recipeItems.forEach((recipeItem) => {
        const recipeContent = recipeItem.querySelector('.recipe-content');
        const readMoreButton = recipeItem.querySelector('.read-more');
        const readLessButton = recipeItem.querySelector('.read-less');


        readMoreButton.addEventListener('click', () => {
          recipeContent.style.opacity = '1';
          readMoreButton.style.display = 'none';
          readLessButton.style.display = 'inline-block';
        });


        readLessButton.addEventListener('click', () => {
          recipeContent.style.opacity = '0';
          readMoreButton.style.display = 'inline-block';
          readLessButton.style.display = 'none';
        });
      });
    });
  </script>
</head>

<body>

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

  <div class="center-flex" id="sökfält">
    <form name="filter" action="login.php" method="GET">
      <fieldset id="filter">
        <div>
          <h3 class="labels">
            <label> <input type="checkbox" id="vegetariskt" name="vegetariskt" value="vegetariskt"> Vegetariskt </label>
            <label> <input type="checkbox" id="veganskt" name="veganskt" value="veganskt"> Veganskt </label>
            <label> <input type="checkbox" id="mjölkfritt" name="mjölkfritt" value="mjölkfritt"> Mjölkfritt </label>
            <label> <input type="checkbox" id="glutenfritt" name="glutenfritt" value="glutenfritt"> Glutenfritt </label>
            <label> <input type="checkbox" id="snabbt" name="snabbt" value="snabbt"> Snabbt </label>
            <input type="submit" id="sökknapp" value="Filtrera">
          </h3>
      </fieldset>
    </form>
    <?php
    $recipeCount = 1;
    for ($i = 0; $i < $recipeCount; $i++) {
      $apiUrl = 'https://www.thecocktaildb.com/api/json/v1/1/search.php?s=margarita';
      $curl = curl_init();
      curl_setopt($curl, CURLOPT_URL, $apiUrl);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      $response = curl_exec($curl);

      if ($response === false) {
        $error = curl_error($curl);
        echo 'API Call Error: ' . $error;
      } else {

        $responseData = json_decode($response, true);

        $recipeId = $responseData['drinks'][0]['idDrink'];
        $recipeTitle = $responseData['drinks'][0]['strDrink'];
        $recipeUrl = 'https://www.thecocktaildb.com/drink/11007-Margarita-Cocktail';
        $recipeImageUrl = $responseData['drinks'][0]['strDrinkThumb'];

        echo "<div class=drink ><a href=\"$recipeUrl\" target=\"_blank\"><img class=image-container2 id=drinkimg src=\"$recipeImageUrl\" alt=\"$recipeTitle\"></a>Veckans drink!<br></div>";

      }

      curl_close($curl);
    }

    ?>
  </div>
  <div class="mainpage">
    <h5 class="introduktion">Recent Posts</h5>
    <main class="flex">
      <?php
      if (isset($_GET['veganskt'])) {
        include '../projektarbete/Recipe/spararecept.php';
        postRecipeVegan();
      } else if (isset($_GET['vegetariskt'])) {
        include '../projektarbete/Recipe/spararecept.php';
        postRecipeVegetarian();
      } else if (isset($_GET['mjölkfritt'])) {
        include '../projektarbete/Recipe/spararecept.php';
        postRecipeMilkfree();
      } else if (isset($_GET['glutenfritt'])) {

        include '../projektarbete/Recipe/spararecept.php';
        postRecipeGlutenfree();
      } else if (isset($_GET['snabbt'])) {

        include '../projektarbete/Recipe/spararecept.php';
        postRecipeFast();
      } else {
        include '../projektarbete/Recipe/spararecept.php';
        postRecipe();
      } ?>
    </main>
  </div>
  </div>

  <div>

    <?php
    /* 
        $apiKey = '2e07bb352d3d4a71a8b7da1dfcf66c33'; $recipeCount = 5; 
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
                $recipeTitle = $responseData['recipes'][0]['title'];
                $recipeUrl = $responseData['recipes'][0]['sourceUrl'];
                $recipeImageUrl = $responseData['recipes'][0]['image'];

                echo "<a href=\"$recipeUrl\" target=\"_blank\"><img src=\"$recipeImageUrl\" alt=\"$recipeTitle\"></a><br>";
            }
           
            curl_close($curl);
        } */

    ?>
    <!-- Lägg in alla recept -->
  </div>
  <div id="Dagensdrink" method="POST">

    <?php
    /* $recipeCount = 1;
    for ($i = 0; $i < $recipeCount; $i++) {
      $apiUrl = 'https://www.thecocktaildb.com/api/json/v1/1/search.php?s=margarita';
      $curl = curl_init();
      curl_setopt($curl, CURLOPT_URL, $apiUrl);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      $response = curl_exec($curl);

      if ($response === false) {
        $error = curl_error($curl);
        echo 'API Call Error: ' . $error;
      } else {

        $responseData = json_decode($response, true);

        $recipeId = $responseData['drinks'][0]['idDrink'];
        $recipeTitle = $responseData['drinks'][0]['strDrink'];
        $recipeUrl = 'https://www.thecocktaildb.com/drink/11007-Margarita-Cocktail';
        $recipeImageUrl = $responseData['drinks'][0]['strDrinkThumb'];

        echo "<a href=\"$recipeUrl\" target=\"_blank\"><img src=\"$recipeImageUrl\" alt=\"$recipeTitle\"></a><br>";

      }

      curl_close($curl);
    } */

    ?>

  </div>
  <!-- <div id="footer">
    <h3 class="c">
      <a href=../projektarbete/sparaderecept.php> <button>Om oss </button></a>
   
      <a href=../projektarbete/sparaderecept.php> <button> Villkor </button></a>
    </h3>

  </div> -->
</body>

</html>