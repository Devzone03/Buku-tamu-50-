<?php
  include "service/database.php";

  if (isset($_POST['Login'])) {
      $username=$_POST['username'];
      $password=$_POST['password'];

      $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
      
      $result = $db->query($sql);

      if($result->num_rows > 0) {
          echo "datanya ada";
      }else {
          echo  "akun tidak ditemukan";
      }

      echo $username;
      echo " ";
      echo $password;
  } 
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
    <?php include "layout/header.html" ?>
  <h3>Masuk Akun</h3>
  <form action="Login.php" method="POST">
    <input type="text" placeholder="username" name="username"/>
    <input type="password" placeholder="password" name="password"/>
    <button type="submit" name="Login">Masuk sekarang</button>
  </form>
    <?php include "layout/footer.html" ?>
</body>
</html>