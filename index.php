
<?php
require_once 'functions.php';
require_once 'functions.php';

// Course information stored in a PHP array
$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create beautiful and responsive websites.",
        "image" => "",
        "alt" => "Web Development course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming basics and develop problem-solving skills using Python.",
        "image" => "",
        "alt" => "Programming course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Computer Networking",
        "description" => "Understand computer networks, IP addresses and network communication.",
        "image" => "",
        "alt" => "Computer Networking course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

// Using the functions from functions.php
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub - Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Website Header -->
    <header>
        <div class="logo">
            <h1>StudyHub</h1>
            <p>Your Learning Journey Starts Here</p>
        </div>

        <!-- Navigation Menu -->
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <main>

        <!-- Home Section -->
        <section id="home" class="welcome">

            <h2>Welcome to StudyHub</h2>

            <p>
                Welcome to StudyHub, your online learning platform.
                Explore useful courses, study materials and educational
                resources to improve your knowledge and skills.
            </p>

            <a href="#courses" class="btn">Explore Courses</a>

        </section>

        <!-- Courses Section -->
        <section id="courses" class="courses">

            <h2>Our Popular Courses</h2>

            <p>Explore our learning courses and improve your skills.</p>

            <div class="course-container">

                <!-- Display courses using foreach -->
                <?php foreach ($courses as $course): ?>

                    <article class="course-card">

                        <h3>
                            <?= htmlspecialchars($course["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course["description"]) ?>
                        </p>

                        <p>
                            Level:
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </p>

                        <p>
                            Duration:
                            <?= htmlspecialchars($course["category"]["Length"]) ?>
                        </p>

                        <a href="https://www.w3schools.com/">
                            Learn More
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Beginner Courses Section -->
        <section id="beginner" class="courses">

            <h2>Beginner Courses</h2>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <h3>
                            <?= htmlspecialchars($course["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course["description"]) ?>
                        </p>

                        <p>
                            Duration:
                            <?= htmlspecialchars($course["category"]["Length"]) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Course Summary Section -->
        <section id="summary">

            <h2>Course Summary</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>
            </ul>

            <h3>Total Study Time</h3>

            <p>
                Total course duration:
                <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
            </p>

        </section>

        <!-- Learning Resources Section -->
        <section id="resources" class="resources">

            <h2>Learning Resources</h2>

            <p>
                Find useful study materials to help you
                understand different subjects.
            </p>

            <div class="resource-container">

                <article class="resource-card">
                    <h3>HTML Notes</h3>
                    <p>
                        Learn the basics of HTML and how to
                        create website structures.
                    </p>
                    <a href="https://www.w3schools.com/html/">
                        Read More
                    </a>
                </article>

                <article class="resource-card">
                    <h3>CSS Notes</h3>
                    <p>
                        Understand CSS styling, colors,
                        layouts and responsive design.
                    </p>
                    <a href="https://www.w3schools.com/css/">
                        Read More
                    </a>
                </article>

                <article class="resource-card">
                    <h3>Python Tutorials</h3>
                    <p>
                        Explore Python programming and
                        learn basic coding concepts.
                    </p>
                    <a href="https://www.w3schools.com/python/">
                        Read More
                    </a>
                </article>

            </div>

        </section>

        <!-- Sidebar -->
        <aside class="sidebar">

            <h2>Student Information</h2>

            <section>
                <h3>Latest Announcements</h3>
                <ul>
                    <li>New study materials are available.</li>
                    <li>Check your upcoming assignments.</li>
                    <li>Prepare for your next workshop.</li>
                </ul>
            </section>

            <section>
                <h3>Study Tips</h3>
                <ul>
                    <li>Study a little every day.</li>
                    <li>Take notes during lessons.</li>
                    <li>Practice coding regularly.</li>
                </ul>
            </section>

            <section>
                <h3>Useful Website</h3>
                <p>
                    Visit
                    <a href="https://www.w3schools.com/">
                        W3Schools
                    </a>
                    to learn programming.
                </p>
            </section>

        </aside>

        <!-- Media Section -->
        <section id="media" class="media">

            <h2>Learning Media</h2>

            <p>
                Explore educational images, videos and audio
                materials to support your learning.
            </p>

            <!-- Educational Images -->
            <div class="image-container">

                <figure>
                    <img
                        src="https://placehold.co/400x250/2563eb/ffffff?text=Web+Development"
                        alt="Web development learning">

                    <figcaption>
                        Learn website development.
                    </figcaption>
                </figure>

                <figure>
                    <img
                        src="https://placehold.co/400x250/16865b/ffffff?text=Programming"
                        alt="Programming education">

                    <figcaption>
                        Improve your programming skills.
                    </figcaption>
                </figure>

            </div>

            <!-- Educational Video -->
            <h3>Learning Video</h3>

            <video width="400" controls>
                <source src="media/learning-video.mp4" type="video/mp4">
                Your browser does not support video.
            </video>

            <!-- Educational Audio -->
            <h3>Learning Audio</h3>

            <audio controls>
                <source src="media/learning-audio.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </section>

    </main>

    <!-- Website Footer -->
    <footer id="contact">

        <h2>Contact StudyHub</h2>

        <p>Email: studyhub@example.com</p>

        <p>Student Learning Resource Platform</p>

        <p>
            &copy; 2026 StudyHub. All Rights Reserved.
        </p>

    </footer>

</body>
</html>
