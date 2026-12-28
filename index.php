
<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT
        courses.course_id,
        courses.course_name,
        courses.description,
        courses.image_url,
        courses.image_alt,
        courses.duration_weeks,
        course_levels.level_name
     FROM courses
     INNER JOIN course_levels
        ON courses.level_id = course_levels.level_id
     ORDER BY courses.course_id DESC'
);

$stmt->execute();
$featuredCourses = $stmt->fetchAll();

$beginnerCourses = [];
$courseSummaries = [];
$totalWeeks = 0;

foreach ($featuredCourses as $course) {
    if ($course['level_name'] === 'Beginner') {
        $beginnerCourses[] = $course;
    }

    $courseSummaries[] = $course['course_name'] . ' - ' . $course['level_name'];

    $totalWeeks += (int) $course['duration_weeks'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Remontada | Student Learning Resources</title>
<style>
  :root {
    --navy: #12213f;
    --orange: #f4701c;
    --cream: #fff6ee;
    --ink: #263043;
    --muted: #667085;
    --line: #e3e7ef;
  }
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: Arial, "Segoe UI", sans-serif;
    color: var(--ink);
    background: #f5f7fb;
    line-height: 1.6;
  }
  img, video { max-width: 100%; display: block; }
  a { color: #c8530a; }
  h1, h2, h3 { color: var(--navy); line-height: 1.25; }
  section { scroll-margin-top: 70px; }

  /* ---------- Header (Flexbox) ---------- */
  header {
    background: var(--navy);
    color: white;
    padding: 1rem 5%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .brand { display: flex; align-items: center; gap: .7rem; }
  .brand span {
    background: var(--orange);
    width: 42px; height: 42px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 10px;
    font-size: 1.5rem; font-weight: bold;
  }
  .brand h1 { color: white; margin: 0; font-size: 1.5rem; }
  .brand p { margin: 0; font-size: .8rem; color: #cbd5ee; }
  .header-tag { font-size: .85rem; color: #cbd5ee; }

  /* ---------- Navigation (Flexbox) ---------- */
  nav {
    background: white;
    border-bottom: 3px solid var(--orange);
    padding: 0 5%;
  }
  nav ul {
    list-style: none;
    margin: 0; padding: 0;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: .3rem;
  }
  nav a {
    display: block;
    padding: .8rem 1rem;
    color: var(--navy);
    font-weight: bold;
    font-size: .9rem;
    text-decoration: none;
  }
  nav a:hover { color: #c8530a; background: var(--cream); }

  /* ---------- Hero ---------- */
  .hero {
    background: var(--cream);
    padding: 2rem 5%;
    display: flex;
    flex-direction: row;
    align-items: center;
    flex-wrap: wrap;
    gap: 2rem;
  }
  .hero-text { flex: 1 1 320px; }
  .hero-text h2 { font-size: 2rem; margin: 0 0 .5rem; }
  .hero-text p { max-width: 50ch; }
  .hero img {
    flex: 1 1 300px;
    height: 230px;
    object-fit: cover;
    border-radius: 12px;
  }

  /* ---------- Main layout (Grid) ---------- */
  .container {
    max-width: 1100px;
    margin: 2rem auto;
    padding: 0 5%;
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 1.5rem;
    align-items: start;
  }
  main { display: flex; flex-direction: column; gap: 1.5rem; }
  .card {
    background: white;
    padding: 1.2rem;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(18,33,63,.08);
  }
  .card h2 { font-size: 1.3rem; margin-top: 0; border-bottom: 2px solid var(--line); padding-bottom: .4rem; }
  .card p { margin-top: 0; }

  /* ---------- Courses (Grid) ---------- */
  .courses {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }
  .course {
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
    transition: transform .2s;
  }
  .course:hover { transform: translateY(-4px); }
  .course img { width: 100%; height: 120px; object-fit: cover; }
  .course div { padding: .7rem; }
  .course h3 { font-size: 1rem; margin: 0 0 .3rem; }
  .course p { font-size: .85rem; color: var(--muted); margin: 0; }
  .course small { display: block; margin-top: .4rem; color: var(--muted); }

  /* ---------- Figure / video ---------- */
  figure { margin: 0; }
  video { width: 100%; border-radius: 8px; background: #000; }
  figcaption { font-size: .85rem; color: var(--muted); margin-top: .4rem; }

  /* ---------- Notes list (Flexbox) ---------- */
  .notes { list-style: none; margin: 0; padding: 0; }
  .notes li {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: .5rem;
    padding: .6rem 0;
    border-bottom: 1px solid var(--line);
  }
  .notes li:last-child { border-bottom: none; }
  .notes small { color: var(--muted); }

  /* ---------- Audio ---------- */
  .audio-box { display: flex; flex-direction: row; flex-wrap: wrap; gap: 1rem; align-items: center; }
  .audio-box img { width: 150px; height: 110px; object-fit: cover; border-radius: 8px; }
  .audio-box > div { flex: 1 1 220px; }
  audio { width: 100%; margin-top: .5rem; }

  /* ---------- Sidebar ---------- */
  aside { display: flex; flex-direction: column; gap: 1.2rem; }
  aside section {
    background: white;
    border-left: 4px solid var(--orange);
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 3px 12px rgba(18,33,63,.08);
  }
  aside h3 { font-size: 1rem; margin: 0 0 .5rem; }
  aside ul { margin: 0; padding-left: 1.1rem; font-size: .9rem; }
  aside li { margin-bottom: .5rem; }

  /* ---------- Footer (Grid) ---------- */
  footer { background: var(--navy); color: #cbd5ee; }
  .footer-grid {
    max-width: 1100px;
    margin: auto;
    padding: 1.5rem 5%;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 1.5rem;
  }
  footer h3 { color: white; font-size: 1rem; }
  footer ul { list-style: none; padding: 0; margin: 0; font-size: .9rem; }
  footer a { color: #ffb27a; }
  .copyright { text-align: center; padding: .7rem; font-size: .8rem; border-top: 1px solid rgba(255,255,255,.15); }

  /* ---------- Tablet ---------- */
  @media (max-width: 900px) {
    .container { grid-template-columns: 1fr; }
    aside { flex-direction: row; flex-wrap: wrap; }
    aside section { flex: 1 1 220px; }
    .courses { grid-template-columns: repeat(2, 1fr); }
  }

  /* ---------- Mobile ---------- */
  @media (max-width: 600px) {
    header { flex-direction: column; align-items: flex-start; }
    nav ul { flex-direction: column; align-items: stretch; }
    nav a { border-bottom: 1px solid var(--line); }
    .hero { flex-direction: column; padding: 1.5rem 5%; }
    .hero-text h2 { font-size: 1.6rem; }
    .hero img { width: 100%; height: 180px; }
    .courses { grid-template-columns: 1fr; }
    aside { flex-direction: column; }
    .footer-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<header>
  <div class="brand">
    <span aria-hidden="true">R</span>
    <div>
      <h1>Remontada</h1>
      <p>Student Learning Resources</p>
    </div>
  </div>
  <p class="header-tag">Your comeback starts here</p>
</header>

<nav aria-label="Main navigation">
  <ul>
    <li><a href="#home">Home</a></li>
    <li><a href="#courses">Courses</a></li>
<li><a href="add.php">Add Course</a></li>
    <li><a href="#video">Video Lesson</a></li>
    <li><a href="#notes">Study Notes</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<section class="hero" id="home">
  <div class="hero-text">
    <h2>Learn today, lead tomorrow.</h2>
    <p>Remontada brings free notes, short courses and multimedia lessons together so you can study at your own pace.</p>
  </div>
  <img src="https://images.pexels.com/photos/16420457/pexels-photo-16420457.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200" alt="Students studying together in a library">
</section>

<div class="container">

  <main>

    <section class="card" id="courses">
      <h2>Featured Courses</h2>
      <div class="courses">
        <?php if (!$featuredCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <?php foreach ($featuredCourses as $course): ?>
          <article class="course">
            <?php if (!empty($course['image_url'])): ?>
              <img src="<?= htmlspecialchars($course['image_url']) ?>" alt="<?= htmlspecialchars($course['image_alt'] ?? '') ?>">
            <?php endif; ?>
            <div>
              <h3><?= htmlspecialchars($course['course_name']) ?></h3>
              <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
              <small><?= htmlspecialchars($course['level_name']) ?> · <?= (int) $course['duration_weeks'] ?> weeks</small>
              <small><a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a> |
              <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a></small>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="card">
      <h2>Beginner Courses</h2>
      <div class="courses">
        <?php if (!$beginnerCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <?php foreach ($beginnerCourses as $course): ?>
          <article class="course">
            <?php if (!empty($course['image_url'])): ?>
              <img src="<?= htmlspecialchars($course['image_url']) ?>" alt="<?= htmlspecialchars($course['image_alt'] ?? '') ?>">
            <?php endif; ?>
            <div>
              <h3><?= htmlspecialchars($course['course_name']) ?></h3>
              <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
              <small><?= htmlspecialchars($course['level_name']) ?> · <?= (int) $course['duration_weeks'] ?> weeks</small>
              <small><a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a> |
              <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a></small>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="card">
      <h2>Course at a glance</h2>
      <ul>
        <?php foreach ($featuredCourses as $course): ?>
          <li><?= htmlspecialchars($course['course_name']) ?> - <?= htmlspecialchars($course['level_name']) ?></li>
        <?php endforeach; ?>
      </ul>
      <p><strong>Total study time: <?= (int) $totalWeeks ?> weeks</strong></p>
    </section>

    <section class="card" id="video">
      <h2>Video Lesson</h2>
      <figure>
        <video controls preload="metadata" poster="https://images.pexels.com/videos/4487962/at-home-child-computer-education-4487962.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=630&w=1200">
          <source src="https://videos.pexels.com/video-files/4487962/4487962-hd_1920_1080_25fps.mp4" type="video/mp4">
          Your browser does not support HTML5 video.
        </video>
        <figcaption>Study skills: taking better notes in class.</figcaption>
      </figure>
    </section>

    <section class="card" id="notes">
      <h2>Downloadable Notes</h2>
      <ul class="notes">
        <li><span><strong>HTML &amp; CSS Cheat Sheet</strong></span><small>PDF &middot; 2 pages</small><a href="#notes">Download</a></li>
        <li><span><strong>Algebra Formula Sheet</strong></span><small>PDF &middot; 1 page</small><a href="#notes">Download</a></li>
        <li><span><strong>Essay Planning Template</strong></span><small>DOC &middot; 1 page</small><a href="#notes">Download</a></li>
      </ul>
    </section>

    <section class="card">
      <h2>Study Podcast</h2>
      <div class="audio-box">
        <img src="https://images.pexels.com/photos/8199558/pexels-photo-8199558.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200" alt="Students discussing a topic in the library">
        <div>
          <p><strong>Episode 4: Beating Exam Stress</strong><br>Simple tips to plan revision and stay calm.</p>
          <audio controls preload="none">
            <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
            Your browser does not support HTML5 audio.
          </audio>
        </div>
      </div>
    </section>

  </main>

  <aside>
    <section>
      <h3>Announcements</h3>
      <ul>
        <li>New revision videos added this week.</li>
        <li>Library open late during exam term.</li>
      </ul>
    </section>
    <section>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#courses">Course list</a></li>
        <li><a href="#notes">Past papers</a></li>
        <li><a href="#contact">Ask a tutor</a></li>
      </ul>
    </section>
  </aside>

</div>

<footer id="contact">
  <div class="footer-grid">
    <section>
      <h3>Remontada</h3>
      <p>A simple place for students to find learning resources.</p>
    </section>
    <nav aria-label="Footer navigation">
      <h3>Explore</h3>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#video">Videos</a></li>
        <li><a href="#notes">Notes</a></li>
      </ul>
    </nav>
    <section>
      <h3>Contact</h3>
      <address>
        <a href="mailto:hello@remontada.edu">hello@remontada.edu</a>
      </address>
    </section>
  </div>
  <p class="copyright">&copy; 2026 Remontada</p>
</footer>

</body>
</html>
