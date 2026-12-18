<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <script rel="js/bootstrap.min.js"></script>
    <script rel="js/bootstrap.bundle.min.js"></script>
    <title>Admin</title>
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
        .main-content{
            margin-left:345px;
        }
        header{
            display:flex;
            justify-content: space-between;
            padding:1rem 1.5rem;
            box-shadow:2px 2px 5px rgba(0,0,0,0.2);
            border-bottom:1px solid gray;
            /* width:calc(100% - 345px); */
            /* position:fixed;
            left:345px;
            top:0;
            z-index:100 */
        }
        header h2{
            color:#222;
        }
        header label span{
            font-size:1.7rem;
            padding-right:1rem;
        }
        .search-wrapper{
            border:1px solid #cfcece;
            border-radius: 30px;
            height:50px;
            align-items: center;
        }
        .search-wrapper span{
            display:inline-block;
            padding:0rem 1rem;
            box-sizing:border-box;
            font-size:1.5rem;
        }
        .search-wrapper input{
            height:90%;
           margin-top:3px;
           margin-right:14px;
            padding:.5rem;
            box-sizing:border-box;
            border:none;
            outline:none;
        }
        .user-wrapper{
            display:flex;
            align-items: center;
        }
        .user-wrapper img{
            border-radius:50%;
            margin-right:1rem;
        }
        .user-wrapper h4{
            margin-bottom:0rem !important;
        }
        .user-wrapper small{
            display:inline-block;
            color:gray;
        }
        .cards{
            display: grid;
            grid-template-columns: repeat(4,1fr);
            grid-gap:2rem;
            margin-top:1rem;
        }

        .card-single{
            display: flex;
            justify-content: space-between;
            background:#fff;
            padding:2rem;
            border-radius: 2px;
        }
        .card-single div:last-child span{
            font-size:2rem;
        }
        /* .card-single span{} */
        .save-data{
            min-height:448px;
            background:white;
            /* border:1px solid; */
            overflow-y:scroll;
        }
    </style>
</head>
<body>
    <section class="admin">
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
                    <li>
                    <div style="background:#7dbebe;height:50px; border-radius:30px 0px 0px 30px;line-height:50px;">
                        <a href="#" style="text-decoration:none;"><span class="las la-bell fs-4"></span>
                        <span>Notification</span></a>
    </div>
                    </li>
                </ul>
            </div>
            </div>
            <div class="main-content">
                <header>
                    <h2>
                    <label for="">
                        <span class="las la-bars"></span>
                    </label>
                    Dashboard
                    </h2>
                    <div class="search-wrapper">
                        <span class="las la-search"></span>
                        <input type="search" placeholder="Search here..">
                    </div>

                    <div class="user-wrapper">
                        <img src="images/baby13.jpg" alt="" width="40px" height="40px">
                        <div>
                        <h4>Juhi Maurya</h4>
                        <small>Supper admin</small>
                    </div>
                </div>
                </header>

                    <div class="save-data">
                       <?php
                       define("DB_HOST","localhost:3307");
                       define("DB_USER","root");
                       define("DB_PASSWORD","");
                       define("DB_DATABASE","edb");
                       $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
                       if($con==true)
                       {
                            $sql="select*from contects";
                            $res=mysqli_query($con,$sql);
                            echo "<table class='table table-responsive text-center'>";
                            echo "<tr><th>Id</th><th>Name</th><th>Email</th><th>Mobile</th><th>Message</th><th>Delete</th></tr>";
                            while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
                            {
                                echo "<tr><td>".$r['Id']."</td><td>".$r['Name']."</td><td>".$r['Email']."</td><td>".$r['Mobile']."</td><td>".$r['Message']."</td><td><a href='contact_delete.php?x=".$r['Id']."'><span class='fa fa-trash text-danger fs-3'></span></a></td></tr>";
                            }
                            echo "</table>";
                            
                       }
                       else{
                        mysqli_error($con);
                       }
                        ?>
                    </div>
                    
                </div>
    </section> 
</body>
</html>