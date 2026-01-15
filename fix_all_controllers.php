<?php
// Script pour ajouter les traits à tous les contrôleurs

$controllers = glob('app/Http/Controllers/*.php');
$traits = "use Illuminate\Foundation\Auth\Access\AuthorizesRequests;\nuse Illuminate\Foundation\Validation\ValidatesRequests;";

foreach ($controllers as $file) {
    $basename = basename($file, '.php');
    if ($basename === 'Controller' || $basename === 'LanguageController' || $basename === 'DashboardController' || $basename === 'ProfileController') {
        continue; // Skip base and simple controllers
    }
    
    $content = file_get_contents($file);
    
    // Vérifie si déjà présent
    if (strpos($content, 'use AuthorizesRequests') !== false) {
        echo "✅ {$basename} - déjà correct\n";
        continue;
    }
    
    // Trouver la ligne après le namespace
    $lines = explode("\n", $content);
    $newLines = [];
    $added = false;
    
    foreach ($lines as $line) {
        $newLines[] = $line;
        
        // Ajouter les traits après la dernière use ou après le namespace
        if (!$added && (strpos($line, 'use ') === 0 || strpos($line, 'namespace ') === 0)) {
            $nextLine = $lines[array_search($line, $lines) + 1] ?? '';
            if (strpos($nextLine, 'use ') !== 0 && strpos($nextLine, 'class ') !== 0 && strpos($nextLine, 'namespace ') !== 0) {
                $newLines[] = $traits;
                $added = true;
            }
        }
    }
    
    // Si pas ajouté, ajouter avant la classe
    if (!$added) {
        foreach ($lines as $line) {
            if (strpos($line, 'class ') === 0) {
                $newLines[] = $traits;
                $added = true;
                break;
            }
        }
    }
    
    if ($added) {
        file_put_contents($file, implode("\n", $newLines));
        echo "✅ {$basename} - traits ajoutés\n";
    } else {
        echo "❌ {$basename} - impossible d'ajouter les traits\n";
    }
}

echo "\nTerminé!\n";
