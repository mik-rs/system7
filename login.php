<?php
session_start();

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: dashboard.php");
    exit;
}

require_once "db_config.php";

$email = $password = "";
$email_err = $password_err = $login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter email.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }
    
    if(empty($email_err) && empty($password_err)){
        $login_successful = false;
        
        // First, check staff_accounts table (for staff/admin)
        $sql = "SELECT id, email, password, role FROM staff_accounts WHERE email = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    mysqli_stmt_bind_result($stmt, $id, $email, $stored_password, $role);
                    if(mysqli_stmt_fetch($stmt)){
                        // Staff accounts use plain text passwords (matching signup system)
                        if($password === $stored_password){
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;
                            $_SESSION["role"] = $role;
                            
                            header("location: dashboard.php");
                            exit;
                        } else {
                            $login_err = "Invalid email or password.";
                        }
                        $login_successful = true;
                    }
                }
            }
            mysqli_stmt_close($stmt);
        }
        
        // If not found in staff_accounts, check userinfo table (for customers)
        if(!$login_successful){
            $sql = "SELECT id, email, password, role FROM userinfo WHERE email = ?";
            
            if($stmt = mysqli_prepare($conn, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email;
                
                if(mysqli_stmt_execute($stmt)){
                    mysqli_stmt_store_result($stmt);
                    
                    if(mysqli_stmt_num_rows($stmt) == 1){
                        mysqli_stmt_bind_result($stmt, $id, $email, $stored_password, $role);
                        if(mysqli_stmt_fetch($stmt)){
                            // Check if password is hashed or plain text
                            $password_valid = false;
                            if(password_get_info($stored_password)['algo'] !== null){
                                // Password is hashed, use password_verify
                                $password_valid = password_verify($password, $stored_password);
                            } else {
                                // Password is plain text (legacy)
                                $password_valid = ($password === $stored_password);
                            }
                            
                            if($password_valid){
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["email"] = $email;
                                $_SESSION["role"] = $role;
                                
                                if($role == "admin" || $role == "staff"){
                                    header("location: dashboard.php");
                                } else {
                                    header("location: home.php");
                                }
                                exit;
                            } else {
                                $login_err = "Invalid email or password.";
                            }
                        }
                    } else {
                        $login_err = "Invalid email or password.";
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes" />
  <title>Login - Bluelife</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/login.css" />
  <style>
    .alert {
      padding: 12px 16px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
    }
    .alert-danger {
      background-color: rgba(255, 77, 77, 0.1);
      border: 1px solid rgba(255, 77, 77, 0.3);
      color: #ff4d4d;
    }
    .form-error {
      color: #ff4d4d;
      font-size: 13px;
      margin-top: 4px;
    }
    .form-group.has-error input {
      border-color: #ff4d4d;
    }
    .back-home-btn:hover {
      transform: translateX(-4px);
      opacity: 0.8;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Left Side - Branding/Product -->
    <div class="login-left">
      <div class="branding">
        <div class="logo-mark">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2.5C10.1 5.5 5.5 9.6 5.5 14.1C5.5 17.8 8.4 20.5 12 20.5C15.6 20.5 18.5 17.8 18.5 14.1C18.5 9.6 13.9 5.5 12 2.5Z" fill="#27b1ff"/>
          </svg>
        </div>
        <h1>PURE <span class="highlight">WATER</span>,<br>REFRESHED <span class="highlight">LIFE</span></h1>
        <p class="tagline">Convenient & Sustainable Water Refilling Solution</p>
      </div>
      <div class="product-showcase">
        <img src="picture/ChatGPT%20Image%20Oct%2010,%202025,%2002_07_12%20PM.png" alt="Water Bottles" class="product-image" />
      </div>
      <div class="water-effect"></div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="login-right">
      <div class="login-form-wrapper">
        <a href="home.php" class="back-home-btn" style="display: inline-flex; align-items: center; gap: 8px; color: #27b1ff; text-decoration: none; font-size: 14px; margin-bottom: 20px; transition: all 0.3s ease;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Back to Home
        </a>
        
        <div class="form-header">
          <h2>Stay Fresh — Log In Now!</h2>
          <p>Welcome back! Continue your refill and save, refreshing service — just a click away.</p>
        </div>

        <?php 
        if(isset($_GET['registered']) && $_GET['registered'] == 1){
            echo '<div class="alert alert-success" style="background-color: rgba(39, 177, 255, 0.1); border: 1px solid rgba(39, 177, 255, 0.3); color: #27b1ff;">Registration successful! Please log in.</div>';
        }
        
        if(!empty($login_err)){
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
        ?>

        <form class="login-form" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
          <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
            <label for="email">Email</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              required 
              placeholder="Enter your email"
              autocomplete="email"
              value="<?php echo $email; ?>"
            />
            <?php if(!empty($email_err)): ?>
              <div class="form-error"><?php echo $email_err; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
            <label for="password">Password</label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              required 
              placeholder="Enter your password"
              autocomplete="current-password"
            />
            <?php if(!empty($password_err)): ?>
              <div class="form-error"><?php echo $password_err; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-options">
            <label class="checkbox-label">
              <input type="checkbox" id="show-password" />
              <span class="checkbox-custom"></span>
              <span>Show Password</span>
            </label>
          </div>

          <button type="submit" class="login-btn">Log In</button>
        </form>

        <div class="form-footer">
          <p>Don't have an account? <a href="signup.php" class="signup-link">Sign up</a></p>
        </div>

        <div class="copyright">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2.5C10.1 5.5 5.5 9.6 5.5 14.1C5.5 17.8 8.4 20.5 12 20.5C15.6 20.5 18.5 17.8 18.5 14.1C18.5 9.6 13.9 5.5 12 2.5Z" fill="#27b1ff"/>
          </svg>
          <span>© 2025 PureWaterSys. All Rights Reserved</span>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Show/hide password functionality
    const showPasswordCheckbox = document.getElementById('show-password');
    const passwordInput = document.getElementById('password');
    
    showPasswordCheckbox.addEventListener('change', function() {
      if (this.checked) {
        passwordInput.type = 'text';
      } else {
        passwordInput.type = 'password';
      }
    });
  </script>
</body>
</html>
