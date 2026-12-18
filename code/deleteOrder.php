<?php
$id=$_GET['d'];
define("DB_HOST","localhost:3307");
define("DB_USER","root");
define("DB_PASSWORD","");
define("DB_DATABASE","edb");
$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
if($con==true)
{
    //echo "Ok";
    $sql="delete from tableorder where Id='$id'";
    if(mysqli_query($con,$sql))
    {
        echo "<script>alert('Recored Deleted');window.location.href='displayOrder.php'</script>";
    }
    else{
        echo "<script>alert('Recored Not Deleted');window.location.href='displayOrder.php'</script>";
    }
}
else{
    mysqli_error($con);
}
?>