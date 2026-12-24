<?php
declare(strict_types=1);
require __DIR__ . "/../includes/storage.php";

header("Content-Type: application/json; charset=utf-8");

$events = loadEvents();

$category = trim((string) ($_GET["category"] ?? ""));
$q = trim((string) ($_GET["q"] ?? ""));

$filtered = array_filter($events, function (array $ev) use ($category, $q): bool {
    if ($category !== "" && $ev["category"] !== $category) {
        return false;
    }
    if ($q !== "" && stripos($ev["title"] . " " . $ev["place"], $q) === false) {
        return false;
    }
    return true;
});

usort($filtered, fn (array $a, array $b) => $a["date"] <=> $b["date"]);

// Return clean JSON list (array_values removes gaps left by array_filter)
echo json_encode(array_values($filtered), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);