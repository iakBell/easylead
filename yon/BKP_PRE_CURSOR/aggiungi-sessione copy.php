<?php
/*Template name: aggiungi sessione*/
?>
<?php get_header('vuoto');?>
    
<?php 
// Security checks
if (!is_user_logged_in()) {
    wp_die('Accesso negato. Devi essere loggato per accedere a questa pagina.');
}

// Check user capabilities
if (!current_user_can('edit_posts')) {
    wp_die('Non hai i permessi necessari per eseguire questa azione.');
}

// Verify nonce for security
if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'aggiungi_sessione_nonce')) {
    wp_die('Token di sicurezza non valido. Riprova.');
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
if ($formazSessElencoIdColl && $formazSessElencoIdColl !="") {
     $formazSessElencoIdColl.=",".$col;
} else {
    $formazSessElencoIdColl=$col;
}
if ($formazSessElencoNomiPack && $formazSessElencoNomiPack !="") {
     $formazSessElencoNomiPack.=",".$formazElencoNomePackArray[$np];
    } else {
        $formazSessElencoNomiPack=$formazElencoNomePackArray[$np];
}
if ($formazSessElencoDataOraInizio && $formazSessElencoDataOraInizio !="") {
     $formazSessElencoDataOraInizio.=",".$dataOggi;
} else {
    $formazSessElencoDataOraInizio=$dataOggi;
}
if ($formazSessElencoSecCons && $formazSessElencoSecCons !="") {
     $formazSessElencoSecCons.=",".$dur;
} else {
    $formazSessElencoSecCons=$dur;
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi sessione a formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                if ($fid && $fid !="") {   
                        echo "<p class='text-center mb-5 h4'>La sessione è stata aggiunta</p>";
                        $post_arrForm = array(
                            'ID'   => $fid,
                            'post_status'  => 'publish',
                            'post_type' => 'formazione',
                            'meta_input'   => array(
                                'formazSessElencoIdColl' => $formazSessElencoIdColl,
                                'formazSessElencoNomiPack' => $formazSessElencoNomiPack,
                                'formazSessElencoDataOraInizio' => $formazSessElencoDataOraInizio,
                                'formazSessElencoSecCons' => $formazSessElencoSecCons,
                                )
                            );        
                            $post_idForm = wp_update_post( $post_arrForm );
                            
                            } else {
                                echo "<p class='text-center text-danger mb-5 h4'>SESSIONE NON REGISTRATA</p>";
                    
                }
                if (!is_wp_error($post_idForm)) {

                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_idListino->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "/vedi-formazione/?frm=<?php echo $fid;?>";
                        }, 2500);
                    </script>
                </div>

            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>