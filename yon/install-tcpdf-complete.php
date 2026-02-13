<?php
/*Template name: installa tcpdf completo*/
?>
<?php
/**
 * Installazione completa di TCPDF
 * Basato sulla documentazione ufficiale: https://tcpdf.org/
 */

echo "<h2>Installazione TCPDF Completa</h2>";

// Crea directory vendor/tcpdf se non esiste
if (!is_dir('vendor/tcpdf')) {
    mkdir('vendor/tcpdf', 0755, true);
    echo "<p>✓ Directory vendor/tcpdf creata</p>";
}

// URL per download TCPDF
$tcpdf_url = 'https://github.com/tecnickcom/TCPDF/archive/refs/heads/main.zip';
$zip_file = 'tcpdf-main.zip';

echo "<h3>Passo 1: Download TCPDF</h3>";
echo "<p>Scarica TCPDF da: <a href='$tcpdf_url' target='_blank'>$tcpdf_url</a></p>";

// Verifica se TCPDF è già installato
if (file_exists('vendor/tcpdf/tcpdf.php')) {
    echo "<p style='color: green;'>✓ TCPDF già installato</p>";
} else {
    echo "<p style='color: orange;'>⚠️ TCPDF non trovato. Segui questi passi:</p>";
    echo "<ol>";
    echo "<li>Scarica il file ZIP da: <a href='$tcpdf_url' target='_blank'>$tcpdf_url</a></li>";
    echo "<li>Estrai il contenuto nella directory <code>vendor/tcpdf/</code></li>";
    echo "<li>Verifica che esista <code>vendor/tcpdf/tcpdf.php</code></li>";
    echo "</ol>";
}

// Crea file tcpdf_include.php
$tcpdf_include_content = '<?php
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
    define("PDF_HEADER_STRING", "by Nicola Asuni - Tecnick.com");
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
if (file_exists(__DIR__ . \'/vendor/tcpdf/tcpdf.php\')) {
    require_once(__DIR__ . \'/vendor/tcpdf/tcpdf.php\');
} else {
    die(\'TCPDF library not found. Please install TCPDF first.\');
}
?>';

file_put_contents('tcpdf_include.php', $tcpdf_include_content);
echo "<p>✓ File tcpdf_include.php creato</p>";

// Test TCPDF
echo "<h3>Test TCPDF:</h3>";
if (file_exists('vendor/tcpdf/tcpdf.php')) {
    try {
        require_once 'tcpdf_include.php';
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->Write(0, 'Test TCPDF - Funziona!');
        echo "<p style='color: green;'>✓ TCPDF funziona correttamente!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Errore: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ TCPDF non ancora installato</p>";
}

echo "<h3>File necessari per TCPDF:</h3>";
echo "<ul>";
echo "<li><code>tcpdf.php</code> - Classe principale TCPDF</li>";
echo "<li><code>tcpdf_include.php</code> - File di configurazione (creato)</li>";
echo "<li><code>fonts/</code> - Directory con i font</li>";
echo "<li><code>config/</code> - File di configurazione</li>";
echo "<li><code>examples/</code> - Esempi di utilizzo</li>";
echo "</ul>";

echo "<h3>Prossimi passi:</h3>";
echo "<ol>";
echo "<li>Scarica TCPDF da <a href='$tcpdf_url' target='_blank'>GitHub</a></li>";
echo "<li>Estrai nella directory <code>vendor/tcpdf/</code></li>";
echo "<li>Testa con <code>scarica-pdf.php</code></li>";
echo "</ol>";
?>
