<?php
$announcement = Tools::getAnnouncement($number_type);
$notice_text  = trim(html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>/i', "\n", (string) $announcement)), ENT_QUOTES, 'UTF-8'));
$notice_title = trim(strtok($notice_text, "\n"));

$cards = [
    ['fa-users', 'Clinical Case Bank', 'Practise a wide range of clinical cases.', site_url('scenario-practice')],
    ['fa-laptop', 'Recorded Lectures', 'Access high-yield lectures to strengthen your knowledge.', 'https://geniusclass.co.uk/candidate/courses/12/classrooms'],
    ['fa-pencil-square-o', 'Mock Exams', 'Experience realistic mock exams.', site_url('exams')],
    ['fa-signal', 'Mock Results', 'View your mock exam results and track your progress.', site_url('results')],
    ['fa-book', 'My Courses', 'View and manage your booked courses.', site_url('booking')],
    ['fa-calendar', 'Book a Course', 'Browse and book a course at your convenience.', site_url('book-course')],
];
?>
<h1 class="ep-title">Dashboard</h1>

<section class="ep-welcome">
    <svg viewBox="0 0 1150 176" preserveAspectRatio="none" aria-hidden="true">
        <defs><linearGradient id="ep-wave" x1="0" x2="1"><stop offset="0" style="stop-color:var(--theme-lavender-3)"/><stop offset="1" style="stop-color:color-mix(in srgb, var(--theme-magenta-light) 35%, white)"/></linearGradient></defs>
        <path d="M520 176C700 150 650 0 790 0H1150V176Z" fill="url(#ep-wave)"/>
    </svg>
    <div>
        <div class="ep-welcome-to">Welcome to</div>
        <div class="ep-welcome-name">ePRAP <span><?= html_escape(getStudentLastName()); ?></span> <small class="ep-student-id">SID: <?= showStudentID(); ?></small></div>
        <div class="ep-welcome-sub">Continue your preparation with ePRAP.</div>
    </div>
</section>

<?php if ($notice_text !== ''): ?>
<details class="ep-notice">
    <summary><i class="fa fa-bullhorn" aria-hidden="true"></i><span><?= html_escape($notice_title); ?></span><i class="fa fa-angle-down" aria-hidden="true"></i></summary>
    <?= $announcement; ?>
</details>
<?php endif; ?>

<section class="ep-cards">
    <?php foreach ($cards as list($icon, $title, $text, $url)): ?>
    <article class="ep-card">
        <div class="ep-card-ico"><i class="fa <?= $icon; ?>" aria-hidden="true"></i></div>
        <h2><?= $title; ?></h2>
        <p><?= $text; ?></p>
        <a class="ep-btn" href="<?= $url; ?>" aria-label="View <?= $title; ?>"<?= strpos($url, 'https://geniusclass') === 0 ? ' target="_blank" rel="noopener"' : ''; ?>>View <i class="fa fa-angle-right" aria-hidden="true"></i></a>
    </article>
    <?php endforeach; ?>
</section>
