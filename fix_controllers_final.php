<?php
// Corriger tous les contrôleurs - version finale

$controllers = [
    'QuotationController',
    'SalesOrderController',
    'ManufacturingOrderController',
    'StockMoveController',
    'InvoiceController',
    'InterventionController',
    'DocumentTemplateController',
    'PettyCashAccountController',
    'PettyCashController',
    'UserManagementController'
];

foreach ($controllers as $controller) {
    $file = "app/Http/Controllers/{$controller}.php";
    
    if (!file_exists($file)) {
        echo "❌ {$controller} - fichier non trouvé\n";
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Vérifier si déjà correct
    if (strpos($content, 'use AuthorizesRequests;') !== false && 
        strpos($content, 'class ' . $controller) !== false) {
        
        // Vérifier si les traits sont dans la classe
        $lines = explode("\n", $content);
        $inClass = false;
        $hasTraits = false;
        
        foreach ($lines as $line) {
            if (strpos($line, 'class ' . $controller) !== false) {
                $inClass = true;
            }
            if ($inClass && strpos($line, 'use AuthorizesRequests;') !== false) {
                $hasTraits = true;
                break;
            }
            if ($inClass && strpos($line, 'public function') !== false && !$hasTraits) {
                // On a atteint une méthode sans avoir trouvé les traits
                break;
            }
        }
        
        if ($hasTraits) {
            echo "✅ {$controller} - déjà correct\n";
            continue;
        }
    }
    
    // Recréer le fichier correctement
    $lines = explode("\n", $content);
    $newContent = [];
    $inNamespace = false;
    $addedTraits = false;
    
    foreach ($lines as $line) {
        $newContent[] = $line;
        
        // Ajouter les use statements après le namespace
        if (strpos($line, 'namespace ') === 0) {
            $inNamespace = true;
        }
        
        if ($inNamespace && strpos($line, 'use ') === 0 && !$addedTraits) {
            $nextLine = $lines[array_search($line, $lines) + 1] ?? '';
            if (strpos($nextLine, 'use ') !== 0 && strpos($nextLine, 'class ') !== 0) {
                $newContent[] = 'use Illuminate\Foundation\Auth\Access\AuthorizesRequests;';
                $newContent[] = 'use Illuminate\Foundation\Validation\ValidatesRequests;';
                $addedTraits = true;
            }
        }
        
        // Si on arrive à la classe sans avoir ajouté
        if (!$addedTraits && strpos($line, 'class ') === 0) {
            // Ajouter avant la classe
            $lastIndex = count($newContent) - 2;
            array_splice($newContent, $lastIndex, 0, [
                'use Illuminate\Foundation\Auth\Access\AuthorizesRequests;',
                'use Illuminate\Foundation\Validation\ValidatesRequests;'
            ]);
            $addedTraits = true;
        }
    }
    
    file_put_contents($file, implode("\n", $newContent));
    echo "✅ {$controller} - corrigé\n";
}

echo "\n=== TERMINÉ ===\n";
