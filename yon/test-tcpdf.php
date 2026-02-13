<?php
/*Template name: test tcpdf*/
/**
 * Test TCPDF - Verifica che la libreria funzioni
 */

echo "<h2>Test TCPDF</h2>";

// Test 1: Verifica URL web necessari
echo "<h3>Test 1: Verifica URL web necessari</h3>";

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];

$required_urls = [
    $base_url . '/tcpdf_include.php' => 'File di configurazione TCPDF',
    $base_url . 'vendor/tcpdf/tcpdf.php' => 'Classe principale TCPDF',
    $base_url . '/yon/vendor/tcpdf/tcpdf.php' => 'Classe TCPDF (percorso alternativo)',
    $base_url . '/wp-content/themes/yon/vendor/tcpdf/tcpdf.php' => 'Classe TCPDF (tema WordPress)'
];

foreach ($required_urls as $url => $description) {
    $headers = @get_headers($url);
    if ($headers && strpos($headers[0], '200') !== false) {
        echo "<p style='color: green;'>✓ $description accessibile: <a href='$url' target='_blank'>$url</a></p>";
    } else {
        echo "<p style='color: red;'>❌ $description non accessibile: <a href='$url' target='_blank'>$url</a></p>";
    }
}

// Test 2: Verifica include
echo "<h3>Test 2: Verifica include TCPDF</h3>";
try {
    require_once 'tcpdf_include.php';
    echo "<p style='color: green;'>✓ Include TCPDF riuscito</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore include: " . $e->getMessage() . "</p>";
}

// Test 3: Verifica classe TCPDF
echo "<h3>Test 3: Verifica classe TCPDF</h3>";
try {
    if (class_exists('TCPDF')) {
        echo "<p style='color: green;'>✓ Classe TCPDF disponibile</p>";
        
        // Test creazione PDF
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->Write(0, 'Test TCPDF - Funziona!');
        echo "<p style='color: green;'>✓ Creazione PDF riuscita</p>";
    } else {
        echo "<p style='color: red;'>❌ Classe TCPDF non disponibile</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore creazione PDF: " . $e->getMessage() . "</p>";
}

// Test 4: Verifica costanti
echo "<h3>Test 4: Verifica costanti TCPDF</h3>";
$constants = [
    'PDF_PAGE_ORIENTATION',
    'PDF_UNIT', 
    'PDF_PAGE_FORMAT',
    'PDF_CREATOR',
    'PDF_MARGIN_LEFT',
    'PDF_MARGIN_TOP',
    'PDF_MARGIN_RIGHT',
    'PDF_MARGIN_BOTTOM'
];

foreach ($constants as $constant) {
    if (defined($constant)) {
        echo "<p style='color: green;'>✓ $constant = " . constant($constant) . "</p>";
    } else {
        echo "<p style='color: red;'>❌ $constant non definita</p>";
    }
}

echo "<h3>Risultato:</h3>";
if (class_exists('TCPDF')) {
    echo "<p style='color: green; font-weight: bold;'>✓ TCPDF è pronto per l'uso online!</p>";
    echo "<p><a href='scarica-pdf.php' target='_blank'>Testa scarica-pdf.php</a></p>";
    echo "<p><strong>URL di test:</strong></p>";
    echo "<ul>";
    echo "<li><a href='$base_url/scarica-pdf.php' target='_blank'>$base_url/scarica-pdf.php</a></li>";
    echo "<li><a href='$base_url/test-tcpdf.php' target='_blank'>$base_url/test-tcpdf.php</a></li>";
    echo "</ul>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ TCPDF non è ancora configurato correttamente</p>";
    echo "<p>Assicurati che la cartella <code>vendor/tcpdf/</code> sia accessibile via web</p>";
    echo "<p>URL da verificare: <a href='$base_url/vendor/tcpdf/tcpdf.php' target='_blank'>$base_url/vendor/tcpdf/tcpdf.php</a></p>";
}
?>
