<?php
// Since I can't easily render the view without a full request environment, 
// I will verify the FILE CONTENT includes the expected code block.

$file = __DIR__ . '/../views/public/events/show.php';
$content = file_get_contents($file);

if (strpos($content, 'Liabilities & Waivers') !== false && strpos($content, '$event[\'liabilities\']') !== false) {
    echo "Verification Passed: Liabilities section found in show.php.\n";
} else {
    echo "Verification Failed: Liabilities section MISSING.\n";
}
