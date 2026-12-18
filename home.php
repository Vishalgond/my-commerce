<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--1. Owl Carousel min.css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!---2  Owl Carousel Theme Min.css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="css/home.css">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Faison Cart</title>
    <!--start javascript-->
    <script>
        var i = 0;
        function f1(x) {
            var d = x.innerText;
            if (d == "Add to cart") {
                i++;
                x.innerText = "Remove to cart";
                x.style.background = "#39aaaf";
            } else {
                i--;
                x.innerText = "Add to cart";
                x.style.background = "teal"
            }
            document.getElementById("spn").innerHTML = i;
        }

        function f2() {
            var s = document.getElementById("spn").innerHTML;
            if (s == 0) {
                alert("Cart is Impty!")
            } else {
                alert("Proceed to Payment !")
            }
        }
    </script>
    <!--End javascript-->

</head>

<body>
    <div class="container-fluid">
        <div class="row top border-bottom bg-light">
            <div class="col-sm-4 border-end">
                <span><a href="tel: +91 7839336690" style="color:teal; text-decoration:none;">
                <i class="fa fa-mobile-alt fs-4 text-danger"></i> +91 7839336690</a></span>
            </div>
            <div class="col-sm-4 border-end text-success">
                <a href="mailto:someone@example.com" style="color:teal; text-decoration:none;"><i class="fa fa-envelope email-icon fs-4"></i> <span class="before-text">info.cradlefeed@gmail.com</span></a>
            </div>
            <div class="col-sm-4">
                <i class="fa fa-facebook ic"></i>
                <i class="fa fa-youtube ic"></i>
                <i class="fa fa-whatsapp ic" title="7839336690"></i>
                <i class="fa fa-instagram ic" title="Neha@#"></i>
            </div>
        </div>
    </div>
    <!-- <header class="header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 menu">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <div class="container-fluid">
                            <a class="navbar-brand" href="#"><img src="images/mylogo.png" style="height:70px;width:100%; object-fit:cover;"></a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                    <li class="nav-item">
                                        <a class="nav-link" aria-current="page" href="home.php">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="aboutus.php">AboutUs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="contactus.php" tabindex="-1" aria-disabled="true">Contect US</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="login.php" tabindex="-1" aria-disabled="true">Login</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="Gallary.php" tabindex="-1" aria-disabled="true">Gallery</a>
                                    </li>
                                </ul>
                                <form class="d-flex">
                                    <input class="form-control me-2 bg-light" type="search" placeholder="Search here.." aria-label="Search">
                                    <button class="btn btn-outline-light bg-light text-secondary" type="submit">Search</button>
                                </form>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header> -->
    <?php include "header.php"?>
    <section class="top-option">
        <div class="container-fluid">
            <div class="row align-items-start all-option pt-1 ps-2">
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top1.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Grocery</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top2.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Mobile</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top3.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Fasion</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top4.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Electro</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top5.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Home</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top6.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Appli</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top7.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Travel</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top8.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Offerse</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top9.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Toyes</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top10.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding">Wheel</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/babyboy5.jpg" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding ms-2">Kidse</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-3 col-xs-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/flower5.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <a href="#" style="text-decoration:none;">
                                <p class="card-text top-headding ms-2">Flowers</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class class="container-fluid"> -->
        <!-- <div class class="row pt-2">
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-4 col-xs-6 ps-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top1.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <p class="card-text top-headding">Women</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-1 col-lg-2 col-md-3 col-sm-4 col-xs-6 ps-3">
                    <div class="card" style="width:6rem;">
                        <img src="images/top1.webp" class="card-img-top" alt="...">
                        <div class="card-body pt-0">
                            <p class="card-text top-headding">Women</p>
                        </div>
                    </div>
                </div> -->
        <!-- </div> -->
    </section>
    <section class="advertise">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bg-image d-flex  gd justify-content-center align-items-center" style="
      background-image: url('images/slider4.jpg');height:500px;background-size:cover;">
                        <h2 class="text-light tt text-center gd" style="margin:150px;">WE ASPIRE TO CHANGE THE CONCEPT OF TRAVELLING BY MAKING
                            IT MORE AUTHENTIC,MORE LOCAL.</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="online-deliver">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="pb-3">Online Clothes Delivery in India</h2>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="card" style="width: 11rem;">
                        <img src="images/lahega17.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text">Women clothes</h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="card" style="width: 11rem;">
                        <img src="images/man.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text ms-4">Men clothes</h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="card" style="width: 11rem;">
                        <img src="images/babyboy2.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text ms-5">Kids clothes</h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="card" style="width: 11rem;">
                        <img src="images/home2.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text ms-4">Home decorate</h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="card" style="width: 11rem;">
                        <img src="images/girl11.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text ms-5">Global Store</h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                    <div class="card" style="width: 11rem;">
                        <img src="images/baby13.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-text ms-5">Luxe Store</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="popular">
        <div class="container">
            <div class="row">
                <h1 class="pt-4 pb-3 Popular_headding text-center">Biggest Brands on Sales </h1>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" style="width: 17rem;">
                        <img src="images/lahega4.webp" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" style="width: 17rem;">
                        <img src="images/lahega4.avif" class="card-img-top" alt="...">

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" style="width: 17rem;">
                        <img src="images/lahega16.webp" class="card-img-top" alt="...">

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" style="width: 17rem;">
                        <img src="images/lahega10.avif" class="card-img-top" alt="...">

                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>

    <!--carousel 1 baby boy-->
    <section class="carousel1">
        <div class="container-fluid">
            <div class="row carousel-babyboy pt-3">
                <div class="col-lg-2  boy-content p-5" style="background-image: url('images/carouse4.jpg');background-repeat: no-repeat;background-size: cover; height:320px; color:teal;">
                    <p class="fs-3 fw-bold text-center">Baby Boys Clothes</p>
                    <p class="text-center"><span class="fa fa-gift" style="font-size:80px;"></span></p>
                </div>
                <div class="col-md-10 boy">
                    <div class="owl-carousel owl-theme">
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy1.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy4.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy5.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy6.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy9.webp" class="card-img-top mb-4" alt="card image cap">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy1.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy10.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy9.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy4.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy1.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy1.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0" style="width:13rem;">
                                <img src="images/boy1.webp" class="card-img-top mb-4" alt="card image cap" style="height:250px;">
                                <div clas="card-footer">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>

    <!--carousel 2 baby girl-->
    <section class="carousel1">
        <div class="container-fluid">
            <div class="row carousel-babyboy pt-3">
                <div class="col-md-2 boy-content p-5" style="background-image: url('images/carouse5.webp');background-repeat: no-repeat;background-size: cover; height:320px; color:teal;">
                    <p class="fs-3 fw-bold text-center">Baby Girls Clothes</p>
                    <p class="text-center"><span class="fa fa-gift" style="font-size:80px;"></span></p>
                </div>
                <div class="col-md-10 boy">
                    <div class="owl-carousel owl-theme">
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl1.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl7.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl3.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl4.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl5.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl6.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl8.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl9.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl10.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl11.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl6.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/girl4.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>

    <!--carousel 3 girl lahega-->
    <section class="carousel2">
        <div class="container-fluid">
            <div class="row carousel-lahega pt-3">
                <div class="col-md-2 boy-content p-5" style="background-image: url('images/carouse8.jpg');background-repeat: no-repeat;background-size: cover; height:350px; color:teal;">
                    <p class="fs-3 fw-bold text-center">Bridel Lahenga<br>Or Any Event</p>
                    <p class="text-center"><span class="fa fa-gift" style="font-size:80px;"></span></p>
                </div>
                <div class="col-md-10 boy">
                    <div class="owl-carousel owl-theme">
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride1.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride5.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride7.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride6.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride11.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride10.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride4.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride9.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride12.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride7.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride2.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/bride13.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>
    <!--flower other gift-->
    <section class="carousel1">
        <div class="container-fluid">
            <div class="row carousel-babyboy pt-3">
                <div class="col-md-2 boy-content p-5" style="background-image: url('images/carouse3.jpg');background-repeat: no-repeat;background-size: cover; height:320px; color:teal;">
                    <p class="fs-3 fw-bold text-center">Flowerse of other decorat</p>
                    <p class="text-center"><span class="fa fa-gift" style="font-size:80px;"></span></p>
                </div>
                <div class="col-md-10 boy">
                    <div class="owl-carousel owl-theme">
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower1.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower2.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower3.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower4.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower5.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower6.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower7.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower8.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower9.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower2.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower4.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                        <div class="item mb-4">
                            <div class="card border-0">
                                <img src="images/flower3.webp" alt="image" class="card-img-top">
                                <div class="card-body">
                                    <button onclick="f1(this)" class="add p-1 text-light" style="background:teal;border:none;
                    border-radius:2px;">Add to cart</button>
                                    <p class="mb-0"><b>Rs. 450 Rs. </b>Pure cotton</p>
                                </div>
                            </div>
                        </div>
                        <!--item ends-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>

 
    <section class="details">
        <div class="container">
            <div class="row p-5">
                <div class="col-md-12">
                    <h6 style="color:teal;">ONLINE SHOPPING MADE EASY AT @FaisonCart</h6>
                    <p style="color:gray; font-size:14px;">If you would like to experience the best of online shopping for men, women and kids in India, you are at the right place. FaisonCart is the ultimate destination for fashion and lifestyle, being host to a wide array of merchandise including clothing, footwear, accessories, jewellery, personal care products and more. It is time to redefine your style statement with our treasure-trove of trendy items. Our online store brings you the latest in designer products straight out of fashion houses. You can shop online at faisonCart from the comfort of your home and get your favourites delivered right to your doorstep.</p>
                    <h6 style="color:teal;">BEST ONLINE SHOPPING SITE IN INDIA FOR FASHION</h6>
                    <p style="color:gray; font-size:14px;">Be it clothing, footwear or accessories, Myntra offers you the ideal combination of fashion and functionality for men, women and kids. You will realise that the sky is the limit when it comes to the types of outfits that you can purchase for different occasions.</p>
                    <p class="ms-5" style="color:teal;">1. <b>Smart men’s clothing -</b></p>
                    <p class="ms-5" style="color:gray;font-size:14px;">At FaisonCart you will find myriad options in smart formal shirts and trousers, cool T-shirts and jeans, or kurta and pyjama combinations for men. Wear your attitude with printed T-shirts. Create the back-to-campus vibe with varsity T-shirts and distressed jeans. Be it gingham, buffalo, or window-pane style, checked shirts are unbeatably smart. Team them up with chinos, cuffed jeans or cropped trousers for a smart casual look. Opt for a stylish layered look with biker jackets. Head out in cloudy weather with courage in water-resistant jackets. Browse through our innerwear section to find supportive garments which would keep you confident in any outfit</p>
                    <p class="ms-5" style="color:teal;">2. <b>Trendy women’s clothing</b></p>
                    <p class="ms-5" style="color:gray;font-size:14px;">- Online shopping for women at FaisonCart is a mood-elevating experience. Look hip and stay comfortable with chinos and printed shorts this summer. Look hot on your date dressed in a little black dress, or opt for red dresses for a sassy vibe. Striped dresses and T-shirts represent the classic spirit of nautical fashion. Choose your favourites from among Bardot, off-shoulder, shirt-style, blouson, embroidered and peplum tops, to name a few. Team them up with skinny-fit jeans, skirts or palazzos. Kurtis and jeans make the perfect fusion-wear combination for the cool urbanite. Our grand sarees and lehenga-choli selections are perfect to make an impression at big social events such as weddings. Our salwar-kameez sets, kurtas and Patiala suits make comfortable options for regular wear.</p>
                    <p class="ms-5" style="color:teal;">3. <b>Fashionable footwear -</b></p>
                    <p class="ms-5" style="color:gray;font-size:14px;">At FaisonCart you will find myriad options in smart formal shirts and trousers, cool T-shirts and jeans, or kurta and pyjama combinations for men. Wear your attitude with printed T-shirts. Create the back-to-campus vibe with varsity T-shirts and distressed jeans. Be it gingham, buffalo, or window-pane style, checked shirts are unbeatably smart. Team them up with chinos, cuffed jeans or cropped trousers for a smart casual look. Opt for a stylish layered look with biker jackets. Head out in cloudy weather with courage in water-resistant jackets. Browse through our innerwear section to find supportive garments which would keep you confident in any outfit</p>
                    <p class="ms-5" style="color:teal;">4. <b>Beauty begins here</b></p>
                    <p class="ms-5" style="color:gray;font-size:14px;">- Online shopping for women at FaisonCart is a mood-elevating experience. Look hip and stay comfortable with chinos and printed shorts this summer. Look hot on your date dressed in a little black dress, or opt for red dresses for a sassy vibe. Striped dresses and T-shirts represent the classic spirit of nautical fashion. Choose your favourites from among Bardot, off-shoulder, shirt-style, blouson, embroidered and peplum tops, to name a few. Team them up with skinny-fit jeans, skirts or palazzos. Kurtis and jeans make the perfect fusion-wear combination for the cool urbanite. Our grand sarees and lehenga-choli selections are perfect to make an impression at big social events such as weddings. Our salwar-kameez sets, kurtas and Patiala suits make comfortable options for regular wear.</p>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-gray"></div>

    <section class="how--to-shopping">
        <div class="container-fluid">
            <div class="row" style="min-height:450px;margin-top:0px;">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="row ">
                        <div class="col-md-7 pt-2">
                            <img class="img-thumbnail happier" src="images/hangar.jpeg" style="height:430px;" />
                        </div>
                        <div class="col-md-5" style="padding:80px;padding-top:120px;">
                            <p class="h1">
                                SHOPPING Makes You <b style="color:#009688;font-size:50px;">Happier</b>
                            </p>
                            <p>Shopping Makes us happy,because it promises us the self-discovery needed to reach our destination</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1"></div>
            </div>

            <div class="row bg-light pt-3 p-5" style="min-height:400px;margin-top:0px;" data-aos="fade-out-up">
                <p class="h2">How to Shopping around <b style="color:#009688;font-size:45px;">FaisonCart</b></p>
                <p style="margin-top:10px; color:gray;">
                    Once in India, getting around is another thing to wrap your head around and requires some forward planning.
                    Intercity transport in India isn’t considered the most comfortable, quick or efficient, but it is affordable.
                    Wherever you need to go, there’s most likely a route there. The main options are train or bus, but also
                    occasionally plane or boat, and within cities, there are also rickshaws and metro systems.
                    For longer distances, make use of the cheap long-distance trains, on which journeys are an experience in themselves.
                    If you’re willing to pay a little more for the higher classes of carriage, you can expect to have a reasonably
                    hassle-free and comfortable journey.
                </p>
                <h3>FaisonCart INSIDER</h3>
                <p style="color:gray;"> Every online shopping experience is precious. Hence, a cashless reward-based customer loyalty program called Myntra Insider was introduced to enhance your online experience. The program is applicable to every registered customer and measures rewards in the form of Insider Points.

                    There are four levels to achieve in the program, as the Insider Points accumulate. They are - Insider, Select, Elite or Icon. Apart from offering discounts on Myntra and partner platform coupons, each tier comes with its own special perks.</p>
            </div>
        </div>
    </section>

    <section class="futtor">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">ABOUT</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Contect US</a></li>
                        <li><a href="#" class="text-light">About US</a></li>
                        <li><a href="#" class="text-light">Careers</a></li>
                        <li><a href="#" class="text-light">Faison Stories</a></li>
                        <li><a href="#" class="text-light">Press</a></li>
                        <li><a href="#" class="text-light">Faison Wholesale</a></li>
                        <li><a href="#" class="text-light">Corporate Information</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">HElP</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Payments</a></li>
                        <li><a href="#" class="text-light">Shipping</a></li>
                        <li><a href="#" class="text-light">Cancellation & Returns</a></li>
                        <li><a href="#" class="text-light">FAQ</a></li>
                        <li><a href="#" class="text-light">Report Infingment</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">POLICY</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Return Policy</a></li>
                        <li><a href="#" class="text-light">Terms of Use</a></li>
                        <li><a href="#" class="text-light">Security</a></li>
                        <li><a href="#" class="text-light">Sitemap</a></li>
                        <li><a href="#" class="text-light">Privacy</a></li>
                        <li><a href="#" class="text-light">EPR Compiance</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">SOCIAL</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Facebook, Any time</a></li>
                        <li><a href="#" class="text-light">About US </a></li>
                        <li><a href="#" class="text-light">Twitter, Insta</a></li>
                        <li><a href="#" class="text-light">Youtube, Google</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">Mail Us</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Faison Cart Internet Private Limited,</a></li>
                        <li><a href="#" class="text-light">Buiding Alyssa </a></li>
                        <li><a href="#" class="text-light">Clove Embassy</a></li>
                        <li><a href="#" class="text-light">Tech Village,</a></li>
                        <li><a href="#" class="text-light">Outer Ring Road, Deverabeseand vill</a></li>
                        <li><a href="#" class="text-light">Bengalure 543102</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 futtor-list">
                    <p class="ms-4 fw-bold">Registered Office</p>
                    <ul type="none">
                        <li><a href="#" class="text-light">Bigonia & clove </a></li>
                        <li><a href="#" class="text-light">Chennai 871003</a></li>
                        <li><a href="#" class="text-light">Karnataka ,India</a></li>
                        <li><a href="#" class="text-light">CIN:U5119KA2012PTC06607</a></li>
                        <li><a href="#" class="text-light">Telehpone : 044-150-1700</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="bfuttor">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 futtor-menu pt-3 text-center">

                    <ul type="none">
                        <li class="">
                            <a class="ms-5 text-light fw-bold" aria-current="page" href="#"><span class="fa fa-users"></span> BcomSellar</a>
                        </li>
                        <li class="">
                            <a class=" ms-4 text-light fw-bold" href="#"><span class="fa fa-star"></span> Advertise</a>
                        </li>
                        <li class="">
                            <a class=" ms-4 text-light fw-bold" href="#" tabindex="-1" aria-disabled="true"><span class="fa fa-gift"></span> GiftCard</a>
                        </li>
                        <li class="">
                            <a class="ms-4 text-light fw-bold" href="#" tabindex="-1" aria-disabled="true"><span class="fa fa-question-circle"></span> HelpCenter</a>
                        </li>
                        <li class="">
                            <a class=" ms-4 text-light fw-bold" href="#" tabindex="-1" aria-disabled="true"><span class="fa fa-map-marker"></span> Location</a>
                        </li>

                    </ul>
                </div>
                <div class="col-lg-2 pt-3 text-light text-center copy">
                    <p>© 20022-2023 Faison.com</p>
                </div>
                <div class="col-lg-4 pt-3 image text-center"><img src="images/payment.svg"></div>
            </div>
        </div>
    </section>

    <!--1. owl carousel min.js-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Init owl carousel-->
    <script>
        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 5
                }
            }
        })
    </script>
</body>

</html>