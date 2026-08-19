<?php
session_start();
require_once "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || $password !== $confirm) {
        $message = "Please enter valid details and matching passwords.";
    } else {
        $q = $conn->prepare("SELECT id FROM users WHERE email=?");
        $q->bind_param("s", $email);
        $q->execute();

        if ($q->get_result()->num_rows) {
            $message = "Email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $q = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
            $q->bind_param("sss", $name, $email, $hash);

            if ($q->execute()) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $q->insert_id;
                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;
                header("Location: dashboard.html");
                exit;
            } else {
                $message = "Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Waste Exchange</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20120%20120%22%3E%20%3Ccircle%20cx%3D%2260%22%20cy%3D%2260%22%20r%3D%2257%22%20fill%3D%22none%22%20stroke%3D%22%23B9C2B7%22%20stroke-width%3D%221.4%22%20stroke-dasharray%3D%221.4%206%22%20opacity%3D%220.65%22/%3E%20%3Cpath%20d%3D%22M65.61%2C14.34%20A46%2C46%200%200%2C1%20102.34%2C77.97%20L82.09%2C69.38%20A24%2C24%200%200%2C0%2062.92%2C36.18%20Z%22%20fill%3D%22%237FA271%22/%3E%20%3Cpath%20d%3D%22M96.74%2C87.68%20A46%2C46%200%200%2C1%2023.26%2C87.68%20L40.83%2C74.44%20A24%2C24%200%200%2C0%2079.17%2C74.44%20Z%22%20fill%3D%22%23CBA24A%22/%3E%20%3Cpath%20d%3D%22M17.66%2C77.97%20A46%2C46%200%200%2C1%2054.39%2C14.34%20L57.08%2C36.18%20A24%2C24%200%200%2C0%2037.91%2C69.38%20Z%22%20fill%3D%22%234F8FBF%22/%3E%20%3Ccircle%20cx%3D%2260%22%20cy%3D%2260%22%20r%3D%229%22%20fill%3D%22%2316211B%22/%3E%20%3Crect%20x%3D%2251%22%20y%3D%22108%22%20width%3D%2218%22%20height%3D%229%22%20rx%3D%222.5%22%20fill%3D%22%23CBA24A%22%20transform%3D%22rotate%28-4%2060%20112.5%29%22/%3E%3C/svg%3E">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="bar">
    <a class="wordmark" href="index.html"><span class="logo-mark"></span>WASTE <span>//</span> EXCHANGE</a>
    <nav class="site-nav">
      <a href="index.html">Home</a>
      <a href="about.html">About</a>
      <a href="marketplace.html">Marketplace</a>
      <a href="rewards.html">Rewards</a>
      <a href="contact.html">Contact</a>
    </nav>
  </div>
</header>

<div class="auth-wrap">
  <div class="panel auth-panel">
    <div class="eyebrow">Account</div>
    <h2>Create an account</h2>
    <p>Join to list waste and start earning rewards.</p>
    <form method="post" style="text-align:left;margin-top:20px">
      <label class="field-label">Name</label>
      <input name="name" required placeholder="Your name">
      <label class="field-label">Email</label>
      <input name="email" type="email" required placeholder="you@example.com">
      <label class="field-label">Password</label>
      <input name="password" type="password" required minlength="6" placeholder="At least 6 characters">
      <label class="field-label">Confirm password</label>
      <input name="confirm_password" type="password" required minlength="6" placeholder="Repeat password">
      <button class="btn btn-primary btn-block" type="submit">Create account</button>
    </form>
    <?php if ($message): ?><div class="msg error"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div style="margin-top:18px;text-align:center">Already have an account? <a href="login.php">Login</a></div>
  </div>
</div>

<footer class="site-footer">Innovathon Project · Local Waste Exchange Marketplace ♻️</footer>
</body>
</html>
