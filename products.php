<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Document</title>
   
</head>
<body>
<h1>Women Products</h1>
<div class="container">
    <div class="row">
        <?php
        define("DB_HOST","localhost:3307");
        define("DB_USER","root");
        define("DB_PASSWORD","");
        define("DB_DATABASE","edb");
        $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
        if($con==true)
        {
            $sql="select*from product";
            $r=mysqli_query($con,$sql);
            $i=0;
                $i++;
            while($row=mysqli_fetch_array($r,MYSQLI_BOTH))
            {
                
                if($row["Category"]=="Home decoration")
                {
               
        ?>
    <div class="col-lg-3 col-md-4 col-sm-6 mt-3">
                <div class="card">
                <img src="code/product_images/<?php echo $row['Product'];?>" class="card-img-top img-fluid" id="m<?php echo $i;?>" alt="..." style="height:300px;">
                <div class="card-body">
                    <h5 class="card-title" id="<?php echo "p".$i;?>"><?php echo $row['Title']; ?></h5>
                    <p class="card-text"><span id="price<?php echo $i; ?>"><?php echo $row['Price']; ?></span></p>
                    <!-- <a href="#" class="btn btn-primary">Buy</a> -->
                    <button class="btn btn-success buy" id="<?php echo $i; ?>">Add to cart</button>
                </div>
                </div>
            </div> 
            <?php
            }
        }
    }
    else{
        mysqli_error($con);
    }
            ?>
    </div>
</div>
 
</body>
</html>