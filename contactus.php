<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="css/home.css">
  <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
  <title>Contact Us</title>
  <style>
    .form-control {
      border: none;
      border-bottom: 1px solid #009688;
    }

    .gd {
      animation: fadeOutUpAnimation ease 3s;
      animation-iteration-count: 1;
      animation-fill-mode: forwards;
    }

    @keyframes fadeOutUpAnimation {
      0% {
        opacity: 0;
      }

      100% {
        opacity: 1;
      }
    }
  </style>
</head>

<body>
  <header class="header">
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
                    <a class="nav-link" href="#" tabindex="-1" aria-disabled="true">Gallery</a>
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
  </header>

  <section class="contact">
    <div class="container-fluid">
      <div class="row">
        <h2 class="h1-responsive font-weight-bold text-center my-4 gd">Contact <b style="color:#009688;">Us<i class="fa fa-phone"></i></b></h2>
        <!--Section description-->
        <p class="text-center w-responsive mx-auto mb-5 gd">Do you have any questions? Please do not hesitate to contact us directly.<br> Our team will come back to you within
          a matter of hours to help you.</p>

        <div class="col-lg-1"></div>
        <div class="col-lg-10 bg-light ">
          <div class="row">
            <div class="col-lg-7 gd">
              <center>
                <span><img src="images/Contactus.png" style="height:300px;width:300px;border-radius:50%;margin-top:100px;" class="d-block text-center" alt="..."></span>
              </center>
            </div>
            <div class="col-lg-5 p-5 gd">
              <form action="code/contactcode.php" method="post" autocomplete="off">
                <div class="alert alert-success">
                  <i>We Got your message....</i>
                </div>
                Name <input type="text" class="form-control" placeholder="Enter your name.." name="name" required />
                Email <input type="email" class="form-control" placeholder="Enter your email.." name="email" required />
                Contact No <input type="number" class="form-control" placeholder="Enter your mobile no.." name="mobile" required />
                Message<textarea class="form-control" name="msg" required></textarea>
                <input type="submit" value="Send Message" class="btn btn-info" style="background:#009688;color:white; margin-top:20px;">
              </form>
            </div>
          </div>

        </div>

        <div class="col-lg-1"></div>
      </div>
      <div class="row">
        <!--Section: Contact v.2-->
        <section class="mb-4">
          <div class="row">
            <div class="col-lg-4"></div>
            <div class="col-lg-4 text-center" data-aos="fade-up">
              <ul class="list-unstyled mb-0">
                <li><i class="fa fa-map-marker fa-2x"></i>
                  <p>Street: 12, S D Market, Pitampura Delhi</p>
                </li>
                <li><i class="fa fa-phone mt-4 fa-2x"></i>
                  <p>+ 017-839-020</p>
                </li>

                <li><i class="fa fa-envelope mt-4 fa-2x"></i>
                  <p>faisoncart@gmail.com</p>
                </li>
              </ul>
            </div>
            <div class="col-lg-4"></div>
            <!--Grid column-->

          </div>

        </section>
        <!--Section: Contact v.2-->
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
  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>