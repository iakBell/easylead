<?php
/**
 * Autoloader manuale per mPDF
 * Creato il: ' . date('Y-m-d H:i:s') . '
 * Percorso mPDF: ' . $mpdf_base_path . '
 */

spl_autoload_register(function ($class) {
    // Namespace mPDF
    if (strpos($class, \'Mpdf\\\\\') === 0) {
        $class = str_replace(\'Mpdf\\\\\', \'\', $class);
        $file = __DIR__ . \'/mpdf/\' . str_replace(\'\\\\\', \'/\', $class) . \'.php\';
        if (file_exists($file)) {
            require_once $file;
        }
    }
    
    // Namespace Mpdf (senza backslash)
    if (strpos($class, \'Mpdf\') === 0 && strpos($class, \'\\\\\') === false) {
        $file = __DIR__ . \'/mpdf/\' . str_replace(\'\\\\\', \'/\', $class) . \'.php\';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Include le dipendenze di mPDF se necessario
$mpdf_vendor_paths = [
    __DIR__ . \'/mpdf/vendor/autoload.php\',
    __DIR__ . \'/mpdf/mpdf/vendor/autoload.php\',
    __DIR__ . \'/mpdf/mpdf-8.1.0/vendor/autoload.php\'
];

foreach ($mpdf_vendor_paths as $vendor_path) {
    if (file_exists($vendor_path)) {
        require_once $vendor_path;
        break;
    }
}

// Include direttamente mPDF se necessario
$mpdf_main_paths = [
    __DIR__ . \'/mpdf/mpdf/src/Mpdf.php\',
    __DIR__ . \'/mpdf/src/Mpdf.php\',
    __DIR__ . \'/mpdf/mpdf-8.1.0/src/Mpdf.php\'
];

foreach ($mpdf_main_paths as $main_path) {
    if (file_exists($main_path)) {
        require_once $main_path;
        break;
    }
}
?>