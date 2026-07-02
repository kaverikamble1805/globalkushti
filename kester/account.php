<!DOCTYPE html>
<html lang="en" class="darkmode" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Global Kushti</title>

    <link rel="apple-touch-icon" href="assets/images/globallogo.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/globallogo.png">

    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/all.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/rt-icons.css">

    <link rel="stylesheet" type="text/css" href="assets/css/animate.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/magnific-popup.css">

    <link rel="stylesheet" type="text/css" href="assets/css/magnific.css">

    <link rel="stylesheet" type="text/css" href="assets/css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/swiper-bundle.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/metisMenu.css">

    <link rel="stylesheet" type="text/css" href="assets/css/rtsmenu.css">

    <link rel="stylesheet" type="text/css" href="assets/css/variables/variable2.css">

    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head>

<body class="home-five">

    <div id="rts__preloader">
        <div class="main-fader responsive-height-comments">
            <div class="loader">
                <img src="assets/images/globallogo.png" alt="">
            </div>
        </div>
    </div>

    <div class="anywere anywere-home"></div>

    <?php include("assets/reusable/navbar.php"); ?>

     <!--================= Banner Section Start Here =================-->
        <div class="banner banner1">
            <div class="inner-page-banner banner-bg">
                <div class="container">
                    <div class="banner-content">
                        <div class="page-path">
                            <ul>
                                <li><a class="home-page-link" href="index.php">Home</a></li>
                                <li><a class="current-page" href="#">Account</a></li>
                            </ul>
                        </div>
                        <h1 class="banner-heading">ACCOUNT</h1>
                    </div>
                </div>
            </div>
        </div>
        <!--================= Banner Section End Here =================-->
    </header>
    <!--================= Header Section End Here =================-->



    <!--================= Account Section Start Here =================-->
    <div class="rts-account-section section-gap">
        <div class="container">
            <div class="account-inner">
                <div class="account-side-navigation">
                    <button class="filter-btn active" data-show=".dashboard"><i class="fal fa-chart-bar"></i>
                        Dashboard</button>
                    <button class="filter-btn" data-show=".orders"><i class="fal fa-shopping-cart"></i> Orders</button>
                    <button class="filter-btn" data-show=".address"><i class="fal fa-map-marker-alt"></i>
                        Address</button>
                    <button class="filter-btn" data-show=".accountdtls"><i class="fal fa-user"></i> Account
                        Details</button>
                    <a href="#" class="filter-btn" data-show=".dashboard"><i
                            class="fal fa-long-arrow-left"></i>
                        Logout</a>
                </div>
                <div class="account-main-area">
                    <div class="account-main dashboard filterd-items">
                        <div class="account-profile-area">
                            <div class="profile-dp"><img src="assets/images/blog/authordp.jpg" alt="profile-dp"></div>
                            <div class="d-block">
                                <span class="profile-name"><span>Hi,</span> Rosalina D.</span>
                                <span class="profile-date d-block">June 23, 2026</span>
                            </div>
                        </div>
                        <p>From your account dashboard you can view your recent orders, manage your shipping and billing
                            addresses, and edit your password and account details.</p>

                        <div class="activity-box">
                            <div class="activity-item">
                                <div class="icon"><i class="fas fa-check-square"></i></div>
                                <span class="title">Active Orders</span>
                                <span class="value">33</span>
                            </div>
                            <div class="activity-item">
                                <div class="icon"><i class="fas fa-download"></i></div>
                                <span class="title">Downloads</span>
                                <span class="value">10</span>
                            </div>
                            <div class="activity-item">
                                <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                                <span class="title">Address</span>
                                <span class="value">12/A, New Castle, NYC</span>
                            </div>
                            <div class="activity-item">
                                <div class="icon"><i class="fas fa-user"></i></div>
                                <span class="title">Account Details</span>
                                <span class="value">33</span>
                            </div>
                            <div class="activity-item">
                                <div class="icon"><i class="fas fa-heart"></i></div>
                                <span class="title">Wishlist</span>
                                <span class="value">33</span>
                            </div>
                            <a href="#" class="activity-item">
                                <div class="icon"><i class="fas fa-sign-out-alt"></i></div>
                                <span class="title">Logout</span>
                            </a>
                        </div>
                    </div>
                    <div class="account-main orders filterd-items hide">
                        <h2 class="mb--30">My Orders</h2>
                        <table class="table">
                            <thead>
                                <tr class="top-tr">
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1357</td>
                                    <td>March 45, 2020</td>
                                    <td>Processing</td>
                                    <td>$125.00 for 2 item</td>
                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                </tr>
                                <tr>
                                    <td>#2468</td>
                                    <td>June 29, 2020</td>
                                    <td>Completed</td>
                                    <td>$364.00 for 5 item</td>
                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                </tr>
                                <tr>
                                    <td>#2366</td>
                                    <td>August 02, 2020</td>
                                    <td>Completed</td>
                                    <td>$280.00 for 3 item</td>
                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="account-main address filterd-items hide">
                        <div class="row">
                            <div class="col-xl-5 col-md-5">
                                <div class="billing-address">
                                    <h2 class="mb--30">Billing Address</h2>
                                    <address>
                                        3522 Interstate<br>
                                        75 Business Spur,<br>
                                        Sault Ste. <br>Marie, MI 49783
                                    </address>
                                    <p class="mb--10">New York</p>
                                    <a href="#" class="btn-small">Edit</a>
                                </div>
                            </div>
                            <div class="col-xl-5 col-md-5">
                                <div class="shipping-address">
                                    <h4 class="mb--30">Shipping Address</h4>
                                    <address>
                                        4299 Express Lane<br>
                                        Sarasota, <br>FL 34249 USA <br>Phone: 1.941.227.4444
                                    </address>
                                    <p class="mb--10">Sarasota</p>
                                    <a href="#" class="btn-small">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="account-main accountdtls filterd-items hide">
                        <div class="login-form">
                            <div class="section-title">
                                <h2>Login</h2>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <form>
                                        <div class="form">
                                            <input type="text" class="form-control" id="username"
                                                placeholder="Username or email address*" required="">
                                        </div>
                                        <div class="form">

                                            <div class="password-input">
                                                <input type="password" class="form-control" id="password"
                                                    placeholder="Password*" required="">
                                                <span class="show-password-input"></span>
                                            </div>
                                        </div>
                                        <div class="form">
                                            <input type="checkbox" class="form-check-input" id="remember">
                                            <label for="remember" class="form-label">Remember Me</label>
                                        </div>
                                        <div class="form">
                                            <button type="submit" class="btn">Login <i
                                                    class="fal fa-long-arrow-right"></i></button>
                                        </div>
                                        <a class="forgot-password" href="#">Lost your password?</a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================= Account Section End Here =================-->

    


    <?php include("assets/reusable/footer.php"); ?>



    
    <div class="scroll-top-btn scroll-top-btn1"><i class="fas fa-angle-up arrow-up"></i><i
            class="fas fa-circle-notch"></i></div>
    

    <!--================= Newsletter Popup End Here =================-->



    <a href="https://wa.me/9209477399" target="_blank" class="whatsapp-float">
        <img src="   assets/images/whatsapp.png" alt="WhatsApp">
    </a>

    <!-- <script>
        document.querySelectorAll('.thumb-filter').forEach(btn => {
            btn.addEventListener('click', function() {

                // remove active
                document.querySelectorAll('.thumb-filter').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // update content
                document.getElementById('productTitle').innerText = this.dataset.title;
                document.getElementById('productDesc').innerText = this.dataset.desc;
                document.getElementById('productSKU').innerText = this.dataset.sku;

                document.getElementById('newPrice').innerText = `₹${this.dataset.price}.00`;
                document.getElementById('oldPrice').innerText = `₹${this.dataset.oldPrice}.00`;
            });
        });
    </script> -->

    <script>
        document.querySelectorAll('.thumb-filter').forEach(btn => {
            btn.addEventListener('click', function() {

                // active state
                document.querySelectorAll('.thumb-filter').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // update ONLY if data exists
                if (this.dataset.title) {
                    document.getElementById('productTitle').innerText = this.dataset.title;
                    document.getElementById('productDesc').innerText = this.dataset.desc;
                    document.getElementById('newPrice').innerText = `₹${this.dataset.price}.00`;
                    document.getElementById('oldPrice').innerText = `₹${this.dataset.oldPrice}.00`;
                }
            });
        });
    </script>
    <script>
        document.querySelectorAll('.thumb-filter').forEach(btn => {
            btn.addEventListener('click', function() {

                // Active thumb
                document.querySelectorAll('.thumb-filter')
                    .forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Update TAB CONTENT only if data exists
                if (this.dataset.descTab) {
                    document.getElementById('tabDescription').innerText = this.dataset.descTab;
                }

                if (this.dataset.infoTab) {
                    document.getElementById('tabInfo').innerText = this.dataset.infoTab;
                }

                if (this.dataset.reviewsTab) {
                    document.getElementById('tabReviews').innerHTML = this.dataset.reviewsTab;
                }

                if (this.dataset.sizeTab) {
                    document.getElementById('tabSize').innerText = this.dataset.sizeTab;
                }

                // OPTIONAL: always switch back to Description tab
                document.querySelectorAll('.details-filter').forEach(b => b.classList.remove('active'));
                document.querySelector('[data-show=".dls-one"]').classList.add('active');

                document.querySelectorAll('.full-details').forEach(d => d.classList.add('hide'));
                document.querySelector('.dls-one').classList.remove('hide');
            });
        });
    </script>


    
    <script src="assets/js/vendors/jquery-3.6.0.min.js"></script>
    
    <script src="assets/js/vendors/bootstrap.min.js"></script>

    
    <script src="assets/js/vendors/wow.min.js"></script>
    
    <script src="assets/js/vendors/swiper-bundle.min.js"></script>
    
    <script src="assets/js/vendors/zoom.js"></script>
    
    <script src="assets/js/vendors/jquery.counterup.min.js"></script>
    
    <script src="assets/js/vendors/timer.js"></script>
    
    <script src="assets/js/vendors/metisMenu.min.js"></script>
    
    <script src="assets/js/vendors/rtsmenu.js"></script>
    
    <script src="assets/js/vendors/metisMenu.min.js"></script>
    
    <script src="assets/js/vendors/isotope.pkgd.min.js"></script>
    
    <script src="assets/js/vendors/jquery.magnific-popup.min.js"></script>
    
    <script src="assets/js/main.js"></script>

    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'en,hi,mr,ar',
                    autoDisplay: false
                },
                'google_translate_element'
            );
        }
        setInterval(function() {
            var banner = document.querySelector('.goog-te-banner-frame');
            if (banner) {
                banner.style.display = 'none';
                document.body.style.top = '0px';
            }
        }, 100);
    </script>


    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>




</body>

</html>