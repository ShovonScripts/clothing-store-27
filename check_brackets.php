<?php
$code = file_get_contents('clothing-store/app/Filament/Resources/Combos/Schemas/ComboForm.php');
$brackets = 0;
$parens = 0;
$braces = 0;
$inString = false;
$stringChar = '';
$escape = false;
$line = 1;

for ($i = 0; $i < strlen($code); $i++) {
    $c = $code[$i];
    
    if ($c === "\n") {
        $line++;
    }
    
    if ($inString) {
        if ($escape) {
            $escape = false;
        } elseif ($c === '\\') {
            $escape = true;
        } elseif ($c === $stringChar) {
            $inString = false;
        }
        continue;
    }
    
    if ($c === '"' || $c === "'") {
        $inString = true;
        $stringChar = $c;
        continue;
    }
    
    if ($c === '(') $parens++;
    elseif ($c === ')') $parens--;
    elseif ($c === '[') $brackets++;
    elseif ($c === ']') $brackets--;
    elseif ($c === '{') $braces++;
    elseif ($c === '}') $braces--;
    
    if ($parens < 0 || $brackets < 0 || $braces < 0) {
        echo "ERROR at position $i (line $line): parens=$parens, brackets=$brackets, braces=$braces\n";
        echo "Context: " . substr($code, max(0, $i-50), 100) . "\n";
        break;
    }
}

echo "Final: parens=$parens, brackets=$brackets, braces=$braces\n";