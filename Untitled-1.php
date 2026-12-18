<!-- <div class="sidebar">
            <div class="sidebar-brand">
                <h1><Span class="lab la-accusoft">Accusoft</Span></h1>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li>
                        <a href="#" class="active" style="text-decoration:none;"><span class="las la-igloo"></span>
                        <span>Dashboard</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-phone"></span>
                        <span>Contect management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-users"></span>
                        <span>Add product</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-clipboard-list"></span>
                        <span>Product management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-shipping-bag"></span>
                        <span>order management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-password"></span>
                        <span>change Password</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-phone-volume"></span>
                        <span>ContectUs</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-bell"></span>
                        <span>Notification</span></a>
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
                    <main>
                        <div class="cards">
                            <div class="card-single">
                                <div>
                                <h1>54</h1>
                                <span>Customers</span>
                            </div>
                            <div>
                                <span class="las la-users" style="color:rgb(6, 173, 173);"></span>
                            </div>
                            </div>

                            <div class="card-single">
                                <div>
                                <h1>79</h1>
                                <span>project</span>
                            </div>
                            <div>
                                <span class="las la-clipboard" style="color:rgb(6, 173, 173);"></span>
                            </div>
                            </div>

                            <div class="card-single">
                                <div>
                                <h1>124</h1>
                                <span>Order</span>
                            </div>
                            <div>
                                <span class="las la-shopping-bag" style="color:rgb(6, 173, 173);"></span>
                            </div>
                            </div>

                            <div class="card-single" style="background:rgb(2, 169, 169); color:white;">
                                <div>
                                <h1>$6K</h1>
                                <span >Incomes</span>
                            </div>
                            <div>
                                <span class="lab la-google-wallet"></span>
                            </div>
                            </div>

                        </div>
                    </main>

                    <div class="save-data"></div>
                </div> -->








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="css/home.css">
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
            /* width:345px;
            position:fixed;
            left:0;
            top:0;
            height:100%; */
            background:#009688;
        }
        .sidebar-brand{
            height:90px;
            padding:1rem 0rem 1rem 2rem;
            box-sizing:border-box;
            color:#fff;
        }
        .sidebar-brand span{
            display:inline-block;
            padding-right:1rem;
        }
        .sidebar-menu{
            margin-top:1rem;
            /* margin-right:0px; */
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
            margin-right:-10px;
            background:#fff;
            padding-top:1rem;
            padding-bottom:1rem;
            color:gray;
            border-radius:30px 0px 0px 30px;
        }
        .main-content{
            background:pink;
            width:100%;
        }
        header{
            display:flex;
            justify-content: space-between;
            padding:1rem 1.5rem;
            box-shadow:2px 2px 5px rgba(0,0,0,0.2);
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
        main{
            /* margin-top:87px; */
            padding:1rem 1.5rem;
            background:#f1f0f0;
            /* min-height:calc(100vh - 90px); */
            height:220px;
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
<div class="container-fluid">
<div class="row">
    <div class="col-md-3 sidebar" style="float:left;">
        <div class="row">
            <div class=" col-md-12 sidebar-brand">
                <h1><Span class="lab la-accusoft">Accusoft</Span></h1>
            </div>
        </div>

            <div class="row">
               <div class=" col-md-12 sidebar-menu pe-0">
                <ul>
                    <li>
                        <a href="#" class="active" style="text-decoration:none;"><span class="las la-igloo"></span>
                        <span>Dashboard</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-phone"></span>
                        <span>Contect management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-users"></span>
                        <span>Add product</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-clipboard-list"></span>
                        <span>Product management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-shipping-bag"></span>
                        <span>order management</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-password"></span>
                        <span>change Password</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-phone-volume"></span>
                        <span>ContectUs</span></a>
                    </li>
                    <li>
                        <a href="#" style="text-decoration:none;"><span class="las la-bell"></span>
                        <span>Notification</span></a>
                    </li>
                </ul>
            </div>
        </div>
        </div>
       <div class="col-md-9 bg-success" style="height:200px;width:100%; float:left;"></div>
    </div>
</div>
    </div>
 </section> 
</body>
</html>




