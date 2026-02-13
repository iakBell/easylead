<?php
/*Template name: test scarica pdf*/
// Include WordPress per accedere alle funzioni
require_once('../../../wp-config.php');

echo "<h2>Test Scarica PDF</h2>";

// Test 1: Verifica post type
echo "<h3>Test 1: Verifica Post Type</h3>";
$post_types = get_post_types(array('public' => true), 'names');
echo "<p>Post types disponibili:</p><ul>";
foreach ($post_types as $post_type) {
    echo "<li>$post_type</li>";
}
echo "</ul>";

if (post_type_exists('preventivi')) {
    echo "<p style='color: green;'>✓ Post type 'preventivi' esiste</p>";
} else {
    echo "<p style='color: red;'>❌ Post type 'preventivi' NON esiste</p>";
}

if (post_type_exists('emittenti')) {
    echo "<p style='color: green;'>✓ Post type 'emittenti' esiste</p>";
} else {
    echo "<p style='color: red;'>❌ Post type 'emittenti' NON esiste</p>";
}

// Test 2: Verifica preventivi esistenti
echo "<h3>Test 2: Verifica Preventivi</h3>";
$preventivi_query = new WP_Query(array(
    'post_type' => 'preventivi',
    'posts_per_page' => 5,
    'post_status' => 'any'
));

if ($preventivi_query->have_posts()) {
    echo "<p style='color: green;'>✓ Trovati " . $preventivi_query->found_posts . " preventivi</p>";
    echo "<ul>";
    while ($preventivi_query->have_posts()) {
        $preventivi_query->the_post();
        echo "<li>ID: " . get_the_ID() . " - Titolo: " . get_the_title() . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ Nessun preventivo trovato</p>";
}
wp_reset_postdata();

// Test 3: Verifica emittenti
echo "<h3>Test 3: Verifica Emittenti</h3>";
$emittenti_query = new WP_Query(array(
    'post_type' => 'emittenti',
    'posts_per_page' => 5,
    'post_status' => 'any'
));

if ($emittenti_query->have_posts()) {
    echo "<p style='color: green;'>✓ Trovati " . $emittenti_query->found_posts . " emittenti</p>";
    echo "<ul>";
    while ($emittenti_query->have_posts()) {
        $emittenti_query->the_post();
        echo "<li>ID: " . get_the_ID() . " - Titolo: " . get_the_title() . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ Nessun emittente trovato</p>";
}
wp_reset_postdata();

// Test 4: Verifica TCPDF
echo "<h3>Test 4: Verifica TCPDF</h3>";
try {
    require_once('tcpdf_include.php');
    if (class_exists('TCPDF')) {
        echo "<p style='color: green;'>✓ TCPDF disponibile</p>";
    } else {
        echo "<p style='color: red;'>❌ TCPDF non disponibile</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Errore TCPDF: " . $e->getMessage() . "</p>";
}

echo "<h3>Risultato:</h3>";
if (post_type_exists('preventivi') && post_type_exists('emittenti') && class_exists('TCPDF')) {
    echo "<p style='color: green; font-weight: bold;'>✓ Sistema pronto per scarica-pdf.php</p>";
    echo "<p>Prova: <a href='".home_url()."/scarica-pdf.php?prev=1' target='_blank'>scarica-pdf.php?prev=1</a></p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ Sistema non pronto</p>";
    echo "<p>Verifica che i post type siano registrati e TCPDF sia installato</p>";
}
?>

