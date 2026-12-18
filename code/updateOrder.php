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
<div class="container-fluid">
<h1 class="bg-light text-success text-center">Update Order </h1>
<div class="row">
    <div class="col-lg-3"></div>
        <?php
       $id=$_GET['d'];
       define("DB_HOST","localhost:3307");
       define("DB_USER","root");
       define("DB_PASSWORD","");
       define("DB_DATABASE","edb");
       $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
       if($con==true)
       {
           $sql="select*from tableorder where Id='$id'";
           $res=mysqli_query($con,$sql);
           if($r=mysqli_fetch_array($res,MYSQLI_BOTH))
           {
            ?>
            <div class="col-lg-3 form p-5 bg-success text-light">
            <form action="updateOrderCode.php" method="post">
                <input type="hidden" name="id" value="<?php echo $r['Id'];?>">
                Pname
            <input type="text" name="pname" class="form-control" id="pname" value="<?php echo $r['Pname'];?>"><br>
            Price
            <input type="number" name="price" class="form-control" id="price" value="<?php echo $r['Price'];?>"><br>
            Total
            <input type="number" name="total" class="form-control" id="total" value="<?php echo $r['Total'];?>"><br>
            Quantity
            <input type="number" name="qty" class="form-control" id="qty" value="<?php echo $r['Quantity'];?>"><br>
            Gtotal
            <input type="number" name="gtotal" class="form-control" id="gtotal" value="<?php echo $r['Gtotal'];?>">
           </form>
        </div>
        <div class="col-lg-3 form p-5 bg-success text-light">
        <form action="updateOrderCode.php" method="post">
        <input type="hidden" name="id" value="<?php echo $r['Id'];?>">

                User Name<br>
                <input type="text" name="name" class="form-control" value="<?php echo $r['Name'];?>"><br>
                Mobile Number<br>
                <input type="text" name="mobile" class="form-control" value="<?php echo $r['Mobile'];?>"><br>
                Email Address<br>
                <input type="email" name="email" class="form-control" value="<?php echo $r['Email'];?>"><br>
                Address<br>
                <textarea name="addr" class="form-control"><?php echo $r['Address'];?></textarea><br><br>
                <button class="btn btn-light">Confirm Order</button>
            </form>
        </div>
        <?php
           }
        }
        else{
            mysqli_error($con);
        }
        ?>
    <div class="col-lg-3"></div>
</div>
</div>
</body>
</html>