<?php
session_start();
?>
<script src="deletealert.js"></script>
<script src="deletejs.js"></script>
<script src="sweetalert.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


<?php
if(isset($_SESSION['message']) && $_SESSION['message'] !='')
{
  ?>
  <script>
    swal({
  title: "<?php echo $_SESSION['message']?>",
  //text: "You clicked the button!",
  icon: "<?php echo $_SESSION['message_code']?>",
  button : "ok, done"
        });
    </script>

  <?php
unset($_SESSION['message']);
}
?>