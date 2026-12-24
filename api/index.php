
<?php

$target = "https://example.com";

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Location: " . $target, true, 302);
exit;

