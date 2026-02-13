<?php
/*Template name: debug scarica pdf*/
// Include WordPress per accedere alle funzioni PRIMA di tutto
require_once('../../../wp-config.php');

echo "<h2>Debug Scarica PDF</h2>";

// Test 1: Verifica TCPDF
echo "<h3>Test 1: Verifica TCPDF</h3>";
try {
    require_once('tcpdf_include.php');
    echo "<p style='color: green;'>✓ tcpdf_include.php caricato</p>";
    
    if (class_exists('TCPDF')) {
        echo "<p style='color: green;'>✓ Classe TCPDF disponibile</p>";
    } else {
        echo "<p style='color: red;'>❌ Classe TCPDF non disponibile</p>";
    }
    
    // Test costanti
    $constants = ['PDF_PAGE_ORIENTATION', 'PDF_UNIT', 'PDF_PAGE_FORMAT', 'PDF_FONT_NAME_MAIN'];
    foreach ($constants as $const) {
        if (defined($const)) {
            echo "<p style='color: green;'>✓ $const = " . constant($const) . "</p>";
        } else {
            echo "<p style='color: red;'>❌ $const non definita</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore TCPDF: " . $e->getMessage() . "</p>";
}

// Test 2: Verifica parametri GET
echo "<h3>Test 2: Verifica Parametri</h3>";
$prevId = isset($_GET['prev']) ? sanitize_text_field($_GET['prev']) : '';
echo "<p>prevId: " . ($prevId ? $prevId : 'NON IMPOSTATO') . "</p>";

if (empty($prevId)) {
    echo "<p style='color: orange;'>⚠️ Nessun ID preventivo fornito</p>";
    echo "<p>Usa: debug-scarica-pdf.php?prev=1</p>";
} else {
    echo "<p style='color: green;'>✓ ID preventivo: $prevId</p>";
}

// Test 3: Verifica post type
echo "<h3>Test 3: Verifica Post Type</h3>";
if (post_type_exists('preventivi')) {
    echo "<p style='color: green;'>✓ Post type 'preventivi' esiste</p>";
} else {
    echo "<p style='color: red;'>❌ Post type 'preventivi' NON esiste</p>";
}

// Test 4: Verifica query preventivo
if (!empty($prevId)) {
    echo "<h3>Test 4: Verifica Query Preventivo</h3>";
    try {
        $preventivo_query = new WP_Query(array(
            'post_type' => 'preventivi',
            'p' => $prevId,
            'post_status' => 'any'
        ));
        
        if ($preventivo_query->have_posts()) {
            echo "<p style='color: green;'>✓ Preventivo trovato</p>";
            $preventivo_query->the_post();
            echo "<p>ID: " . get_the_ID() . "</p>";
            echo "<p>Titolo: " . get_the_title() . "</p>";
            echo "<p>Status: " . get_post_status() . "</p>";
            wp_reset_postdata();
        } else {
            echo "<p style='color: red;'>❌ Preventivo non trovato</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Errore query: " . $e->getMessage() . "</p>";
    }
}

// Test 5: Verifica creazione PDF
if (!empty($prevId) && class_exists('TCPDF')) {
    echo "<h3>Test 5: Verifica Creazione PDF</h3>";
    try {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        echo "<p style='color: green;'>✓ Oggetto TCPDF creato</p>";
        
        $pdf->SetCreator('Test');
        echo "<p style='color: green;'>✓ SetCreator OK</p>";
        
        $pdf->SetAuthor('Test');
        echo "<p style='color: green;'>✓ SetAuthor OK</p>";
        
        $pdf->SetTitle('Test');
        echo "<p style='color: green;'>✓ SetTitle OK</p>";
        
        $pdf->SetMargins(15, 20, 15);
        echo "<p style='color: green;'>✓ SetMargins OK</p>";
        
        $pdf->SetFont('helvetica', '', 10);
        echo "<p style='color: green;'>✓ SetFont OK</p>";
        
        $pdf->AddPage();
        echo "<p style='color: green;'>✓ AddPage OK</p>";
        
        echo "<p style='color: green; font-weight: bold;'>✓ Tutti i test TCPDF superati!</p>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Errore creazione PDF: " . $e->getMessage() . "</p>";
        echo "<p>Stack trace: " . $e->getTraceAsString() . "</p>";
    }
}

echo "<h3>Risultato:</h3>";
if (class_exists('TCPDF') && !empty($prevId)) {
    echo "<p><a href='".home_url()."/scarica-pdf.php?prev=$prevId' target='_blank'>Prova scarica-pdf.php?prev=$prevId</a></p>";
} else {
    echo "<p style='color: red;'>Sistema non pronto per il test</p>";
}
?>

