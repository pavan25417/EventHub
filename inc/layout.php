<?php
// Shared page shell: one header, one footer and one stylesheet for every page.

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Navigation per role. Each entry: [file, label].
function nav_items(string $role): array
{
    switch ($role) {
        case 'student':
            return [
                ['index2.php', 'Home'],
                ['events.php', 'All events'],
                ['registered_events.php', 'My events'],
                ['clubs.php', 'Clubs'],
                ['profile.php', 'Profile'],
            ];
        case 'club':
            return [
                ['index4.php', 'Dashboard'],
                ['events_list.php', 'Registrations'],
                ['view_contacts.php', 'Messages'],
                ['profile2.php', 'Account'],
            ];
        default:
            return [
                ['index.php', 'Home'],
                ['clubs.php', 'Clubs'],
                ['login.php', 'Log in'],
                ['registration.php', 'Sign up'],
            ];
    }
}

function page_start(string $title, string $role = 'public'): void
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | EventHub</title>
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@600;800&family=Red+Hat+Text:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/site.css">
</head>
<body>
  <header class="top">
    <div class="wrap top-row">
      <a class="brand" href="<?= $role === 'club' ? 'index4.php' : ($role === 'student' ? 'index2.php' : 'index.php') ?>">EventHub</a>
      <nav class="nav" aria-label="Main">
        <?php foreach (nav_items($role) as [$file, $label]): ?>
          <a href="<?= e($file) ?>"<?= $file === $current ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
        <?php if ($role === 'student'): ?>
          <a href="logout.php">Log out</a>
        <?php elseif ($role === 'club'): ?>
          <a href="logout.php?club=1">Log out</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="wrap">
    <?php
}

function page_end(): void
{
    ?>
  </main>
  <footer class="foot">
    <div class="wrap">
      <p>EventHub lists club events at college. Students sign up for events; club heads post them.</p>
      <p><a href="login2.php">Club head login</a></p>
    </div>
  </footer>
</body>
</html>
    <?php
}

// A short message shown at the top of a page after an action.
function notice(?string $text, string $kind = 'ok'): void
{
    if ($text) {
        echo '<p class="notice notice-' . e($kind) . '" role="status">' . e($text) . '</p>';
    }
}

// "2026-03-14" -> ['14', 'Mar', 'Saturday']
function date_parts(string $date): array
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d) {
        return ['', '', $date];
    }
    return [$d->format('j'), $d->format('M'), $d->format('l')];
}

// "16:30:00" -> "4:30 pm"
function nice_time(string $time): string
{
    $t = DateTime::createFromFormat('H:i:s', $time) ?: DateTime::createFromFormat('H:i', $time);
    return $t ? $t->format('g:i a') : $time;
}

// One event as a notice-board row. $action is optional HTML for the right-hand side.
function event_row(array $event, string $action = ''): void
{
    [$day, $month, $weekday] = date_parts($event['event_date'] ?? '');
    ?>
    <article class="event">
      <div class="date-block" aria-hidden="true"><span class="day"><?= e($day) ?></span><span class="month"><?= e($month) ?></span></div>
      <div class="event-body">
        <h3><?= e($event['event_name']) ?></h3>
        <p class="event-meta">
          <?= e($weekday) ?>, <?= e(nice_time($event['event_time'] ?? '')) ?>
          <span class="sep">at</span> <?= e($event['venue']) ?>
          <?php if (!empty($event['club_name'])): ?><span class="club">Posted by <?= e($event['club_name']) ?></span><?php endif; ?>
        </p>
        <p class="event-desc"><?= nl2br(e($event['event_description'])) ?></p>
      </div>
      <?php if ($action): ?><div class="event-action"><?= $action ?></div><?php endif; ?>
    </article>
    <?php
}
