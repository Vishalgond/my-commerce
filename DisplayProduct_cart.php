<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css"> -->
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <script rel="js/bootstrap.min.js"></script>
    <script rel="js/bootstrap.bundle.min.js"></script>
    <title>Admin</title>
    <style>
      
    </style>
</head>
<body>
    <?php include 'header2.php';?>

    <?php
    define("DB_HOST","localhost:3307");
    define("DB_USER","root");
    define("DB_PASSWORD","");
    define("DB_DATABASE","edb");
    $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
    if($con==true)
    {
        $sql="select*from product";
        $res=mysqli_query($con,$sql);
        echo "<table class='table table-responsive text-center'>";
        echo "<tr><th>Id</th><th>Product</th><th>Title</th><th>Price</th><th>Category</th><th>Total Amount</th></tr>";
        while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
        {
            
        }
    }
    ?>
    
</body>
</html>
