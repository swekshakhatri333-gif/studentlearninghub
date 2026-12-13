
<?php
require_once 'functions.php';

// Store course information in an array
$featuredCourses = [

    [
        "title" => "Java Programming",
        "description" => "Learn Java fundamentals, OOP concepts, classes and objects.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500",
        "alt" => "Java programming on a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Full Stack Development",
        "description" => "Learn HTML, CSS, JavaScript, PHP and database development.",
        "image" => "images/fullstack.jpg",
        "alt" => "Web development workspace",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Web Development",
        "description" => "Build beautiful and responsive websites using HTML and CSS.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=500",
        "alt" => "Software development code on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Learn SQL, MySQL, database design and data management.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?w=500",
        "alt" => "Computer hardware components",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];

// Get beginner courses using reusable function
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Get course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnNow | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="logo">Learn<span>Now.</span></div>

        <nav>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>

    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">

            <div class="hero-content">

                <h1>Learn Today, Lead Tomorrow.</h1>

                <p>
                    Explore useful study materials, online courses,
                    tutorials and educational resources all in one place.
                </p>

            </div>

            <figure>

                <img src="images/web.jpg"
                     alt="Books arranged on a library shelf">

                <figcaption>
                    Your journey to knowledge starts here.
                </figcaption>

            </figure>

        </section>


        <!-- COURSE SECTION -->
        <section class="courses" id="courses">

            <h2>Explore Learning Categories</h2>

            <p class="section-intro">
                Choose a subject and start improving your knowledge.
            </p>

            <div class="course-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <span class="course-level">
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </span>

                        <span class="course-length">
                            <?= htmlspecialchars($course["category"]["Length"]) ?>
                        </span>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- BEGINNER COURSES SECTION -->
        <section class="beginner-section">

            <h2>Beginner Courses</h2>

            <p class="section-intro">
                Start learning with these beginner-friendly courses.
            </p>

            <div class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <span class="course-level">
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </span>

                        <span class="course-length">
                            <?= htmlspecialchars($course["category"]["Length"]) ?>
                        </span>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- COURSE AT A GLANCE -->
        <section class="glance-section">

            <h2>Course at a Glance</h2>

            <ul class="summary-list">

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= htmlspecialchars($summary) ?></li>

                <?php endforeach; ?>

            </ul>

            <p class="total-weeks">
                Total study time:
                <?= $totalWeeks ?> weeks
            </p>

        </section>


        <!-- RESOURCES SECTION -->
        <section class="resources" id="resources">

            <h2>Study Resources</h2>

            <div class="resource-grid">

                <article class="resource-card">

                    <h3>Study Notes</h3>

                    <p>Access organized notes for different subjects.</p>

                </article>

                <article class="resource-card">

                    <h3>Coding Tutorials</h3>

                    <p>Learn programming through practical tutorials.</p>

                </article>

                <article class="resource-card">

                    <h3>Online Courses</h3>

                    <p>Explore free courses and improve your skills.</p>

                </article>

                <article class="resource-card">

                    <h3>Practice Tests</h3>

                    <p>Test your knowledge and prepare for examinations.</p>

                </article>

            </div>

        </section>


        <!-- MEDIA SECTION -->
        <section class="media-section" id="media">

            <h2>Multimedia Learning</h2>

            <div class="media-grid">

                <article class="media-card">

                    <h3>Video Learning</h3>

                    <p>
                        Watch educational videos to understand topics visually.
                    </p>

                    <video controls width="100%">
                        
                            <source src="videos/workshop1vid.mp4" type="video/mp4">


                    </video>

                </article>


                <article class="media-card">

                    <h3>Audio Learning</h3>

                    <p>
                        Listen to educational lessons and audio materials.
                    </p>

                    <audio controls>

                        <source src="https://sfxmint.com/dl/office-keyboard-76.mp3">

                    </audio>

                </article>

            </div>

        </section>


        <!-- ABOUT SECTION -->
        <section class="information" id="about">

            <div class="about-content">

                <h2>Why LearnNow?</h2>

                <p>
                    LearnNow is designed to make learning easier and
                    more accessible for students. It brings educational
                    materials, tutorials and multimedia resources
                    together in one platform.
                </p>

                <h3>What You Can Do</h3>

                <ul>

                    <li>Explore different subjects.</li>
                    <li>Access online study materials.</li>
                    <li>Watch educational videos.</li>
                    <li>Listen to audio lessons.</li>
                    <li>Improve your academic skills.</li>

                </ul>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div>

            <h2>LearnNow.</h2>

            <p>
                Making learning simple, accessible and enjoyable.
            </p>

        </div>

    </footer>

</body>

</html>
