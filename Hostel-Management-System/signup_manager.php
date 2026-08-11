<!DOCTYPE html>
<html lang="en">

<head>
    <title>Manager Signup</title>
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
      function capFirst(e){ 
        var v = e.target.value.trim();
        if(!v) return;
        e.target.value = v.charAt(0).toUpperCase() + v.slice(1);
      }
      function capName(e){
        var v = e.target.value.trim();
        if(!v) return;
        var words = v.split(/\s+/);
        e.target.value = words.map(function(word) {
          return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
        }).join(' ');
      }
      function onReady(){
        var username = document.querySelector('input[name="manager_username"]');
        var name = document.querySelector('input[name="manager_name"]');
        if(username){ username.addEventListener('blur', capFirst); }
        if(name){ name.addEventListener('blur', capName); }
      }
      if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', onReady);
      else onReady();
    })();
    </script>
</head>


<body>
    <h1>Hostel Management System</h1>
    <div class=" w3l-login-form">
        <h2>Manager Sign Up</h2>
        <?php
          if (isset($_GET['error'])) {
            $errorMsg = '';
            switch($_GET['error']) {
              case 'emptyfields': $errorMsg = 'Please fill in all fields'; break;
              case 'invalidusername': $errorMsg = 'Username must start with a capital letter'; break;
              case 'invalidname': $errorMsg = 'Name must start with a capital letter'; break;
              case 'invalidmobile': $errorMsg = 'Invalid mobile number (10 digits, starts with 6/7/8/9)'; break;
              case 'invalidemail': $errorMsg = 'Invalid email address'; break;
              case 'invalidpassword': $errorMsg = 'Password must contain letters and numbers'; break;
              case 'passwordcheck': $errorMsg = 'Passwords do not match'; break;
              case 'userexists': $errorMsg = 'Username already exists'; break;
              case 'sqlerror': 
                $errorMsg = 'Database error. Please try again.';
                if (isset($_GET['msg']) && !empty($_GET['msg'])) {
                  $errorMsg .= '<br><small>Error: ' . htmlspecialchars($_GET['msg']) . '</small>';
                }
                break;
              default: $errorMsg = 'An error occurred';
            }
            echo '<div style="color: red; margin-bottom: 15px; padding: 10px; background: #ffe6e6; border-radius: 5px;">' . htmlspecialchars($errorMsg) . '</div>';
          }
          if (isset($_GET['signup'])) {
            if ($_GET['signup'] == 'success') {
              echo '<div style="color: green; margin-bottom: 15px; padding: 10px; background: #e6ffe6; border-radius: 5px;">Signup successful! Please login.</div>';
            }
          }
        ?>
        <form action="includes/signup_manager.inc.php" method="POST" novalidate>

            <div class=" w3l-form-group">
                <label>Name</label>
                <div class="group">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="manager_name" placeholder="Full Name" required="required"
                      pattern="^[A-Z][a-zA-Z\s]*$" title="First letter capital, letters only" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Mobile Number</label>
                <div class="group">
                    <i class="fas fa-phone"></i>
                    <input type="text" class="form-control" name="mobile_no" placeholder="Mobile No" required="required"
                      pattern="^[6-9][0-9]{9}$" title="10 digits, starts with 6/7/8/9" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Email</label>
                <div class="group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email" required="required"
                      pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Valid email address" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Username</label>
                <div class="group">
                    <i class="fas fa-user-circle"></i>
                    <input type="text" class="form-control" name="manager_username" placeholder="Username" required="required"
                      pattern="^[A-Z][A-Za-z0-9_]*$" title="Must start with a capital letter; letters, numbers, underscore allowed" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Password</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="pwd" placeholder="Password" required="required"
                      pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$" title="Must contain letters and numbers" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Confirm Password</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="confirmpwd" placeholder="Confirm Password" required="required" />
                </div>
            </div>
            <button type="submit" name="signup-manager-submit">Sign Up</button>
        </form>
        <p class=" w3l-register-p">Already have an account?<a href="login-hostel_manager.php" class="register"> Login</a></p>
    </div>
    <footer>
        <p class="copyright-agileinfo"> &copy; 2018 DBMS Project. All Rights Reserved | Design by <a href="https://www.linkedin.com/in/bharat-reddy/">Bharat-Prajwal-Rakesh</a></p>
    </footer>

</body>

</html>

