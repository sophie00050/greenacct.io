<?php

$is_invalid = false;
if ($_SERVER["REQUEST_METHOD"] === "POST"){

    $mysqli = require __DIR__ . "/database.php";

    $email = trim($_POST["email"]);

    $sql = "SELECT * FROM user
                   WHERE email = ?";
                
                   $stmt = $mysqli->prepare($sql);
                
                    $stmt->bind_param("s",$email);

                    $stmt->execute();
                    
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();
                

                   if ($user) {
                    if (password_verify($_POST["password"],$user["password"])){

                        session_start();
                        session_regenerate_id();
                        $_SESSION["user_id"] = $user["id_user"];
    
                        die("Login successful");
                        
                    }else{
                        echo"not exist";
                    }
                   }else{
                    die("to eimail den breuyke");

                   }
                   $is_invalid = true;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel='stylesheet'>
        
        <link rel="stylesheet"  href="main.css">
        
</head>
<body>

    <form method="POST">
        <div class="input-field">
            <input type="email" name="email" id="email"placeholder="email"required value="<?php echo htmlspecialchars($_POST["email"]?? "")?>">
</div>
            <div class="input-field">
            <input type="password"  name="password" id="password"  placeholder="password" required>
        </div>
        <div class="input-field">
            <input type="submit" class="submit"  value="login">
            </div>
            </form>   
</body>
</html>