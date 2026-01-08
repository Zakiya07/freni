<?php
if($_POST['password'] === "0701"){
  header("Location: success.php");
}else{
  echo "<script>alert('Wrong password 😢');location='index.php'</script>";
}