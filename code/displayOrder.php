<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <title>Document</title>
</head>
<body>
    <h1 class="text-center bg-light" style="color:teal;">Display Order Details</h1>
<?php
//database connectivity
define("DB_HOST","localhost");
define("DB_USER","root");
define("DB_PASSWORD","");
define("DB_DATABASE","edb");
$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
if($con==true)
{
   $query="select*from tableorder";
   $res=mysqli_query($con,$query);
   echo "<table border='1' class='table table-responsive text-center'>";
   echo "<tr class='bg-dark text-light'><th>Id</th><th>Pname</th><th>Price</th><th>Total</th><th>Quantity</th><th>Gtotal</th><th>Name</th><th>Mobile</th><th>Email</th><th>Address</th><th>Delete</th><th>Update</th></tr>"; 
   while($r=mysqli_fetch_array($res))
   {
    echo "<tr><td>".$r['Id']."</td><td>".$r['Pname']."</td><td>".$r['Price']."</td><td>".$r['Total']."</td><td>".$r['Quantity']."</td><td>".$r['Gtotal']."</td><td>".$r['Name']."</td><td>".$r['Mobile']."</td><td>".$r['Email']."</td><td>".$r['Address']."</td><td><a href='deleteOrder.php?d=".$r['Id']."'><span class='fa fa-trash text-danger fs-4'></span></a></td><td><a href='updateOrder.php?d=".$r['Id']."'><span class='fa fa-edit text-success fs-4'></span></a></td></tr>";
   }
   echo "</table>";
}
else{
    mysqli_error($con);
}
?>
</body>
</html>