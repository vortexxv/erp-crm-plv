<?php
// Script final pour corriger tous les contrôleurs

$controllers = glob('app/Http/Controllers/*.php');
$traits = "use Illuminate\Foundation\Auth\Access\AuthorizesRequests;\nuse Illuminate\Foundation\Validation\ValidatesRequests;";

foreach ($controllers as $file) {
    $basename = basename($file, '.php');
    
    // Skip base controllers
    if (in_array($basename, ['Controller', 'DashboardController', 'ProfileController', 'LanguageController'])) {
        continue;
    }
    
    // Skip Auth controllers
    if (strpos($file, '/Auth/') !== false) {
        continue;
    }
    
    $content = file_get_contents($file);
    $original = $content;
    
    // Remove existing use statements for these traits
    $content = str_replace("use Illuminate\Foundation\Auth\Access\AuthorizesRequests;\n", '', $content);
    $content = str_replace("use Illuminate\Foundation\Validation\ValidatesRequests;\n", '', $content);
    
    // Remove extra braces
    $content = preg_replace('/class ' . preg_quote($basename) . ' extends Controller\s*\{\s*\{\s*/', 'class ' . $basename . ' extends Controller' . " {\n", $content);
    
    // Find where to insert traits
    $lines = explode("\n", $content);
    $newLines = [];
    $added = false;
    
    foreach ($lines as $line) {
        $newLines[] = $line;
        
        // Add traits after class declaration
        if (strpos($line, 'class ' . $basename) !== false && !$added) {
            $nextLine = $lines[array_search($line, $lines) + 1] ?? '';
            if (trim($nextLine) === '{' || strpos($nextLine, '{') !== false) {
                // Add traits after the opening brace
                $newLines[] = '    use AuthorizesRequests;';
                $newLines[] = '    use ValidatesRequests;';
                $added = true;
            }
        }
    }
    
    // If not added yet, add after namespace
    if (!$added) {
        $newLines = [];
        $namespaceFound = false;
        foreach ($lines as $line) {
            $newLines[] = $line;
            if (strpos($line, 'namespace ') === 0) {
                $namespaceFound = true;
            }
            if ($namespaceFound && strpos($line, 'use ') === 0) {
                $nextLine = $lines[array_search($line, $lines) + 1] ?? '';
                if (strpos($nextLine, 'use ') !== 0 && strpos($nextLine, 'class ') !== 0) {
                    $newLines[] = $traits;
                    $added = true;
                    break;
                }
            }
        }
    }
    
    if ($added) {
        file_put_contents($file, implode("\n", $newLines));
        echo "✅ {$basename}\n";
    } else {
        echo "❌ {$basename} - impossible\n";
    }
}

echo "\n=== CORRECTION TERMINÉE ===\n";
echo "Redémarre le serveur: php artisan serve\n";
