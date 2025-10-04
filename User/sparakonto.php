<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Läggtill();
}

else{ 
	echo "hejdå";
}

function Läggtill(){

	$db = new SQLite3("/Applications/MAMP/htdocs/Projektarbete/db/Receptbanken.db");


	$name = $_POST["name"];
    $email = $_POST["email"];
	$password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    var_dump($hashed_password);

	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		echo "Ogiltig email";
		header("Location: /Applications/MAMP/htdocs/Projektarbete/User/skapakonto.php");
	}
	if (!preg_match("#.*^(?=.{8,20})(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*\W).*$#", $password)) {
		echo "Ogiltigt lösenord";
		header("Location: /Applications/MAMP/htdocs/Projektarbete/User/skapakonto.php");   
	}
	if($name == ""){
		echo "Ogiltigt användarnamn";
		header("Location: /Applications/MAMP/htdocs/Projektarbete/User/skapakonto.php");
	}

	$sql = "INSERT INTO User ('email', 'name','password') VALUES (:email, :name, :hashed_password)";
	try{
	$stmt = $db->prepare($sql);
	$stmt->bindValue(':email',$email, SQLITE3_TEXT);
	$stmt->bindValue(':name',$name, SQLITE3_TEXT);
	$stmt->bindValue(':hashed_password',$hashed_password);

	$stmt->execute();
	}
	catch (Exception $e) {
	echo "Error: " . $e->getMessage(); 
	exit(); 
	}

	$db->close();
	header("Location: http://localhost:8888/Projektarbete/index.php");

	
}

?>
