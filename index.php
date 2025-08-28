
<?php
  require_once('connection.php');
   //include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title> 
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
  <div>

 
  </div>
    <section class="container">
                   <?php include('footer.php'); ?>

      <header>Registration Form</header>
      <form onsubmit="return validateForm()" method="post" action="code.php" class="form">
        <div class="column">
            <div class="input-box">
              <label for="Full_Name">Full Name</label>
              <input type="text" id="Full_Name"  name="Full_Name" placeholder="Enter name" required />
            </div>
            <div class="input-box">
              <label for="Email">Email</label>
              <input type="Email" id="Email"  name="Email" placeholder="Enter email" required />
            </div>
          </div>
          <div class="column">
            <div class="input-box">
              <label for="Password">Password</label>
              <input type="password" id="Password"  name="Password" placeholder="Enter Password" onkeyup="validatePassword()" required>
            </div>
            <div class="input-box">
              <label for="confirm_password">Confirm Password</label>
              <input type="password" id="confirm_password" name="confirm_password"  placeholder="Re Enter password" onkeyup="validatePassword()" required>
              <p id="password_match_message" style="color: red;"></p>
            </div>
          </div>
        <div class="input-box">
          <label for="Mobile">Mobile No:</label>
          <input type="tel" id="Mobile" name="Mobile" placeholder="Enter 10-digit mobile number" required>
          <span id="mobileError" style="color: red;"></span>
         </div>
       <div class="gender-box">
          <h3>Gender</h3>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="Gender" value="male" checked />
              <label for="check-male">Male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" value="female" name="Gender" />
              <label for="check-female">Female</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-other" value="other" name="Gender" />
              <label for="check-other">Other</label>
            </div>
          </div>
        </div>
           <div class="input-box address">
           <div class="column">
            <div class="select-box">
              <select name="Country" id="Country">
                <option>Country</option>
                <option>India</option>
                <option>America</option>
                <option>Turkey</option>
                <option>Japan</option>
                <option>China</option>
                <option>Nepal</option>
              </select>
            </div>
          
          </div>
      
        </div>
        <button type="submit" name="save_student" onclick="return validateForm()">Submit</button>
            </div>
        <button type="view" name="view"> <a href="viewdata.php"> View Users</a></button>

      </form>
    </section>
  </body>
  <script>
    function validateForm() {
    const isPasswordValid = validatePassword();
    const isMobileValid = validateMobileNumber();

    if (isPasswordValid && isMobileValid) {
        alert('Form submitted successfully!');
        return true; // Allow form submission
    } else {
        return false; // Prevent form submission
    }
    function validateMobileNumber() {
        const mobileInput = document.getElementById("mobileNumber");
        const mobileError = document.getElementById("mobileError");
        const mobilePattern = /^[1-9]\d{9}$/; 

        if (!mobilePattern.test(mobileInput.value)) {
            mobileError.textContent = "Please enter a valid 10-digit mobile number.";
            return false; 
        } else {
            mobileError.textContent = ""; 
            return true; 
        }
    }
    function validatePassword() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const messageElement = document.getElementById('password_match_message');

            if (password !== confirmPassword) {
                meFinssageElement.textContent = "Passwords do not match!";
                return false;
            } else {
                messageElement.textContent = "";
                return true;
            }
        }
        
}
</script>

  


</html>