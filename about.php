<?php include 'includes/header.php'; ?>

<div class="hobbies-wrapper">
    <div class="page-title">
        <span class="badge">My Passions &amp; Sports</span>
        <h1>Beyond the Screen</h1>
        <p>A deeper look into my athletic background, Olympic-style precision shooting, competitive basketball, and hands-on engineering projects.</p>
    </div>

    <!-- Primary Hobby Cards -->
    <div class="hobbies-grid">
        <!-- Card 1: 10m Air Rifle Shooting -->
        <article class="hobby-card featured">
            <span class="hobby-tag">Competitive Sports</span>
            <h2>10m Air Rifle Shooting</h2>
            <div class="achievement-pill">Panhellenic Champion &amp; Gold Medalist</div>
            <p>
                As a dedicated athlete in the 10m Air Rifle category, target shooting has instilled in me
                uncompromising mental discipline, focus, and precision. Competing at the national level taught me
                how to perform under pressure, regulate breathing and heart rate, and maintain calm, steady
                decision-making across every shot.
            </p>
            <ul class="hobby-highlights">
                <li><strong>Category:</strong> 10m Air Rifle (Olympic discipline)</li>
                <li><strong>Title:</strong> Gold Medalist &amp; Panhellenic Champion of Greece</li>
                <li><strong>Focus Areas:</strong> Posture stability, trigger control, breath cadence</li>
                <li><strong>Mindset:</strong> Extreme focus, consistency, composure under pressure</li>
            </ul>
        </article>

        <!-- Card 2: Basketball -->
        <article class="hobby-card">
            <span class="hobby-tag">Team Sports</span>
            <h2>Basketball</h2>
            <div class="achievement-pill secondary">9 Years with Athinaikos BC</div>
            <p>
                Played competitive basketball for 9 consecutive years at Athinaikos. Being part of a long-standing
                team environment shaped my communication, court awareness, tactical adaptation during fast-paced
                matches, and collective accountability—pushing teammates to improve together every practice.
            </p>
            <ul class="hobby-highlights">
                <li><strong>Club:</strong> Athinaikos Basketball Club</li>
                <li><strong>Experience:</strong> 9 consecutive years of competitive play</li>
                <li><strong>Focus Areas:</strong> Team strategy, stamina, on-court communication</li>
                <li><strong>Key Skills:</strong> Teamwork, leadership, quick decision-making, work ethic</li>
            </ul>
        </article>

        <!-- Card 3: Robotics & IoT -->
        <article class="hobby-card">
            <span class="hobby-tag">Tech &amp; Making</span>
            <h2>Robotics &amp; Hardware Hacking</h2>
            <div class="achievement-pill secondary">WRO Competitor &amp; IoT Builder</div>
            <p>
                Outside of sports and university coursework, I enjoy building autonomous robots for the
                World Robot Olympiad (WRO) using LEGO EV3 and creating DIY IoT devices such as a custom
                Raspberry Pi weather station and Arduino sensor circuits.
            </p>
            <ul class="hobby-highlights">
                <li><strong>Competition:</strong> World Robot Olympiad (WRO) &ndash; LEGO EV3</li>
                <li><strong>Hardware:</strong> Raspberry Pi, Arduino, atmospheric sensors</li>
                <li><strong>Software:</strong> Python, C, PHP, SQL, HTML/CSS</li>
                <li><strong>Key Skills:</strong> Hardware-software integration, logic design, debugging</li>
            </ul>
        </article>
    </div>

    <!-- Engineering & Making Deep Dive -->
    <section class="section-panel">
        <div class="section-panel-header">
            <span class="badge">Technical Hobbies</span>
            <h2>Engineering &amp; DIY Builds</h2>
            <p>How I combine software development with physical hardware outside of class.</p>
        </div>

        <div class="deep-dive-grid">
            <div class="deep-dive-card">
                <div class="deep-dive-top">
                    <h3>Personal Weather Station (IoT)</h3>
                    <span class="cv-date">Raspberry Pi</span>
                </div>
                <p>
                    An independent full-stack project connecting real-world environmental sensors to a custom web dashboard.
                    Python scripts read live temperature, humidity, and atmospheric pressure data from the Raspberry Pi GPIO
                    and log measurements into a <strong>MySQL</strong> database. A responsive <strong>PHP, HTML, and CSS</strong>
                    interface displays current conditions and historical trends cleanly across devices.
                </p>
                <div class="cv-pills">
                    <span>Raspberry Pi</span>
                    <span>Python</span>
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>HTML/CSS</span>
                </div>
            </div>

            <div class="deep-dive-card">
                <div class="deep-dive-top">
                    <h3>Autonomous Robotics (WRO)</h3>
                    <span class="cv-date">LEGO EV3</span>
                </div>
                <p>
                    Built and programmed autonomous robots with a competitive team for the World Robot Olympiad.
                    Every mission required mechanical stability, reliable sensor calibration, clean control logic,
                    and rapid on-site troubleshooting between runs.
                </p>
                <div class="cv-pills">
                    <span>LEGO EV3</span>
                    <span>Autonomous Logic</span>
                    <span>Sensor Calibration</span>
                    <span>Teamwork</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Transferable Skills Section -->
    <section class="section-panel">
        <div class="section-panel-header">
            <span class="badge">Mindset</span>
            <h2>From Sports to Software Engineering</h2>
            <p>The habits built through years of athletic competition directly shape how I write code and work on projects.</p>
        </div>

        <div class="transfer-grid">
            <div class="transfer-card">
                <h3>Precision &amp; Attention to Detail</h3>
                <p>In 10m Air Rifle shooting, a fraction of a millimeter changes the score. That same eye for detail helps me catch subtle logic bugs and keep code clean.</p>
            </div>
            <div class="transfer-card">
                <h3>Composure Under Pressure</h3>
                <p>Staying calm during championship finals translates directly to meeting tight project deadlines and troubleshooting unexpected issues methodically.</p>
            </div>
            <div class="transfer-card">
                <h3>Collaborative Accountability</h3>
                <p>Nine years of club basketball reinforced how clear communication, trust, and reliable execution elevate an entire development team.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <div class="hobbies-cta">
        <p>Want to talk about sports, robotics, IoT, or web development?</p>
        <div class="cta-actions">
            <a href="contact.php" class="btn">Get in Touch</a>
            <a href="index.php" class="btn btn-outline">Back to CV / Home</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>