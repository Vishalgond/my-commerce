<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery.js"></script>
    <script src="js/bootsrap.min.js"></script>
    <title>addproduct</title>
    <style>
          *{
            padding:0;
            margin:0;
            box-sizing: border-box;
            list-style-type: none;
            text-decoration:none;
        }
        .sidebar{
            width:345px;
            position:fixed;
            left:0;
            top:0;
            height:100%;
            background:lightseagreen;
        }
        .sidebar-brand{
            height:90px;
            padding:1rem 0rem 1rem 2rem;
            color:#fff;
        }
        .sidebar-brand span{
            display:inline-block;
            padding-right:1rem;
        }
        .sidebar-menu{
            margin-top:1rem;
        }
        .sidebar-menu li{
            width:100%;
            margin-bottom:1.7rem;
            padding-left:1rem;
        }
        .sidebar-menu a{
            padding-left:1rem;
            display:block;
            color:white;
            font-size:1.1rem;
        }
        .sidebar-menu a.active{
            background:#fff;
            padding-top:1rem;
            padding-bottom:1rem;
            color:gray;
            border-radius:30px 0px 0px 30px;
        }
        .form-control
        {
        margin-bottom:8px;
        border:none;
        border-bottom:1px solid #009688;
        }
        .gd
    {
        animation:fadeOutUpAnimation ease 3s;
        animation-iteration-count:1;
        animation-fill-mode:forwards;
    }
    @keyframes fadeOutUpAnimation{
        0%{
        opacity:0;
        }
        100%
        {
        opacity:1;
        }
        }
    </style>
</head>
<body>
       <section class="contact">
        <div class="container-fluid" style="background:#b1d8d8; height:753px;">
            <div class="row">           
            <div class="col-sm-3">
               <div class="sidebar">
            <div class="sidebar-brand">
                <h1><Span class="lab la-accusoft">Accusoft</Span></h1>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li>
                        <a href="#" class="active" style="text-decoration:none;"><span class="las la-igloo fs-4"></span>
                        <span>Dashboard</span></a>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="contact_management.php" style="text-decoration:none;"><span class="las la-phone fs-4"></span>
                        <span>Contect management</span></a>
    </div>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="addproduct.php" style="text-decoration:none;"><span class="las la-users fs-4"></span>
                        <span>Add product</span></a>
    </div>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="product_management.php" style="text-decoration:none;"><span class="las la-clipboard-list fs-4"></span>
                        <span>Product management</span></a>
    </div>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="#" style="text-decoration:none;"><span class="fa fa-tasks fs-4"></span>
                        <span>order management</span></a>
    </div>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="changepassword.php" style="text-decoration:none;"><span class="fa fa-lock fs-4"></span>
                        <span>change Password</span></a>
    </div>
                    </li>
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="logout.php" style="text-decoration:none;"><span class="las la-phone-volume fs-4"></span>
                        <span>Logout</span></a>
    </div>
                    </li>
                    <li><div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="#" style="text-decoration:none;"><span class="las la-bell fs-4"></span>
                        <span>Notification</span></a>
    </div>
                    </li>
                </ul>
            </div>
</div>
               </div>
               <div class="col-sm-1"></div>
               <div class="col-sm-7 text-light">
                   <div class="row">
                   <h2 class="h1-responsive font-weight-bold text-center my-4 gd">Add <b style="color:#009688;">Product <i class="fa fa-bitbucket fs-1"></i></b></h2>
               <!--Section description-->
               <p class=" text-center w-responsive mb-5 gd" style="color:gray;">Do you have any questions? Please do not hesitate to contact us directly.<br> Our team will come back to you within
                   a matter of hours to help you.</p>
                       <div class="col-sm-6 gd" style="background:#20b2aa;">
                           <center>
                           <span><img src="images/cart2.png" style="height:300px;width:550px; margin-top:100px;" class="d-block text-center" alt="..."></span>
                           </center>
                       </div>
                       <div class="col-sm-6 p-5 gd"style="background:#20b2aa;" >
                        <form action="product_insert.php" method="post" enctype="multipart/form-data" autocomplete="off" class="mt-5 fw-bold">
                          Title <input type="text" class="form-control" placeholder="Enter product title.." name="title" required/>
                          Price <input type="number" class="form-control" placeholder="Enter product price.." name="price" required/>
                        Category<select class="form-control" name="category">
                            <option>Select type of product...</option>
                            <option>Women clothes</option>
                            <option>Men clothes</option>
                            <option>Kids clothes</option>
                            <option>Home decoration</option>
                            <option>Global store</option>
                            <option>Luxe store</option>
                        </select>
                        Product <input type="file" class="form-control" name="product" required />
                           <button class="btn btn-info" type="submit" style="background:#009688;color:white;" >AddProduct</button>
                           </form>
                       </div>
                   </div>
           
               </div>
           
               <div class="col-sm-1"></div>
           </div>
          
        </div>
    </section>

</body>
</html>