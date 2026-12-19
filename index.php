<?php 
date_default_timezone_set('Europe/Warsaw');
include 'includes/header.php'; ?>

<div class="cv-container">
    <!-- Left Sidebar -->
    <aside class="cv-sidebar">
        <div class="avatar-container">
            <img src="assets/profile.jpg" alt="Georgios Koliavras" class="profile-pic">
        </div>

        <h1 class="cv-name">Georgios Koliavras</h1>
        <p class="cv-title">Informatics &amp; Computer Engineering</p>

        <div class="cv-sidebar-section">
            <h3>Contact</h3>
            <ul class="cv-list">
                <li><strong>Phone:</strong> +30 694 010 9461</li>
                <li><strong>Email:</strong> <a href="mailto:georgios.koliavras@gmail.com">georgios.koliavras@gmail.com</a></li>
                <li><strong>Study City:</strong> Opole, Poland</li>
            </ul>
        </div>

        <div class="cv-sidebar-section">
            <h3>Core Skills</h3>
            <div class="cv-pills">
                <span>Software Development</span>
                <span>Problem Solving</span>
                <span>Critical Thinking</span>
                <span>Teamwork</span>
                <span>Hardware &amp; IoT</span>
            </div>
        </div>

        <div class="cv-sidebar-section">
            <h3>Languages &amp; Status</h3>
            <ul class="cv-list">
                <li><strong>Greek:</strong> Native</li>
                <li><strong>English:</strong> C1 (TIE)</li>
                <li><strong>Citizenship:</strong> Greek / Canadian</li>
            </ul>
        </div>

        <div class="timestamp">
            Server Time: <strong><?php echo date('Y-m-d H:i:s'); ?></strong>
        </div>

        <a href="contact.php" class="btn cv-contact-btn">Get in Touch</a>
        <a href="about.php" class="btn btn-outline cv-contact-btn">Explore My Hobbies</a>
    </aside>

    <!-- Right Main Content -->
    <section class="cv-main">
        <!-- Quick Highlights Strip -->
        <div class="cv-stats">
            <div class="cv-stat-card">
                <span class="cv-stat-value">4th Sem.</span>
                <span class="cv-stat-label">Computer Engineering</span>
            </div>
            <div class="cv-stat-card">
                <span class="cv-stat-value">19.5 / 20</span>
                <span class="cv-stat-label">High School Grade</span>
            </div>
            <div class="cv-stat-card">
                <span class="cv-stat-value">1st Place</span>
                <span class="cv-stat-label">10m Air Rifle Greece</span>
            </div>
            <div class="cv-stat-card">
                <span class="cv-stat-value">9 Years</span>
                <span class="cv-stat-label">Club Basketball</span>
            </div>
        </div>

        <!-- Profile -->
        <div class="cv-block">
            <h2>Profile</h2>
            <p>
                I'm a committed and enthusiastic undergraduate with a passion for informatics
                and computer science. I'm in the process of developing my programming and
                problem-solving skills and wish to apply them on real projects. I am a quick
                learner and a reliable team player, and I thrive in situations where I can learn
                new things and continue to grow. Currently expanding my full-stack web development
                expertise through the <strong>Webdevelopment Technology</strong> course at
                <strong>Politechnika Opolska</strong>, I'm seeking entry-level opportunities where
                I can collaborate with an innovative team and contribute to meaningful software and
                hardware systems.
            </p>
        </div>

        <!-- Technical Stack -->
        <div class="cv-block">
            <h2>Technical Stack &amp; Tools</h2>
            <div class="tech-stack-grid">
                <div class="tech-group">
                    <h3>Programming Languages</h3>
                    <div class="cv-pills">
                        <span>Python</span>
                        <span>C</span>
                        <span>PHP 8</span>
                        <span>JavaScript</span>
                        <span>SQL</span>
                    </div>
                </div>
                <div class="tech-group">
                    <h3>Web Development</h3>
                    <div class="cv-pills">
                        <span>HTML5</span>
                        <span>CSS3 (Flexbox/Grid)</span>
                        <span>Responsive UI</span>
                        <span>PRG &amp; Sessions</span>
                    </div>
                </div>
                <div class="tech-group">
                    <h3>Hardware &amp; IoT</h3>
                    <div class="cv-pills">
                        <span>Raspberry Pi</span>
                        <span>Arduino</span>
                        <span>LEGO EV3 (WRO)</span>
                        <span>Sensors &amp; Circuits</span>
                    </div>
                </div>
                <div class="tech-group">
                    <h3>Databases &amp; Workflow</h3>
                    <div class="cv-pills">
                        <span>MySQL</span>
                        <span>Git &amp; GitHub</span>
                        <span>Docker</span>
                        <span>Apache / XAMPP</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Education -->
        <div class="cv-block">
            <h2>Education</h2>
            <div class="cv-item">
                <div class="cv-item-header">
                    <strong>University of West Attica</strong>
                    <span class="cv-date">2023 &ndash; 2028</span>
                </div>
                <p class="cv-subtitle">Department of Informatics and Computer Engineering &bull; 4th Semester</p>
                <p class="cv-detail">
                    Core focus on programming fundamentals, computer architecture, algorithms, and software engineering.
                    Also completing coursework in <strong>Webdevelopment Technology</strong> at
                    <strong>Opole University of Technology (Politechnika Opolska)</strong> for the 2026/2027 academic year.
                </p>
            </div>

            <div class="cv-item">
                <div class="cv-item-header">
                    <strong>High School of Synchroni Paideia</strong>
                    <span class="cv-date">2020 &ndash; 2023</span>
                </div>
                <p class="cv-subtitle">Graduation Grade: 19.5 / 20</p>
            </div>
        </div>

        <!-- Pre-Work Experience & Projects -->
        <div class="cv-block">
            <h2>Pre-Work Experience &amp; Projects</h2>

            <div class="cv-item">
                <div class="cv-item-header">
                    <strong>Personal Weather Station Project</strong>
                    <span class="cv-date">Independent Work</span>
                </div>
                <ul>
                    <li>Built an end-to-end IoT environmental monitoring system using <strong>Raspberry Pi, Python, HTML, CSS, PHP, and MySQL</strong>.</li>
                    <li>Interfaced Python scripts with hardware sensors to collect real-time temperature, humidity, atmospheric pressure, and other metrics.</li>
                    <li>Developed a responsive web dashboard using HTML, CSS, and PHP to visualize live readings for users.</li>
                    <li>Managed historical data storage and retrieval through a MySQL database, strengthening back-end and hardware-software integration skills.</li>
                </ul>
            </div>

            <div class="cv-item">
                <div class="cv-item-header">
                    <strong>World Robot Olympiad (WRO)</strong>
                    <span class="cv-date">LEGO EV3</span>
                </div>
                <ul>
                    <li>Designed, built, and programmed autonomous robots to complete competitive timed missions as part of a team.</li>
                    <li>Gained practical experience in logic design, sensor calibration, collaborative debugging, and real-time problem-solving.</li>
                </ul>
            </div>

            <div class="cv-item">
                <div class="cv-item-header">
                    <strong>City Lab &ndash; Programming &amp; Tech Workshops</strong>
                    <span class="cv-date">Hands-On Training</span>
                </div>
                <ul>
                    <li><strong>Arduino:</strong> circuit design, sensor interfacing, and microcontroller programming.</li>
                    <li><strong>Web Development:</strong> HTML and CSS fundamentals for building clean, responsive websites.</li>
                    <li><strong>Programming Fundamentals:</strong> Python and C with emphasis on logic, syntax, and project-based learning.</li>
                    <li>Completed practical mini-projects to reinforce core concepts and sharpen debugging workflows.</li>
                </ul>
            </div>
        </div>

        <!-- Hobbies Preview -->
        <div class="cv-block">
            <h2>Hobbies &amp; Athletics</h2>
            <ul class="cv-list">
                <li><strong>National Champion &ndash; 10m Air Rifle Shooting (Hellenic Championship):</strong> Gold Medalist and National Champion of Greece in the 10-meter air rifle Olympic shooting category.</li>
                <li><strong>Basketball:</strong> Competitive player at <strong>Athinaikos BC</strong> for 9 consecutive years.</li>
                <li><strong>Robotics &amp; Hardware Making:</strong> Autonomous LEGO EV3 robotics and DIY Raspberry Pi/Arduino IoT projects.</li>
            </ul>
            <div class="cv-cta-inline">
                <p>Want to read more about my training, competitions, and DIY hardware builds?</p>
                <a href="about.php" class="btn">View Full Hobbies Page</a>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>