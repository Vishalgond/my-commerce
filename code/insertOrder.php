<?php
//get name from checkoutpage.php
$pname=$_POST['pname'];
$price=$_POST['price'];
$total=$_POST['total'];
$quanty=$_POST['qty'];
$gtotal=$_POST['gtotal'];
$name=$_POST['name'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$addr=$_POST['addr'];
//database connectivity
define("DB_HOST","localhost");
define("DB_USER","root");
define("DB_PASSWORD","");
define("DB_DATABASE","edb");
$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
if($con==true)
{
    $query="insert into tableorder(Pname,Price,Total,Quantity,Gtotal,Name,Mobile,Email,Address) values('$pname','$price','$total','$quanty','$gtotal','$name','$mobile','$email','$addr')";
    if(mysqli_query($con,$query))
    {
        echo "<script>alert('Recored save');window.location.href='displayOrder.php'</script>";
    }
    else{
        echo "<script>alert('Recored Not save');window.location.href='../checkoutpage.php'</script>";
    }

}
else{
    mysqli_error($con);
}
?>