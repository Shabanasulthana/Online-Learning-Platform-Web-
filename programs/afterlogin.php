<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRS Learning HUB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="project.css">
    <style>
      .profile-menu {
    position: relative;
}

.username-display {
    text-align: center;
    margin-bottom: 10px;
}

.menu-items {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.menu-item {
    padding: 10px 20px;
    border: 1px solid #ccc;
    border-radius: 25px;  /* Rounded corners */
    display: inline-block;  /* Keep the items inline */
    margin-bottom: 10px;    /* Add some space between items */
    background-color: #f8f8f8; /* Light background */
    transition: background-color 0.3s ease;
}

.menu-item a {
    text-decoration: none;
    color: #000;
    font-size: 18px;
    display: block; /* Make the link fill the entire div */
}

.menu-item:hover {
    background-color: #e0e0e0; /* Hover effect */
}

.username-display p {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
}


#profileDropdownMenu {
    position: absolute;
    top: 60px;
    min-width: 200px;
    background: white;
    z-index: 1000;
    padding: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.d-none {
    display: none !important;
}


    </style>
</head>
<body>
    <script>
    
    document.addEventListener('DOMContentLoaded', function () {
        const usernameDisplay = document.querySelector('.username');
        const username = localStorage.getItem("username");
        if (username && usernameDisplay) {
            usernameDisplay.textContent = username;
        }
    });


        
    document.addEventListener('DOMContentLoaded', function () {
        const profileIcon = document.getElementById('profileIcon');
        const profileDropdown = document.getElementById('profileDropdownMenu');
    
        profileIcon.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            profileDropdown.classList.toggle('d-none');
        });
    
        document.addEventListener('click', function (e) {
            if (!profileDropdown.contains(e.target) && !profileIcon.contains(e.target)) {
                profileDropdown.classList.add('d-none');
            }
        });
    });
</script>
    
    
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Carousel Section -->
<section id="home" class="section">
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://elearningindustry.com/wp-content/uploads/2020/08/what-a-virtual-classroom-is-and-why-it-matters.jpg" class="d-block w-100" alt="HRS Web">
                
                <div class="carousel-caption d-md-block">
                    <h1>Welcome to HRS Learning HUB</h1>
                    <h3>"Start your coding journey today!"</h3>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/051/598/193/small_2x/person-using-tablet-with-e-learning-icons-representing-online-education-distance-learning-and-digital-tools-for-student-success-and-virtual-learning-platforms-personal-development-concept-photo.jpg" class="d-block w-100" alt="Girl Online">
                <div class="carousel-caption d-md-block">
                    <h1>Welcome to HRS Learning HUB</h1>
                    <h3>"Learn, Build, and Succeed!"</h3>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?cs=srgb&dl=pexels-pixabay-267885.jpg&fm=jpg" class="d-block w-100" alt="Boy Online">
                <div class="carousel-caption d-md-block">
                    <h1>Welcome to HRS Learning HUB</h1>
                    <h3>"Empower yourself with knowledge!"</h3>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>
<!--navbar-->
 
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#" style="font-size: 35px;">HRS Learning HUB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home" style="font-size: 26px;">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about" style="font-size: 26px;">About</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="coursesDropdown" data-bs-toggle="dropdown" style="font-size: 26px;">Courses</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#programming-courses" style="font-size: 26px;">Programming Courses</a></li>
                        <li><a class="dropdown-item" href="#cse-courses" style="font-size: 26px;">CSE Courses</a></li>
                    </ul>
                </li>                
                <li class="nav-item"><a class="nav-link" href="#exercises" style="font-size: 26px;">Exercises</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact" style="font-size: 26px;">Contact</a></li>
                <div class="profile-menu position-relative">
                    <a id="profileIcon" class="nav-link d-flex align-items-center" style="cursor: pointer;">
                        <i class="fa-solid fa-circle-user" style="color: #FFD43B; font-size: 50px;"></i>
                    </a>
                    <div id="profileDropdownMenu" class="dropdown-menu show d-none" style="right: 0; left: auto;">
                        <div class="username-display text-center">
                            <p class="username mb-2">Username</p>

                        </div>
                        <div class="menu-items">
                            <div class="menu-item"><a href="view_profile.php">View Profile</a></div>
                            <!-- <div class="menu-item"><a href="progress.html">Progress</a></div> -->
                            <div class="menu-item"><a href="logout.php">Logout</a></div>
                        </div>
                    </div>
                </div>
                
                
            </ul>
        </div>
    </div>
</nav>
<!-- Add Bootstrap JS and Popper.js for dropdown functionality -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>


    
<!-- sections -->
    <div id="about">
        <div>
        <h1>About Us</h1>
        <h5>
            <strong>HRS Learning HUB</strong> is your gateway to mastering programming. <br>
            We offer comprehensive courses taught by industry experts to help you build a successful career in technology.<br>
        </h5>

        <h1>Why Choose Us?</h1>
        <h4>Our platform provides:</h4>
        <div class="tick">
        <ul>
            <li>Expert-led courses with in-depth content</li>
            <li>Easy to learn with important points of short notes</li>
            <li>Interactive learning through quizzes and challenges</li>
            <li>Personalized learning paths tailored to your goals</li>
        </ul>
        </div>
        <h1>Our Mission</h1>
        <h5>
            🚀 Our mission is to make quality education accessible to everyone, everywhere.<br>
            🔎 Ready to kickstart your coding journey? <br>
        </h5>

        <a href="courses.html">
            <button class="cta-button">Explore Our Courses</button>
        </a>
        </div>
        <div style="display: flex;">
            <img src="https://images.pexels.com/photos/4145190/pexels-photo-4145190.jpeg" alt="About Us Image" style="width: 100%; max-width: 600px; display: block; margin: auto;">

        </div>
    </div>  
    <section id="programming-courses" class="section">
        <h1>Programming Courses</h1>
        <div class="courses-container">
            <div class="course-box c">
                <h2>C</h2>
                <p>A powerful programming language</p>
                <a href="c-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn C</button>
                </a>
            </div>
            <div class="course-box cpp">
                <h2>C++</h2>
                <p>An object-oriented programming language</p>
                <a href="cpp-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn C++</button>
                </a>
            </div>
            <div class="course-box python">
                <h2>Python</h2>
                <p>A versatile programming language</p>
                <a href="python-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn Python</button>
                </a>
            </div>
            <div class="course-box java">
                <h2>Java</h2>
                <p>A High-level,Object-Oriented Programming Language</p>
                <a href="java-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn Java</button>
                </a>
            </div>
        </div>
    </section>
    
    <section id="cse-courses" class="section">
        <h1>Computer Science Courses</h1>
        <div class="courses-container">
            <div class="course-box html">
                <h2>HTML&CSS</h2>
                <p>The structure of Web pages & Styling of web pages</p>
                <a href="html-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn HTML&CSS</button>
                </a>
            </div>
            <div class="course-box javascript">
                <h2>JavaScript</h2>
                <p>A scripting language for web development</p>
                <a href="javascript-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn JavaScript</button>
                </a>
            </div>
            <div class="course-box dbms">
                <h2>DBMS</h2>
                <p>Database management systems</p>
                <a href="dbms-course.html" target="_blank">
                    <button class="btn btn-dark btn-lg">Learn DBMS</button>
                </a>
            </div>
            <div class="course-box data-structures">
                <h2>Data Structures</h2>
                <p>Organizing and managing data efficiently</p>
                <a href="ds-course.html" target="_blank">
                <button class="btn btn-dark btn-lg">Learn DS</button>
                </a>
            </div>

        </div>
    </section>
     <!-- Exercise Section -->
     <section id="exercises" class="section" style="padding: 40px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
          
            <div style="flex: 1; padding: 20px; min-width: 300px;">
                <h1 style="font-size: 36px; color: rgb(166, 115, 210);">"Explore Your Potential"</h1>
                <h2 style="font-weight: bold; font-size: 33px; color: rgb(219, 138, 138);">Start Your Coding Journey Today!</h1>
      <p style="font-size: 26px; margin: 20px 0; color: white;">"The best way to learn to code is to code."</p>
                <button onclick="window.location.href='quizzes.html'" class="btn btn-primary btn-lg mt-3">Start Quizzes</button>

            </div>
    
            
            <div style="flex: 1; text-align: center; min-width: 300px;">
                <img src="quiz1.jpg" alt="Quiz Icon" style="max-width: 100%; height: 100%;"><br><br><br><br><br>
                <p style="font-size: 30px; color: rgb(247, 139, 247); align-items: center;">Unleash your skills through fun, challenging quizzes and level up your knowledge!</p>

            </div>
        </div>
    </section>
<!-- contact section -->
    <section id="contact" class="section">
       <!-- Contact Section (Section 1: Contact Us & Send Message) -->
       <div class="container-my-5">
        <div class="row">
            <div class="col-md-6">
                <h1>Contact Us</h1>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> SRM AP University, Mangalagiri, Vijayawada</p>
                    <p><i class="fas fa-map-pin"></i> Pincode: 522240</p>
                    <p><i class="fas fa-phone"></i> +91 8885512006</p>
                    <p><i class="fas fa-phone"></i> +91 8074457797</p>
                    <p><i class="fas fa-envelope"></i> rishitakarna@gmail.com</p>
                    <p><i class="fas fa-envelope"></i> hemasri@gmail.com</p>
                </div>
                <div class="social-icons">
                    <a href="https://www.linkedin.com/in/harini-chepuru-495421314" target="_blank"><i class="fab fa-linkedin"></i> Harini Chepuru</a>
                    <br>
                    <a href="https://www.linkedin.com/in/shabana-sulthana-shaik-37591834b" target="_blank"><i class="fab fa-linkedin"></i> Shabana Sultana</a>
                </div>
            </div>
            <div class="col-md-6">
                <form class="contact-form">
                    <h3>Send a Message</h3>
                    <input type="text" class="form-control" placeholder="Your Name" required>
                    <input type="email" class="form-control" placeholder="Your Email" required>
                    <input type="text" class="form-control" placeholder="Subject" required>
                    <textarea class="form-control" rows="4" placeholder="Message" required></textarea>
                    <button type="submit" class="btn btn-success w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>

<!-- Google Map & Footer (Section 2) -->
<section class="container-fluid bg-light py-5">
    <div class="container">
        <div class="row">
            <!-- Google Map -->
            <div class="col-md-12 text-center">
                <h3>Our Location</h3>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3915.266666666667!2d80.512!3d16.485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a35ffef9f08fb4b%3A0x5f0b9cd3f8e7f65!2sSRM%20University%20AP!5e0!3m2!1sen!2sin!4v1710458901109" 
                    width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h4>HRS Learning HUB</h4><br>
                <h5>SRM AP University, Mangalagiri, Vijayawada</h5><br>
                <h5>Pincode: 522240</h5><br>
                <h5><strong>Phone:</strong> +91 8885512006</h5><br>
                <h5><strong>Email:</strong> rishitakarna@gmail.com</h5>
                 <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h4>Useful Links</h4><br>
                <p><a href="index.html">Home</a></p>
                <p><a href="#">About Us</a></p>
                <p><a href="courses.html">Courses</a></p>
                <p><a href="#">Login/SignUp</a></p>
            </div>
            <div class="col-md-4">
                <h5>Our Courses</h5><br>
                <p><a href="#">C++</a></p>
                <p><a href="#">Web Development</a></p>
                <p><a href="#">DBMS</a></p> 
                <p><a href="#">C</a></p>
                <p><a href="#">Python</a></p>
            </div>
        </div>
        <hr>
        <center>
        <div></div>
            <h4>&copy; 2025 HRS Learning HUB. All Rights Reserved</h4><br>
            <h5>Designed By our ❤️ HRS Team</h5>
        </div>
    </center>
    </div>
</footer>
    </section>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="loginUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="loginUsername" name="user" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
            <!-- loginModal -->

                    <input type="password" class="form-control" id="loginPassword"  name="passw" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="mt-3 text-center">
                        Don't have an account? 
                        <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Signup Modal -->
    <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signupModalLabel">Sign Up</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="register.php" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="fname" required>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="signupUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="signupUsername" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="signupPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="signupPassword" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="cpassword" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                    </form>
                    <p class="mt-3 text-center">
                        Already have an account? 
                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Login Form Validation
            document.querySelector("#loginModal form").addEventListener("submit", function (event) {
                let username = document.getElementById("loginUsername").value.trim();
                let password = document.getElementById("loginPassword").value.trim();
        
                if (username === "" || password === "") {
                    alert("Username and Password are required!");
                    event.preventDefault(); // Stop form submission
                }
            });
        
            // Signup Form Validation
            document.querySelector("#signupModal form").addEventListener("submit", function (event) {
                let username = document.getElementById("signupUsername").value.trim();
                let password = document.getElementById("signupPassword").value.trim();
                let confirmPassword = document.getElementById("confirmPassword").value.trim();
        
                if (username === "" || password === "" || confirmPassword === "") {
                    alert("All fields are required!");
                    event.preventDefault();
                    return;
                }
        
                if (password.length < 6) {
                    alert("Password must be at least 6 characters long!");
                    event.preventDefault();
                    return;
                }
        
                if (password !== confirmPassword) {
                    alert("Passwords do not match!");
                    event.preventDefault();
                }
            });
        });
        </script>
        
    <!-- Bootstrap JS (Required for Modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>