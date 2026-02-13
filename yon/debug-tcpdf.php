<?php
/*Template name: debug tcpdf*/
/**
 * Debug TCPDF - Verifica percorsi e accessibilità
 */

echo "<h2>Debug TCPDF</h2>";

// Mostra informazioni di base
echo "<h3>Informazioni Server</h3>";
echo "<p><strong>HTTP_HOST:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";
echo "<p><strong>HTTPS:</strong> " . (isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'Non impostato') . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Script Filename:</strong> " . __FILE__ . "</p>";

// URL base
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
echo "<p><strong>URL Base:</strong> " . $base_url . "</p>";

// Test percorsi locali
echo "<h3>Test Percorsi Locali</h3>";
$local_paths = [
    dirname(__FILE__) . '/vendor/tcpdf/tcpdf.php',
    './vendor/tcpdf/tcpdf.php',
    'vendor/tcpdf/tcpdf.php',
    '../vendor/tcpdf/tcpdf.php'
];

foreach ($local_paths as $path) {
    $exists = file_exists($path);
    $status = $exists ? "✓" : "❌";
    $color = $exists ? "green" : "red";
    echo "<p style='color: $color;'>$status <strong>$path</strong> - " . ($exists ? "Trovato" : "Non trovato") . "</p>";
}

// Test URL web
echo "<h3>Test URL Web</h3>";
$tcpdf_urls = [
    $base_url . '/vendor/tcpdf/tcpdf.php',
    $base_url . '/yon/vendor/tcpdf/tcpdf.php',
    $base_url . '/wp-content/themes/yon/vendor/tcpdf/tcpdf.php'
];

foreach ($tcpdf_urls as $url) {
    echo "<p><strong>Testando:</strong> <a href='$url' target='_blank'>$url</a></p>";
    
    // Test con get_headers
    $headers = @get_headers($url);
    if ($headers) {
        $status_code = $headers[0];
        $color = strpos($status_code, '200') !== false ? "green" : "red";
        echo "<p style='color: $color;'>Status: $status_code</p>";
        
        if (strpos($status_code, '200') !== false) {
            // Test con file_get_contents
            $content = @file_get_contents($url);
            if ($content !== false) {
                echo "<p style='color: green;'>✓ Contenuto scaricabile (" . strlen($content) . " bytes)</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ URL accessibile ma contenuto non scaricabile</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>❌ URL non accessibile</p>";
    }
    echo "<hr>";
}

// Test include diretto
echo "<h3>Test Include Diretto</h3>";
try {
    require_once 'tcpdf_include.php';
    echo "<p style='color: green;'>✓ tcpdf_include.php caricato</p>";
    
    if (class_exists('TCPDF')) {
        echo "<p style='color: green;'>✓ Classe TCPDF disponibile</p>";
    } else {
        echo "<p style='color: red;'>❌ Classe TCPDF non disponibile</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore: " . $e->getMessage() . "</p>";
}

echo "<h3>Raccomandazioni</h3>";
echo "<ol>";
echo "<li>Verifica che la cartella <code>vendor/tcpdf/</code> esista</li>";
echo "<li>Verifica che il file <code>tcpdf.php</code> sia presente</li>";
echo "<li>Controlla i permessi della cartella (deve essere leggibile)</li>";
echo "<li>Se usi hosting condiviso, verifica che <code>file_get_contents()</code> sia abilitato</li>";
echo "</ol>";
?>
