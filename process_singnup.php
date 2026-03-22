<?php
error_reporting(E_ALL);
ini_set("display_errors",1);
$mysqli = require __DIR__ . "/database.php";


    

if(empty($_POST["username"])){
    die("username is required");
}
if(! filter_var($_POST["email"],FILTER_VALIDATE_EMAIL)){
    die("valid email is required");
}
if (strlen($_POST["password"]) < 8){
    die("Password must be laest 8 characters");
}

 if (!preg_match("/[a-z]/i", $_POST["password"])){
    die("Pssword must contain a least one letter");
}


 if (!preg_match("/[0-9]/i", $_POST["password"])){
die("Pssword must contain a least one numper");
}
if ($_POST["password"]!== $_POST["password_confirmation"]){
    die("password must match ");
}
$password_hash= password_hash($_POST["password"],PASSWORD_DEFAULT);


$sql = "INSERT INTO user (username,email,password)
         VALUES(?,?,?)";

         if(empty($sql)){
            die("φαλμα:/* lhth einai kenh ");
         }


$stmt = $mysqli->stmt_init();

if (!$stmt->prepare($sql)){
   die("SQL error:". $mysqli->error);
}
$stmt->bind_param("sss",
                   $_POST["username"],
                   $_POST["email"],
                   $password_hash);
                   try{
                    $stmt->execute();
    header("Location:singup-success.html");
    exit;
 }catch
     (mysqli_sql_exception $e)
     {
        if ($e->getCode() ===1062){
            echo"<script>alert('Email or username alredy exist');
        window.history.back();</script>";
    }else{
    die("sfalma: " . $e->getMessage());
    }

}

 
    
    
    

?>
