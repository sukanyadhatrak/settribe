           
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

    <section class="container">   
                      <?php include('footer.php'); ?>
      <header>LOGIN</header>
      <form  method="post" action="code.php" class="form">
        <div class="column">
            <div class="input-box">
              <label for="Email">Email :</label>
              <input type="email" id="Email" action="code.php" name="Email" placeholder="Enter Email" required />
            </div>
          </div>
          <div class="column">
            <div class="input-box">
              <label for="Password">Password</label>
              <input type="password" id="Password"  name="Password" placeholder="Enter Password"  required>
            </div>
          </div>
           <div> 
              <a href="#">Forget Password</a>
            </div>
        </div>
        <button type="submit" name="login" >LOGIN</button>
        <p> Don't Have an Account?<a href="index.php"> Register User</a></button>
            </div>
       </form>
    </section>
  </body>
</html>