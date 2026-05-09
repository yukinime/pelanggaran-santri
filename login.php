<?php require 'php/config.php'; session_start(); if(isset($_SESSION['c_admin'])){ header('location:admin/'); }elseif(isset($_SESSION['c_guru'])){ header('location:guru/');}elseif(isset($_SESSION['c_orangtua'])){ header('location:walimurid/'); }?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login Poin Pelanggaran Santri</title>
  <link rel="icon" href="favicon.ico">
  <link rel="shortcut icon" href="php/img/mihafavicon.ico">
  <script type="text/javascript" src="jquery.js"></script> 
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="theme/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="theme/dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="theme/plugins/iCheck/square/blue.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style type="text/css">
    body {
  font-family: 'Poppins', sans-serif;
  background: url('theme/dist/img/bc.jpg') no-repeat center center fixed;
  background-size: cover;
}

.login-box {
  margin-top: 60px;
}

.login-box-body {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 10px;
  padding: 40px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
}

.login-logo h3 {
  font-weight: 700;
  font-size: 24px;
}

.login-box-msg {
  font-family: sans-serif;
  font-size: 22px;
  font-weight: 700;
  margin-bottom: 20px;
}

.form-control {
  border-radius: 5px;
  padding: 10px;
  font-size: 14px;
}

.btn-primary {
  background-color: #007bff;
  border: none;
  padding: 10px;
  font-size: 16px;
  border-radius: 5px;
  transition: all 0.3s ease-in-out;
}

.btn-primary:hover {
  background-color: #0056b3;
}

select.form-control {
  height: 40px;
}

.alert {
  font-size: 14px;
  padding: 10px;
  border-radius: 5px;
}

footer {
  text-align: center;
  padding-top: 20px;
  color: #444;
  font-size: 14px;
}

  </style>
</head>
<?php ?>
<body class="hold-transition login-page" style="background:url(theme/dist/img/bc.jpg)
no-repeat center center fixed; background-size: cover;
 -webkit-background-size: cover; 
 -moz-background-size: cover; -o-background-size: cover;"><div class="login-box">
  <div class="login-logo">
    <h3><font color="blue">Sistem Informasi<br>Poin Pelanggaran Santri</h3></a></strong>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
	<p class=" login100-form-title p-b-26 ">
	<center>
	<img src='./assets/logo1.png' style="max-height:120px">
	</center>
	</p>
    <p class="login-box-msg"><font color="blue"> Pesantren Nihayatul Amal Purwasari </p>
    <p><i class="btn btn-block btn-success btn-flat"></i></p>  
    <?php if(isset($_SESSION['pesan']) && $_SESSION['pesan']=='gagal'){?>
      <p><div style="display: none;" class="alert alert-danger alert-dismissable">Username atau Password Salah!
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      </div></p>
    <?php }$_SESSION['pesan'] = '';?>
    <form action="php/<?php echo md5('login'); ?>" method="post">
  <div class="form-group has-feedback">
    <label>Username</label>
    <input type="text" name="username" class="form-control" placeholder="Isi dengan NISN siswa" required="" autocomplete="" autofocus="">
    <span class="glyphicon glyphicon-user form-control-feedback"></span>
  </div>
  <div class="form-group has-feedback">
    <label>Password</label>
    <input type="password" name="password" class="form-control" placeholder="Isi password anda" required="" autocomplete="off">
    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
  </div>
  <button class="btn btn-primary btn-flat btn-lg" style="width:100%;">Log In <i class="glyphicon glyphicon-log-in"></i></button>
</form>
          <footer>
  <strong><span style="color: blue;">Pesantren Nihayatul Amal Purwasari</span></strong><br>
  Copyright © <script>document.write(new Date().getFullYear())</script> All rights reserved.
</footer>

        </div><!-- /.container -->
      </footer>

  </div>
</div>


<!-- jQuery 2.2.3 -->
<script src="theme/plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="theme/bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="theme/plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
<script>
//angka 500 dibawah ini artinya pesan akan muncul dalam 0,5 detik setelah document ready
$(document).ready(function(){setTimeout(function(){$(".alert").fadeIn('fast');}, 100);});
//angka 3000 dibawah ini artinya pesan akan hilang dalam 3 detik setelah muncul
setTimeout(function(){$(".alert").fadeOut('fast');}, 10000);
</script>
</body>
</html> 
