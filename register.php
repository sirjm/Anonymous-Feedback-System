<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Check if username exists (use user_id instead of id)
    $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    if (!$check) {
        die("SQL error (check): " . $conn->error);
    }
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>
                alert('Username already taken. Please choose another.');
                window.location.href = 'register.php';
              </script>";
    } else {
        // Insert with role = 'user'
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("SQL error (insert): " . $conn->error);
        }
        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Successfully registered! Please login.');
                    window.location.href = 'login.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error: Could not register user.');
                    window.location.href = 'register.php';
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <div class="container">
      <h2>E-Rate SirJM</h2>
  <form action="register.php" method="POST">
    <h1>Register</h1>
    <input class="input" type="text" name="username" placeholder="Username" ><br>
    <input class="input" type="password" name="password" placeholder="Password"><br>
    <button type="submit">SignUp</button>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </form>
  <div class="mypdiv"><p class="note">“Note: Only Sir JM’s students (past&present) can register in this Webpage.”</p></div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function (e) {
  const username = this.username.value.trim();
  const password = this.password.value;
  let msg = [];
  if (username.length < 3 || username.length > 12) msg.push("username must be between 3 and 12 characters.");
  if (password.length < 5) msg.push("Password must be at least 5 characters.");
  if (msg.length > 0) {
    e.preventDefault();
    alert(msg.join('\n'));
  }
});
</script>
</body>
</html>

