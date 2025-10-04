<?php 
session_start();
if(!($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19 ))
    {
        header('Location: ../index.php');
    }
?>
<!DOCTYPE html>
<html>
<meta charset="utf-8">
        <link rel="stylesheet" href="../CSS/main.css">
    <head>
    <div>
    <a href =../login.php>
        <button class="header-button">
          Receptbanken
        </button></a>
        <div class="header">
            <?php
        if(($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19 ))
    {
        echo '<a href="../User/admin.php">Admin</a>';
    } ?>
        </div>
    </div>
        
        <style>
        .recipe-content {
            display: none;
        }
        .read-less{
          display: none;
        }
    </style>
      <script>
        window.addEventListener('DOMContentLoaded', (event) => {
            
            const recipeItems = document.querySelectorAll('.recipe');

            recipeItems.forEach((recipeItem) => {
                const recipeContent = recipeItem.querySelector('.recipe-content');
                const readMoreButton = recipeItem.querySelector('.read-more');
                const readLessButton = recipeItem.querySelector('.read-less');

                
                readMoreButton.addEventListener('click', () => {
                    recipeContent.style.display = 'block'; 
                    readMoreButton.style.display = 'none'; 
                    readLessButton.style.display = 'inline-block'; 
                });

                
                readLessButton.addEventListener('click', () => {
                    recipeContent.style.display = 'none'; 
                    readMoreButton.style.display = 'inline-block'; 
                    readLessButton.style.display = 'none'; 
                });
            });
        });
    </script>
    </head>
    <body>
    
    <p class="introduktion"> Du är admin </p>
    <br>

    <div class="header-button">
    <a href="../login.php">Home</a>
    </div>

    <div>

    <?php 
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    include '/Applications/MAMP/htdocs/Projektarbete/Recipe/spararecept.php'; postRecipeAdmin();
    

   
    ?>
    
</div>
   




</body>


</html>