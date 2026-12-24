<?php
declare(strict_types=1);
require __DIR__ . "/includes/storage.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: events.php");
    exit;
}

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header("Location: events.php?msg=notfound");
    exit;
}

$events = loadEvents();
$event = findEvent($events, $id);
if ($event === null) {
    header("Location: events.php?msg=notfound");
    exit;
}

if (!empty($event["poster"])) {
    $posterPath = __DIR__ . "/uploads/" . basename($event["poster"]);
    if (is_file($posterPath)) {
        unlink($posterPath);
    }
}

// Keep every event except the one being deleted
$remaining = array_filter($events, fn (array $ev) => $ev["id"] !== $id);
saveEvents($remaining);

header("Location: events.php?msg=deleted");
exit;