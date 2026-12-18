<?php
define("DB_HOST","localhost:3307");
define("DB_USER","root");
define("DB_PASSWORD","");
define("DB_DATABASE","edb");
$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
if($con)
{
    //echo "ok";
    $id=$_POST['id'];
    $pname=$_POST['pname'];
    $price=$_POST['price'];
    $total=$_POST['total'];
    $qty=$_POST['qty'];
    $gtotal=$_POST['gtotal'];
    $name=$_POST['name'];
    $mob=$_POST['mobile'];
    $email=$_POST['email'];
    $address=$_POST['addr'];
    echo $id;
    $sql="update tableorder set Pname='$pname',Price='$price',Total='$total',Quantity='$qty',Gtotal='$gtotal',Name='$name',Mobile='$mob',Email='$email',Address='$address' where Id='$id'";
    if(mysqli_query($con,$sql))
    {
        echo "update recored";
    }
    else{
        echo "not updated recored";
    }
}
else{
    mysqli_error($con);
}
?>