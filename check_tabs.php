<?php
$code = file_get_contents('clothing-store/app/Filament/Resources/Combos/Schemas/ComboForm.php');
$lines = explode("\n", $code);

$inTabs = false;
$tabCount = 0;
$braceLevel = 0;
$bracketLevel = 0;
$parenLevel = 0;

for ($i = 0; $i < count($lines); $i++) {
    $line = $lines[$i];
    $lineNum = $i + 1;
    
    // Count brackets/parens/braces in this line (simplified)
    for ($j = 0; $j < strlen($line); $j++) {
        $c = $line[$j];
        if ($c === '(') $parenLevel++;
        elseif ($c === ')') $parenLevel--;
        elseif ($c === '[') $bracketLevel++;
        elseif ($c === ']') $bracketLevel--;
        elseif ($c === '{') $braces++;
        elseif ($c === '}') $braces--;
    }
    
    // Detect tab starts
    if (strpos($line, 'Tab::make') !== false) {
        $tabCount++;
        echo "Tab $tabCount starts at line $lineNum\n";
    }
    
    // Detect tab endings (look for ']),' pattern)
    if (preg_match('/\s*\]\),\s*$/', $line)) {
        echo "Tab ends at line $lineNum (brackets=$bracketLevel, parens=$parenLevel)\n";
    }
    
    // Detect final closing
    if (preg_match('/\s*\]\);/', $line)) {
        echo "Final close at line $lineNum (brackets=$bracketLevel, parens=$parenLevel)\n";
    }
}

echo "\nFinal: parens=$parenLevel, brackets=$bracketLevel, braces=$braces\n";