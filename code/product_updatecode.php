<?php
require "myconnection.php";
//get hidden id name by product_update page
$id=$_POST['id'];
$title=$_POST['title'];
$price=$_POST['price'];
$category=$_POST['category'];
$filename=$_FILES['product']['name'];
//create an object of class
$db=new DBManager();
if($filename==""||$filename=null)   //file empty or null
{
    //write command to update recored  from table withought image
    $query="update product set Title='$title', Price='$price', Category='$category' where Id='$id'";
    $x=$db->InsertUpdateDelete($query);
    if($x==true)
    {
        echo "<script>alert('Product Update successfuly');window.location.href='product_management.php'</script>";
    }
    else{
        echo "<script>alert('Product Not Update successfuly');window.location.href='product_update.php'</script>";
    }

}

else{
    $filename=$_FILES['product']['name'];
    // echo $filename;
    //write command to update recored
    $sql="update product set Title='$title',Price='$price',Category='$category',Product='$filename' where Id='$id'";
    $x=$db->InsertUpdateDelete($sql);
    if($x==true)
    {
        move_uploaded_file($_FILES['product']['tmp_name'],"product_images/".$filename);
        echo "<script>alert('Product Update successfuly');window.location.href='product_management.php'</script>";
        
        
    }
    else{
        echo "<script>alert('Product not Update successfuly');window.location.href='product_update.php'</script>";
    }

}

?>