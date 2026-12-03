<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Elisha Portfolio</title>

    <!-- Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=124">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <!-- ========================= -->
    <!-- NAVIGATION -->
    <!-- ========================= -->

    <header>

        <nav class="navbar">

            <div class="logo">
                <h2>Elisha.</h2>
            </div>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <!-- Dark mode button -->
            <div class="theme-toggle">
                <i class="fas fa-moon"></i>
            </div>

            <!-- Mobile menu button -->
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>

        </nav>

    </header>


    <!-- ========================= -->
    <!-- HOME -->
    <!-- ========================= -->

    <section id="home" class="home">

        <div class="home-content">

            <h3>Hello, It's Me</h3>

            <h1>Elisha Mwambala</h1>

            <h3>I'm a <span id="typing"></span></h3>

            <p>
                Welcome to my personal portfolio website.
                I love creating modern, responsive and beautiful
                websites and systems using HTML, CSS, JavaScript and Laravel framework.
                I also have skills in Windows installation, Git &amp; GitHub,
                and computer hardware troubleshooting.
            </p>

            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://github.com/mwambalaelisha5-netizen/elishamwambala-portfolio-website" target="_blank"><i class="fab fa-github"></i></a>
            </div>

            <div class="buttons">
                <a href="{{ asset('files/my-cv.pdf') }}" class="btn" download>Download CV</a>
                <a href="#contact" class="btn btn-contact">Contact Me</a>
                <a href="#about" class="btn">Read More</a>
            </div>

        </div>

        <div class="home-image">
            <img src="{{ asset('images/elllllll.jpg') }}" alt="Profile Picture">
        </div>

    </section>


    <!-- ========================= -->
    <!-- ABOUT -->
    <!-- ========================= -->

    <section class="about" id="about">

        <div class="about-image">
            <img src="{{ asset('images/eli002.jpg') }}" alt="About Image">
        </div>

        <div class="about-content">

            <h2>About <span>Me</span></h2>

            <h3>ICT Student</h3>

            <p>
                Hello! My name is Elisha Mwambala. I'm a Finalist  student of Degree in Bachelor of computer science, with skills in web and system development,
                Hardware troubleshooting, Graphics design and microsoft officers. I enjoy creating beautiful,
                responsive and user-friendly websites and systems using HTML, CSS,
                JavaScript, Laravel framework and MySQL.
            </p>

            <a href="#skills" class="btn">Read More</a>

        </div>

    </section>


    <!-- ========================= -->
    <!-- SKILLS -->
    <!-- ========================= -->

    <section id="skills">
        <div class="container">

            <h2 class="section-title">My Skills</h2>

            <div class="skills-grid">

                <div class="skill-card">
                    <i class="fab fa-html5"></i>
                    <h4>HTML5</h4>
                    <p>Semantic, accessible markup</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 90%;"></div>
                    </div>
                    <span class="skill-percent">90%</span>
                </div>

                <div class="skill-card">
                    <i class="fab fa-css3-alt"></i>
                    <h4>CSS3</h4>
                    <p>Flexbox, Grid, Animations</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 85%;"></div>
                    </div>
                    <span class="skill-percent">85%</span>
                </div>

                <div class="skill-card">
                    <i class="fab fa-js"></i>
                    <h4>JavaScript</h4>
                    <p>ES6+, DOM manipulation</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 75%;"></div>
                    </div>
                    <span class="skill-percent">75%</span>
                </div>

                <div class="skill-card">
                    <i class="fab fa-PHP"></i>
                    <h4>PHP</h4>
                    <p>Laravel framework</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 65%;"></div>
                    </div>
                    <span class="skill-percent">65%</span>
                </div>

                <div class="skill-card">
                    <i class="fab fa-video"></i>
                    <h4>Digital content creator</h4>
                    <p>Using canvas and digital devices</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 60%;"></div>
                    </div>
                    <span class="skill-percent">60%</span>
                </div>

                <div class="skill-card">
                    <i class="fas fa-database"></i>
                    <h4>SQL</h4>
                    <p>MySQL, PostgreSQL</p>
                    <div class="skill-bar">
                        <div class="skill-level" style="width: 70%;"></div>
                    </div>
                    <span class="skill-percent">70%</span>
                </div>

                <a href="#projects" class="btn">Read More</a>

            </div>
        </div>
    </section>


    <!-- ========================= -->
    <!-- PROJECTS -->
    <!-- ========================= -->

    <section class="projects" id="projects">

        <div class="projects-title">
            <h2>My <span>Projects</span></h2>
            <p>Here are some of the projects I have developed.</p>
        </div>

        <div class="projects-container">

            <div class="project-card">
                <img src="{{ asset('images/fund.png') }}" alt="Youth Fund System">
                <h3>Youth Fund Management System</h3>
                <p>
                    An online system for managing youth contributions using
                    HTML, CSS, JavaScript, Laravel framework and MySQL.
                </p>
                {{-- <a href="#" class="btn">View Project</a> --}}
            </div>

            <div class="project-card">
                <img src="{{ asset('images/ptf-img.png') }}" alt="Portfolio Website">
                <h3>Portfolio Website</h3>
                <p>
                    A modern responsive personal portfolio website built
                    using HTML, CSS and JavaScript.
                </p>
                {{-- <a href="#" class="btn">View Project</a> --}}
            </div>

            <div class="project-card">
                <img src="{{ asset('images/payment.jpg') }}" alt="Student Management System">
                <h3>Student Management System</h3>
                <p>
                    A system for managing student records using Laravel framework
                    and MySQL database.
                </p>
                {{-- <a href="#" class="btn">View Project</a> --}}
            </div>

        </div>

        <br>

        <div>
            <a href="#services" class="btn">Read More</a>
        </div>

    </section>


    <!-- ========================= -->
    <!-- SERVICES -->
    <!-- ========================= -->

    <section class="services" id="services">

        <div class="services-title">
            <h2>My <span>Services</span></h2>
            <p>
                I provide quality digital solutions that help businesses
                and individuals achieve their goals.
            </p>
        </div>

        <div class="services-container">

            <div class="service-card">
                <i class="fas fa-laptop-code"></i>
                <h3>Web Development</h3>
                <p>
                    I create responsive and modern websites using
                    HTML, CSS, JavaScript and Laravel framework.
                </p>
                <a href="#contact" class="btn">Hire me</a>
            </div>

            <div class="service-card">
                <i class="fas fa-palette"></i>
                <h3>UI/UX Design</h3>
                <p>
                    I design beautiful and user-friendly website
                    interfaces for all devices.
                </p>
                <a href="#contact" class="btn">Hire me</a>
            </div>

            <div class="service-card">
                <i class="fas fa-database"></i>
                <h3>Database Design</h3>
                <p>
                    I design secure MySQL databases for websites
                    and business systems.
                </p>
                <a href="#contact" class="btn">Hire me</a>
            </div>

        </div>

        <br>

        <div>
            <a href="#contact" class="btn">Read More</a>
        </div>

    </section>


    <!-- ========================= -->
    <!-- CONTACT (no form) -->
    <!-- ========================= -->

    <section class="contact" id="contact">

        <div class="contact-title">
            <h2>Contact <span>Me</span></h2>
            <p>Feel free to contact me anytime.</p>
        </div>

        <div class="contact-container">

            <div class="contact-info">

                <h3>Get In Touch</h3>

                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+255761672783">+255 761672783</a>
                </p>

                <p>
                    <i class="fab fa-whatsapp"></i>
                    <a href="https://wa.me/255761672783" target="_blank">Chat on WhatsApp</a>
                </p>

                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:mwambalaelisha5@gmail.com">mwambalaelisha5@gmail.com</a>
                </p>

                <p>
                    <i class="fas fa-location-dot"></i>
                    Tunduma, Tanzania
                </p>

            </div>

        </div>

    </section>


    <!-- ========================= -->
    <!-- FOOTER -->
    <!-- ========================= -->

    <footer>
        <p>&copy; 2026 Elisha Mwambala | All Rights Reserved</p>
    </footer>

    <div class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>