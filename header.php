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
                    <a class="nav-link" href="Gallary2.php" tabindex="-1" aria-disabled="true">Gallery</a>
                  </li>
                </ul>
                <form class="d-flex">
                  <input class="form-control me-2 bg-light" type="search" placeholder="Search here.." aria-label="Search">
                  <button class="btn btn-outline-light bg-light text-secondary" type="submit">Search</button>
                </form>
                <span class="fs-2 ms-2 text-light" id="pri"></span>
                <span class="fa fa-cart-plus fs-1 ms-2 text-light" id="spn" onclick="f2()"></span>
                <span class="fs-2 text-light" id="sp"></span>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </header>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>