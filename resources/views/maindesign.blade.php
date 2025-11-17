<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="front_end/images/favicon.png" type="image/x-icon">

  <title>
    Aurelia Wear
  </title>

  <!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="front_end/css/bootstrap.css" />

  <!-- Custom styles for this template -->
  <link href="front_end/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="front_end/css/responsive.css" rel="stylesheet" />
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand">
          <span>
          Fashion Made Simple
          </span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav  ">
            <li class="nav-item active">
              <a class="nav-link" href="{{route('index')}}">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('viewallproducts')}}">
                Shop
              </a>
            </li>

          </ul>
          <div class="user_option">
           @if(Auth::check())
            <a href="{{ route('dashboard') }}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            @else
            <a href="{{ route('login') }}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span>Login</span>
            </a>
            <a href="{{ route('register') }}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span>Sign up</span>
            </a>
            @endif
            <a href="{{route('cartproducts')}}">
              <i class="" aria-hidden="true">🛒 {{ $count ?? 0 }}</i>
            </a>

          </div>
        </div>
      </nav>
    </header>
    <!-- end header section -->
    <!-- slider section -->

    <section class="slider_section">
      <div class="slider_container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-7">
                    <div class="detail-box">
                      <h1>
                        Welcome to  <br>
                        Aurelia Wear
                      </h1>
                      <p>
                       Aurelia Wear is a modern online clothing boutique dedicated to bringing style, comfort, and individuality together in one seamless shopping experience.
                      </br>
                       <a href="">
                        Contact Us
                      </a>
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="img-box">
                      <img style="width:400px" src="front_end/images/bg.png" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>
  </div>

   <section class="shop_section layout_padding">
    @yield('index')
    @yield('product_details')
    @yield('all_products')
    @yield('viewcart_products')
   </section>

  <script src="front_end/js/jquery-3.4.1.min.js"></script>
  <script src="front_end/js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="front_end/js/custom.js"></script>

</body>

</html>
