<?php
/*Template name: aggiungi sessione*/
?>
<?php get_header('vuoto');?>
    
<?php 
// Security checks
if (!is_user_logged_in()) {
    wp_die('Accesso negato. Devi essere loggato per accedere a questa pagina.');
}

// Sanitize and validate input parameters
$fid = isset($_GET['fid']) ? intval($_GET['fid']) : 0;
$np = isset($_GET['np']) ? intval($_GET['np']) : 0;
$col = isset($_GET['col']) ? intval($_GET['col']) : 0;
$dur = isset($_GET['dur']) ? intval($_GET['dur']) : 0;

// Validate required parameters
if ($fid <= 0 || $np < 0 || $col <= 0 || $dur <= 0) {
    wp_die('Parametri non validi. Verifica che tutti i campi siano compilati correttamente.');
}

// Set timezone and get current date
date_default_timezone_set("Europe/Rome");
$dataOggi = current_time('d-m-Y H:i');

// Initialize variables
$formazElencoNomePackArray = [];
$formazSessElencoIdColl = '';
$formazSessElencoNomiPack = '';
$formazSessElencoDataOraInizio = '';
$formazSessElencoSecCons = '';
$formazione_found = false;

// Get formazione data with error handling
$the_queryFormazione = new WP_Query(array(
    'post_type' => 'formazione',
    'p' => $fid,
    'post_status' => 'publish'
));

if ($the_queryFormazione->have_posts()) {
    while ($the_queryFormazione->have_posts()) {
        $the_queryFormazione->the_post();
        $formazione_found = true;
        
        // Get existing meta data
        $formazElencoNomePack = get_post_meta($post->ID, 'formazElencoNomePack', true);
        $formazElencoNomePackArray = !empty($formazElencoNomePack) ? explode(",", $formazElencoNomePack) : [];
        
        // Validate package index
        if ($np >= count($formazElencoNomePackArray)) {
            wp_die('Indice pacchetto non valido. Il pacchetto selezionato non esiste.');
        }
        
        $formazSessElencoIdColl = get_post_meta($post->ID, 'formazSessElencoIdColl', true);
        $formazSessElencoNomiPack = get_post_meta($post->ID, 'formazSessElencoNomiPack', true);
        $formazSessElencoDataOraInizio = get_post_meta($post->ID, 'formazSessElencoDataOraInizio', true);
        $formazSessElencoSecCons = get_post_meta($post->ID, 'formazSessElencoSecCons', true);
    }
    wp_reset_postdata();
} else {
    wp_die('Formazione non trovata o non accessibile.');
}
// Helper function to append to comma-separated string
if (!function_exists('append_to_comma_string')) {
    function append_to_comma_string($existing, $new_value) {
        return !empty($existing) ? $existing . "," . $new_value : $new_value;
    }
}

// Update session data arrays
$formazSessElencoIdColl = append_to_comma_string($formazSessElencoIdColl, $col);
$formazSessElencoNomiPack = append_to_comma_string($formazSessElencoNomiPack, $formazElencoNomePackArray[$np]);
$formazSessElencoDataOraInizio = append_to_comma_string($formazSessElencoDataOraInizio, $dataOggi);
$formazSessElencoSecCons = append_to_comma_string($formazSessElencoSecCons, $dur);
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi sessione a formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // Initialize variables for response
                $success = false;
                $error_message = '';
                $post_idForm = null;
                
                if ($formazione_found && $fid > 0) {
                    // Prepare post update data
                    $post_arrForm = array(
                        'ID' => $fid,
                        'post_status' => 'publish',
                        'post_type' => 'formazione',
                        'meta_input' => array(
                            'formazSessElencoIdColl' => sanitize_text_field($formazSessElencoIdColl),
                            'formazSessElencoNomiPack' => sanitize_text_field($formazSessElencoNomiPack),
                            'formazSessElencoDataOraInizio' => sanitize_text_field($formazSessElencoDataOraInizio),
                            'formazSessElencoSecCons' => sanitize_text_field($formazSessElencoSecCons),
                        )
                    );
                    
                    // Update the post
                    $post_idForm = wp_update_post($post_arrForm, true);
                    
                    if (!is_wp_error($post_idForm)) {
                        $success = true;
                    } else {
                        $error_message = $post_idForm->get_error_message();
                    }
                } else {
                    $error_message = 'Formazione non trovata o ID non valido.';
                }
                
                // Display result
                if ($success) {
                    echo "<div class='alert alert-success text-center mb-5'>";
                    echo "<h4 class='mb-3'><i class='ph ph-check-circle text-success me-2'></i>Sessione aggiunta con successo!</h4>";
                    echo "<p class='mb-0'>La sessione è stata registrata correttamente nella formazione.</p>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-danger text-center mb-5'>";
                    echo "<h4 class='mb-3'><i class='ph ph-x-circle text-danger me-2'></i>Errore durante l'aggiunta della sessione</h4>";
                    echo "<p class='mb-0'>" . esc_html($error_message) . "</p>";
                    echo "</div>";
                }
                ?>
                <?php if ($success): ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-success"></i>
                    <p class="text-center mt-3">Reindirizzamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $fid;?>";
                        }, 2500);
                    </script>
                </div>
                <?php else: ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <a href="<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo esc_attr($fid); ?>" class="btn btn-primary">
                        <i class="ph ph-arrow-left me-2"></i>Torna alla formazione
                    </a>
                </div>
                <?php endif; ?>

            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>