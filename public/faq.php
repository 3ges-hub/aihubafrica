<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Hub</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/logo/aihub-logo.png">
    <!-- fontawesome 6.4.2 -->
    <link rel="stylesheet" href="assets/css/plugins/fontawesome-6.css">
    <!-- swiper Css 10.2.0 -->
    <link rel="stylesheet" href="assets/css/plugins/swiper.min.css">
    <!-- magnific popup css -->
    <link rel="stylesheet" href="assets/css/vendor/magnific-popup.css">
    <!-- Bootstrap 5.0.2 -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <!-- jquery ui css -->
    <link rel="stylesheet" href="assets/css/vendor/jquery-ui.css">
    <!-- metismenu scss -->
    <link rel="stylesheet" href="assets/css/vendor/metismenu.css">
    <!-- custom style css -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        .banner-area-one {
  position: relative;
  background: url('http://aihubafrica.com/public/assets/images/bg/Profile-Picture.png') no-repeat center center/cover;
  height: 590px; /* adjust as needed */
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

/* Glassy shiny overlay */
.banner-area-one::before {
  content: '';
  position: absolute;
  top: 0;
  left: -50%;
  width: 200%;
  height: 100%;
  background: linear-gradient(
    120deg,
    rgba(255, 255, 255, 0.1) 0%,
    rgba(255, 255, 255, 0.4) 50%,
    rgba(255, 255, 255, 0.1) 100%
  );
  transform: skewX(-25deg);
  animation: shine 3s infinite;
}

@keyframes shine {
  0% {
    left: -50%;
  }
  100% {
    left: 100%;
  }
}
    </style>
</head>

<body>


    <!-- header style one -->
    <header class="header-one header--sticky">
        <div class="header-top-one-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="header-top-one">
                            <div class="left-information">
                                <a href="mailto:support@aihubafrica.com" class="email"><i class="fa-light fa-envelope"></i>support@aihubafrica.com</a>
                                <a href="tel:+2347037184403" class="email"><i class="fa-light fa-phone"></i>+(234) 703 718 4403</a>
                            </div>
                            <div class="right-information">
                                <ul class="rts-dropdown-menu switcher-language">
                                    <li class="has-child-menu">
                                        <a href="#">
                                            <img class="left-image" src="assets/images/flag-01.svg" alt="Language Images">
                                            <span class="menu-item">English</span>
                                            <i class="fa-regular fa-chevron-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="#">
                                                    <img class="left-image" src="assets/images/flag-03.svg" alt="Language Images">
                                                    <span class="menu-item">Deutsch</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <img class="left-image" src="assets/images/flag-02.svg" alt="Language Images">
                                                    <span class="menu-item">Portuguese</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <img class="left-image" src="assets/images/flag-04.svg" alt="Language Images">
                                                    <span class="menu-item">Russian</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                                <ul class="rts-dropdown-menu switcher-currency">
                                    <li class="has-child-menu">
                                        <a href="#">
                                            <span class="menu-item">USD</span>
                                            <i class="fa-regular fa-chevron-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="#">
                                                    <span class="menu-item">Euro</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <span class="menu-item">Real</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <span class="menu-item">Ruble</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-one-wrapper">
                        <div class="left-side-header">
                            <a href="index-2.html" class="logo-area">
                                <img src="assets/images/logo/aihub-logo.png" width="80px" alt="logo">
                            </a>

                        </div>


                        <div class="main-nav-one">
                            <nav>
                                <ul>
                                    <li class="" style="position: static;">
                                        <a class="nav-link" href="https://aihubafrica.com">Home</a>


                                    </li>


                                    <li class="">
                                        <a class="nav-link" href="about.html">About Us</a>

                                    </li>
                                    <li class="" style="position: static;">
                                        <a class="nav-link" href="contact.php">Contact</a>

                                    </li>
                                    <li class="">
                                        <a class="nav-link" href="faq.php">FAQ</a>
  
                                    </li>
                                    <li class="">
                                        <a class="nav-link" href="blog.php">Blog</a>
 
                                    </li>
                                </ul>
                            </nav>
                        </div>


                        <div class="main-nav-one">
                        </div>
                        <div class="header-right-area-one">
                            <div class="actions-area">
                                <div class="search-btn" id="search">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                        <path d="M19.9375 18.9652L14.7454 13.7732C15.993 12.2753 16.6152 10.3542 16.4824 8.40936C16.3497 6.46453 15.4722 4.64575 14.0326 3.33139C12.593 2.01702 10.7021 1.30826 8.75326 1.35254C6.8044 1.39683 4.94764 2.19075 3.56924 3.56916C2.19083 4.94756 1.39691 6.80432 1.35263 8.75317C1.30834 10.702 2.0171 12.5929 3.33147 14.0325C4.64584 15.4721 6.46461 16.3496 8.40944 16.4823C10.3543 16.6151 12.2754 15.993 13.7732 14.7453L18.9653 19.9374L19.9375 18.9652ZM2.75 8.93742C2.75 7.71365 3.11289 6.51736 3.79278 5.49983C4.47267 4.4823 5.43903 3.68923 6.56965 3.22091C7.70026 2.7526 8.94436 2.63006 10.1446 2.86881C11.3449 3.10756 12.4474 3.69686 13.3127 4.56219C14.1781 5.42753 14.7674 6.53004 15.0061 7.7303C15.2449 8.93055 15.1223 10.1747 14.654 11.3053C14.1857 12.4359 13.3926 13.4022 12.3751 14.0821C11.3576 14.762 10.1613 15.1249 8.9375 15.1249C7.29703 15.1231 5.72427 14.4706 4.56429 13.3106C3.4043 12.1506 2.75182 10.5779 2.75 8.93742Z" fill="#553CDF" />
                                    </svg>
                                </div>
                               <!-- <div class="cart cart-icon">
                                    <i class="fa-regular fa-cart-shopping"></i>
                                </div> -->
                            </div>
                            <div class="buttons-area">
                                <a href="log-in.html" class="rts-btn btn-border">Log In</a>
                                <a href="registration.html" class="rts-btn btn-primary">Sign Up</a>
                            </div>
                            <div class="menu-btn" id="menu-btn">
                                <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect y="14" width="20" height="2" fill="#1F1F25"></rect>
                                    <rect y="7" width="20" height="2" fill="#1F1F25"></rect>
                                    <rect width="20" height="2" fill="#1F1F25"></rect>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header style end -->
    <!-- header style end -->


   

<br>

<style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      color: #054d1d;
    }

    .aihub-faq-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 20px;
    }

    .aihub-faq-header {
      text-align: center;
      margin-bottom: 40px;
      animation: fadeIn 1s ease-out;
    }

    .aihub-faq-header h2 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .aihub-faq-header p {
      font-size: 1.1rem;
      color: #067e39;
    }

    .faq-category {
      margin-bottom: 50px;
    }

    .faq-category h3 {
      font-size: 1.75rem;
      border-bottom: 2px solid #b6eac7;
      padding-bottom: 10px;
      margin-bottom: 25px;
      color: #047857;
    }

    .faq-question {
      background-color: #f1fdf6;
      border-left: 6px solid #10b981;
      border-radius: 8px;
      margin-bottom: 15px;
      padding: 15px 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 6px rgba(0, 128, 0, 0.05);
    }

    .faq-question:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 10px rgba(0, 128, 0, 0.15);
    }

    .faq-question h4 {
      margin: 0;
      font-weight: 600;
      font-size: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq-answer {
      display: none;
      margin-top: 10px;
      font-size: 0.95rem;
      color: #064e3b;
    }

    .faq-question.active .faq-answer {
      display: block;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .aihub-faq-header h2 {
        font-size: 2rem;
      }

      .faq-category h3 {
        font-size: 1.5rem;
      }
    }
  </style>

  <section class="aihub-faq-container">
    <div class="aihub-faq-header">
      <h2>📌 AI Hub Africa – Frequently Asked Questions (FAQ)</h2>
      <p>Explore everything you need to know about our services, programs, and impact.</p>
    </div>

    <!-- FAQ Categories -->
    <div class="faq-category">
      <h3>🔹 General</h3>

      <div class="faq-question">
        <h4>Q1: What is AI Hub Africa? <span>➕</span></h4>
        <div class="faq-answer">
          AI Hub Africa is a smart innovation center focused on transforming businesses and empowering individuals through automation, startup incubation, content creation, and job-readiness training.
        </div>
      </div>

      <div class="faq-question">
        <h4>Q2: Who can benefit from AI Hub Africa's services? <span>➕</span></h4>
        <div class="faq-answer">
          Startups, entrepreneurs, businesses, content creators, event planners, and graduates. We also welcome mentors, investors, and innovation advocates.
        </div>
      </div>

      <div class="faq-question">
        <h4>Q3: Where is AI Hub Africa located? <span>➕</span></h4>
        <div class="faq-answer">
          Check the “Contact Us” section of our website for our address and contact details.
        </div>
      </div>
    </div>

    <div class="faq-category">
      <h3>🔹 Services & Programs</h3>

      <div class="faq-question">
        <h4>Q4: What does your Event Management service offer? <span>➕</span></h4>
        <div class="faq-answer">
          Automated tools for event planning – including venue booking, guest management, and event tracking.
        </div>
      </div>

      <div class="faq-question">
        <h4>Q5: How does Business Automation work at AI Hub Africa? <span>➕</span></h4>
        <div class="faq-answer">
          We streamline business operations using smart automation to increase efficiency and productivity.
        </div>
      </div>

      <div class="faq-question">
        <h4>Q6: What is the Startup Incubation program about? <span>➕</span></h4>
        <div class="faq-answer">
          We offer mentorship, funding access, and resources to help startups scale successfully.
        </div>
      </div>

      <div class="faq-question">
        <h4>Q7: What is available in your Podcast & Content Creation studio? <span>➕</span></h4>
        <div class="faq-answer">
          A fully equipped mini studio for podcasting, video creation, and brand content development.
        </div>
      </div>
    </div>

    <div class="faq-category">
      <h3>🔹 Training & Youth Empowerment</h3>
      <div class="faq-question">
        <h4>Q8: Do you offer training programs for youths and graduates? <span>➕</span></h4>
        <div class="faq-answer">
          Yes! We provide both code and no-code training for job readiness and entrepreneurship.
        </div>
      </div>
      <div class="faq-question">
        <h4>Q9: Are your training programs free or paid? <span>➕</span></h4>
        <div class="faq-answer">
          We offer both free and subsidized programs. Some specialized courses may require a fee.
        </div>
      </div>
    </div>

    <!-- Additional categories can be appended similarly -->
  </section>

  <script>
    const faqItems = document.querySelectorAll('.faq-question');

    faqItems.forEach(item => {
      item.addEventListener('click', () => {
        item.classList.toggle('active');
        const icon = item.querySelector('span');
        icon.textContent = item.classList.contains('active') ? '➖' : '➕';
      });
    });
  </script>





<br><br><br><br><br><br>
  

     <!-- footer call to action area start -->
    <div class="footer-callto-action-area bg-light-1" >
      <!--  <div class="container" style="background: green;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="call-to-sction bg_image shape-move">
                        <h2 class="title">Skills Certificate From <br> the AI Hub</h2>
                        <a href="cert.php" class="rts-btn btn-primary-white with-arrow">View All Course <i class="fa-regular fa-arrow-right"></i></a>
                        <div class="cta-image">
                            <img src="assets/images/cta/women.png" alt="">
                        </div>
                        <div class="shape-image">
                            <div class="shape one" data-speed="0.04"><img src="assets/images/cta/03.svg" alt=""></div>
                            <div class="shape two" data-speed="0.04"><img src="assets/images/cta/04.svg" alt=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="container">
            <div class="row  ptb--100">
                <div class="col-lg-12">
                    <!-- footer main wrapper -->
                    <div class="footer-one-main-wrapper">
                        <!-- single sized  footer  -->
                        <div class="footer-singl-wized left-logo">
                            <div class="head">
                                <a href="">
                                    <img src="assets/images/logo/aihub-logo.png" alt="logo" loading="lazy" width="90px">
                                </a>
                            </div>
                            <div class="body">
                                <p class="dsic">
                                    We are a smart hub dedicated to revolutionizing event management, business automation, startup incubation, and digital content creation. Our goal is to eliminate the stress of these processes by providing cutting-edge smart tools that simplify operations and enhance efficiency.
                                </p>
                                <ul class="wrapper-list">
                                    <li><i class="fa-regular fa-location-dot"></i>No 2 Awka Road, Onitsha, Anambra State, Nigeria </li>
                                    <li><i class="fa-regular fa-phone"></i><a href="tel:+2347037184403">+(234) 703 718 4403</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- single sized  footer end -->
                        
                        
                        <!-- single sized  footer  -->
                        <div class="footer-singl-wized">
                            <div class="head">
                                <h6 class="title">Quick Links</h6>
                            </div>
                            <div class="body">
                                <ul class="menu">
                                    <li><a href="courses.php">Services</a></li>
                                    <li><a href="mission.php">Mission & Vision</a></li>
                                    <li><a href="become-instructor.php">Career</a></li>
                                    <li><a href="https://cloudaudit.in">CloudAudit</a></li>
                                    <li><a href="zoom-meeting.php">Zoom Meeting</a></li>
                                 <!--   <li><a href="pricing.html">Pricing Plan</a></li> -->
                                </ul>
                            </div>
                        </div>
                        <!-- single sized  footer end -->
                        <!-- single sized  footer  -->
                        <div class="footer-singl-wized">
                            <div class="head">
                                <h6 class="title">Explore</h6>
                            </div>
                            <div class="body">
                                <ul class="menu">
                                    <li><a href="course-one.html">Course One</a></li>
                                    <li><a href="course-two.html">Course Two</a></li>
                                    <li><a href="bus-incubation.php">Business Incubation</a></li>
                                    <li><a href="event-mgt.php">Event Mgt</a></li>
                                    <li><a href="software-implementation.php">Software Implementation</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- single sized  footer end -->
                        <!-- single sized  footer  -->
<div class="footer-singl-wized input-area">
    <div class="head">
        <h6 class="title">Newsletter</h6>
    </div>
    <div class="body">
        <p class="disc">Subscribe to our newsletter to get updates on our new courses.</p>
        <form action="subscribe.php" method="POST">
            <div class="input-area-fill">
                <input type="email" name="email" placeholder="Enter Your Email" required>
                <button type="submit" name="subscribe"> Subscribe</button>
            </div>
            <div class="d-flex align-items-center">
                <input type="checkbox" id="exampleCheck1" name="agree" required>
                <label for="exampleCheck1">I agree to the terms of use and privacy policy.</label>
            </div>
        </form>
    </div>
</div>

                        <!-- single sized  footer end -->
                    </div>
                    <!-- footer main wrapper end -->
                </div>
            </div>
        </div>
        <div class="copyright-area-one-border">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright-area-one">
                            <p>Copyright © 2025 All Rights Reserved by AI HUB AFRICA</p>
                            <div class="social-copyright">
                                <ul>
                                    <li><a href="https://www.facebook.com/profile.php?id=61572502456737"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="https://www.instagram.com/aihubafrica?igsh=MXVmamZreHZjNTQwNQ=="><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="https://www.linkedin.com/in/ai-hub-africa-62670234b"><i class="fa-brands fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa-brands fa-pinterest"></i></a></li>
                                    <li><a href="https://youtube.com/@aihubafricatv?si=hQThwkKM-hJmyqGr"><i class="fa-brands fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- footer call to action area end -->

    <!-- Modal -->
    <div class="modal login-pupup-modal fade" id="exampleModal-login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Hi, Welcome back!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" class="login-form">
                        <input type="text" placeholder="Username of Email Address" required>
                        <input type="password" placeholder="Password" required>
                        <div class="d-flex mb--20 align-items-center">
                            <input type="checkbox" id="examplecheck-modal">
                            <label for="examplecheck-modal">I agree to the terms of use and privacy policy.</label>
                        </div>
                        <button type="submit" class="rts-btn btn-primary">Sign In</button>

                        <p class="dont-acc mt--20">Dont Have an Account? <a href="registration.html">Sign-up</a> </p>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- header style two -->
    <div id="side-bar" class="side-bar header-two">
        <button class="close-icon-menu"><i class="far fa-times"></i></button>
        <!-- inner menu area desktop start -->
        <div class="inner-main-wrapper-desk">
            <div class="thumbnail">
                <img src="assets/images/banner/04.jpg" alt="elevate">
            </div>
            <div class="inner-content">
                <h4 class="title">We Build Building and Great Constructive Homes.</h4>
                <p class="disc">
                    We successfully cope with tasks of varying complexity, provide long-term guarantees and regularly master new technologies.
                </p>
                <div class="footer">
                    <h4 class="title">Got a project in mind?</h4>
                    <a href="contact.html" class="rts-btn btn-primary">Let's talk</a>
                </div>
            </div>
        </div>
        <!-- mobile menu area start -->
        <div class="mobile-menu-main">
            <nav class="nav-main mainmenu-nav mt--30">
                <ul class="mainmenu metismenu" id="mobile-menu-active">
                    <li class="">
                        <a href="https://aihubafrica.com" class="main">Home</a>
                        
                    </li>
                    <li class="">
                        <a href="about.html" class="main">About</a>
                     
                    </li>
                    <li class="">
                        <a href="contact.php" class="main">contact</a>

                    </li>
                    <li class="">
                        <a href="courses.php" class="main">Services</a>

                    </li>
                
                </ul>
            </nav>

          <!--  <div class="buttons-area">
                <a href="" class="rts-btn btn-border">Log In</a>
                <a href="" class="rts-btn btn-primary">Sign Up</a>
            </div> -->

            <div class="rts-social-style-one pl--20 mt--50">
                <ul>
                    <li>
                        <a href="https://www.facebook.com/profile.php?id=61572502456737">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://youtube.com/@aihubafricatv?si=hQThwkKM-hJmyqGr">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/in/ai-hub-africa-62670234b">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- mobile menu area end -->
    </div>
    <!-- header style two End -->

    <!-- modal -->
    <!-- <div id="myModal-1" class="modal fade" role="dialog">
        <div class="modal-dialog bg_image">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal"><i class="fa-light fa-x"></i></button>
                </div>
                <div class="modal-body text-center">
                    <div class="inner-content">
                        <div class="title-area">
                            <span class="pre">Get Our Courses Free</span>
                            <h4 class="title">Wonderful for Learning</h4>
                        </div>
                        <form action="#">
                            <input type="text" placeholder="Your Mail.." required>
                            <button>Download Now</button>
                            <span>Your information will never be shared with any third party</span>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- rts backto top start -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
        </svg>
    </div>
    <!-- rts backto top end -->

    <!-- offcanvase search -->
    <div class="search-input-area">
        <div class="container">
            <div class="search-input-inner">
                <div class="input-div">
                    <input class="search-input autocomplete" type="text" placeholder="Search by keyword or #">
                    <button><i class="far fa-search"></i></button>
                </div>
            </div>
        </div>
        <div id="close" class="search-close-icon"><i class="far fa-times"></i></div>
    </div>
    <!-- offcanvase search -->
    <div id="anywhere-home" class="">
    </div>

    <!-- all scripts -->
         <script>
document.addEventListener("DOMContentLoaded", function () {
    const footerSections = document.querySelectorAll('.footer-singl-wized');

    footerSections.forEach(section => {
        const title = section.querySelector('.head .title');
        if (!title) return;

        const titleText = title.textContent.trim();

        // Remove Zoom Meeting link from "Quick Links"
        if (titleText === "Quick Links") {
            const links = section.querySelectorAll('.body ul.menu li a');
            links.forEach(link => {
                if (link.getAttribute('href') && link.getAttribute('href').includes('zoom-meeting')) {
                    link.closest('li').remove();
                }
            });
        }

        // Replace items under "Explore"
        if (titleText === "Explore") {
            const menuItems = section.querySelectorAll('.body ul.menu li a');
            if (menuItems.length >= 2) {
                menuItems[0].textContent = "Coding Courses";
                menuItems[0].setAttribute("href", "coding-courses.html");

                menuItems[1].textContent = "No-Coding Courses";
                menuItems[1].setAttribute("href", "no-coding-courses.html");
            }
        }
    });
});
</script>


    
<script>
  const fullText = "Unlock Your Business Potential with AI Hub Africa";
  const typingSpeed = 100;
  const pauseBeforeDelete = 2000;
  const deleteSpeed = 50;

  const line1Limit = "Unlock Your Business".length;
  const textLine1 = document.getElementById("typewriter-text-line1");
  const textLine2 = document.getElementById("typewriter-text-line2");
  const cursor = document.getElementById("typewriter-cursor");

  let index = 0;
  let isDeleting = false;

  function type() {
    if (!isDeleting) {
      index++;
      if (index <= fullText.length) {
        const current = fullText.substring(0, index);
        textLine1.textContent = current.substring(0, line1Limit);
        textLine2.textContent = current.substring(line1Limit);
        setTimeout(type, typingSpeed);
      } else {
        isDeleting = true;
        setTimeout(type, pauseBeforeDelete);
      }
    } else {
      index--;
      if (index >= 0) {
        const current = fullText.substring(0, index);
        textLine1.textContent = current.substring(0, line1Limit);
        textLine2.textContent = current.substring(line1Limit);
        setTimeout(type, deleteSpeed);
      } else {
        isDeleting = false;
        setTimeout(type, typingSpeed);
      }
    }
  }

  // Optional: blinking cursor
  setInterval(() => {
    cursor.style.visibility = cursor.style.visibility === 'hidden' ? 'visible' : 'hidden';
  }, 500);

  type();
</script>
<script>
document.querySelectorAll('a[href="#"], a[href=""]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
    });
});
</script>

    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const observer = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 }
    );

    document.querySelectorAll('.fade-in-up').forEach((el, index) => {
      el.style.setProperty('--i', index);
      observer.observe(el);
    });
  });
</script>



    <!-- jquery min js -->
    <script src="assets/js/vendor/jquery.min.js"></script>
    <!-- jquery ui js -->
    <script src="assets/js/vendor/jquery-ui.js"></script>
    <!-- metismenu js -->
    <script src="assets/js/vendor/metismenu.js"></script>
    <!-- magnific popup js-->
    <script src="assets/js/vendor/magnifying-popup.js"></script>
    <!-- swiper JS 10.2.0 -->
    <script src="assets/js/plugins/swiper.js"></script>
    <!-- counterup js -->
    <script src="assets/js/plugins/counterup.js"></script>
    <!-- waypoint js -->
    <script src="assets/js/vendor/waypoint.js"></script>
    <!-- wow js -->
    <script src="assets/js/vendor/waw.js"></script>
    <!-- isotop mesonary -->
    <script src="assets/js/plugins/isotop.js"></script>
    <!-- jquery imageloaded -->
    <script src="assets/js/plugins/imagesloaded.pkgd.min.js"></script>
    <!-- resize sensor js -->
    <script src="assets/js/plugins/resizer-sensor.js"></script>
    <!-- sticky sidebar -->
    <script src="assets/js/plugins/sticky-sidebar.js"></script>
    <!-- gsap twinmax js -->
    <script src="assets/js/plugins/twinmax.js"></script>
    <!-- chroma js -->
    <script src="assets/js/vendor/chroma.min.js"></script>
    <!-- bootstrap 5.0.2 -->
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <!-- dymanic Contact Form -->
    <script src="assets/js/plugins/contact.form.js"></script>
    <!-- calender js -->
    <script src="assets/js/plugins/calender.js"></script>
    <!-- main Js -->
    <script src="assets/js/main.js"></script>


</body>

</html>