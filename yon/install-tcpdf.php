<?php
/*Template name: installa tcpdf*/
/**
 * Installazione TCPDF come alternativa a mPDF
 * TCPDF è più leggero e facile da installare
 */

echo "<h2>Installazione TCPDF</h2>";

// Crea directory
if (!is_dir('vendor')) {
    mkdir('vendor', 0755, true);
}

// Download TCPDF
$tcpdf_url = 'https://github.com/tecnickcom/TCPDF/archive/refs/heads/main.zip';
$zip_file = 'tcpdf.zip';

echo "<h3>Passo 1: Download TCPDF</h3>";
echo "<p>Scarica TCPDF da: <a href='$tcpdf_url' target='_blank'>$tcpdf_url</a></p>";

// Crea autoload per TCPDF
$autoload_content = '<?php
/**
 * Autoloader per TCPDF
 */

spl_autoload_register(function ($class) {
    if (strpos($class, \'TCPDF\') === 0) {
        $file = __DIR__ . \'/tcpdf/\' . str_replace(\'\\\\\', \'/\', $class) . \'.php\';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Include TCPDF
if (file_exists(__DIR__ . \'/tcpdf/tcpdf.php\')) {
    require_once __DIR__ . \'/tcpdf/tcpdf.php\';
}
?>';

file_put_contents('vendor/autoload.php', $autoload_content);
echo "<p>✓ Autoloader creato</p>";

echo "<h3>Istruzioni:</h3>";
echo "<ol>";
echo "<li>Scarica TCPDF da <a href='$tcpdf_url' target='_blank'>GitHub</a></li>";
echo "<li>Estrai il file zip nella directory <code>vendor/tcpdf/</code></li>";
echo "<li>Verifica che esista <code>vendor/tcpdf/tcpdf.php</code></li>";
echo "<li>Usa <code>genera-pdf-tcpdf.php</code> per generare PDF</li>";
echo "</ol>";

echo "<h3>Test TCPDF:</h3>";
if (file_exists('vendor/tcpdf/tcpdf.php')) {
    try {
        require_once 'vendor/autoload.php';
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->Write(0, 'Test TCPDF');
        echo "<p style='color: green;'>✓ TCPDF funziona!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Errore: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ TCPDF non ancora installato</p>";
}
?>
