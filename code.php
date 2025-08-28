<?php
session_start();
 include 'connection.php';

?>

<?php


if(isset($_POST['delete_student']))
{
    $RegId = mysqli_real_escape_string($connection, $_POST['RegId']);

    $query = "DELETE FROM registrationform WHERE RegId='$RegId' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
       echo 200;
    }
    else
    {
        echo 500;
    }
}

if(isset($_POST['update_student']))
{
    $RegId = mysqli_real_escape_string($connection, $_POST['RegId']);
    $Full_Name = mysqli_real_escape_string($connection, $_POST['Full_Name']);
    $Email = mysqli_real_escape_string($connection, $_POST['Email']);
    $Mobile = mysqli_real_escape_string($connection, $_POST['Mobile']);
    $Password = mysqli_real_escape_string($connection, $_POST['Password']);
    $Gender = mysqli_real_escape_string($connection, $_POST['Gender']);
    $Country = mysqli_real_escape_string($connection, $_POST['Country']);


    $query = "UPDATE registrationform SET Full_Name='$Full_Name', Email='$Email', Mobile='$Mobile', Password='$Password', Gender='$Gender', Country='$Country' WHERE RegId='$RegId' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['message'] = "Student Updated Successfully";
        $_SESSION['message_code'] = "success";

        header("Location: viewdata.php");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "Student Not Updated";
        $_SESSION['message_code'] = "error";

        header("Location: viewdata.php");
        exit(0);
    }

}


if(isset($_POST['save_student']))
{
    
    $Full_Name = mysqli_real_escape_string($connection, $_POST['Full_Name']);
    $Email = mysqli_real_escape_string($connection, $_POST['Email']);
    $Mobile = mysqli_real_escape_string($connection, $_POST['Mobile']);
    $Password = mysqli_real_escape_string($connection, $_POST['Password']);
    $Gender = mysqli_real_escape_string($connection, $_POST['Gender']);
    $Country = mysqli_real_escape_string($connection, $_POST['Country']);


    $query = "INSERT INTO registrationform (Full_Name,Email,Mobile,Password,Gender,Country) VALUES ('$Full_Name','$Email','$Mobile','$Password','$Gender','$Country')";

    $query_run = mysqli_query($connection, $query);
    if($query_run)
    {
        $_SESSION['message'] = "Student Created Successfully";
        $_SESSION['message_code'] = "success";

        header("Location: index.php");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "Student Not Created";
        $_SESSION['message_code'] = "error";

        header("Location: index.php");
        exit(0);
    }
}

?>

<?php
        include 'connection.php';
        
  if(isset($_POST['login']))
    {
     
          $Email = $_POST['Email'];
          $Password = $_POST['Password'];

           $sql = "SELECT RegId,Email FROM registrationform WHERE Email= '{$Email}' AND Password= '{$Password}' ";
           $result = mysqli_query ($connection, $sql);
              

              if(mysqli_num_rows($result)>0)
                 while ($row = mysqli_fetch_assoc($result)){
                
                session_start();
                    $_SESSION["Email"] = $row['Email'];
                    $_SESSION["RegId"] = $row['RegId'];

                    header("Location: {$localhost} /sukanya/user.php");                
            }
            else{
                $_SESSION['message'] = "User Not Available";
                $_SESSION['message_code'] = "error";

             header("Location: login.php");
            exit(0);
            }
          }
        
        ?> 