  <?php include('server.php')?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    body { font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .login-container { background: rgba(255, 255, 255, 0.9); padding: 30px; border-radius: 10px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); text-align: center; width: 350px; overflow: auto; }
    .login-container h2 { color: #124014; margin-bottom: 20px; font-size: 24px; font-weight: bold; }
    .login-container input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
    .login-container button { background: #124014; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; transition: background-color 0.3s ease; }
    .login-container button:hover { background: #0b2e0b; }
    .login-container p { font-size: 14px; margin-top: 15px; }
    .login-container a { color: #124014; text-decoration: none; font-weight: bold; }
    .login-container a:hover { text-decoration: underline; }
    .error { color: red; font-size: 14px; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login</h2>
    <form method="post" action="login.php">
      <?php include('errors.php'); ?>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn" name="login_user">Login</button>
      <p>Don't have an account? <a href="index.php">Sign up</a></p>
    </form>
  </div>
</body>
</html>
