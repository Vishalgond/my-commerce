<?php
require "myconnection.php";
//get value from form
$name=$_POST['name'];
$email=$_POST['email'];
$mob=$_POST['mobile'];
$msg=$_POST['msg'];
//write command to insert recored into database table
$cmd="insert into contects(Name,Email,Mobile,Message) values('$name','$email','$mob','$msg')";
//create an object of class
$db=new DBManager();
$x=$db->InsertUpdateDelete($cmd);
if($x==true)
echo "<script>alert('Recored saved');window.location.href='../contactus.php'</script>";
else
echo "<script>alert('Recored not saved');window.location.href='../contactus.php'</script>";
?>