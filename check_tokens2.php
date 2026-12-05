<?php
$code = file_get_contents('clothing-store/app/Filament/Resources/Combos/Schemas/ComboForm.php');
$tokens = token_get_all($code);

$brackets = 0;
$parens = 0;
$braces = 0;

foreach ($tokens as $i => $token) {
    if (is_array($token)) {
        $type = token_name($token[0]);
        $value = $token[1];
        $line = $token[2];
    } else {
        $type = 'UNKNOWN';
        $value = $token;
        $line = 0;
    }
    
    if ($value === '[') $brackets++;
    elseif ($value === ']') $brackets--;
    elseif ($value === '(') $parens++;
    elseif ($value === ')') $parens--;
    elseif ($value === '{') $braces++;
    elseif ($value === '}') $braces--;
    
    if ($brackets < 0 || $parens < 0 || $braces < 0) {
        echo "ERROR at token $i (line ~$line): parens=$parens, brackets=$brackets, braces=$braces\n";
        echo "Token: $type => '$value'\n";
        
        // Show context
        for ($j = max(0, $i-5); $j <= min(count($tokens)-1, $i+5); $j++) {
            $t = $tokens[$j];
            if (is_array($t)) {
                echo "  " . token_name($t[0]) . " => '" . $t[1] . "' (line {$t[2]})\n";
            } else {
                echo "  '$t'\n";
            }
        }
        break;
    }
}

echo "Final: parens=$parens, brackets=$brackets, braces=$braces\n";