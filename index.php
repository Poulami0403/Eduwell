<?php
include 'connection.php';
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduWell</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" sizes="32x32" href="uploads/favicon.png">
</head>
<body>
    <section class="banner">
        <div class="header sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg main_nav">
                <a class="navbar-brand logo" href="#">
                    <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/templatemo-eduwell.png">
                </a>
                <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end"
                    id="navbarContent">
                    <ul class="navbar-nav gap-lg-5 text-center">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#services">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#Course">Courses</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle"
                                href="#"
                                data-bs-toggle="dropdown">
                                About Us
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        About Us
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#services">
                                        Our Services
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#contact">
                                        Contact Us
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#testimonial">
                                Testimonials
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">
                                Contact Us
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
     </div>
</section>
<div class="hero">
    <div class="heroLeftPattern">
        <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/banner-left-dec.png" alt="">
    </div>
    <div class="container heroCon">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 text-center text-lg-start">
                <div class="hero_left">
                    <p class="subtitle">Welcome To Our School</p>
                    <h2 class="title">
                        Best Place To Learn Graphic <em>Design!</em>
                    </h2>
                    <div class="join">Join Us Now</div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero_right">
                    <div class="heroRightPattern">
                        <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/banner-right-dec.png">
                    </div>
                    <div class="heroImg heroCon">
                        <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/banner-right-image.png"
                            class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<section id="services">
    <div class="container">
        <div class="heading text-center">
            <p class="serviceSub">Our Services</p>
            <h4 class="servicetitle">Provided <em>Services</em></h4>
        </div>
        <div id="servicesCarousel"
            class="carousel slide"
            data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row g-4">
                        <?php
                        $query = "SELECT * FROM services";
                         $data = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_array($data)){
                        ?>
                        <div class= "col-md-3 mb-4">
                            <div class="slide_items d-flex flex-column h-100">
                                <img src="uploads/<?php echo $row['image']; ?>">

                        <h4>
                            <?php echo $row['title']; ?>
                        </h4>

                        <p>
                            <?php echo $row['description']; ?>
                        </p>

                    </div>

                </div>

                <?php } ?>

            </div>

        </div>

    </section>

                        <!-- <div class="col-lg-3 col-md-6">
                            <div class="slide_items d-flex flex-column h-100">
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/service-icon-02.png">
                                <h4>Creative Ideas</h4>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                        </div> -->
                        <!-- <div class="col-lg-3 col-md-6">
                            <div class="slide_items d-flex flex-column h-100">
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/service-icon-03.png">
                                <h4>Ready Target</h4>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="slide_items d-flex flex-column h-100">
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/service-icon-01.png">
                                <h4>Technology</h4>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="slide_items d-flex flex-column h-100">
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/service-icon-04.png">
                                <h4>Useful Tricks</h4>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                        </div> -->
                    <!-- </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<section id="Course">
    <div class="container">
        <div class="course_heading text-center">
            <p class="serviceSub">Our Courses</p>
            <h4 class="servicetitle">
                What You Can <em>Learn</em>
            </h4>
        </div>
        <div class="tabs pt-5">
            <div class="row gy-5">
                <div class="col-lg-3">
                    <div class="menu">
                        <div class="active menuList tablinks"
                            onclick="openCourse(event,'webdev')">
                            <span>Web Development</span>
                        </div>
                        <div class="menuList tablinks"
                            onclick="openCourse(event,'graphics')">
                            <span>Graphic Design</span>
                        </div>
                        <div class="menuList tablinks"
                            onclick="openCourse(event,'wordpress')">
                            <span>WordPress</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div id="webdev" class="tabcontent active-tab">
                    <div class="row g-3 mb-4">
                        <?php
                        $query = "SELECT * FROM courses limit 3";
                        $data = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_array($data)){
                            ?>
                            <div class="col-md-4">
                                <img src="uploads/<?php echo $row['image']; ?>">
                                <h4><?php echo $row['course']?></h4>
                                <h5><?php echo $row['hours']?> Hours | <?php echo $row['weeks']?> Weeks</h5>
                                <!-- <div class="d-flex align-item-center"><?php echo $row['weeks']?> Weeks</div> -->
                                <h5><?php echo $row['certificate']?> Certificate</h5>
                            </div>

                            <?php
                        }
                        ?>
                        <!-- <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-01.jpg"
                                class="img-fluid w-30 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-01.jpg"
                                class="img-fluid w-30 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-01.jpg"
                                class="img-fluid w-30 rounded">
                        </div> -->

                    </div>

                    <!-- Content Bottom -->
                    <!-- <div class="right_content">

                        <h4>Web Development</h4>

                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        </p>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            36 Hours
                        </span>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            4 Weeks
                        </span>

                        <span class="me-3">
                            3 Certificates
                        </span>

                        <div class="subscribe mt-3">
                            <a href="">Subscribe Now</a>
                        </div>

                    </div> -->

                </div>
                    <div id="graphics" class="tabcontent">
                    <div class="row g-3 mb-4">
                        <?php
                        $query = "SELECT * FROM courses where category = 'Graphics Design' limit 3";
                        $data = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_array($data)){
                            ?>
                            <div class="col-md-4">
                                <img src="uploads/<?php echo $row['image']; ?>">
                                <h4><?php echo $row['course']?></h4>
                                <h5><?php echo $row['hours']?> Hours | <?php echo $row['weeks']?> Weeks</h5>
                                <!-- <div class="d-flex align-item-center"><?php echo $row['weeks']?> Weeks</div> -->
                                <h5><?php echo $row['certificate']?> Certificate</h5>
                            </div>

                            <?php
                        }
                        ?>

                        <!-- <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-01.jpg"
                                class="img-fluid w-30 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-02.jpg"
                                class="img-fluid w-30 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-03.jpg"
                                class="img-fluid w-30 rounded">
                        </div> -->

                    </div>
                    <!-- <div class="right_content">

                        <h4>Graphics Design</h4>

                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        </p>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            36 Hours
                        </span>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            4 Weeks
                        </span>

                        <span class="me-3">
                            3 Certificates
                        </span>

                        <div class="subscribe mt-3">
                            <a href="">Subscribe Now</a>
                        </div>

                    </div> -->

                </div>
                    <div id="wordpress" class="tabcontent">
                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-03.jpg"
                                class="img-fluid w-100 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-03.jpg"
                                class="img-fluid w-100 rounded">
                        </div>

                        <div class="col-md-4">
                            <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/courses-03.jpg"
                                class="img-fluid w-100 rounded">
                        </div>

                    </div>

                    <!-- Content Bottom -->
                    <div class="right_content">

                        <h4>WordPress</h4>

                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        </p>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            36 Hours
                        </span>

                        <span class="border-end border-3 border-dark pe-3 me-3">
                            4 Weeks
                        </span>

                        <span class="me-3">
                            3 Certificates
                        </span>

                        <div class="subscribe mt-3">
                            <a href="">Subscribe Now</a>
                        </div>

                    </div>

                </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="ad">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="leftImg">
                        <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/cta-left-image.png" alt="">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="ad_right">
                        <p>Get the sale right now!</p>
                        <h1>Up to 50% OFF For 1+ courses</h1>
                        <p>Kogi VHS freegan bicycle rights try-hard green juice probably haven't heard of them cliche la croix af chillwave.</p>
                        <div class="view">View Course</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<section id="testimonial" class="testimonial pb-5">
    <div class="container">
        <div class="heading text-center mb-5">
            <p class="serviceSub">Testimonials</p>
            <h4 class="servicetitle">
                What They <em>Think</em>
            </h4>
        </div>
        <div id="testimonialCarousel"
            class="carousel slide"
            data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="items p-4 position-relative h-100">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                </p>
                                <h4>David Martin</h4>
                                <span>CTO of Tech Company</span>
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/quote.png"
                                    class="position-absolute bottom-0 end-0 m-3">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="items p-4 position-relative h-100">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                </p>
                                <h4>Sophia Witty</h4>
                                <span>CEO and Co-founder</span>
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/quote.png"
                                    class="position-absolute bottom-0 end-0 m-3">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="items p-4 position-relative h-100">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                </p>
                                <h4>Helen Shiny</h4>
                                <span>Tech Officer</span>
                                <img src="https://templatemo.com/templates/templatemo_573_eduwell/assets/images/quote.png"
                                    class="position-absolute bottom-0 end-0 m-3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <button class="carousel-control-prev"
                type="button"
                data-bs-target="#testimonialCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next"
                type="button"
                data-bs-target="#testimonialCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button> -->
        </div>
    </div>
</section>
<section class="contact" id="contact">
    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-lg-7">
                <div class="map">
                    <iframe class="w-100 rounded-4"
                        height="500"
                        src="https://maps.google.com/maps?width=600&height=400&hl=en&q=techno%20college%20of%20engineering%20agartala&t=&z=14&ie=UTF8&iwloc=B&output=embed">
                    </iframe>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="con">
                    <p class="serviceSub">Contact Us</p>
                    <h4 class="servicetitle">
                        Say <em>Hello</em>
                    </h4>
                    <p>
                        IF you need a working contact form by PHP script, please visit TemplateMo's contact page for more info.
                    </p>
                    <form id="contactForm" method = "POST">
                        <div class="form-floating mb-3">
                            <input type="text"
                                class="form-control"
                                id="name"
                                name = "name"
                                placeholder="Name">
                            <label for="name">
                                Full Name
                            </label>
                        </div>
                        <div class="form-floating mb-3">

                            <input type="email"
                                class="form-control"
                                id="email"
                                name = "email"
                                placeholder="name@example.com">

                            <label for="email">
                                Email Address
                            </label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control"
                                id="message"
                                name = "message"
                                style="height:120px"></textarea>
                            <label for="message">
                                Message
                            </label>
                        </div>
                        <div class="message d-flex justify-content-end">
                            <div class="msg">
                                <button type="submit" name="save"
style="background: linear-gradient(-145deg,rgba(219,138,222,1) 0%,rgba(246,191,159,1) 100%); border: none">
    Send Message
</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php
            if(isset($_POST['save'])){ 
                $name = $_POST['name']; 
                $email = $_POST['email']; 
                $msg = $_POST['message'];
                
                $query = "INSERT INTO contact (name, email, message) VALUES ('$name','$email','$msg')"; 
                $data = mysqli_query($conn, $query);

                if($data){
                    echo "<script>alert ('Message Sent Successfully');</script>";
                }else{
                    echo "<script>alert ('Failed To Send Message');</script>";
                }
            }
            ?>
            </div>
            
            <div class="col-lg-12 text-center">
                <div class="socials d-flex justify-content-center gap-4 list-unstyled mt-5">
                    <li>
                        <a href="#">
                            <ion-icon name="logo-facebook"></ion-icon>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <ion-icon name="logo-twitter"></ion-icon>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <ion-icon name="logo-linkedin"></ion-icon>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <ion-icon name="logo-rss"></ion-icon>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <ion-icon name="logo-dribbble"></ion-icon>
                        </a>
                    </li>
                </div>
                <div class="copy pt-4">
                    Copyright © 2022 EduWell Co., Ltd.
                    All Rights Reserved.
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>

