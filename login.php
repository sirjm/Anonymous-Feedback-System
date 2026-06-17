<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // also fetch role
    $sql = $conn->prepare("SELECT user_id, password, created_at, role FROM users WHERE username = ?");
    $sql->bind_param("s", $username);
    $sql->execute();
    $sql->store_result();

    if ($sql->num_rows > 0) {
        $sql->bind_result($id, $hashed_password, $created_at, $role);
        $sql->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION["userid"] = $id;
            $_SESSION["username"] = $username;
            $_SESSION["registered"] = $created_at;
            $_SESSION["role"] = $role;

            // redirect based on role
            if ($role === "admin") {
                echo "<script>
                    alert('Welcome Admin!');
                    window.location.href='admin_dashboard.php';
                </script>";
                exit();
            } else {
                echo "<script>
                    alert('Login successful!');
                    window.location.href='index.php';
                </script>";
                exit();
            }
        } else {
            echo "<script>
                alert('Wrong password!');
                window.location.href='login.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Username not found!');
            window.location.href='login.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <div class="container">
        <h2>E-Rate SirJM</h2>
  <form action="login.php" method="POST">
    <h1>Login</h1>
    <input class="input" type="text" name="username" placeholder="Username" ><br>
    <input class="input" type="password" name="password" placeholder="Password"><br>
    <button type="submit">Login</button>
    <p>Don’t have an account? <a href="register.php">Register</a></p>
  </form>
 <div class="mypdiv">
  <p class="note">“Note: Only Sir JM’s students (past&present) can access this Webpage.”</p>
</div> 
</div>
</body>
</html>


