<?php
$code = file_get_contents('clothing-store/app/Filament/Resources/Combos/Schemas/ComboForm.php');
$lines = explode("\n", $code);
for ($i = 180; $i <= 190; $i++) {
    echo "Line $i: '" . $lines[$i-1] . "'\n";
}