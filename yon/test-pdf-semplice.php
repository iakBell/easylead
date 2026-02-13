<?php
/*Template name: test pdf semplice*/
// Include WordPress per accedere alle funzioni PRIMA di tutto
require_once('../../../wp-config.php');

// Include the main TCPDF library
require_once('tcpdf_include.php');

echo "<h2>Test PDF Semplice</h2>";

try {
    // Test creazione PDF base
    echo "<p>Creazione PDF in corso...</p>";
    
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    echo "<p style='color: green;'>✓ PDF creato</p>";
    
    $pdf->SetCreator('Test');
    $pdf->SetAuthor('Test');
    $pdf->SetTitle('Test PDF');
    echo "<p style='color: green;'>✓ Metadati impostati</p>";
    
    $pdf->SetMargins(15, 20, 15);
    $pdf->SetAutoPageBreak(TRUE, 20);
    echo "<p style='color: green;'>✓ Margini impostati</p>";
    
    $pdf->SetFont('helvetica', '', 12);
    echo "<p style='color: green;'>✓ Font impostato</p>";
    
    $pdf->AddPage();
    echo "<p style='color: green;'>✓ Pagina aggiunta</p>";
    
    $pdf->Write(0, 'Test PDF funzionante!');
    echo "<p style='color: green;'>✓ Testo scritto</p>";
    
    // Output PDF
    $pdf->Output('test_semplice.pdf', 'I');
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Linea: " . $e->getLine() . "</p>";
    echo "<p>Stack trace: " . $e->getTraceAsString() . "</p>";
}
?>

