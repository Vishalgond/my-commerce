<?php
require "myconnection.php";
//get id from product management page
$id=$_GET['d'];
//Write command to delete recored from database table
$query="delete from product where Id='$id'";
//create an object of class
$db=new DBManager();
$x=$db->InsertUpdateDelete($query);
if($x==true)
{
    echo "<script>alert('Recored deleted');window.location.href='product_management.php'</script>";
}
else{
    echo "<script>alert('Recored not deleted');window.location.href='product_management.php'</script>";
}
?>