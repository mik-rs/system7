<?php
session_start();

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: home.php");
    exit;
}

require_once "db_config.php";

$email = $contact = $password = $confirm_password = "";
$email_err = $contact_err = $password_err = $confirm_password_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } else {
        $sql = "SELECT id FROM userinfo WHERE email = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = trim($_POST["email"]);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $email_err = "This email is already registered.";
                } else {
                    $email = trim($_POST["email"]);
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    if(empty(trim($_POST["contact"]))){
        $contact_err = "Please enter your contact number.";
    } else {
        $contact = trim($_POST["contact"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
    }
    
    if(empty(trim($_POST["confirm-password"]))){
        $confirm_password_err = "Please confirm password.";
    } else {
        $confirm_password = trim($_POST["confirm-password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
    
    if(empty($email_err) && empty($contact_err) && empty($password_err) && empty($confirm_password_err)){
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert into userinfo table
            $sql = "INSERT INTO userinfo (email, contact, password, role) VALUES (?, ?, ?, 'customer')";
             
            if($stmt = mysqli_prepare($conn, $sql)){
                mysqli_stmt_bind_param($stmt, "sss", $param_email, $param_contact, $param_password);
                
                $param_email = $email;
                $param_contact = $contact;
                $param_password = $password;
                
                if(mysqli_stmt_execute($stmt)){
                    $user_id = mysqli_insert_id($conn);
                    mysqli_stmt_close($stmt);
                    
                    // Create empty user_profiles record
                    $sql_profile = "INSERT INTO user_profiles (user_id) VALUES (?)";
                    if($stmt_profile = mysqli_prepare($conn, $sql_profile)){
                        mysqli_stmt_bind_param($stmt_profile, "i", $user_id);
                        mysqli_stmt_execute($stmt_profile);
                        mysqli_stmt_close($stmt_profile);
                    }
                    
                    // Commit transaction
                    mysqli_commit($conn);
                    header("location: login.php?registered=1");
                    exit;
                } else {
                    throw new Exception("Failed to create user");
                }
            }
        } catch (Exception $e) {
            // Rollback on error
            mysqli_rollback($conn);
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
  <title>Sign Up - Bluelife</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/signup.css" />
  <style>
    .alert {
      padding: 12px 16px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
    }
    .alert-success {
      background-color: rgba(39, 177, 255, 0.1);
      border: 1px solid rgba(39, 177, 255, 0.3);
      color: #27b1ff;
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
  <div class="signup-container">
    <!-- Left Side - Branding/Product -->
    <div class="signup-left">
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

    <!-- Right Side - Signup Form -->
    <div class="signup-right">
      <div class="signup-form-wrapper">
        <a href="home.php" class="back-home-btn" style="display: inline-flex; align-items: center; gap: 8px; color: #27b1ff; text-decoration: none; font-size: 14px; margin-bottom: 20px; transition: all 0.3s ease;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Back to Home
        </a>
        
        <div class="form-header">
          <h2>Join the Flow — Sign Up Today!</h2>
          <p>Create your account and start enjoying convenient water refilling service today.</p>
        </div>

        <form class="signup-form" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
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

          <div class="form-group <?php echo (!empty($contact_err)) ? 'has-error' : ''; ?>">
            <label for="contact">Contact No.</label>
            <input 
              type="tel" 
              id="contact" 
              name="contact" 
              required 
              placeholder="Enter your contact number"
              autocomplete="tel"
              value="<?php echo $contact; ?>"
            />
            <?php if(!empty($contact_err)): ?>
              <div class="form-error"><?php echo $contact_err; ?></div>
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
              autocomplete="new-password"
            />
            <?php if(!empty($password_err)): ?>
              <div class="form-error"><?php echo $password_err; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
            <label for="confirm-password">Confirm Password</label>
            <input 
              type="password" 
              id="confirm-password" 
              name="confirm-password" 
              required 
              placeholder="Confirm your password"
              autocomplete="new-password"
            />
            <?php if(!empty($confirm_password_err)): ?>
              <div class="form-error"><?php echo $confirm_password_err; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-options">
            <label class="checkbox-label">
              <input type="checkbox" name="show-password" id="show-password" />
              <span class="checkbox-custom"></span>
              <span>Show Password</span>
            </label>
          </div>

          <button type="submit" class="signup-btn">Sign Up</button>
        </form>

        <div class="form-footer">
          <p>Already have an account? <a href="login.php" class="login-link">Log In</a></p>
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
    const confirmPasswordInput = document.getElementById('confirm-password');
    
    showPasswordCheckbox.addEventListener('change', function() {
      if (this.checked) {
        passwordInput.type = 'text';
        confirmPasswordInput.type = 'text';
      } else {
        passwordInput.type = 'password';
        confirmPasswordInput.type = 'password';
      }
    });

    // Password validation
    const signupForm = document.querySelector('.signup-form');
    
    signupForm.addEventListener('submit', function(e) {
      const password = passwordInput.value;
      const confirmPassword = confirmPasswordInput.value;
      
      if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match. Please try again.');
        confirmPasswordInput.focus();
      }
    });
  </script>
</body>
</html>
