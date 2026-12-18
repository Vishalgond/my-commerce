<?php
require "myconnection.php";
//get value from change password
$np=$_POST['npass'];
$cp=$_POST['cpass'];
session_start();
if($np==$cp)
{
$a=$_SESSION["aid"];//get
$cmd="update login set password='$np' where Email='$a'";
//create an object of DBManager class
$db=new DBManager();
if($db->InsertUpdateDelete($cmd))
{
echo "<script>alert('Password change successfully');window.location.href='../login.php'</script>";
}
else{
    echo "<script>alert('Password Not changed');window.location.href='changepassword.php'</script>";
}
}
else{
    echo "<script>alert('Plzz confirm password');window.location.href='changepassword.php'</script>";
}
?>