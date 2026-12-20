<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT resource_id, course_id, resource_type, title, target_anchor, cta_label, media_url
     FROM learning_resources
     ORDER BY resource_id DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnSphere | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div>
      <h1>LearningSphere</h1>
    </div>
    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="#modules">Home</a></li>
        <li><a href="add.php">Add Resource</a></li>
        <li><a href="#multimedia">Lab</a></li>
        <li><a href="#schedule">Schedule</a></li>
      </ul>
    </nav>
  </header>

  <hr>

  <div>
    <h2>Empowering Your Academic Journey with Open Study Resources</h2>
    <p>Access curated lecture notes, interactive video tutorials, recorded audio seminars, and weekly workshop materials all in one centralized student portal.</p>
    <a href="#modules">Explore Course Modules</a>
  </div>

  <hr>

  <div class="content-layout">

    <main>

      <section id="modules">
        <h2>Learning Resources</h2>
        <p>Browse active study resources stored in the database.</p>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
          <?php $id = (int) $row['resource_id']; ?>
          <article>
            <?php if (!empty($row['media_url'])): ?>
              <img src="uploads/<?= rawurlencode($row['media_url']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" width="400">
            <?php endif; ?>
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p>
              <strong>Type:</strong> <?= htmlspecialchars($row['resource_type'] ?? '') ?>
              <?php if ($row['course_id'] !== null): ?>
                | <strong>Course ID:</strong> <?= (int) $row['course_id'] ?>
              <?php endif; ?>
            </p>
            <?php if (!empty($row['target_anchor'])): ?>
              <a href="<?= htmlspecialchars($row['target_anchor']) ?>">
                <?= htmlspecialchars($row['cta_label'] ?: 'Open') ?>
              </a>
            <?php endif; ?>
            <p>
              <a href="edit.php?id=<?= $id ?>">Edit</a>
              <a href="delete.php?id=<?= $id ?>">Delete</a>
            </p>
          </article>
        <?php endforeach; ?>
      </section>

      <hr>

      <section id="multimedia">
        <h2>Multimedia Learning Lab</h2>
        <p>Visual diagrams, recorded lecture demonstrations, and audio revision podcasts to reinforce key concepts.</p>

        <figure>
          <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80" alt="Responsive web design wireframes displayed across desktop and mobile screens" width="500">
          <figcaption>Figure 1: Responsive layout adaptation comparing multi-column desktop grids with stacked mobile viewports.</figcaption>
        </figure>

        <figure>
          <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80" alt="Laptop displaying code" width="500">
          <figcaption>Figure 2: Code editor view supporting front-end and back-end development exercises.</figcaption>
        </figure>

        <figure>
          <img src="https://upload.wikimedia.org/wikipedia/en/4/4d/Shrek_%28character%29.png" alt="Shrek smiling in his brown vest" width="500">
          <figcaption>Figure 3: Swamp-approved coding mascot keeping watch over your HTML &amp; CSS layers.</figcaption>
        </figure>

        <div>
          <h3>Video Tutorial: HTML5 &amp; CSS Essentials</h3>
          <p>Watch a quick walkthrough on structuring responsive containers using semantic HTML5.</p>
          <video controls width="400" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80">
            <source src="https://archive.org/download/Rick_Astley_Never_Gonna_Give_You_Up/Rick_Astley_Never_Gonna_Give_You_Up.mp4" type="video/mp4">
            Your browser does not support the HTML5 video tag.
          </video>
        </div>

        <div>
          <h3>Audio Lecture: Git Branching &amp; Deployment Tips</h3>
          <p>Listen to the 3-minute audio summary covering Git commits and SCP server uploads.</p>
          <audio controls>
            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
            Your browser does not support the HTML5 audio element.
          </audio>
        </div>
      </section>

    </main>

    <aside id="schedule">
      <h3>Weekly Lab Schedule</h3>
      <p>Attend your assigned practical sessions in the computing labs:</p>
      <ul>
        <li>Sunday: Web Development Workshop (10:00 AM - 12:00 PM)</li>
        <li>Monday: Algorithms &amp; Data Structures Lab (1:00 PM - 3:00 PM)</li>
        <li>Wednesday: Database Systems Practical (11:00 AM - 1:00 PM)</li>
        <li>Friday: Cyber Security &amp; Git Review (2:00 PM - 4:00 PM)</li>
      </ul>
    </aside>

  </div>

  <footer>
    <p>&copy; 2026 LearnSphere Student Learning Resource Platform. Built with Semantic HTML5 &amp; PHP.</p>
  </footer>

</body>
</html>