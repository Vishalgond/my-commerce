<?php
require "myconnection.php";
//get value from addproduct form
$title=$_POST['title'];
$price=$_POST['price'];
$category=$_POST['category'];
$filename=$_FILES['product']['name'];
//Write command to insert recored into database table
$query="insert into product(Title,Price,Category,Product) values('$title','$price','$category','$filename')";
//create an object of  class
$db=new DBManager();
$x=$db->InsertUpdateDelete($query);
if($x==true)
{
    move_uploaded_file($_FILES['product']['tmp_name'],"product_images/".$filename);
    echo "<script>alert('product add successfully');window.location.href='product_management.php'</script>";
}
else{
    echo "<script>alert('Product Not inserted');window.location.href='addproduct.php'</script>";
}
?>