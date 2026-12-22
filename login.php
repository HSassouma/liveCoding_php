
<?php

session_start();

require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];




    // if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    //     header("Location: index.php?error=1");
    //     exit;

    // }




    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $pdo->query($sql);

    $user = $result->fetch(PDO::FETCH_ASSOC);
    if ($user) {

        $_SESSION["user"] = $user;

        header("Location: dashboard.php");
        exit;

    } else {

        header("Location: index.php?error=1");
        exit;

    }
}


// $sql="select *from users where email=:email and password=:password";
// $stmt=$pdo->prepare($sql);
// $stmt->execute([
//     "email"=>$email,
//     "password"=>$password
// ]);
// $user=$stmt->fetch(PDO::FETCH_ASSOC);

