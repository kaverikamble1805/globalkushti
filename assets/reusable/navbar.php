<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$pagesActive = in_array($currentPage, [
    'team-detail.php',
    'player-detail.php',
    'awards.php',
    'gallery.php',
    'event.php',
    'faq.php',
    'match-schedule.php',
    'point-table.php',
    'match-result.php',
]);

$shopActive = in_array($currentPage, [
    'shop.php',
    'product-detail.php',
    'account.php',
]);


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = null; // prevent undefined variable error

if (isset($_SESSION['user_id'])) {

    include __DIR__ . '/../loginpages/db.php';

    $uid = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT full_name, email, mobile, country
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}
?>


<header id="rtsHeader" class="rts-header1">
    <div class="navbar-sticky">
        <div class="navbar-part navbar-part1">
            <div class="container">
                <div class="navbar-inner">
                    <a href="index.php" class="logo"><img src="assets/images/globalkusti.png" alt="sportius-logo"></a>
                    <a href="index.php" class="logo-sticky"><img src="assets/images/globalkusti.png"
                            alt="kester-logo"></a>
                    <div class="rts-menu">
                        <nav class="menus menu-toggle">
                            <ul class="nav__menu align-items-center">
                                <li class="has-dropdown"><a class="menu-item <?php echo ($currentPage == 'index.php') ? 'active1' : ''; ?>"
                                        href="index.php">Home</a>

                                </li>
                                <li><a class="menu-item <?php echo ($currentPage == 'about.php') ? 'active1' : ''; ?>"
                                        href="about.php">about</a></li>
                                <li class="has-dropdown"><a class="menu-item test <?php echo $pagesActive ? 'active1' : ''; ?>" href="#">
                                        Explore more
                                    </a>

                                    <ul class="dropdown-ul mega-dropdown">
                                        <li class="mega-dropdown-li">
                                            <ul class="mega-dropdown-ul">
                                                <li class="dropdown-li"><a class="dropdown-link" href="team-detail.php">Team Details</a>
                                                </li>
                                                <li class="dropdown-li"><a class="dropdown-link" href="player-detail.php">Player Details</a>
                                                </li>

                                                <li class="dropdown-li"><a class="dropdown-link" href="awards.php">Awards</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="mega-dropdown-li">
                                            <ul class="mega-dropdown-ul">
                                                <li class="dropdown-li"><a class="dropdown-link" href="gallery.php">Gallery</a>
                                                </li>
                                                <li class="dropdown-li"><a class="dropdown-link" href="event.php">Event</a>
                                                </li>
                                                <li class="dropdown-li"><a class="dropdown-link" href="#">FAQ</a>
                                                </li>

                                            </ul>
                                        </li>
                                        <li class="mega-dropdown-li">
                                            <ul class="mega-dropdown-ul">
                                                <li class="dropdown-li"><a class="dropdown-link" href="match-schedule.php">Match Schedule</a>
                                                </li>
                                                <li class="dropdown-li"><a class="dropdown-link" href="point-table.php">Point Table</a>
                                                </li>
                                                <li class="dropdown-li"><a class="dropdown-link" href="match-result.php">Match
                                                        Result</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="has-dropdown"><a class="menu-item test <?php echo $shopActive ? 'active1' : ''; ?>" href="#">
                                        Shop
                                    </a>
                                    <ul class="dropdown-ul">
                                        <li class="dropdown-li"><a class="dropdown-link" href="shop.php">Shop</a>
                                        </li>
                                        <li class="dropdown-li"><a class="dropdown-link"
                                                href="product-detail.php">Product Details</a></li>

                                        <li class="dropdown-li"><a class="dropdown-link" href="account.php">My
                                                Account</a></li>

                                    </ul>
                                </li>
                                <li><a class="menu-item <?php echo ($currentPage == 'blog.php') ? 'active1' : ''; ?>"
                                        href="blog.php">Wrestling World</a></li>
                                <li><a class="menu-item <?php echo ($currentPage == 'contact.php') ? 'active1' : ''; ?>"
                                        href="contact.php">Contact</a></li>

                            </ul>
                        </nav>
                    </div>
                    <div class="header-action-items header-action-items1">

                        <div class="multilang mx-2 skiptranslate">
                            <div id="google_translate_element" style="display:none"></div>

                            <select id="languageSwitcher">
                                <option value="en">English</option>
                                <option value="hi">Hindi</option>

                                <option value="ar">Arabic</option>
                            </select>
                        </div>

                        <div class="search-part">
                            <div class="search-icon action-item icon"><i class="rt-search"></i></div>
                            <div class="search-input-area">
                                <div class="container">
                                    <div class="search-input-inner">
                                        <select class="custom-select select-hidden">
                                            <option value="hide">All Catagorys</option>
                                            <option value="all">All</option>
                                            <option value="league">League</option>
                                            <option value="club">Club</option>
                                            <option value="team">Team</option>
                                            <option value="player">Player</option>
                                            <option value="match">Match</option>
                                            <option value="score">Score</option>
                                        </select>
                                        <div class="input-div">
                                            <div class="search-input-icon"><i class="rt-search mr--10"></i></div>
                                            <input id="searchInput1" class="search-input" type="text"
                                                placeholder="Search by keyword or #">
                                        </div>
                                        <div class="search-close-icon"><i class="rt-xmark"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cart action-item">
                            <div class="cart-nav">
                                <div class="basket-icon cart-icon icon"><a href="#0"><i
                                            class="fal fa-shopping-basket"></i></a></div>
                            </div>
                        </div>
                        <!-- <a href="/vcreateGlobalKusti/kester/assets/loginpages/logout.php"
                            title="Logout" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </a> -->
                        <!-- <a href="" class="logout-btn" onclick="openProfileModal()">
                            <i class="fas fa-user"></i>
                        </a> -->
                        <a href="javascript:void(0)" class="logout-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class="fas fa-user"></i>
                        </a>
                    </div>



                    <a class="hamburger-menu aitem ">
                        <div class="hamburger-menu-inner">
                            <span></span>
                            <span class=""></span>
                            <span></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="cart-bar">
        <div class="cart-header">
            <h3 class="cart-heading">MY CART (3 ITEMS)</h3>
            <div class="close-cart"><i class="fal fa-times"></i></div>
        </div>
        <div class="product-area">
            <div class="product-item">
                <div class="product-detail">
                    <div class="product-thumb"><img src="assets/images/products/kot.jfif" alt="product-thumb">
                    </div>
                    <div class="item-wrapper">
                        <span class="product-name">Wrestling Uniform</span>
                        <div class="item-wrapper">
                            <span class="product-variation"><span class="color">Green /</span>
                                <span class="size">XL</span></span>
                        </div>
                        <div class="item-wrapper">
                            <span class="product-qnty">3 ×</span>
                            <span class="product-price">₹198.00</span>
                        </div>
                    </div>
                </div>
                <div class="cart-edit">
                    <div class="quantity-edit">
                        <button class="button"><i class="fal fa-minus minus"></i></button>
                        <input type="text" class="input" value="3" />
                        <button class="button plus">+<i class="fal fa-plus plus"></i></button>
                    </div>
                    <div class="item-wrapper d-flex mr--5 align-items-center">
                        <a href="#" class="product-edit"><i class="fal fa-edit"></i></a>
                        <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                    </div>
                </div>
            </div>
            <div class="product-item">
                <div class="product-detail">
                    <div class="product-thumb"><img src="assets/images/products/gear.jpg" alt="product-thumb">
                    </div>
                    <div class="item-wrapper">
                        <span class="product-name">Wrestling Gear</span>
                        <div class="item-wrapper">
                            <span class="product-variation"><span class="color">White /</span>
                                <span class="size">XL</span></span>
                        </div>
                        <div class="item-wrapper">
                            <span class="product-qnty">2 ×</span>
                            <span class="product-price">₹88.00</span>
                        </div>
                    </div>
                </div>
                <div class="cart-edit">
                    <div class="quantity-edit">
                        <button class="button"><i class="fal fa-minus minus"></i></button>
                        <input type="text" class="input" value="2" />
                        <button class="button plus">+<i class="fal fa-plus plus"></i></button>
                    </div>
                    <div class="item-wrapper d-flex mr--5 align-items-center">
                        <a href="#" class="product-edit"><i class="fal fa-edit"></i></a>
                        <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                    </div>
                </div>
            </div>
            <div class="product-item last-child">
                <div class="product-detail">
                    <div class="product-thumb"><img src="assets/images/products/handgrip.jpg" alt="product-thumb">
                    </div>
                    <div class="item-wrapper">
                        <span class="product-name">Wrist Band</span>
                        <div class="item-wrapper">
                            <span class="product-variation"><span class="color">Green /</span>
                                <span class="size">XL</span></span>
                        </div>
                        <div class="item-wrapper">
                            <span class="product-qnty">1 ×</span>
                            <span class="product-price">₹289.00</span>
                        </div>
                    </div>
                </div>
                <div class="cart-edit">
                    <div class="quantity-edit">
                        <button class="button"><i class="fal fa-minus minus"></i></button>
                        <input type="text" class="input" value="2" />
                        <button class="button plus">+<i class="fal fa-plus plus"></i></button>
                    </div>
                    <div class="item-wrapper d-flex mr--5 align-items-center">
                        <a href="#" class="product-edit"><i class="fal fa-edit"></i></a>
                        <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="cart-bottom-area">
            <span class="spend-shipping"><i class="fal fa-truck"></i> SPENT <span class="amount">₹199.00</span> MORE
                FOR FREE SHIPPING</span>
            <span class="total-price">TOTAL: <span class="price">₹556</span></span>
            <a href="#" class="checkout-btn cart-btn">PROCEED TO CHECKOUT</a>
            <a href="#" class="view-btn cart-btn">VIEW CART</a>
        </div>
    </div>

    <!--================= Slide Bar Start Here =================-->
    <aside class="slide-bar">
        <div class="offset-sidebar">
            <button class="slide-bar-close ml--30"><i class="fal fa-times"></i></button>
            <div class="offset-widget offset-logo mb-30 d-flex flex-column">
                <a href="index.php" class="text-center">
                    <img src="assets/images/globalkusti.png" alt="logo">
                </a>
                <div class="d-flex justify-content-evenly align-items-center">
                    <div class="multilang mx-2 skiptranslate">
                        <div id="google_translate_element" style="display:none"></div>

                        <select id="languageSwitcher">
                            <option value="en">English</option>
                            <option value="hi">Hindi</option>

                            <option value="ar">Arabic</option>
                        </select>
                    </div>

                    <div class="search-part-mobile">
                        <div class="search-icon action-item icon"><i class="rt-search"></i></div>
                        <div class="search-input-area">
                            <div class="container">
                                <div class="search-input-inner">
                                    <select class="custom-select select-hidden">
                                        <option value="hide">All Catagorys</option>
                                        <option value="all">All</option>
                                        <option value="league">League</option>
                                        <option value="club">Club</option>
                                        <option value="team">Team</option>
                                        <option value="player">Player</option>
                                        <option value="match">Match</option>
                                        <option value="score">Score</option>
                                    </select>
                                    <div class="input-div">
                                        <div class="search-input-icon"><i class="rt-search mr--10"></i></div>
                                        <input id="searchInput1" class="search-input" type="text"
                                            placeholder="Search by keyword or #">
                                    </div>
                                    <div class="search-close-icon"><i class="rt-xmark"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cart-mobile action-item">
                        <div class="cart-nav">
                            <div class="basket-icon cart-icon icon"><a href="#0"><i
                                        class="fal fa-shopping-basket"></i></a></div>
                        </div>
                    </div>
                    <a href="/vcreateGlobalKusti/kester/assets/loginpages/logout.php"
                        title="Logout" class="logout-btn-mobile">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
        <nav class="side-mobile-menu side-mobile-menu1">
            <ul id="mobile-menu-active">
                <li class="has-dropdown firstlvl">
                    <a class="mm-link" href="index.php">Home</a>

                </li>
                <li><a class="mm-link" href="about.php">About</a></li>
                <li class="has-dropdown firstlvl">
                    <a class="mm-link" href="index.php">Explore more <i class="rt-angle-down"></i></a>
                    <ul class="sub-menu mega-dropdown-mobile">
                        <li class="mega-dropdown-li">
                            <ul class="mega-dropdown-ul mm-show">
                                <li class="dropdown-li"><a class="dropdown-link" href="team-detail.php">Team Details</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="player-detail.php">Player
                                        Details</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="awards.php">Awards</a>
                                </li>

                            </ul>
                        </li>
                        <li class="mega-dropdown-li">
                            <ul class="mega-dropdown-ul mm-show">
                                <li class="dropdown-li"><a class="dropdown-link" href="gallery.php">Gallery</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="event.php">Event</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="#">FAQ</a>
                                </li>
                            </ul>
                        </li>
                        <li class="mega-dropdown-li">
                            <ul class="mega-dropdown-ul mm-show">
                                <li class="dropdown-li"><a class="dropdown-link" href="match-schedule.php">Match
                                        Schedule</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="point-table.php">Point Table</a>
                                </li>
                                <li class="dropdown-li"><a class="dropdown-link" href="match-result.php">Match
                                        Result</a>
                                </li>

                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="has-dropdown firstlvl">
                    <a class="mm-link" href="index.php">Shop <i class="rt-angle-down"></i></a>
                    <ul class="sub-menu">
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="product-detail.php">Product Details</a></li>

                        <li><a href="account.php">My Account</a></li>

                    </ul>
                </li>
                <li><a class="menu-item"
                        href="blog.php">Wrestling World</a></li>
                <li><a class="mm-link" href="contact.php">Contact</a></li>


            </ul>
        </nav>

        <div class="side-bar-social-links">

            <a href="https://www.facebook.com/Globalkushti/" class="platform"><i class="fab fa-facebook-f"></i></a>
            <a href="#0" class="platform"><i class="fab fa-x-twitter"></i></a>
            <a href="#0" class="platform"><i class="fab fa-instagram"></i></a>
            <a href="#0" class="platform"><i class="fab fa-youtube"></i></a>
        </div>



    </aside>
    <!--================= Slide Bar Start Here =================-->


</header>

<!-- 
<div class="profile-modal" id="profileModal">
    <div class="profile-box">
        <span class="close-btn" onclick="closeProfileModal()">✖</span>
        <h3>My Profile</h3>

        <form action="/vcreateGlobalKusti/kester/assets/loginpages/update-profile.php" method="POST">
            <input type="text" name="full_name" value="<?= $user['full_name'] ?>" required>
            <input type="email" name="email" value="<?= $user['email'] ?>" required>
            <input type="text" name="mobile" value="<?= $user['mobile'] ?>" required>
            <select name="country" required>
                <option><?= $user['country'] ?></option>
                <option>India</option>
                <option>United States</option>
                <option>United Kingdom</option>
                <option>Canada</option>
                <option>Australia</option>
            </select>

            <button class="btn-update">Update Profile</button>
        </form>

        <form action="delete-profile.php" method="POST">
            <button class="btn-delete"
                onclick="return confirm('Are you sure you want to delete profile?')">
                Delete Profile
            </button>
        </form>

        <a href="/vcreateGlobalKusti/kester/assets/loginpages/logout.php"
            title="Logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
        </a>

    </div>
</div> -->




<!-- Modal -->
<!-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" class="profile-modal" id="profileModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
               
                    <h1 class="modal-title fs-5" id="exampleModalLabel">My Profile</h1>
                <button type="button" id="editBtn" class="btn-update">
                    Edit Profile
                </button>
               
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-4">
                        <img src="assets/images/admin-profile.png" alt="">
                        <input type="file" name="" id="">
                    </div>
                    <div class="col-lg-8">
                        <form action="" id="profileForm">
                            <div class="user-name">
                                <label for="">Full Name:</label>
                                <input type="text" name="full_name"
                                    value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                                    readonly required>
                            </div>

                            <div class="user-email">
                                <label for="">Email:</label>
                                <input type="email" name="email"
                                    value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                    readonly required>
                            </div>

                            <div class="user-mobile">
                                <label for="">Mobile No:</label>
                                <input type="text" name="mobile"
                                    value="<?= htmlspecialchars($user['mobile'] ?? '') ?>"
                                    readonly required>
                            </div>

                            <div class="user-country">
                                <label for="">Country</label>
                                <select name="country" disabled required>
                                    <option><?= htmlspecialchars($user['country'] ?? '') ?></option>
                                    <option>India</option>
                                    <option>United States</option>
                                    <option>United Kingdom</option>
                                    <option>Canada</option>
                                    <option>Australia</option>
                                </select>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              
                <form action="/vcreateGlobalKusti/kester/assets/loginpages/delete-profile.php" method="POST">
                    <button class="btn-delete"
                        onclick="return confirm('Are you sure you want to delete profile?')">
                        Delete Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div> -->

<?php
$profileImage = !empty($user['profile_image'])
    ? "/vcreateGlobalKusti/kester/uploads/" . $user['profile_image']
    : "/vcreateGlobalKusti/kester/assets/images/admin-profile.png";
?>

<div class="modal fade" id="exampleModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content profile-premium">

      <div class="modal-header">
        <h5 class="modal-title">My Profile</h5>
        <button type="button" id="editBtn" class="btn btn-dark">
          Edit Profile
        </button>
      </div>

      <div class="modal-body">
        <div class="row">

          <!-- IMAGE -->
          <div class="col-lg-4 text-center">
            <img id="profilePreview"
                 src="<?= $profileImage ?>"
                 class="img-fluid"
                 >

            <br><br>

            <input type="file" name="profile_image"
                   id="imageInput"
                   accept="image/*"
                   style="display:none;">
          </div>

          <!-- DATA -->
          <div class="col-lg-8">

            <!-- VIEW MODE -->
            <div id="viewMode">
              <p class="d-flex justify-content-between mb-3"><strong>Name:</strong>
                <span id="view_name"><?= htmlspecialchars($user['full_name']) ?></span>
              </p>
              <p class="d-flex justify-content-between mb-3"><strong>Email:</strong>
                <span id="view_email"><?= htmlspecialchars($user['email']) ?></span>
              </p>
              <p class="d-flex justify-content-between mb-3"><strong>Mobile:</strong>
                <span id="view_mobile"><?= htmlspecialchars($user['mobile']) ?></span>
              </p>
              <p class="d-flex justify-content-between mb-3"><strong>Country:</strong>
                <span id="view_country"><?= htmlspecialchars($user['country']) ?></span>
              </p>
            </div>

            <!-- EDIT MODE -->
            <div id="editMode" style="display:none;">
              <form id="profileForm" enctype="multipart/form-data">

                <input type="text" name="full_name"
                       value="<?= htmlspecialchars($user['full_name']) ?>" required>

                <input type="email" name="email"
                       value="<?= htmlspecialchars($user['email']) ?>" required>

                <input type="text" name="mobile"
                       value="<?= htmlspecialchars($user['mobile']) ?>" required>

                <select name="country" required>
                  <option><?= htmlspecialchars($user['country']) ?></option>
                  <option>India</option>
                  <option>United States</option>
                  <option>United Kingdom</option>
                  <option>Canada</option>
                  <option>Australia</option>
                </select>

              </form>
            </div>

          </div>
        </div>

        <div id="successPopup" class="success-box">
          ✅ Profile Updated Successfully
        </div>

      </div>
<div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              
                <form action="/vcreateGlobalKusti/kester/assets/loginpages/delete-profile.php" method="POST">
                    <button class="btn btn-delete"
                        onclick="return confirm('Are you sure you want to delete profile?')">
                        Delete Profile
                    </button>
                </form>
            </div>
    </div>
  </div>
</div>


<!-- <div class="profile-modal" id="profileModal">
    <div class="profile-box">
        <span class="close-btn" onclick="closeProfileModal()">✖</span>
        <h3>My Profile</h3>

        <form id="profileForm">

            <input type="text" name="full_name"
                value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                readonly required>

            <input type="email" name="email"
                value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                readonly required>

            <input type="text" name="mobile"
                value="<?= htmlspecialchars($user['mobile'] ?? '') ?>"
                readonly required>

            <select name="country" disabled required>
                <option><?= htmlspecialchars($user['country'] ?? '') ?></option>
                <option>India</option>
                <option>United States</option>
                <option>United Kingdom</option>
                <option>Canada</option>
                <option>Australia</option>
            </select>

            <button type="button" id="editBtn" class="btn-update">
                Edit Profile
            </button>

        </form>

        <div id="successMsg"
            style="color:green; display:none; margin-top:10px;">
            Your profile updated successfully ✅
        </div>

        <form action="/vcreateGlobalKusti/kester/assets/loginpages/delete-profile.php" method="POST">
            <button class="btn-delete"
                onclick="return confirm('Are you sure you want to delete profile?')">
                Delete Profile
            </button>
        </form>

        <a href="/vcreateGlobalKusti/kester/assets/loginpages/logout.php"
            title="Logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
        </a>

    </div>
</div> -->