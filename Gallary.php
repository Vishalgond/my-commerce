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
    <script>
        var i=0,sum=0;
       $(document).ready(function(){
        $("button").click(function(){
            var b=$(this).text();
            var pid=$(this).attr("id");
            // alert(pid);
            var p=parseInt($("#price"+pid).text());
            if(b=="Buy")
            {
                i++;
                $(this).text("Cancel");
                $(this).css("background","teal");
                sum=parseInt(sum)+p;
            }
            else{
                i--;
                $(this).text("Buy");
                $(this).css("background","green");
                sum=parseInt(sum)-p;
            }
            //alert(sum)
            $("#sp").text(i);
            $("#pri").text(sum+"Rs.");
        })

        //drop side list 
        $(".drop").click(function(){
                   $(".list").slideToggle(1000);
                });

       $(".drop2").click(function(){
                   $(".list2").slideToggle(1000);
                });
                $(".drop3").click(function(){
                   $(".list3").slideToggle(1000);
                });

       })
    </script>
    <style>
         *{
            padding:0px;
            margin:0px;
            text-decoration:none;
        }
        .filter{min-height:900px;height:auto;}
        .list{display:none;}
        .list2{display:none;}
        .list3{display:none;}
        .list a{text-decoration:none;}
        .list2 a{text-decoration:none;}
        .list3 a{text-decoration:none;}
        .star{
            color:#ffe9a1;
            font-size:18px;
        }
        h1{color:teal;}
    </style>
    <title>Gallary</title>
</head>
<body>
<?php include 'header.php'; ?>
    <section>
        <div class="container-fluid">
           
            <div class="row">
                <!--start filters-->
                <div class="col-lg-2 pt-3">
                <div class="row">
                    <div class="col-lg-11  bg-gray filter">
                        <h6>Filters</h6>
                        <hr/>
                        <p>PICK A CATEGORY</p>
                        <u class="fw-bold" style="color:gray;">Clotging and Accesser </u> <span class=" fa fa-caret-down ms-3 drop"></span>
                        <div class="row">
                            <div class="col-lg-12 list">
                            <p>Women's Clothes </p>
                        <p>Women's Dresses </p>
                        <p>Women's Tops</p>
                        <p>Women's Dress materials</p>
                        <p>Women's Night Dress</p>
                        <a href="#">show more...</a>
                            </div>
                            </div>
                            <u class="fw-bold" style="color:gray;">Clotging and Accesser </u> <span class=" fa fa-caret-down ms-3 drop2"></span>
                            <div class="row">
                            <div class="col-lg-12 list2">
                            <p>Women's Clothes </p>
                            <p>Women's Dresses </p>
                            <p>Women's Tops</p>
                            <p>Women's Dress materials</p>
                            <p>Women's Night Dress</p>
                            <a href="#">show more....</a>
                            </div>
                            </div>
                            <u class="fw-bold" style="color:gray;">Clotging and Accesser </u> <span class=" fa fa-caret-down ms-3 drop3"></span>
                            <div class="row">
                            <div class="col-lg-12 list3">
                            <p>Women's Clothes </p>
                            <p>Women's Dresses </p>
                            <p>Women's Tops</p>
                            <p>Women's Dress materials</p>
                            <p>Women's Night Dress</p>
                            <a href="#">show more.....</a>
                            </div>
                            </div>
                        
                    </div>
                </div>
            </div>
                <!--end filters-->
                <div class="col-lg-10">
            <h1 class="mt-2">Women Products</h1>
            <div class="row">
                <?php
                define("DB_HOST","localhost:3307");
                define("DB_USER","root");
                define("DB_PASSWORD","");
                define("DB_DATABASE","edb");
                $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
                if($con)
                {
                    $query="select*from product where Category='Women clothes'";
                    $res=mysqli_query($con,$query);
                    $a=0;
                    while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
                    {
                        ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mt-3">
                <div class="card">
                    <a href="code/product_images/<?php echo $r['Product']; ?>"></a>
                <img src="code/product_images/<?php echo $r['Product']; ?>" class="card-img-top img-fluid" alt="..." style="height:350px">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $r['Title']; ?></h5>
                    <p class="card-text"><span id="price<?php echo $a; ?>"><?php echo $r['Price']; ?></span></p>
                    <!-- <a href="#" class="btn btn-primary">Buy</a> -->
                    <button class="btn btn-success" id="<?php echo $a; ?>">Buy</button><span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span>
                </div>
                </div>
            </div> 
                        <?php
                        $a++;
                    }
                }
                else{
                    mysqli_error($con);
                }
                ?>
                
         </div>
         <h1 class="mt-2">Home Decoration Products</h1>
         <div class="row">
                <?php
                $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
                if($con)
                {
                    $query="select*from product where Category='Home decoration'";
                    $res=mysqli_query($con,$query);
                    $a=0;
                    while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
                    {
                        ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mt-5">
                <div class="card">
                    <a href="code/product_images/<?php echo $r['Product']; ?>"></a>
                <img src="code/product_images/<?php echo $r['Product']; ?>" class="card-img-top img-fluid" alt="..." style="height:300px">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $r['Title']; ?></h5>
                    <p class="card-text"><span id="price<?php echo $a; ?>"><?php echo $r['Price']; ?></span></p>
                    <!-- <a href="#" class="btn btn-primary">Buy</a> -->
                    <button class="btn btn-success" id="<?php echo $a; ?>">Buy</button><span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span>
                </div>
                </div>
            </div> 
                        <?php
                        $a++;
                    }
                }
                else{
                    mysqli_error($con);
                }
                ?>
                
         </div>
         <h1 class="mt-2">Men Products</h1>
         <div class="row">
                <?php
                $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
                if($con)
                {
                    $query="select*from product where Category='Men clothes'";
                    $res=mysqli_query($con,$query);
                    $a=0;
                    while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
                    {
                        ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mt-5">
                <div class="card">
                    <a href="code/product_images/<?php echo $r['Product']; ?>"></a>
                <img src="code/product_images/<?php echo $r['Product']; ?>" class="card-img-top img-fluid" alt="..." style="height:300px">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $r['Title']; ?></h5>
                    <p class="card-text"><span id="price<?php echo $a; ?>"><?php echo $r['Price']; ?></span></p>
                    <!-- <a href="#" class="btn btn-primary">Buy</a> -->
                    <button class="btn btn-success" id="<?php echo $a; ?>">Buy</button><span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span>
                </div>
                </div>
            </div> 
                        <?php
                        $a++;
                    }
                }
                else{
                    mysqli_error($con);
                }
                ?>
                
         </div>

         <h1 class="mt-2">Kids Products</h1>
         <div class="row">
                <?php
                $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
                if($con)
                {
                    $query="select*from product where Category='Kids clothes'";
                    $res=mysqli_query($con,$query);
                    $a=0;
                    while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
                    {
                        ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mt-5">
                <div class="card">
                    <a href="code/product_images/<?php echo $r['Product']; ?>"></a>
                <img src="code/product_images/<?php echo $r['Product']; ?>" class="card-img-top img-fluid" alt="..." style="height:300px">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $r['Title']; ?></h5>
                    <p class="card-text"><span id="price<?php echo $a; ?>"><?php echo $r['Price']; ?></span></p>
                    <!-- <a href="#" class="btn btn-primary">Buy</a> -->
                    <button class="btn btn-success" id="<?php echo $a; ?>">Buy</button><span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span> <span class="fa fa-star star" onclick="star()"></span>
                </div>
                </div>
            </div> 
                        <?php
                        $a++;
                    }
                }
                else{
                    mysqli_error($con);
                }
                ?>
                
         </div>

         
      
        </div>
        </div>
            </div>
    </section>
    <?php include 'footer.php'; ?>
</body>
</html>