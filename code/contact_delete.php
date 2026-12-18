<?php
require "myconnection.php";
//get id from contact_management page
$id=$_GET['x'];
//write query for delete recored in database
$query="delete from contects where Id='$id'";
//create an object of class
$db=new DBManager();
$x=$db->InsertUpdateDelete($query);
if($x==true)
{
    echo "<script>alert('recored deleted');window.location.href='contact_management.php'</script>";
}
else{
    echo "<script>alert('recored not deleted');window.location.href='contact_management.php'</script>";
}
?>