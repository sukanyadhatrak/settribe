<?php
 $servername = "localhost";
        $userrname = "root";
        $password = "";
        $databse = "companydb";

        $connection = new mysqli ($servername, $userrname, $password, $databse);
        if($connection->connect_error)
        {
            die("connection failed" .$connection->connect_error);
        }?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Student View</title>
</head>
<body>

    <div class="container mt-5">

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Student View Details 
                            <a href="viewdata.php" class="btn btn-danger float-end">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['RegId']))
                        {
                            $RegId = mysqli_real_escape_string($con, $_GET['RegId']);
                            $query = "SELECT * FROM registrationform WHERE RegId='$RegId' ";
                            $query_run = mysqli_query($connection, $query);

                            if(mysqli_num_rows($query_run) > 0)
                            {
                                $registrationform = mysqli_fetch_array($query_run);
                                ?>
                                
                               <div class="column">
            <div class="input-box">
              <label for="fullname">Full Name</label>
              <input type="text" id="fullname" value="<?=$registrationform['Full_Name'];?>"  name="fullname">
            </div>
            <div class="input-box">
              <label for="email">Email</label>
              <input type="email" id="email"  name="email" value="<?=$registrationform['Email'];?>" >
            </div>
          </div>
          <div class="column">
            <div class="input-box">
              <label for="password">Password</label>
              <input type="password" id="password"  name="password" value="<?=$registrationform['Password'];?>"  onkeyup="validatePassword()" >
            </div>
            <div class="input-box">
              <label for="confirm_password">Confirm Password</label>
              <input type="password" id="confirm_password" name="confirm_password"  value="<?=$registrationform['Password'];?>"  onkeyup="validatePassword()" >
              <p id="password_match_message" style="color: red;"></p>
            </div>
          </div>
        <div class="input-box">
          <label for="mobileNumber">Mobile No:</label>
          <input type="tel" id="mobileNumber" name="mobileNumber" pattern="[0-9]{10}" value="<?=$registrationform['Mobile'];?>" required>
          <span id="mobileError" style="color: red;"></span>
         </div>
       <div class="gender-box">
          <h3>Gender</h3>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="gender" value="<?=$registrationform['Gender'];?>" checked />
              <label for="check-male">Male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" value="<?=$registrationform['Gender'];?>" name="gender" />
              <label for="check-female">Female</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-other" value="<?=$registrationform['Gender'];?>" name="gender" />
              <label for="check-other">Other</label>
            </div>
          </div>
        </div>
           <div class="input-box address">
           <div class="column">
            <div class="select-box">
              <select name="country" id="country">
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

                                <?php
                            }
                            else
                            {
                                echo "<h4>No Such Id Found</h4>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>