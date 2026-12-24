<?php
declare(strict_types=1);
require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

const CATEGORIES = ["Workshop", "Talk", "Competition", "Social"];

$errors = [];
$old = [
    "title" => "",
    "category" => "",
    "date" => "",
    "place" => "",
    "seats" => "",
    "email" => "",
    "description" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old = [
        "title" => trim((string) ($_POST["title"] ?? "")),
        "category" => trim((string) ($_POST["category"] ?? "")),
        "date" => trim((string) ($_POST["date"] ?? "")),
        "place" => trim((string) ($_POST["place"] ?? "")),
        "seats" => trim((string) ($_POST["seats"] ?? "")),
        "email" => trim((string) ($_POST["email"] ?? "")),
        "description" => trim((string) ($_POST["description"] ?? "")),
    ];

    // Validation
    if (strlen($old["title"]) < 3 || strlen($old["title"]) > 80) {
        $errors["title"] = "Title must be between 3 and 80 characters.";
    }
    if (!in_array($old["category"], CATEGORIES, true)) {
        $errors["category"] = "Please choose a valid category.";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $old["date"])) {
        $errors["date"] = "Date must be in YYYY-MM-DD format.";
    } else {
        [$y, $m, $d] = array_map("intval", explode("-", $old["date"]));
        if (!checkdate($m, $d, $y)) {
            $errors["date"] = "Please enter a real calendar date.";
        }
    }
    if ($old["place"] === "" || strlen($old["place"]) > 80) {
        $errors["place"] = "Place is required (max 80 characters).";
    }
    $seats = filter_var($old["seats"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 1000],
    ]);
    if ($seats === false) {
        $errors["seats"] = "Seats must be a whole number between 1 and 1000.";
    }
    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid contact email.";
    }
    if (strlen($old["description"]) > 400) {
        $errors["description"] = "Description must be 400 characters or fewer.";
    }

    $poster = null;
    if ($errors === [] && isset($_FILES["poster"])) {
        try {
            $poster = handlePosterUpload($_FILES["poster"]);
        } catch (RuntimeException $ex) {
            $errors["poster"] = $ex->getMessage();
        }
    }

    if ($errors === []) {
        $events = loadEvents();
        $events[] = [
            "id" => nextId($events),
            "title" => $old["title"],
            "category" => $old["category"],
            "date" => $old["date"],
            "place" => $old["place"],
            "seats" => $seats,
            "email" => $old["email"],
            "description" => $old["description"],
            "poster" => $poster,
        ];
        if (saveEvents($events)) {
            header("Location: events.php?msg=added");
            exit;
        }
        $errors["form"] = "Could not save the event. Please try again.";
    }
}

$pageTitle = "Add event";
require __DIR__ . "/includes/header.php";
?>
<h2>Add an event</h2>

<?php if (isset($errors["form"])): ?>
  <div class="flash error"><?= e($errors["form"]) ?></div>
<?php endif; ?>

<form class="card" method="post" action="add.php" enctype="multipart/form-data" novalidate>
  <label for="title">Title</label>
  <input id="title" name="title" value="<?= e($old["title"]) ?>">
  <?php if (isset($errors["title"])): ?><p class="error"><?= e($errors["title"]) ?></p><?php endif; ?>

  <label for="category">Category</label>
  <select id="category" name="category">
    <option value="">Choose one...</option>
    <?php foreach (CATEGORIES as $c): ?>
      <option value="<?= e($c) ?>"<?= $old["category"] === $c ? " selected" : "" ?>><?= e($c) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($errors["category"])): ?><p class="error"><?= e($errors["category"]) ?></p><?php endif; ?>

  <label for="date">Date</label>
  <input id="date" name="date" type="date" value="<?= e($old["date"]) ?>">
  <?php if (isset($errors["date"])): ?><p class="error"><?= e($errors["date"]) ?></p><?php endif; ?>

  <label for="place">Place</label>
  <input id="place" name="place" value="<?= e($old["place"]) ?>">
  <?php if (isset($errors["place"])): ?><p class="error"><?= e($errors["place"]) ?></p><?php endif; ?>

  <label for="seats">Seats</label>
  <input id="seats" name="seats" type="number" value="<?= e($old["seats"]) ?>">
  <?php if (isset($errors["seats"])): ?><p class="error"><?= e($errors["seats"]) ?></p><?php endif; ?>

  <label for="email">Contact email</label>
  <input id="email" name="email" type="email" value="<?= e($old["email"]) ?>">
  <?php if (isset($errors["email"])): ?><p class="error"><?= e($errors["email"]) ?></p><?php endif; ?>

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"><?= e($old["description"]) ?></textarea>
  <?php if (isset($errors["description"])): ?><p class="error"><?= e($errors["description"]) ?></p><?php endif; ?>

  <label for="poster">Poster (optional, JPG/PNG/WEBP, max 2 MB)</label>
  <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp">
  <?php if (isset($errors["poster"])): ?><p class="error"><?= e($errors["poster"]) ?></p><?php endif; ?>

  <p><button type="submit">Add event</button> <a href="events.php">Cancel</a></p>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>