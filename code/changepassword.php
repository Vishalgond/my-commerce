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
    <style>
        *{
            padding:0px;
            margin:0px;
            box-sizing:border-box;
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
        .container-fluid
        {
            height:750px;
            background-image:linear-gradient(to bottom right, teal,white,teal);
        }
        .main{
            background:#20b2aa;
            min-height:300px;
            border-radius:3px;
            margin-top:70px;
        }
        h1{
            color:teal;
        }
        .key{ height:80px;width:80px;border-radius:50%; background:white;line-height:80px;color:teal;font-size:50px; margin-left:190px;}
    </style>
    <title>Document</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row page">
        <!-- <h1 class="text-center pt-5">Change Password</h1> -->
            <div class="col-md-3">
            <div class="sidebar">
            <div class="sidebar-brand">
                <h1><Span class="lab la-accusoft text-light">Accusoft</Span></h1>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li>
                        
                        <a href="admin.php" class="active" style="text-decoration:none;"><span class="las la-igloo fs-4"></span>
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
                        <a href="#" style="text-decoration:none;"><span class="las la-clipboard-list fs-4"></span>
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
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="row">
                <h1 class="text-center pt-5">Change Password</h1>
                    <div class="col-md-12 main p-3 text-light fw-bold">
                    <form action="changepass.php" method="post">
                    <div class="key text-center"><span class="fa fa-refresh text-center"></span></div>
                    <!-- Old Password<br>
                    <div class="input-group mb-3">
                    <input type="password" id="Opassword" class="form-control" placeholder="OldPassword" aria-label="OldPassword" aria-describedby="basic-addon1">
                    <span class="input-group-text"><span class="fa fa-eye fs-3" id="show-Opassword" style="color:gray; cursor:pointer;"></span></span>
                    </div> -->
                    New password<br>
                    <div class="input-group mb-3">
                    <input type="password" id="Npassword" name="npass" required class="form-control" placeholder="newpassword" aria-label="newpassword" aria-describedby="basic-addon1">
                    <span class="input-group-text"><span class="fa fa-eye fs-3" id="show-Npassword" style="color:gray; cursor:pointer"></span></span>
                    </div>
                    Confirm Password<br>
                    <div class="input-group mb-3">
                    <input type="password" id="Cpassword" name="cpass" required class="form-control" placeholder="confirmPassword" aria-label="confirmPassword" aria-describedby="basic-addon1">
                    <span class="input-group-text"><span class="fa fa-eye fs-3" id="show-Cpassword" style="color:gray; cursor:pointer"></span></span>
                    </div>
                    <button class="btn btn-light fw-bold" style="color:teal">update</button>
                </form>
                    </div>
                </div>
                
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
    <!--start js code-->
    <script>
            // const showPassword=document.querySelector("#show-Opassword");
            // const passwordField=document.querySelector("#Opassword");
            // showPassword.addEventListener("click", function(){
            //     this.classList.toggle("fa-eye-slash");
            //     const type=passwordField.getAttribute("type")==="password" ? "text" : "password";
            //     passwordField.setAttribute("type",type);
            // })

            const showPasswordn=document.querySelector("#show-Npassword");
            const passwordFieldn=document.querySelector("#Npassword");
            showPasswordn.addEventListener("click", function(){
                this.classList.toggle("fa-eye-slash");
                const type=passwordFieldn.getAttribute("type")==="password" ? "text" : "password";
                passwordFieldn.setAttribute("type",type);
            })

            const showPasswordC=document.querySelector("#show-Cpassword");
            const passwordFieldC=document.querySelector("#Cpassword");
            showPasswordC.addEventListener("click", function(){
                this.classList.toggle("fa-eye-slash");
                const type=passwordFieldC.getAttribute("type")==="password" ? "text" : "password";
                passwordFieldC.setAttribute("type",type);
            })

            
        </script>
</body>
</html>