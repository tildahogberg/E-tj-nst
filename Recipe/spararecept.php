<!DOCTYPE html>
<html> 
<head> 
    <meta charset="utf-8">
    <link rel="stylesheet" href="../CSS/main.css">
</head>
<body>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    saveRecipe();

}


function getRating($db,$id)
{
    $sql = 'SELECT sum(rating) as rating FROM Recipe
LEFT JOIN(
	SELECT recipe_id as rid, user_id as uid, rating FROM Rating
) on recipe_id = rid
WHERE recipe_id = :recipe_id
GROUP by recipe_id';

    $stmt = $db->prepare($sql);

    $stmt->bindParam(':recipe_id',$id);

    $result = $stmt->execute();

    $row = $result->fetchArray();

    return $row['rating'];

}
function saveRecipe(){

    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $recipename = $_POST["recipename"];
    $recipe = $_POST["recipe"];
    $image = $_FILES ["image"];
    $vegetariskt = $_POST["vegetariskt"];
    $veganskt = $_POST["veganskt"];
    $mjölkfritt = $_POST["mjölkfritt"];
    $glutenfritt = $_POST["glutenfritt"];
    $snabbt = $_POST["snabbt"];
    $approved =  $_POST["approved"];


    if ($image['error'] === UPLOAD_ERR_OK && $image['size'] > 0) {
        $imageTmpPath = $image['tmp_name'];
        $imageContent = file_get_contents($imageTmpPath);
    

    $sql = "INSERT INTO Recipe ('recipename', 'recipe','ImageData','Vegetariskt','Veganskt', 'Mjölkfritt','Glutenfritt', 'Snabbt','approved') VALUES (:recipename,:recipe,:image,:vegetariskt,:veganskt,:mjölkfritt,:glutenfritt,:snabbt,:approved)";

    $stmt = $db->prepare($sql);
	$stmt->bindValue(':recipename',$recipename, SQLITE3_TEXT);
	$stmt->bindValue(':recipe',$recipe,  SQLITE3_TEXT);
    $stmt->bindValue(':image',$imageContent,  SQLITE3_BLOB);
    $stmt->bindValue(':vegetariskt',$vegetariskt,  SQLITE3_TEXT);
    $stmt->bindValue(':veganskt',$veganskt,  SQLITE3_TEXT);
    $stmt->bindValue(':mjölkfritt',$mjölkfritt,  SQLITE3_TEXT);
    $stmt->bindValue(':glutenfritt',$glutenfritt,  SQLITE3_TEXT);
    $stmt->bindValue(':snabbt',$snabbt,  SQLITE3_TEXT);
    $stmt->bindValue(':approved',$approved,  SQLITE3_INTEGER);

    if ($stmt->execute()) {
        header("Location: ../login.php");
        exit;
    } else { echo "Error: " . $stmt->lastErrorMsg();}
}
    else {echo "Error uploading file: Please select a valid JPEG or PNG image file";}
	$db->close();
	

}

function postRecipe(){

    $html = "<ul id=feed>";
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid';

    $stmt = $db->prepare($query);

    $stmt->bindParam(':user_id', $_SESSION['userid']);

    $result = $stmt->execute();

    while($row = $result->fetchArray())
    {
       $title = $row['recipename'];
        $recipe = $row['recipe'];
       $html .= "<li class=recipe>". '<div class="image-container"><img src="data:image/jpeg;base64,' 
       . base64_encode($row['ImageData']) 
       . '" width="200" height="200" /></div>' . "<h1 class='recipe-header'>". $title ."</h1>
       <h2 class='likes'>". '<img src="/Projektarbete/likeicon.png" width="30" height="30" />'.getRating($db,$row['recipe_id'])."</h2>"
       . ($row['user_id'] == $_SESSION['userid'] ? 
       '': 
       "<div class='likebutton'><form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
        <input id=\"submitlike\" type=\"submit\" name=\"submit\" value=\"Like\">
        <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
        </form> </div>")
       .
       "<p class='recipe-content'>" . $recipe . "</p>
       <div class='buttons'>
            <button class='read-more'>Read more</button>
            <button class='read-less'>Read less</button>
            </div>
            </li>" ;

    }
    
    $html .= "</ul>"; 
    
    echo $html;
    $db->close();
   
    }

function postRecipeAdmin(){

    if(!($_SESSION['userid'] > 14 && $_SESSION['userid'] < 19 ))
    {
        header('Location: ../index.php');
    }

    $html = "<ul id='flöde'>";
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid';

    $stmt = $db->prepare($query);

    $stmt->bindParam(':user_id', $_SESSION['userid']);

    $result = $stmt->execute();

    while($row = $result->fetchArray())
    {
       $title = $row['recipename'];
        $recipe = $row['recipe'];
        $recipeid = $row['recipe_id'];
       $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
       . base64_encode($row['ImageData']) 
       . '" width="200" height="200" />' . "<h1>". $title ."</h1>"
       . 
       "<form action=\"../Recipe/deleterecept.php\" method=\"POST\"> 
        <input type=\"submit\" name=\"submit\" value=\"Delete\">
        <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
        </form>"
       .
       "<p class='recipe-content'>" . $recipe . "</p>
            <button class='read-more'>Read more</button>
            <button class='read-less'>Read less</button></li>" ;

    }
    
    $html .= "</ul>"; 
    
    echo $html;
    $db->close();
   
    }

    function postLikedRecipes(){

        $html = "<ul id='flöde'>";
        $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");
    
        $query = 'SELECT * FROM Recipe 
        JOIN (
           SELECT recipe_id as rid, user_id as uid, rating FROM Rating WHERE uid = :user_id AND rating = 1
       ) on recipe_id = rid';
    
        $stmt = $db->prepare($query);
    
        $stmt->bindParam(':user_id', $_SESSION['userid']);
    
        $result = $stmt->execute();
    
        while($row = $result->fetchArray())
        {
           $title = $row['recipename'];
            $recipe = $row['recipe'];
            $recipeid = $row['recipe_id'];
           $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
           . base64_encode($row['ImageData']) 
           . '" width="200" height="200" />' . "<h1>". $title ."</h1>
           <h2>". getRating($db,$row['recipe_id'])."</h2>"
           .
           "<p class='recipe-content'>" . $recipe . "</p>
                <button class='read-more'>Read more</button>
                <button class='read-less'>Read less</button></li>" ;
    
        }
        
        $html .= "</ul>"; 
        
        echo $html;
        $db->close();
        //header("Location: http://localhost:8888/Projektarbete/login.php"); 
       
        }


function postRecipeVegan(){

    $html = "<ul class='flöde'>";
    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");

    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid WHERE Veganskt = 1';

$stmt = $db->prepare($query);

$stmt->bindParam(':user_id', $_SESSION['userid']);

$result = $stmt->execute();

while($row = $result->fetchArray())
{
   $title = $row['recipename'];
    $recipe = $row['recipe'];
    $recipeid = $row['recipe_id'];
   $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
   . base64_encode($row['ImageData']) 
   . '" width="200" height="200" />' . "<h1>". $title ."</h1> <h2>". getRating($db,$row['recipe_id'])."</h2>"
   . ($row['user_id'] == $_SESSION['userid'] ? 
   '': 
   "<form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
        <input type=\"submit\" name=\"submit\" value=\"Like\">
        <input type=\"submit\" name=\"submit\" value=\"Dislike\">
        <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
        </form>")
   .
   "<p class='recipe-content'>" . $recipe . "</p>
        <button class='read-more'>Read more</button>
        <button class='read-less'>Read less</button></li>" ;
}
    
    $html .= "</ul>"; 
    
    echo $html;

    $db->close();
    //header("Location: http://localhost:8888/Projektarbete/login.php"); 
   
    }

    function postRecipeVegetarian(){

        $html = "<ul class='flöde'>";
        $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");
    
       
    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid WHERE Vegetariskt = 1';

$stmt = $db->prepare($query);

$stmt->bindParam(':user_id', $_SESSION['userid']);

$result = $stmt->execute();

while($row = $result->fetchArray())
{
   $title = $row['recipename'];
    $recipe = $row['recipe'];
    $recipeid = $row['recipe_id'];
   $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
   . base64_encode($row['ImageData']) 
   . '" width="200" height="200" />' . "<h1>". $title ."</h1> <h2>". getRating($db,$row['recipe_id'])."</h2>"
   . ($row['user_id'] == $_SESSION['userid'] ? 
   '': 
   "<form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
   <input type=\"submit\" name=\"submit\" value=\"Like\">
   <input type=\"submit\" name=\"submit\" value=\"Dislike\">
   <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
   </form>")
   .
   "<p class='recipe-content'>" . $recipe . "</p>
        <button class='read-more'>Read more</button>
        <button class='read-less'>Read less</button></li>" ;
}
    
        
        $html .= "</ul>"; 
        
        echo $html;
    
        
        $db->close();
        header("Location: http://localhost:8888/Projektarbete/login.php"); 
       
        }
        function postRecipeMilkfree(){

            $html = "<ul class='flöde'>";
            $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");
        
            
    $query = 'SELECT * FROM Recipe
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid  WHERE Mjölkfritt = 1';

$stmt = $db->prepare($query);

$stmt->bindParam(':user_id', $_SESSION['userid']);

$result = $stmt->execute();

while($row = $result->fetchArray())
{
   $title = $row['recipename'];
    $recipe = $row['recipe'];
    $recipeid = $row['recipe_id'];
   $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
   . base64_encode($row['ImageData']) 
   . '" width="200" height="200" />' . "<h1>". $title ."</h1> <h2>". getRating($db,$row['recipe_id'])."</h2>"
   . ($row['user_id'] == $_SESSION['userid'] ? 
   '': 
   "<form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
        <input type=\"submit\" name=\"submit\" value=\"Like\">
        <input type=\"submit\" name=\"submit\" value=\"Dislike\">
        <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
        </form>")
   .
   "<p class='recipe-content'>" . $recipe . "</p>
        <button class='read-more'>Read more</button>
        <button class='read-less'>Read less</button></li>" ;
}
    
            
            $html .= "</ul>"; 
            
            echo $html;
        
            
            $db->close();
            header("Location: http://localhost:8888/Projektarbete/login.php"); 
           
            }

            function postRecipeGlutenfree(){

                $html = "<ul class='flöde'>";
                $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");
            
                
    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid WHERE Glutenfritt = 1';

$stmt = $db->prepare($query);

$stmt->bindParam(':user_id', $_SESSION['userid']);

$result = $stmt->execute();

while($row = $result->fetchArray())
{
   $title = $row['recipename'];
    $recipe = $row['recipe'];
    $recipeid = $row['recipe_id'];
   $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
   . base64_encode($row['ImageData']) 
   . '" width="200" height="200" />' . "<h1>". $title ."</h1> <h2>". getRating($db,$row['recipe_id'])."</h2>"
   . ($row['user_id'] == $_SESSION['userid'] ? 
   '': 
   "<form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
   <input type=\"submit\" name=\"submit\" value=\"Like\">
   <input type=\"submit\" name=\"submit\" value=\"Dislike\">
   <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
   </form>")
   .
   "<p class='recipe-content'>" . $recipe . "</p>
        <button class='read-more'>Read more</button>
        <button class='read-less'>Read less</button></li>" ;
}
    
                
                $html .= "</ul>"; 
                
                echo $html;
            
                
                $db->close();
                header("Location: http://localhost:8888/Projektarbete/login.php"); 
               
                }

                function postRecipeFast(){

                    $html = "<ul class='flöde'>";
                    $db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");
                
                   
    $query = 'SELECT * FROM Recipe 
    LEFT JOIN (
        SELECT recipe_id as rid, user_id, rating	FROM Rating WHERE user_id = :user_id
    ) on recipe_id = rid WHERE Snabbt = 1';

$stmt = $db->prepare($query);

$stmt->bindParam(':user_id', $_SESSION['userid']);

$result = $stmt->execute();

while($row = $result->fetchArray())
{
   $title = $row['recipename'];
    $recipe = $row['recipe'];
    $recipeid = $row['recipe_id'];
   $html .= "<li class='recipe'>". '<img src="data:image/jpeg;base64,' 
   . base64_encode($row['ImageData']) 
   . '" width="200" height="200" />' . "<h1>". $title ."</h1> <h2>". getRating($db,$row['recipe_id'])."</h2>"
   . ($row['user_id'] == $_SESSION['userid'] ? 
   '': 
   "<form action=\"Recipe/likerecipe.php\" method=\"POST\"> 
   <input type=\"submit\" name=\"submit\" value=\"Like\">
   <input type=\"submit\" name=\"submit\" value=\"Dislike\">
   <input type=\"hidden\" name=\"recipe\" value=\"" . $row['recipe_id'] . "\">
   </form>")
   .
   "<p class='recipe-content'>" . $recipe . "</p>
        <button class='read-more'>Read more</button>
        <button class='read-less'>Read less</button></li>" ;
}
    
                    
                    $html .= "</ul>"; 
                    
                    echo $html;
                
                    
                    $db->close();
                    header("Location: http://localhost:8888/Projektarbete/login.php"); 
                   
                    }
?>

</body>
</html>

<!-- id='altflöde' -->