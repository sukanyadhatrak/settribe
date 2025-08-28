<?php

       $servername = "localhost";
        $userrname = "root";
        $password = "";
        $databse = "companydb";

        $connection = new mysqli ($servername, $userrname, $password, $databse);
        if($connection->connect_error)
        {
            die("connection failed" .$connection->connect_error);
        }
        

       // $servername = "localhost";
        //$username = "root"; // Default XAMPP username
        //$password = "";     // Default XAMPP password (empty)
        //$dbname = "companydb"; // Replace with your database name

        // Create connection
        //$conn = mysqli_connect($servername, $username, $password, $dbname);

        // Check connection
        //if (!$conn) {
          //  die("Connection failed: " . mysqli_connect_error());
        //}
          //echo "";
        ?>

        