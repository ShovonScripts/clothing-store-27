<?php
$file = 'clothing-store/app/Filament/Resources/Offers/Schemas/OfferForm.php';
$content = file_get_contents($file);
echo "File size: " . strlen($content) . " bytes\n";
echo "First 100 bytes: " . bin2hex(substr($content, 0, 100)) . "\n";
echo "Last 100 bytes: " . bin2hex(substr($content, -100)) . "\n";

// Check for BOM
if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
    echo "Has UTF-8 BOM\n";
} else {
    echo "No BOM\n";
}

// Check line endings
if (strpos($content, "\r\n") !== false) {
    echo "Has CRLF line endings\n";
} elseif (strpos($content, "\n") !== false) {
    echo "Has LF line endings\n";
}