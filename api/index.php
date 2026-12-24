
<?php
declare(strict_types=1);

// Redirect destination
$target = "https://example.com";

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Fast redirect
header("Location: " . $target, true, 302);
exit;
