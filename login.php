<?php
session_start();


header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");


if (isset($_SESSION['role'])) {
    $dashboard = (strtolower($_SESSION['role']) === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
    header("Location: $dashboard");
    exit();
}

include 'db_connection.php'; 
include 'functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = db_connect();
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    } else {
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
           
            if (strtolower($user['status']) === 'inactive') {
                $errors[] = "Access denied. Account is inactive.";
            } elseif (password_verify($password, $user['password'])) {
                
                $update = $pdo->prepare("UPDATE users SET login_attempts = 0 WHERE id = ?");
                $update->execute([$user['id']]);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['role']      = $user['role'];

                redirect_by_role($user['role']);
            } else {
               
                $max_limit = 3;
                $attempts  = $user['login_attempts'] + 1;

                if ($attempts >= $max_limit) {
                    $update = $pdo->prepare("UPDATE users SET login_attempts = ?, status = 'inactive' WHERE id = ?");
                    $update->execute([$attempts, $user['id']]);
                    $errors[] = "Account deactivated.";
                } else {
                    $update = $pdo->prepare("UPDATE users SET login_attempts = ? WHERE id = ?");
                    $update->execute([$attempts, $user['id']]);
                    $remaining = $max_limit - $attempts;
                    $errors[] = "Invalid password. Attempts left: $remaining";
                }
            }
        } else {
            $errors[] = "No account found with that email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-color:#f0f2f5; margin:0">
    <div class="login-container" style="display:flex; justify-content:center; align-items:center; min-height:90vh; width:100%; font-family:Arial, sans-serif">
        <div class="login-box" style="display:flex; flex-direction:column; background-color:#ffffff; padding:20px; border-radius:20px; box-shadow:0 4px 8px rgba(0,0,0,.1), 0 8px 16px rgba(0,0,0,.1); width:400px; border:1px solid #dddfe2;">
            <h2 class="login-title" style="text-align:center; margin-bottom:20px;">Login to Your Account</h2>

            <?php foreach ($errors as $error): ?>
                <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>

            <form method="post">
                <div style="margin-bottom:15px;">
                    <input type="email" id="email" name="email" placeholder="Email Address" style="width:95%; padding:8px; margin-top:10px; border-radius:20px; border:1px solid #ccc;">
                    <input type="password" id="password" name="password" placeholder="Password" style="width:95%; padding:8px; margin-top:10px; border-radius:20px; border:1px solid #ccc;">
                    <button type="submit" style="margin-top:10px; width:100%; padding:10px; background-color:#0088ff; color:white; border:none; border-radius:20px; cursor:pointer;">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>