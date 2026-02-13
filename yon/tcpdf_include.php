<?php
/**
 * TCPDF include file
 * Generated automatically
 */

// Define TCPDF constants
if (!defined("PDF_PAGE_ORIENTATION")) {
    define("PDF_PAGE_ORIENTATION", "P");
}
if (!defined("PDF_UNIT")) {
    define("PDF_UNIT", "mm");
}
if (!defined("PDF_PAGE_FORMAT")) {
    define("PDF_PAGE_FORMAT", "A4");
}
if (!defined("PDF_CREATOR")) {
    define("PDF_CREATOR", "TCPDF");
}
if (!defined("PDF_AUTHOR")) {
    define("PDF_AUTHOR", "TCPDF");
}
if (!defined("PDF_TITLE")) {
    define("PDF_TITLE", "TCPDF Example");
}
if (!defined("PDF_SUBJECT")) {
    define("PDF_SUBJECT", "TCPDF Tutorial");
}
if (!defined("PDF_KEYWORDS")) {
    define("PDF_KEYWORDS", "TCPDF, PDF, example, test, guide");
}
if (!defined("PDF_HEADER_TITLE")) {
    define("PDF_HEADER_TITLE", "TCPDF Example");
}
if (!defined("PDF_HEADER_STRING")) {
    define("PDF_HEADER_STRING", "by Nicola Wow - Tecnick.com");
}
if (!defined("PDF_HEADER_LOGO")) {
    define("PDF_HEADER_LOGO", "");
}
if (!defined("PDF_HEADER_LOGO_WIDTH")) {
    define("PDF_HEADER_LOGO_WIDTH", 30);
}
if (!defined("PDF_FONT_NAME_MAIN")) {
    define("PDF_FONT_NAME_MAIN", "helvetica");
}
if (!defined("PDF_FONT_SIZE_MAIN")) {
    define("PDF_FONT_SIZE_MAIN", 10);
}
if (!defined("PDF_FONT_NAME_DATA")) {
    define("PDF_FONT_NAME_DATA", "helvetica");
}
if (!defined("PDF_FONT_SIZE_DATA")) {
    define("PDF_FONT_SIZE_DATA", 8);
}
if (!defined("PDF_FONT_MONOSPACED")) {
    define("PDF_FONT_MONOSPACED", "courier");
}
if (!defined("PDF_IMAGE_SCALE_RATIO")) {
    define("PDF_IMAGE_SCALE_RATIO", 1.25);
}
if (!defined("PDF_MARGIN_LEFT")) {
    define("PDF_MARGIN_LEFT", 15);
}
if (!defined("PDF_MARGIN_TOP")) {
    define("PDF_MARGIN_TOP", 27);
}
if (!defined("PDF_MARGIN_RIGHT")) {
    define("PDF_MARGIN_RIGHT", 15);
}
if (!defined("PDF_MARGIN_BOTTOM")) {
    define("PDF_MARGIN_BOTTOM", 25);
}
if (!defined("PDF_MARGIN_HEADER")) {
    define("PDF_MARGIN_HEADER", 5);
}
if (!defined("PDF_MARGIN_FOOTER")) {
    define("PDF_MARGIN_FOOTER", 10);
}

// Include TCPDF
// Approccio semplificato per test online
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];

// Debug: mostra l'URL base
echo "<!-- URL base: " . $base_url . " -->\n";

// Prova percorsi locali prima
$local_paths = [
    dirname(__FILE__) . 'vendor/tcpdf/tcpdf.php',
    './vendor/tcpdf/tcpdf.php',
    'vendor/tcpdf/tcpdf.php'
];

$found = false;
foreach ($local_paths as $path) {
    echo "<!-- Tentativo percorso locale: " . $path . " -->\n";
    if (file_exists($path)) {
        require_once($path);
        echo "<!-- TCPDF trovato localmente in: " . $path . " -->\n";
        $found = true;
        break;
    }
}

// Se non trovato localmente, prova URL web
if (!$found) {
    $tcpdf_urls = [
        $base_url . 'vendor/tcpdf/tcpdf.php',
        $base_url . '/yon/vendor/tcpdf/tcpdf.php',
        $base_url . '/wp-content/themes/yon/vendor/tcpdf/tcpdf.php'
    ];
    
    foreach ($tcpdf_urls as $url) {
        echo "<!-- Tentativo URL: " . $url . " -->\n";
        
        // Verifica se l'URL è accessibile
        $headers = @get_headers($url);
        if ($headers && strpos($headers[0], '200') !== false) {
            // URL accessibile, scarica e include
            $tcpdf_content = @file_get_contents($url);
            if ($tcpdf_content !== false) {
                // Salva temporaneamente e include
                $temp_file = sys_get_temp_dir() . '/tcpdf_temp_' . time() . '.php';
                file_put_contents($temp_file, $tcpdf_content);
                require_once($temp_file);
                echo "<!-- TCPDF scaricato e caricato da: " . $url . " -->\n";
                $found = true;
                break;
            }
        }
    }
}

if (!$found) {
    die('TCPDF library not found. Verifica che:<br>1. La cartella vendor/tcpdf/ esista<br>2. Il file tcpdf.php sia presente<br>3. I permessi siano corretti<br><br>URL testati:<br>' . implode('<br>', $tcpdf_urls ?? []));
}
?>
