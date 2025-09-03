<?php include('server.php')?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign up</title>
  <style>
    body { font-family: Arial, sans-serif; background: url('background.jpg') no-repeat center center fixed; background-size: cover; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .signup-container { background: rgba(255, 255, 255, 0.9); padding: 30px; border-radius: 10px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); text-align: center; width: 350px; overflow: auto; }
    .signup-container h2 { color: #124014; margin-bottom: 20px; font-size: 24px; font-weight: bold; }
    .signup-container input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
    .signup-container button { background: #124014; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; transition: background-color 0.3s ease; }
    .signup-container button:hover { background: #0b2e0b; }
    .signup-container p { font-size: 14px; margin-top: 15px; }
    .signup-container a { color: #124014; text-decoration: none; font-weight: bold; }
    .signup-container a:hover { text-decoration: underline; }
    .error { color: red; font-size: 14px; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Register</h2>
    <form method="post" action="index.php">
      <?php include('errors.php'); ?> 
      <input type="text" name="username" placeholder="Username" value="<?php echo $username; ?>" required>
      <input type="password" name="password_1" placeholder="Password" required>
      <button type="submit" class="btn" name="reg_user">Register</button>
      <p>Already a member? <a href="login.php">Sign in</a></p>
    </form>
  </div>
</body>
</html>
