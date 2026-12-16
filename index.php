<?php 
date_default_timezone_set('Europe/Warsaw');
include 'includes/header.php'; ?>

<section class="hero-card">
    <div class="avatar-container">
        <img src="assets/profile.jpg" alt="Georgios Koliavras" class="profile-pic">
    </div>

    <h1>Welcome to My Hobby Page</h1>

    <!-- Collapsible Bio Dropdown -->
    <details class="bio-dropdown">
        <summary class="bio-summary">Toggle to learn about me</summary>
        <div class="bio-content">
            <p class="hero-desc">
                I'm <strong>Georgios Koliavras</strong>, an Informatics &amp; Computer Engineering undergraduate at the 
                <strong>University of West Attica</strong> (currently studying at <strong>Politechnika Opolska</strong>). 
                I build full-stack web applications and IoT systems using <strong>PHP, Python, SQL, HTML/CSS</strong>, and <strong>Raspberry Pi</strong>.
            </p>

            <p class="hero-subdesc">
                Beyond software and hardware engineering, I bring the discipline of a <strong>Hellenic National Champion &amp; Gold Medalist</strong> 
                in 10m Air Rifle shooting, 9 years of club basketball with <strong>Athinaikos</strong>, and hands-on robotics experience from the <strong>World Robot Olympiad (WRO)</strong>.
            </p>

            <div class="hero-badges">
                <span>Informatics &amp; Computer Engineering</span>
                <span>PHP &bull; Python &bull; SQL</span>
                <span>IoT &amp; Robotics (WRO)</span>
                <span>10m Air Rifle Champion</span>
            </div>
        </div>
    </details>

    <div>
        <div class="timestamp">
            Server Time: <strong><?php echo date('Y-m-d H:i:s'); ?></strong>
        </div>
    </div>

    <a href="contact.php" class="btn" style="text-decoration: none; display: inline-block;">Get in Touch</a>
</section>

<?php include 'includes/footer.php'; ?>