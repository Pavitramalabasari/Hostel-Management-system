<!DOCTYPE html>
<html lang="en">

<head>
    <title>SIGNUP PAGE</title>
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
      function toLowerRoll(e){ e.target.value = e.target.value.toLowerCase(); }
      function capName(e){
        var v = e.target.value.trim();
        if(!v) return;
        e.target.value = v.charAt(0).toUpperCase() + v.slice(1);
      }
      function onReady(){
        var roll = document.querySelector('input[name="student_roll_no"]');
        var fn = document.querySelector('input[name="student_fname"]');
        var ln = document.querySelector('input[name="student_lname"]');
        if(roll){ roll.addEventListener('input', toLowerRoll); }
        if(fn){ fn.addEventListener('blur', capName); }
        if(ln){ ln.addEventListener('blur', capName); }
      }
      if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', onReady);
      else onReady();
    })();
    </script>
</head>


<body>
    <h1>Hostel Room Allocation System</h1>
    <div class=" w3l-login-form">
        <h2>Sign Up Here</h2>
        <form action="includes/signup.inc.php" method="POST" novalidate>

            <div class=" w3l-form-group">
                <label>Student Roll No</label>
                <div class="group">
                    <i class="fas fa-id-badge"></i>
                    <input type="text" class="form-control" name="student_roll_no" placeholder="Roll No" required="required"
                      pattern="^02fe(22|23|24|25|26)(bcs|bci|bme|bca|bee|bch|bcv)[0-9]{3}$"
                      title="Format: 02fe(22-26)(bcs|bci|bme|bca|bee|bch|bcv) followed by 3 digits, e.g., 02fe22bcs117 (case-insensitive)" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>First Name</label>
                <div class="group">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="student_fname" placeholder="First Name" required="required"
                      pattern="^[A-Z][a-zA-Z]*$" title="First letter capital, letters only" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Last Name</label>
                <div class="group">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="student_lname" placeholder="Last Name" required="required"
                      pattern="^[A-Z][a-zA-Z]*$" title="First letter capital, letters only" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Mobile No</label>
                <div class="group">
                    <i class="fas fa-phone"></i>
                    <input type="text" class="form-control" name="mobile_no" placeholder="Mobile No" required="required"
                      pattern="^[6-9][0-9]{9}$" title="10 digits, starts with 6/7/8/9" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Department</label>
                <div class="group">
                    <i class="fas fa-graduation-cap"></i>
                    <select class="form-control" name="department" required="required">
                        <option value="" disabled selected>Select Department</option>
                        <option value="CSE">Computer Science and Engineering</option>
                        <option value="IT">Information Technology</option>
                        <option value="ECE">Electronics and Communication Engineering</option>
                        <option value="EEE">Electrical and Electronics Engineering</option>
                        <option value="ME">Mechanical Engineering</option>
                        <option value="CE">Civil Engineering</option>
                        <option value="CHE">Chemical Engineering</option>
                        <option value="AE">Aerospace Engineering</option>
                        <option value="BT">Biotechnology</option>
                        <option value="PIE">Production/Industrial Engineering</option>
                        <option value="ICE">Instrumentation and Control Engineering</option>
                        <option value="MME">Metallurgical and Materials Engineering</option>
                        <option value="MIN">Mining Engineering</option>
                        <option value="BCA">Computer Applications</option>
                        <option value="BCS">Computer Science</option>
                        <option value="BCI">Computer/Information</option>
                        <option value="BME">Mechanical</option>
                        <option value="BEE">Electrical</option>
                        <option value="BCH">Chemical</option>
                        <option value="BCV">Civil</option>
                    </select>
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Year of Study</label>
                <div class="group">
                    <i class="fas fa-calendar"></i>
                    <select class="form-control" name="year_of_study" required="required">
                        <option value="" disabled selected>Select Year</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                    </select>
                </div>
            </div>

          <!--  <div class=" w3l-form-group">
                <label>Email:</label>
                <div class="group">
                    <i class="fas fa-envelope"></i>
                    <input type="text" class="form-control" name="mail" placeholder="Email" required="required" />
                </div>
            </div>-->

            <div class=" w3l-form-group">
                <label>Password:</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="pwd" placeholder="Password" required="required"
                      pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$" title="Must contain letters and digits" />
                </div>
            </div>

            <div class=" w3l-form-group">
                <label>Confirm Password:</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="confirmpwd" placeholder="Confirm Password" required="required" />
                </div>
            </div>
            <!--<div class="forgot">
                <a href="#">Forgot Password?</a>
                <p><input type="checkbox">Remember Me</p>
            </div>-->
            <button type="submit" name="signup-submit">Sign Up</button>
        </form>
        <p class=" w3l-register-p">Already a member?<a href="index.php" class="register"> Login</a></p>
    </div>
    <footer>
        <p class="copyright-agileinfo"> &copy; 2018 DBMS Project. All Rights Reserved | Design by <a href="https://www.linkedin.com/in/bharat-reddy/">Bharat-Prajwal-Rakesh</a></p>
    </footer>

</body>

</html>
