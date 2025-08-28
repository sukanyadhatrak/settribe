
<?php
 include 'connection.php';
        ?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>view data</title>
</head>
<body>
  
    <div class="container mt-4">
                   <?php include('footer.php'); ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Users Details
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <thead>

              <tr>
                <th>RegId </th>
                <th>Full_Name</th>
                <th>Email </th>
                <th>Password </th>
                <th>Mobile </th>
                <th>Gender</th>
                <th>Country </th>
                <th>Action</th>
            </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $query = "SELECT * FROM registrationform";
                                    $query_run = mysqli_query($connection, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        foreach($query_run as $registrationform)
                                        {
                                            ?>
                                            <tr>
                                                <td><?= $registrationform['RegId']; ?></td>
                                                <td><?= $registrationform['Full_Name']; ?></td>
                                                <td><?= $registrationform['Email']; ?></td>
                                                <td><?= $registrationform['Password']; ?></td>
                                                <td><?= $registrationform['Mobile']; ?></td>  
                                                <td><?= $registrationform['Gender']; ?></td>
                                                <td><?= $registrationform['Country']; ?></td>
                                                <td>
                                                    <a href="edit.php?RegId=<?= $registrationform['RegId']; ?>" class="btn btn-success btn-sm">Edit</a>
                                                     <button class="btn btn-danger btn-sm delete_student" value="<?= $registrationform['RegId']; ?>" >Delete</button>
                                                    
                                                </td>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo "<h5> No Record Found </h5>";
                                    }
                                ?>
                                
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>

    
</body>
</html>