<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ./assets/loginpages/signup.php");
}
?>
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

    <div class="banner banner1 banner5">
        <div class="swiper bannerSlide2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="banner-single banner-single-1 banner-bg">
                        <div class="container">
                            <div class="banner-content">
                                <span class="pretitle">Traditional Wrestling</span>
                                <h1 class="banner-heading">EXPLORING WORLD <br>
                                    OF GLOBAL KUSHTI</h1>
                                <div class="banner-btn-area">
                                    <!-- <a href="#" class="team-btn banner-btn">REGISTER NOW <i
                                            class="far fa-long-arrow-right ml--5"></i></a> -->
                                    <button type="button" class="team-btn banner-btn" onclick="openModal()">
                                        REGISTER NOW <i class="fa-solid fa-arrow-right-long ml--5"></i>
                                    </button>

                                    <a href="match-schedule.php" class="nxt-match-btn banner-btn">UPCOMING MATCHES <i
                                            class="fa-solid fa-arrow-right-long ml--5"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner-single banner-single-1_2 banner-bg">
                        <div class="container">
                            <div class="banner-content">
                                <span class="pretitle">Ancient Indian Sport</span>
                                <h1 class="banner-heading">STRENGTH,DISCIPLINE & <BR>
                                    KUSHTI HERITAGE</h1>
                                <div class="banner-btn-area">
                                    <!-- <a href="#" class="team-btn banner-btn">REGISTER NOW <i
                                            class="far fa-long-arrow-right ml--5"></i></a> -->
                                    <button type="button" class="team-btn banner-btn" onclick="openModal()">
                                        REGISTER NOW <i class="fa-solid fa-arrow-right-long ml--5"></i>
                                    </button>

                                    <a href="match-schedule.php" class="nxt-match-btn banner-btn">UPCOMING MATCHES <i
                                            class="fa-solid fa-arrow-right-long ml--5"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner-single banner-single-3 banner-bg">
                        <div class="container">
                            <div class="banner-content">
                                <span class="pretitle">Cultural Wrestling</span>
                                <h1 class="banner-heading">PRESERVING THE LEGACY <BR>
                                    OF GLOBAL KUSHTI</h1>
                                <div class="banner-btn-area">
                                    <!-- <a href="#" class="team-btn banner-btn">REGISTER NOW <i
                                            class="far fa-long-arrow-right ml--5"></i></a> -->
                                    <button type="button" class="team-btn banner-btn" onclick="openModal()">
                                        REGISTER NOW <i class="fa-solid fa-arrow-right-long ml--5"></i>
                                    </button>

                                    <a href="match-schedule.php" class="nxt-match-btn banner-btn">UPCOMING MATCHES <i
                                            class="fa-solid fa-arrow-right-long ml--5"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="swiper-bottom-area">
                <div class="slider-pagination-area">
                    <div class="swiper-pagination">
                        <!-- <span class="swiper-pagination-bullet one"></span>
                            <span class="swiper-pagination-bullet two"></span>
                            <span class="swiper-pagination-bullet three"></span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================= Banner Section End Here =================-->
    <!-- upcoming -->
    <div class="rts-latest-match baseball">
        <div class="container">
            <div class="section-title-area section-title-area1 text-center mb--20">
                <h2 class="section-title">UPCOMING BIG MATCH</h2>
            </div>
            <div class="latest-match-inner">
                <div class="club-area">
                    <div class="club-logo"><img src="assets/images/team/new1.png" alt=""></div>
                </div>
                <div class="club-area center">
                    <div class="content">
                        <span class="time">JAN 26, 2026 5:45 Pm</span>
                        <h3 class="club-text">Antim Panghal <span>VS</span> Jyoti Sihag</h3>
                        <a href="#0" class="nxt-match-btn btn">GET TICKET</a>
                    </div>
                </div>
                <div class="club-area">
                    <div class="club-logo ml--40 mr--0"><img src="assets/images/team/new2.png" alt=""></div>
                </div>
            </div>
            <div class="bottom-wrapper">
                <div class="match-countdown-area">
                    <div class="countdown">
                        <div class="countdown-el days-c">
                            <span class="value" id="days">-707</span>
                            <h5 class="letter">DAYS</h5>
                        </div>
                        <div class="countdown-el hours-c">
                            <span class="value" id="hours">0-11</span>
                            <h5 class="letter">HOURS</h5>
                        </div>
                        <div class="countdown-el mins-c">
                            <span class="value" id="mins">0-5</span>
                            <span class="letter">MINUTE</span>
                        </div>
                        <div class="countdown-el seconds-c">
                            <span class="value" id="seconds">0-54</span>
                            <h5 class="letter">SECOND</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="rts-gallery-section">
        <div class="container">
            <div class="gallery-area">
                <div class="gallery-item text-center">
                    <a href="#0" class="gallery-picture"><img src="assets/images/kustiimages/bg1.png" alt=""></a>
                    <a href="#0" class="gallery-picture1"><img src="assets/images/kustiimages/img1.1.png" alt=""></a>
                    <div class="contents-wrapper">
                        <div class="contents text-start">
                            <div class="d-block">
                                <p class="tag">GLOBAL KUSHTI</p>
                                <a href="#" class="gallery-title">STRENGTH, DISCIPLINE & Kushti HERITAGE</a>
                            </div>
                            <div class="author-info">
                                <div class="content">
                                    <a href="#" class="read-more">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item text-center active mid">
                    <a href="#0" class="gallery-picture"><img src="assets/images/kustiimages/bg2.png" alt=""></a>
                    <a href="#0" class="gallery-picture1"><img src="assets/images/kustiimages/img2.1.png" alt=""></a>
                    <div class="contents-wrapper">
                        <div class="contents text-start">
                            <div class="d-block">
                                <p class="tag">DESI WRESTLING</p>
                                <a href="#" class="gallery-title">TRADITIONAL AKHADA TRAINING OF INDIAN PEHLWANS</a>
                            </div>
                            <div class="author-info">
                                <div class="content">
                                    <a href="#" class="read-more">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item text-center">
                    <a href="#0" class="gallery-picture"><img src="assets/images/kustiimages/bg3.png" alt=""></a>
                    <a href="#0" class="gallery-picture1"><img src="assets/images/kustiimages/img3.1.png" alt=""></a>
                    <div class="contents-wrapper">
                        <div class="contents text-start">
                            <div class="d-block">
                                <p class="tag">CULTURAL SPORT</p>
                                <a href="#" class="gallery-title">PRESERVING THE LEGACY OF GLOBAL KUSHTI</a>
                            </div>
                            <div class="author-info">
                                <div class="content">
                                    <a href="#" class="read-more">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rts-next-match-section section-gap">
        <div class="container">
            <div class="section-title-area section-title-area1 text-center mb--50">
                <span class="pretitle">KUSHTI</span>
                <!-- <h1 class="section-title">PREMIER LEAGUE</h1>
                <p>It is one of the most popular football clubs that offer training programs
                    for the youth, as well as summer camps</p> -->
                <h1 class="section-title">GLOBAL KUSHTI</h1>
                <p>
                    Global Kushti is a traditional wrestling platform dedicated to preserving
                    Indian akhada culture, promoting disciplined training, and nurturing
                    young pehlwans through structured coaching and competitive events.
                </p>

            </div>
            <ul class="table-area table-full">
                <li class="table-inner">
                    <div class="team-name">
                        <!-- <p class="mode">2v2, Double Elimination</p> -->
                        <h3 class="name">Balewadi Stadium, Pune</h3>
                        <p class="time">December 25, 2025 4:00 PM</p>
                    </div>
                    <div class="team-logo-area logoarea1">
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new9.1.png" alt="">
                            <p class="team">Antim Panghal</p>
                        </a>
                        <span class="versus">VS</span>
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new3.png" alt="">
                            <p class="team">Jyoti Sihag</p>
                        </a>
                    </div>
                    <div class="button-area">
                        <a href="#" class="btn-1">Get Tickets</a>
                        <a href="#" class="btn-2">Watch Stream</a>
                    </div>
                </li>
                <li class="table-inner">
                    <div class="team-name">
                        <!-- <p class="mode">2v2, Double Elimination</p> -->
                        <h3 class="name">Andheri Sports Complex, Mumbai</h3>
                        <p class="time">December 27, 2025 4:00 PM</p>
                    </div>
                    <div class="team-logo-area logoarea2">
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new4.png" alt="">
                            <p class="team">Ronak</p>
                        </a>
                        <span class="versus">VS</span>
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new7.png" alt="">
                            <p class="team">Neha Sangwan </p>
                        </a>
                    </div>
                    <div class="button-area">
                        <a href="#" class="btn-1">Get Tickets</a>
                        <a href="#" class="btn-2">Watch Stream</a>
                    </div>
                </li>
                <li class="table-inner">
                    <div class="team-name">
                        <!-- <p class="mode">2v2, Double Elimination</p> -->
                        <h3 class="name">Wrestling ME,Dubai</h3>
                        <p class="time">December 30, 2025 4:00 PM</p>
                    </div>
                    <div class="team-logo-area logoarea3">
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new8.png" alt="">
                            <p class="team">Dinesh Dhankar</p>
                        </a>
                        <span class="versus">VS</span>
                        <a href="#" class="text-center">
                            <img src="assets/images/team/new10.png" alt="">
                            <p class="team">Anirudh Gulia</p>
                        </a>
                    </div>
                    <div class="button-area">
                        <a href="#" class="btn-1">Get Tickets</a>
                        <a href="#" class="btn-2">Watch Stream</a>
                    </div>
                </li>
            </ul>
        </div>

        <!-- table -->
        <section class="rts-player-static baseball mt-5">
            <div class="container">
                <div class="section-inner">
                    <div class="section-title-area section-ttile-area2">
                        <h1 class="section-title">GLOBAL KUSHTI STANDINGS</h1>
                        <p>
                            The Global Kushti arena showcases intense traditional wrestling bouts,<br>
                            highlighting the strength, discipline, and rankings of top pehlwans <br>
                            from akhadas across the world.
                        </p>

                    </div>
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="left-side-content">
                                <div class="content-area">
                                    <div class="stat-table">
                                        <div class="table-area">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr class="head-tr">
                                                        <th>RANK</th>
                                                        <th>AKHADA / TEAM</th>
                                                        <th>W</th>
                                                        <th>L</th>
                                                        <th>Played</th>
                                                        <th>WIN %</th>
                                                        <th>PTS</th>
                                                        <th>HOME</th>
                                                        <th>AWAY</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><span class="position-number">1</span></td>
                                                        <td><span class="player"><img src="assets/images/team/new2.png" alt=""> PUNJAB KE SHAMSHER</span></td>
                                                        <td><span class="win-count">9</span></td>
                                                        <td><span class="win-count">2</span></td>
                                                        <td><span class="win-count">11</span></td>
                                                        <td><span class="win-count">0.912</span></td>
                                                        <td><span class="win-count">18</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="position-number">2</span></td>
                                                        <td><span class="player"> <img src="assets/images/team/new1.png" alt=""> KINGS OF LEGACY</span></td>
                                                        <td><span class="win-count">8</span></td>
                                                        <td><span class="win-count">2</span></td>
                                                        <td><span class="win-count">10</span></td>
                                                        <td><span class="win-count">0.892</span></td>
                                                        <td><span class="win-count">16</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="position-number">3</span></td>
                                                        <td><span class="player"><img src="assets/images/team/new5.png" alt="">mp giants</span></td>
                                                        <td><span class="win-count">6</span></td>
                                                        <td><span class="win-count">3</span></td>
                                                        <td><span class="win-count">9</span></td>
                                                        <td><span class="win-count">0.800</span></td>
                                                        <td><span class="win-count">12</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>

                                                    </tr>
                                                    <tr>
                                                        <td><span class="position-number">4</span></td>
                                                        <td><span class=""><img src="assets/images/team/new3.png" alt="">Haryana hammers </span></td>
                                                        <td><span class="win-count">5</span></td>
                                                        <td><span class="win-count">4</span></td>
                                                        <td><span class="win-count">9</span></td>
                                                        <td><span class="win-count">0.710</span></td>
                                                        <td><span class="win-count">10</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>

                                                    </tr>
                                                    <tr>
                                                        <td><span class="position-number">5</span></td>
                                                        <td><span class="player"><img src="assets/images/team/new6.png" alt="">assam conquerors</span></td>
                                                        <td><span class="win-count">4</span></td>
                                                        <td><span class="win-count">4</span></td>
                                                        <td><span class="win-count">8</span></td>
                                                        <td><span class="win-count">0.698</span></td>
                                                        <td><span class="win-count">8</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>

                                                    </tr>
                                                    <!-- <tr>
                                                        <td><span class="position-number">6</span></td>
                                                        <td><span class="player"><img src="assets/images/team/new7.png" alt=""> Dominators tml</span></td>
                                                       <td><span class="win-count">5</span></td>
                                                        <td><span class="win-count">4</span></td>
                                                        <td><span class="win-count">9</span></td>
                                                        <td><span class="win-count">0.710</span></td>
                                                       
                                                        <td><span class="win-count">10</span></td>
                                                        <td><span class="win-count">6-0</span></td>
                                                        <td><span class="win-count">2-1</span></td>
                                                        
                                                    </tr> -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="right-side-content">
                                <div class="inner">
                                    <h3 class="top">RESULTS</h3>
                                    <div class="table-responsive">
                                        <table class="match-table">
                                            <tbody>

                                                <tr>
                                                    <td class="date">August 11,<br>2026</td>
                                                    <td colspan="3" class="match-cell">
                                                        <div class="match-flex">
                                                            <div class="team-flex">
                                                                <div class="d-flex flex-column gap-inside">
                                                                    <span class="team-name">KINGS OF LEGACY</span>
                                                                    <img src="assets/images/team/new1.png" alt="">
                                                                </div>
                                                                <span class="team-score">5</span>
                                                            </div>
                                                            <span class="vs">VS</span>
                                                            <div class="team-flex one">
                                                                <span class="team-score">2</span>
                                                                <div class="d-flex flex-column gap-inside">
                                                                    <span class="team-name">PUNJAB KE SHAMSHER</span>
                                                                    <img src="assets/images/team/new2.png" alt="" class="result-one">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="total-points  me-lg-5">Total Points : 68</p>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="date">August 11,<br>2026</td>
                                                    <td colspan="3" class="match-cell">
                                                        <div class="match-flex">
                                                            <div class="team-flex">
                                                                <div class="d-flex flex-column gap-inside">
                                                                    <span class="team-name text-uppercase">assam conquerors</span>
                                                                    <img src="assets/images/team/new6.png" alt="">
                                                                </div>
                                                                <span class="team-score">7</span>
                                                            </div>
                                                            <span class="vs">VS</span>
                                                            <div class="team-flex one">
                                                                <span class="team-score">1</span>
                                                                <div class="d-flex flex-column gap-inside">
                                                                    <span class="team-name text-uppercase">mp giants</span>
                                                                    <img src="assets/images/team/new5.png" alt="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="total-points">Total Points : 54</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="banner-image">
            <img src="assets/images/team/man.png" alt="">
        </div> -->
        </section>
    </div>
    <!--================= Next Match Section End Here =================-->

    <!--================= About Section Start Here =================-->
    <div class="rts-about-section section-gap">
        <div class="shape1"><img src="assets/images/about/shape2.png" alt=""></div>
        <!-- <div class="shape2"><img src="assets/images/about/shape1.png" alt=""></div> -->
        <div class="container-1">
            <div class="about-inner">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-12">
                        <div class="about-thumb">
                            <div class="img1"><img src="assets/images/kustiimages/img1.2.png" alt="about-thumb"></div>
                            <div class="img2"><img src="assets/images/kustiimages/img8.1.png" alt="about-thumb"></div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-12">
                        <div class="contents">
                            <div class="section-title-area section-title-area1 text-start">
                                <span class="pretitle">KUSHTI</span>
                                <h1 class="section-title text-uppercase"><span>ABOUT</span> <br> Global Kushti League</h1>
                                <p>
                                    Global Kushti League is a professional sports league created to bring the power, pride, and authenticity of traditional Kushti to the modern global stage.
                                    Rooted in centuries-old heritage, GKL transforms raw strength and discipline into a fast-paced, television-ready sporting experience.
                                    We combine cultural authenticity with world-class production, franchise teams, and modern storytelling to captivate today’s audiences.
                                    Global Kushti League is built for fans who value real athletes, real competition, and real emotion.
                                    Our mission is to create new sporting icons while giving Kushti the global recognition it truly deserves.
                                    GKL is where tradition meets ambition—and where a legacy becomes a global sport.
                                </p>

                            </div>
                            <ul>
                                <li class="player">
                                    <p class="sub">MANAGER</p>
                                    <h3 class="title">PRO 05</h3>
                                </li>
                                <li class="player">
                                    <p class="sub">PLAYERS</p>
                                    <h3 class="title">PRO 107</h3>
                                </li>
                                <li class="player">
                                    <p class="sub">COACH</p>
                                    <h3 class="title">PRO 19</h3>
                                </li>
                            </ul>
                            <a href="about.php" class="more-btn">READ MORE <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================= About Section End Here =================-->

    <!--================= Sponsors Section Start Here =================-->
    <div class="rts-sponsors-section section-gap">
        <div class="container">
            <div class="section-title-area section-title-area1 text-center mb--50">
                <span class="pretitle">SPONSOR</span>
                <h1 class="section-title">HAPPY SPONSORS</h1>
                <p>
                    Global Kushti provides traditional wrestling training for young pehlwans
                    and organizes seasonal training camps.
                </p>

            </div>
            <div class="sponsors-section-inner">
                <div class="swiper rts-brandSlider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/ultra1.png" alt="sponsor"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/tata.jpg" alt="sponsor"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/gowardhan.png" alt="sponsor"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/ultra1.png" alt="sponsor"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/tata.jpg" alt="sponsor"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#0" class="sponsor-single">
                                <div class="sponsors-logo"><img src="assets/images/brands/gowardhan.png" alt="sponsor"></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <section class="partners-section">
                <div class="container">

                    <!-- PARTNERS -->
                    <!-- <h3 class="section-title">Partners</h3>
                    <div class="partners-row">
                        <img src="assets/images/partners/birlawhite.png" alt="">
                        <img src="assets/images/partners/ultratech.png" alt="">
                        <img src="assets/images/partners/tata-ace.png" alt="">
                        <img src="assets/images/partners/sbi.png" alt="">
                    </div> -->

                    <!-- ENERGY DRINK -->
                    <!-- <div class="single-partner">
                        <h3 class="section-title">Energy Drink Partner</h3>
                        <img src="assets/images/brands/gowardhan.png" alt="">
                    </div> -->

                    <!-- GRID PARTNERS -->
                    <div class="partners-grid">

                        <div class="partner-box">
                            <h4>Sanctioned by</h4>
                            <div class="d-flex justify-content-between">
                                <img src="assets/images/brands/akf.png" alt="">
                                <img src="assets/images/brands/coi.png" alt="">
                            </div>
                            <img src="assets/images/brands/ikf.jpg" alt="" class="commonheight">
                        </div>

                        <div class="partner-box">
                            <h4>Managed by</h4>
                            <img src="assets/images/brands/vctblue.png" alt="" class="commonheight">
                        </div>

                        <div class="partner-box">
                            <h4>Broadcast Partner</h4>
                            <img src="assets/images/brands/star-sports.jpg" alt="" class="commonheight">
                        </div>

                        <div class="partner-box">
                            <h4>Digital Streaming Partner</h4>
                            <img src="assets/images/brands/jiohotstar.jpg" alt="" class="commonheight">
                        </div>

                        <div class="partner-box">
                            <h4>Apparel Partner</h4>
                            <img src="assets/images/brands/pace-logo.jpg" alt="" class="commonheight">
                        </div>

                    </div>

                </div>
            </section>



            <!-- <div class="sponsar-wrap">
                <div class="sponsor-section flex20 sanctioned line">
                    <div class="sponsor-head">
                        <p class="sponsor-title">Sanctioned by</p>
                    </div>
                    <div class="sponsor-list">
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/akf.png?v=2.04" data-src="" class=" ls-is-cached lazyloaded" alt="AKF">
                                </div>
                            </div>
                        </div>
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/coi.png?v=2.04" data-src="" class=" ls-is-cached lazyloaded" alt="Amateur corporation of india">
                                </div>
                            </div>
                        </div>
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/ikf.png?v=2.04" data-src="" class=" ls-is-cached lazyloaded" alt="IKF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sponsor-section flex20 managed line">
                    <div class="sponsor-head">
                        <p class="sponsor-title">Managed by</p>
                    </div>
                    <div class="sponsor-list">
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/mashal.png?v=2.04" data-src="" class=" ls-is-cached lazyloaded" alt="Mashal Sports">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sponsor-section broadcast flex20 line">
                    <div class="sponsor-head">
                        <p class="sponsor-title">Broadcast Partner</p>
                    </div>
                    <div class="sponsor-list">
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/star-sports.png?v=2.04" data-src="" class=" ls-is-cached lazyloaded" alt="Star Sports">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sponsor-section flex20 partners line">
                    <div class="sponsor-head">
                        <p class="sponsor-title">Digital Streaming Partner</p>
                    </div>
                    <div class="sponsor-list">
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/jiohotstar-logo-sponsors.png?v=2.06" data-src="" class=" ls-is-cached lazyloaded" alt="JioHotstar">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sponsor-section flex20 partners">
                    <div class="sponsor-head">
                        <p class="sponsor-title">Apparel Partner</p>
                    </div>
                    <div class="sponsor-list">
                        <div class="sponsor-item">
                            <div class="sponsor-item-wrap">
                                <div class="sponsor-logo">
                                    <img src="/static-assets/images/cssimages/logos/pace-logo.png?v=2.06" data-src="" class=" ls-is-cached lazyloaded" alt="Pace International">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
    <!--================= Sponsors Table Section End Here =================-->

    <!--================= Video Section Start Here =================-->
    <div class="rts-video-section">
        <div class="container">
            <div class="video-section-inner text-center">
                <div class="play-video">
                    <a class="popup-video" href="https://www.youtube.com/watch?v=-Ss8yhVg-QE"><i
                            class="fas fa-play"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!--================= VIdeo Section End Here =================-->


    <!--================= Team Section Start Here =================-->
    <div class="rts-team-section section-gap">
        <div class="container">
            <div class="section-title-area section-title-area1 text-center mb--50">
                <span class="pretitle">PLAYERS</span>
                <h1 class="section-title">GLOBAL KUSHTI MEMBERS</h1>
                <p>
                    Dedicated pehlwans globally trained in traditional akhada wrestling and discipline.
                </p>

            </div>
            <div class="team-section-inner">
                <div class="swiper rts-teamSlider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="team-wraper">
                                <div class="player-card">
                                    <a class="image" href="player-detail.php"><img src="assets/images/team/team1.png" alt=""></a>
                                    <!-- <div class="number">11</div> -->
                                    <ul class="social-area">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                                <div class="profile">
                                    <!-- <p class="position">FORWARD</p> -->
                                    <a href="player-detail.php" class="name">VINESH PHOGAT </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-wraper">
                                <div class="player-card">
                                    <a class="image" href="player-detail.php"><img src="assets/images/team/sakshi.png" alt=""></a>
                                    <!-- <div class="number">7</div> -->
                                    <ul class="social-area">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                                <div class="profile">
                                    <!-- <p class="position">WINGER</p> -->
                                    <a href="player-detail.php" class="name">SAKSHI MALIK</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-wraper">
                                <div class="player-card">
                                    <a class="image" href="player-detail.php"><img src="assets/images/team/team3.png" alt=""></a>
                                    <!-- <div class="number">9</div> -->
                                    <ul class="social-area">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                                <div class="profile">
                                    <!-- <p class="position">WINGER</p> -->
                                    <a href="player-detail.php" class="name">ABDULRASHID SADULAEV</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-wraper">
                                <div class="player-card">
                                    <a class="image" href="player-detail.php"><img src="assets/images/team/team4.png" alt=""></a>
                                    <!-- <div class="number">10</div> -->
                                    <ul class="social-area">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                                <div class="profile">
                                    <!-- <p class="position">MID-FIELDER</p> -->
                                    <a href="player-detail.php" class="name">YUI SUSAKI</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
    <!--================= Team Section End Here =================-->


    <!--================= Newsletter Section Start Here =================-->
    <div class="rts-newsletter-section">
        <div class="container">
            <div class="newsletter-inner">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="newsletter-box">
                            <div class="shape">
                                <img src="assets/images/team/shape.png" alt="">
                            </div>
                            <div class="section-title-area section-title-area1 text-start mb--50">
                                <h1 class="section-title-subscribe">SUBSCRIBE NEWSLETTER</h1>
                                <p>
                                    Get the latest updates, events, and news from the Global Kushti community.
                                </p>

                            </div>
                            <form>
                                <div class="form">
                                    <input type="text" class="form-control" id="username" placeholder="Enter Your Email"
                                        required />
                                </div>
                                <div class="button">
                                    <button type="submit" class="btn">SUBSCRIBE <i
                                            class="fal fa-long-arrow-right"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image">
                            <img src="assets/images/team/img4.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================= Newsletter Section End Here =================-->


    <!--================= Blog Section Start Here =================-->
    <div class="rts-blog-section section-gap">
        <div class="container">
            <div class="section-title-area section-title-area1 text-center mb--50">
                <span class="pretitle">INSIGHTS</span>
                <h1 class="section-title">OUR LATEST NEWS</h1>
                <p>
                    Stay updated with the latest Kushti events, tournaments, and pehlwan achievements.
                </p>

            </div>
            <div class="blog-area">
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item">
                            <div class="blog-picture"><img src="assets/images/blog/img1.png" alt=""></div>
                            <div class="contents-wrapper">
                                <div class="contents">
                                    <div class="d-block">
                                        <a href="#0" class="blog-catagory">KUSHTI</a>
                                        <a href="#" class="blog-title">
                                            GLOBAL KUSHTI – WHAT TO EXPECT FROM
                                            TRADITIONAL AKHADA WRESTLING
                                        </a>

                                    </div>
                                    <div class="author-info">
                                        <div class="author-dp"><img src="assets/images/items/author2.png"
                                                alt="author-dp"></div>
                                        <div class="content">
                                            <a href="#0" class="author-name">GLOBAL KUSHTI TEAM</a>
                                            <div class="blog-date">
                                                <div class="date">June 21, 2026</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item">
                            <div class="blog-picture"><img src="assets/images/blog/img2.png" alt=""></div>
                            <div class="contents-wrapper">
                                <div class="contents">
                                    <div class="d-block">
                                        <a href="#0" class="blog-catagory">KUSHTI</a>
                                        <a href="#" class="blog-title">
                                            GLOBAL KUSHTI – THE RISE OF
                                            TRADITIONAL INDIAN WRESTLING
                                        </a>

                                    </div>
                                    <div class="author-info">
                                        <div class="author-dp"><img src="assets/images/items/author2.png"
                                                alt="author-dp"></div>
                                        <div class="content">
                                            <a href="#0" class="author-name">GLOBAL KUSHTI TEAM</a>
                                            <div class="blog-date">
                                                <div class="date">June 21, 2026</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item">
                            <div class="blog-picture"><img src="assets/images/blog/img3.png" alt=""></div>
                            <div class="contents-wrapper">
                                <div class="contents">
                                    <div class="d-block">
                                        <a href="#0" class="blog-catagory">KUSHTI</a>
                                        <a href="#" class="blog-title">
                                            GLOBAL KUSHTI – MAJOR TOURNAMENTS
                                            FROM AKHADAS WORLDWIDE
                                        </a>

                                    </div>
                                    <div class="author-info">
                                        <div class="author-dp"><img src="assets/images/items/author3.png"
                                                alt="author-dp"></div>
                                        <div class="content">
                                            <a href="#0" class="author-name">GLOBAL KUSHTI TEAM</a>
                                            <div class="blog-date">
                                                <div class="date">June 21, 2026</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================= BLog Details Section End Here =================-->


    <!--================= Product-details Section Start Here =================-->
    <div class="product-details-popup-wrapper">
        <div class="rts-product-details-section rts-product-details-section2 product-details-popup-section">
            <div class="product-details-popup">
                <button class="product-details-close-btn"><i class="fal fa-times"></i></button>
                <div class="details-product-area">
                    <div class="product-thumb-area">
                        <div class="product-thumb-filter-group">
                            <div class="thumb-filter filter-btn active" data-show=".one"><img
                                    src="assets/images/products/gloves.png" alt="product-thumb-filter"></div>
                            <div class="thumb-filter filter-btn" data-show=".two"><img
                                    src="assets/images/products/product1.png" alt="product-thumb-filter"></div>
                            <div class="thumb-filter filter-btn" data-show=".three"><img
                                    src="assets/images/products/product2.png" alt="product-thumb-filter"></div>
                        </div>
                        <div class="cursor"></div>
                        <div class="thumb-wrapper one filterd-items figure">
                            <div class="product-thumb zoom" onmousemove="zoom(event)"
                                style="background-image: url(assets/images/products/prod.jpg)"><img
                                    src="assets/images/products/prod.jpg" alt="product-thumb">
                            </div>
                        </div>
                        <div class="thumb-wrapper two filterd-items hide">
                            <div class="product-thumb zoom" onmousemove="zoom(event)"
                                style="background-image: url(assets/images/products/prod.jpg)"><img
                                    src="assets/images/products/prod.jpg" alt="product-thumb">
                            </div>
                        </div>
                        <div class="thumb-wrapper three filterd-items hide">
                            <div class="product-thumb zoom" onmousemove="zoom(event)"
                                style="background-image: url(assets/images/products/prod.jpg)"><img
                                    src="assets/images/products/prod.jpg" alt="product-thumb">
                            </div>
                        </div>
                    </div>
                    <div class="contents">
                        <div class="product-status">
                            <span class="product-catagory">Dress</span>
                            <div class="rating-stars-group">
                                <div class="rating-star"><i class="fas fa-star"></i></div>
                                <div class="rating-star"><i class="fas fa-star"></i></div>
                                <div class="rating-star"><i class="fas fa-star-half-alt"></i></div>
                                <span>10 Reviews</span>
                            </div>
                        </div>
                        <h2 class="product-title">Wide Cotton Tunic Dress <span class="stock">In Stock</span></h2>
                        <span class="product-price"><span class="old-price">$9.35</span> $7.25</span>
                        <p>
                            Priyoshop has brought to you the Hijab 3 Pieces Combo Pack PS23. It is a
                            completely modern design and you feel comfortable to put on this hijab.
                            Buy it at the best price.
                        </p>
                        <div class="product-bottom-action">
                            <div class="cart-edit">
                                <div class="quantity-edit action-item">
                                    <button class="button"><i class="fal fa-minus minus"></i></button>
                                    <input type="text" class="input" value="01" />
                                    <button class="button plus">+<i class="fal fa-plus plus"></i></button>
                                </div>
                            </div>
                            <a href="#" class="addto-cart-btn action-item"><i class="rt-basket-shopping"></i>
                                Add To
                                Cart</a>
                            <a href="#" class="wishlist-btn action-item"><i class="rt-heart"></i></a>
                        </div>
                        <div class="product-uniques">
                            <span class="sku product-unipue"><span>SKU: </span> BO1D0MX8SJ</span>
                            <span class="catagorys product-unipue"><span>Categories: </span> T-Shirts, Tops, Mens</span>
                            <span class="tags product-unipue"><span>Tags: </span> fashion, t-shirts, Men</span>
                        </div>
                        <div class="share-social">
                            <span>Share:</span>
                            <a class="platform" href="#0"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="platform" href="#0"><i
                                    class="fab fa-twitter"></i></a>
                            <a class="platform" href="#0"><i
                                    class="fab fa-behance"></i></a>
                            <a class="platform" href="#0"><i
                                    class="fab fa-youtube"></i></a>
                            <a class="platform" href="#0"><i
                                    class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <?php include("assets/reusable/footer.php"); ?>




    <div class="scroll-top-btn scroll-top-btn1"><i class="fas fa-angle-up arrow-up"></i><i
            class="fas fa-circle-notch"></i></div>


    <!-- Modal Overlay -->
    <div id="regModal" class="modal register-model">
        <div class="modal-content wrestling-form-wrap">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <div class="wrestling-form-card">
                <h2>Global Kushti Games 2026</h2>
                <p class="subtitle">Wrestling Player Registration Form</p>
                <div id="formWrapper">
                    <form method="POST"
                        enctype="multipart/form-data"
                        id="regForm"
                        class="resgistration">

                        <div class="row">
                            <div class="field">
                                <label>Full Name *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="user"></i>
                                    <input type="text" name="full_name" placeholder="Enter Full Name" required>
                                </div>
                            </div>

                            <div class="field">
                                <label>Contact Number *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="phone"></i>
                                    <input type="tel" name="contact" placeholder="10-digit Mobile Number"
                                        pattern="[0-9]{10}" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Alternate Contact Number *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="phone"></i>
                                    <input type="tel" name="alternate_number" placeholder="10-digit Mobile Number"
                                        pattern="[0-9]{10}" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Upload Government ID Proof *</label>
                                <input type="file" name="id_proof"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                    required
                                    style="padding-left:15px;">
                                <small style="color:#ccc">
                                    (Aadhaar / Passport / Driving License – DOB must match)
                                </small>
                            </div>
                        </div>
                        <!-- <div class="field">
                            <label>Upload Government ID Proof *</label>
                            <input type="file" name="id_proof"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                style="padding-left:15px;">
                            <small style="color:#ccc">
                                (Aadhaar / Passport / Driving License – DOB must match)
                            </small>
                        </div> -->
                        <div class="row">
                            <div class="field">
                                <label>Date of Birth *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="calendar"></i>
                                    <input type="date" name="dob" id="dob" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Age (as on 31-Jan-2026) *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="info"></i>
                                    <input type="number" name="age" id="age" readonly placeholder="Auto-calculated" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>Gender *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="users"></i>
                                    <select name="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="field">
                                <label>Email ID</label>
                                <div class="input-wrapper">
                                    <i data-lucide="mail"></i>
                                    <input type="email" name="email" placeholder="example@sports.com">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>Country *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="globe"></i>
                                    <select name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="India">India</option>
                                        <option value="USA">USA</option>
                                        <option value="UK">UK</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="field">
                                <label>State *</label>
                                <div class="input-wrapper">
                                    <i data-lucide="map-pin"></i>
                                    <input type="text" name="state" placeholder="Enter State" required>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label>Address *</label>
                            <textarea name="address" rows="3" placeholder="Enter complete address" required></textarea>
                        </div>
                        <div class="field">
                            <label>Current Address *</label>
                            <textarea name="current_address" rows="3" placeholder="Enter complete address" required></textarea>
                        </div>

                        <div class="section">
                            <h4>Weight Category *</h4>
                            <div class="checkbox-grid" id="weightGroup">
                                <label><input type="checkbox" name="weight[]" value="50-55 Kg"> 50-55 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="55-60 Kg"> 55-60 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="60-65 Kg"> 60-65 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="65-70 Kg"> 65-70 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="70-75 Kg"> 70-75 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="75-80 Kg"> 75-80 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="80-85 Kg"> 80-85 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="85-90 Kg"> 85-90 Kg</label>
                                <label><input type="checkbox" name="weight[]" value="90-55 Kg"> 90-95 Kg+</label>
                                <label><input type="checkbox" name="weight[]" value="9-open Kg"> 95-open Kg+</label>
                            </div>
                        </div>

                        <div class="section">
                            <h4>Height Category *</h4>
                            <div class="checkbox-grid" id="heightGroup">
                                <label><input type="radio" name="height" value="Below 150 cm" required> Below 150 cm</label>
                                <label><input type="radio" name="height" value="150 – 159 cm"> 150 – 159 cm</label>
                                <label><input type="radio" name="height" value="160 – 169 cm"> 160 – 169 cm</label>
                                <label><input type="radio" name="height" value="170 – 179 cm"> 170 – 179 cm</label>
                                <label><input type="radio" name="height" value="180 cm & Above"> 180 cm & Above</label>
                            </div>
                        </div>

                        <div class="section">
                            <h4>Age Group *</h4>
                            <div class="checkbox-grid">
                                <label><input type="radio" name="age_group" value="25–30" required> 25–30</label>
                                <label><input type="radio" name="age_group" value="30–35" required> 30–35</label>
                                <label><input type="radio" name="age_group" value="35–40"> 35–40</label>
                                <label><input type="radio" name="age_group" value="40–45"> 40–45</label>
                                <label><input type="radio" name="age_group" value="45–50"> 45–50</label>
                            </div>
                        </div>

                        <div class="field">
                            <label>Upload Passport Size Photograph *</label>
                            <input type="file" name="photo" required style="padding-left: 15px;">
                        </div>

                        <div class="declaration">
                            <label style="color: white; font-weight: 400; text-transform: none; display: flex; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="declaration" required style="width: 18px; height: 18px; flex-shrink: 0;">
                                I hereby declare that I am medically fit and agree to follow all rules and regulations of the National Masters Games 2026.
                            </label>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>Participant Signature *</label>
                                <input type="text" name="signature" placeholder="Full Legal Name" required style="padding-left: 15px;">
                            </div>
                            <div class="field">
                                <label>Place / State</label>
                                <input type="text" name="place" placeholder="Submission Place" style="padding-left: 15px;">
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">Submit Registration</button>
                    </form>

                    <div id="successBox" style="display:none; text-align:center;">
                        <h3 style="color:#2ecc71; margin-bottom:10px;">
                            ✅ Registration Successful
                        </h3>

                        <p style="color:#ddd; margin-bottom:20px;">
                            Your registration has been submitted successfully.
                        </p>

                        <button onclick="refreshPage()" class="submit-btn">
                            OK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="https://wa.me/9209477399" target="_blank" class="whatsapp-float">
        <img src="assets/images/whatsapp.png" alt="WhatsApp">
    </a>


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


    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <script>
        function openModal() {
            document.getElementById('regModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('regModal').style.display = 'none';
        }

        // Close modal when clicking outside the content
        window.onclick = function(event) {
            const modal = document.getElementById('regModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>








    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Limit Weight selection to 1 checkbox
        const weights = document.querySelectorAll('#weightGroup input');
        weights.forEach(w => {
            w.addEventListener('change', () => {
                if (w.checked) weights.forEach(other => {
                    if (other !== w) other.checked = false;
                });
            });
        });

        // Auto-age calculation
        const dob = document.getElementById('dob');
        const ageField = document.getElementById('age');
        dob.addEventListener('change', () => {
            const birthDate = new Date(dob.value);
            const refDate = new Date('2026-01-31');
            let age = refDate.getFullYear() - birthDate.getFullYear();
            const m = refDate.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && refDate.getDate() < birthDate.getDate())) age--;
            ageField.value = age > 0 ? age : 0;
        });
    </script>




    <!-- <script>
        document.getElementById('regForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('submit-registration.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('formWrapper').style.display = 'none';
                        document.getElementById('successBox').style.display = 'block';
                    } else {
                        alert('Server error: ' + (data.msg || 'Unknown error'));
                    }
                })
                .catch(() => {
                    alert('Network or server error');
                });
        });

        function refreshPage() {
            location.reload();
        }
    </script> -->


    <script>
        document.getElementById('regForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const successBox = document.getElementById('successBox');

            fetch('submit-registration.php', {
                    method: 'POST',
                    body: new FormData(form)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        form.style.display = 'none'; // ✅ hide only form
                        successBox.style.display = 'block'; // ✅ show success
                    } else {
                        alert(data.msg || 'Something went wrong');
                    }
                })
                .catch(() => {
                    alert('Network or server error');
                });
        });

        function refreshPage() {
            location.reload();
        }
    </script>


</body>

</html>