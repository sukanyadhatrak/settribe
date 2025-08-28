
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

    <title>Student Edit</title>
</head>
<body>
  
    <div class="container mt-5">
                   <?php include('footer.php'); ?>


        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Student Edit 
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['RegId']))
                        {
              $RegId = mysqli_real_escape_string($connection, $_GET['RegId']);
                  $query = "SELECT * FROM registrationform WHERE RegId='$RegId' ";
                    $query_run = mysqli_query($connection, $query);

                            if(mysqli_num_rows($query_run) > 0)
                            {
                                $registrationform = mysqli_fetch_array($query_run);
                                ?>

<form  action="code.php" method="post" class="form">
       <form  method="POST">
         <input type="hidden" name="RegId" value="<?= $registrationform['RegId']; ?>">
        <div class="column">
            <div class="input-box">
              <label for="Full_Name">Full Name</label>
              <input type="text" id="Full_Name" value="<?=$registrationform['Full_Name'];?>"  name="Full_Name">
            </div>
            <div class="input-box">
              <label for="Email">Email</label>
              <input type="Email" id="Email"  name="Email" value="<?=$registrationform['Email'];?>" >
            </div>
          </div>
          <div class="column">
            <div class="input-box"> 
              <label for="password">Password</label>
              <input type="Password" id="Password"  name="Password" value="<?=$registrationform['Password'];?>"  onkeyup="validatePassword()" >
            </div>
            <div class="input-box">
              <label for="confirm_password">Confirm Password</label>
              <input type="password" id="confirm_password" name="confirm_password"  value="<?=$registrationform['Password'];?>"  onkeyup="validatePassword()" >
              <p id="password_match_message" style="color: red;"></p>
            </div>
          </div>
        <div class="input-box">
          <label for="Mobile">Mobile No:</label>
          <input type="tel" id="Mobile" name="Mobile" pattern="[0-9]{10}" value="<?=$registrationform['Mobile'];?>" required>
          <span id="mobileError" style="color: red;"></span>
         </div>
       <div class="gender-box">
          <h3>Gender</h3>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="Gender" value="<?=$registrationform['Gender'];?>" checked />
              <label for="check-male">Male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" value="<?=$registrationform['Gender'];?>" name="Gender" />
              <label for="check-female">Female</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-other" value="<?=$registrationform['Gender'];?>" name="Gender" />
              <label for="check-other">Other</label>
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
      
        <button  type="submit" name="update_student"> Update</button>
            </div>
        <button type="view" name="view"> <a href="viewdata.php"> View Users</a></button>

      </form>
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

</body>
</html>