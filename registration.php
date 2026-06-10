<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Direktori Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
  <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" media="all">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <style>
    .modal-header, h4, .close {
      background-color: #367fa9;
      color:white !important;
      text-align: center;
      font-size: 30px;
  }
  .btn-success {
  color: #fff;
  background-color: #367fa9;
  border-color: #367fa9;
}

.btn-success:hover {
  color: #fff;
  background-color: #367fa9;
  border-color: #367fa9;
}

.btn-success:focus, .btn-success.focus {
  box-shadow: 0 0 0 0.2rem #367fa9(40, 167, 69, 0.5);
}

.btn-success.disabled, .btn-success:disabled {
  color: #fff;
  background-color: #367fa9;
  border-color: #367fa9;
}

.btn-success:not(:disabled):not(.disabled):active, .btn-success:not(:disabled):not(.disabled).active,
.show > .btn-success.dropdown-toggle {
  color: #fff;
  background-color: #367fa9;
  border-color: #367fa9;
}

.btn-success:not(:disabled):not(.disabled):active:focus, .btn-success:not(:disabled):not(.disabled).active:focus,
.show > .btn-success.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.2rem #367fa9;
}

  .modal-footer {
      background-color: #fff;
  }
  </style>
</head>
<body>
<div class="container">
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header" style="padding:35px 50px;">
          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          <h4>Direktori Registration</h4>
        </div>
        <?php if(isset($valid) && $valid == 'false') { ?>
        <div class="alert alert-danger">
          Invalid Email or Password
                </div>
                <?php };
                if(isset($valid) && $valid == 'true') { ?>
        <div class="alert alert-danger">
         Registration Sucessfully
                </div>
                <?php };
                if(isset($valid) && $valid == 'Allready') { ?>
        <div class="alert alert-danger">
         This Admin Allready Register
                </div>
                <?php } ?>       
        <div class="modal-body" style="padding:40px 50px;">
        <form method="post" action="cek_registration.php">
              <div class="box-body">
                <div class="form-group">
                    <label for="largeInput">Nama</label>
                    <input type="text" name="nama_admin" class="form-control form-control" id="defaultInput" placeholder="Masukkan Nama...">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" class="form-control form-control" id="defaultInput" placeholder="Masukkan Email...">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="text" name="password" class="form-control form-control" id="defaultInput" placeholder="Masukkan Password...">
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <input type="text" name="role" class="form-control form-control" id="defaultInput" placeholder="Masukkan Role...">
    
                </div>
            
            <div class="checkbox">
              <label><input type="checkbox" value="" checked>Remember me</label>
            </div>
            <button type="submit" name="btn-simpan" class="form-control btn btn-success btn-block">Submit</button>
             <!--  <button type="submit" class="btn btn-success btn-block"><span class="glyphicon glyphicon-off"></span> Submit</button> -->
          </form>
        </div>
        <div class="modal-footer">
          <p>Allready Register <a href="index.php ">Login</a></p>
        </div>
      </div>
      
    </div>
  </div> 
</div>
<script type="text/javascript">
    $(window).on('load',function(){
        $('#myModal').modal('show');
    });

    $('#myModal').modal({
    backdrop: 'static',   // This disable for click outside event
    keyboard: true        // This for keyboard event
})
</script>
</body>
</html>
