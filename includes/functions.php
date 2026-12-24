<?php
declare(strict_types=1);

date_default_timezone_set("Asia/Karachi");

/** Escape text for safe output inside HTML. Use it on EVERY value you print. */
function e(?string $text): string
{
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

/** Send the browser to another page and stop the script. */
function redirect(string $url): never
{
    header("Location: " . $url);
    exit;
}

/** "2027-01-12" becomes "12 Jan 2027". Returns the input when it is not a valid date. */
function formatDate(string $iso): string
{
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $iso);
    return $date && $date->format("Y-m-d") === $iso ? $date->format("d M Y") : $iso;
}

/**
 * Validate and store an uploaded poster image (Task 6).
 * Returns the saved filename (e.g. "poster_abc123.jpg") or null if no file was sent.
 * Throws RuntimeException with a user-friendly message on invalid uploads.
 */
function handlePosterUpload(array $file): ?string
{
    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload failed. Please try again.");
    }
    if ($file["size"] > 2 * 1024 * 1024) {
        throw new RuntimeException("Poster must be 2 MB or smaller.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException("Only JPG, PNG, or WEBP images are allowed.");
    }

    $uploadDir = __DIR__ . "/../uploads";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = "poster_" . bin2hex(random_bytes(8)) . "." . $allowed[$mime];
    $destination = $uploadDir . "/" . $filename;

    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        throw new RuntimeException("Could not save the uploaded poster.");
    }
    return $filename;
}