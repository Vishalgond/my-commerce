<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="css/home.css">
  <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
  <script src="js/bootstrap.bundle.min.js"></script>
  <title>login</title>
  <style>
    /* body{
            background:linear-gradient(90deg, teal,white);
        } */
    .main {
      min-height: 700px;
      height: auto;
    }

    .content {
      height: 60vh;
    }

    .form-check-input:checked {
      background: teal;
      border-color: teal;
    }

    .btn-dark {
      background: teal !important;
    }

    .fa {
      padding: 11px;
      width: 38px;
      text-align: center;
      text-decoration: none;
      margin: 1px 3px;
      border-radius: 50%;
    }

    .fa-facebook {
      background: #3b5998;
      color: #fff;
    }

    .fa-twitter {
      background: #55acee;
      color: #fff;
    }

    .fa-google {
      background: #dd4b39;
      color: #fff;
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

  <section class="container">
    <div class="container-fluid main">
      <p class="text-center m-5" style="color:gray;">Online Shopping Cart System for a Fashion Store. <br>
        This will develop a Web application for ,the store manager via email...Produces anyone <br>
        can view products as a guest (without login).Only users who logged in to the system can place orders.</p>
      <div class="row content d-flex justify-content-center align-items-center">
        <div class="col-md-4">
          <div class="bg-white p-4" style="box-shadow:2px 2px 15px 3px teal;">
            <h3 class="mb-4 text-center fs-2" style="color:teal;">Login Form</h3>
            <form class="mb-3" action="code/logincode.php" method="post">
              <div class="form-floating mb-3">
                <input type="email" name="email" required class="form-control rounded-0" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Email</label>
              </div>
              <div class="form-floating mb-3">
                <input type="password" name="passwd" required class="form-control rounded-0" id="floatingPassword" placeholder="password">
                <label for="floatingPassword">password</label>
              </div>
              <!-- <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="autoSizinfCheck2">
                <label class="form-check-label">Remember me</label>
              </div> -->
              <div class="d-grid gap-2 mb-3">
                <button type="submit" class="btn btn-dark btn-lg border-0 rounded-0">Login</button>
              </div>
              <div class="forgot-password-link mb-3 text-right">
                <a href="#" title="forgot password" class="text-decoration-none">Forgot Password?</a>
              </div>
            </form>
            <div class="sign-up-accounts">
              <p class="text-center">Or Sign Up</p>
              <div class="social-accounts d-flex justify-content-center">
                <a href="#" title="Facebook"><i class="fa fa-facebook"></i></a>
                <a href="#" title="twitter"><i class="fa fa-twitter"></i></a>
                <a href="#" title="google"><i class="fa fa-google"></i></a>
              </div>
            </div>
          </div>
        </div>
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
</body>

</html>