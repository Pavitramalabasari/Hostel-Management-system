<!DOCTYPE html>
<html lang="en">

<head>
    <title>HMS</title>
    <!-- meta tags -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="keywords" content="Art Sign Up Form Responsive Widget, Audio and Video players, Login Form Web Template, Flat Pricing Tables, Flat Drop-Downs, Sign-Up Web Templates,
		Flat Web Templates, Login Sign-up Responsive Web Template, Smartphone Compatible Web Template, Free Web Designs for Nokia, Samsung, LG, Sony Ericsson, Motorola Web Design"
    />
    <!-- /meta tags -->
    <!-- custom style sheet -->
    <link href="web/css/style.css" rel="stylesheet" type="text/css" />
    <!-- /custom style sheet -->
    <!-- fontawesome css -->
    <link href="web/css/fontawesome-all.css" rel="stylesheet" />
    <!-- /fontawesome css -->
    <!-- google fonts-->
    <link href="//fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- /google fonts-->

    <script>
    (function(){
      function capFirst(e){ var v=e.target.value; if(!v) return; e.target.value = v.charAt(0).toUpperCase()+v.slice(1); }
      function onReady(){
        var u=document.querySelector('input[name="username"]');
        if(u){ u.addEventListener('blur', capFirst); }
      }
      if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', onReady); else onReady();
    })();
    </script>
</head>


<body>
    <h1>Hostel Room Allocation System</h1>
    <div class=" w3l-login-form">
        <h2>Hostel-Manager/Admin Login</h2>
        <?php
          if (isset($_GET['error'])) {
            $errorMsg = '';
            switch($_GET['error']) {
              case 'emptyfields': $errorMsg = 'Please fill in all fields'; break;
              case 'invalidusername': $errorMsg = 'Invalid username format'; break;
              case 'invalidpassword': $errorMsg = 'Invalid password format'; break;
              case 'wrongpwd': $errorMsg = 'Incorrect password'; break;
              case 'nouser': $errorMsg = 'User not found'; break;
              case 'sqlerror': $errorMsg = 'Database error. Please try again.'; break;
              default: $errorMsg = 'An error occurred';
            }
            echo '<div style="color: red; margin-bottom: 15px; padding: 10px; background: #ffe6e6; border-radius: 5px;">' . htmlspecialchars($errorMsg) . '</div>';
          }
          if (isset($_GET['login'])) {
            if ($_GET['login'] == 'success') {
              echo '<div style="color: green; margin-bottom: 15px; padding: 10px; background: #e6ffe6; border-radius: 5px;">Login successful!</div>';
            }
          }
        ?>
        <form action="includes/login-hm.inc.php" method="POST">

            <div class=" w3l-form-group">
                <label>Username:</label>
                <div class="group">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="username" placeholder="Username" required="required"
                      pattern="^[A-Z][A-Za-z0-9_]*$" title="Must start with a capital letter; letters, numbers, underscore allowed" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Password:</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="pwd" placeholder="Password" required="required"
                      pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$" title="Must contain letters and numbers" />
                </div>
            </div>
            <!--<div class="forgot">
                <a href="#">Forgot Password?</a>
                <p><input type="checkbox">Remember Me</p>
            </div>-->
            <button type="submit" name="login-submit">Login</button>
        </form>
          <p class=" w3l-register-p">Login as<a href="index.php" class="register"> Student</a></p>
    </div>
    <footer>
        <p class="copyright-agileinfo"> &copy; 2018 DBMS Project. All Rights Reserved | Design by <a href="https://www.linkedin.com/in/bharat-reddy/">Bharat-Prajwal-Rakesh</a></p>
    </footer>

</body>

</html>
