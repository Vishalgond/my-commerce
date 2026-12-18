<?php
session_start();
define("DB_HOST","localhost:3307");
define("DB_USER","root");
define("DB_PASSWORD","");
define("DB_DATABASE","edb");
$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
if($con==true)
{
$email=$_POST['email'];
$passwd=$_POST['passwd'];
$sql="select*from login where Email='$email' and Password='$passwd'";
$r=mysqli_query($con,$sql);
if(mysqli_num_rows($r)>0)
{
    //set session
    $_SESSION['aid']=$email;
    echo "<script>alert('welcome to admin Zone');window.location.href='admin.php'</script>";
}
else{
    echo "<script>alert('Incorrect Id or password');window.location.href='../login.php'</script>";
}
}
else{
    mysqli_error($con);
}
?>