 

 <div class="container">

  <main>
    <section id="courses">
      <h2>Our Courses</h2>
      <p>Pick a course and start learning at your own pace.</p>

      <div class="card-group">
        <?php 
        foreach ($featuredCourses as $course):?>
        <!-- This one card design is repeated for each course -->
          <article class="card">
          <img src="<?=$course["image"]?>" alt="<?=$course["alt"]?>">
          <h3><?=$course["title"]?></h3>
          <p><?= $course["description"] ?></p>
          <span><?=$course["category"]["Level"]?> . <?=$course["category"]["Length"]?></span>
          <a href="<?= $course["link"]?>" target="_blank">Start learning</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>



<!-- Beginner Courses Section -->
<section id ="beginner">
  <h2>Beginner Courses</h2>
  <div class="card-group">
    <?php foreach($beginnerCourses as $course): ?>
    <article class="card">
      <img src="<?= $course["image"] ?>" alt= "<?= $course["alt"]?>">
      <h3><?=$course["title"]?></h3>
      <p><?=$course["description"]?> </p>
      <span><?= $course["category"]["Level"]?> . <?= $course["category"] ["Length"] ?> </span>
      <a href="<?= $course ["link"]?>" target="_blank">Start learning</a>
    </article>
  <?php endforeach; ?>
  </div>
</section>


<!-- Course at glance Section -->
<section id = "glance">
  <h2>Course at a Glance </h2>
  <ul>
    <?php foreach ($courseSummaries as $summary): ?>
      <li><?= $summary ?></li>
      <?php endforeach; ?>
  </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks)?></strong></p>
</section>


<!-- Tutorial Section -->
    <section id="tutorials">
      <h2>Tutorials</h2>
      <p>Follow these steps to build your first website:</p>
      <ol>
        <li>Install a code editor like VS Code.</li>
        <li>Create a file called index.html.</li>
        <li>Create a file called style.css.</li>
        <li>Create a folder named images.</li>
        <li>Create a folder named videos.</li>
        <li>Create a folder named audio.</li>
      </ol>
    </section>


<!-- Resources Sections -->
    <section id="resources">
      <h2>Learning Resources</h2>
      <div class="resource-grid">
        <article class="resource">
          <h3>MDN Web Docs</h3>
          <p>The best official guide for HTML and CSS.</p>
          <a href="https://developer.mozilla.org" target="_blank">Visit MDN</a>
        </article>
        <article class="resource">
          <h3>W3schools</h3>
          <p>Simple tutorials with try-it-yourself examples.</p>
          <a href="https://www.w3schools.com" target="_blank">Visit W3School</a>
        </article>
        <article class="resource">
          <h3>FreeCodeCamp</h3>
          <p>FreeCodeCamp will help you to learn coding.</p>
          <a href="https://www.freecodecamp.org" target="_blank">Visit FreeCodeCamp</a>
        </article>
      </div>
    </section>


<!-- Media Sections -->
    <section id="media">
      <h2>Video and Audio lesson</h2>
      <figure>
        <img src="images/study.jpg" alt="Students studying together">
        <figcaption>Group study helps you to learn faster</figcaption>
      </figure>
      <h3>Watch: Intro to Web Development</h3>
      <video controls width="100%">
        <source src="videos/lesson.mp4"  type="video/mp4">
          Your browser does not support video.
      </video>
      <h3>Listen: Study Tips</h3>
      <audio controls>
        <source src="audio/podcast.mp3" type="audio/mpeg">
          Your browser does not support audio.
      </audio>
    </section>

    <section id="about">
      <h2>About us</h2>
      <p>Gurung Academy is a free learning platform made by student,for student.</p>
    </section>
  </main>
  <aside>
    <h2>Announcements</h2>
    <ul>
      <?php foreach ($announcements as $notes): ?>
        <li><?=$notes ?></li>
        <?php endforeach; ?>
    </ul>
  </aside>
</div>