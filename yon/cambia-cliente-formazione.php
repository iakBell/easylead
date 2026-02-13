<?php
/*Template name: cambia cliente formazione*/
?>
<?php get_header('vuoto');?>
    
<?php 
// Verifica che la richiesta sia POST
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ( $method !== 'POST' ) { 
    echo "<p class='text-center h4 mb-5 text-danger'>Richiesta non valida.</p>"; 
    exit; 
}

// Verifica nonce per protezione CSRF
if ( empty($_POST['cambia_cliente_formazione_nonce']) || ! wp_verify_nonce( $_POST['cambia_cliente_formazione_nonce'], 'cambia_cliente_formazione_action' ) ) {
    echo "<p class='text-center h4 mb-5 text-danger'>Verifica sicurezza non riuscita.</p>"; 
    exit;
}

// Validazione e sanitizzazione degli input
$formazId = isset($_POST['formazId']) ? intval($_POST['formazId']) : 0;
$nuovoCli = isset($_POST['nuovoCli']) ? intval($_POST['nuovoCli']) : 0;

// Verifica che i parametri siano validi
if ( ! $formazId ) { 
    echo "<p class='text-center h4 mb-5 text-danger'>ID formazione mancante o non valido.</p>"; 
    exit; 
}

if ( ! $nuovoCli ) { 
    echo "<p class='text-center h4 mb-5 text-danger'>ID cliente mancante o non valido.</p>"; 
    exit; 
}


// Verifica che il post formazione esista e sia del tipo corretto
$post_formazione = get_post($formazId);
if ( ! $post_formazione || $post_formazione->post_type !== 'formazione' ) { 
    echo "<p class='text-center h4 mb-5 text-danger'>Formazione non valida o non trovata.</p>"; 
    exit; 
}

// Verifica che il cliente esista
$post_cliente = get_post($nuovoCli);
if ( ! $post_cliente || $post_cliente->post_type !== 'klienti' ) { 
    echo "<p class='text-center h4 mb-5 text-danger'>Cliente non valido o non trovato.</p>"; 
    exit; 
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambia cliente a un'istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // Recupera il nome del cliente per il messaggio di conferma
                $nome_cliente = $post_cliente->post_title;
                $nome_formazione = $post_formazione->post_title;
                
                // Prepara l'array per l'aggiornamento del post
                $post_arr = array(
                    'ID'   => $formazId,
                    'post_status'  => 'publish',
                    'post_type' => 'formazione',
                    'meta_input'   => array(
                        'formazIdCli' => $nuovoCli
                        )
                    );        
                    
                // Aggiorna il post con gestione errori migliorata
                $post_id = wp_update_post( $post_arr, true );
                
                if (!is_wp_error($post_id)) {
                    echo "<div class='alert alert-success text-center mb-5'>";
                    echo "<h4 class='mb-3'><i class='ph-fill ph-check-circle text-success'></i> Operazione completata con successo</h4>";
                    echo "<p class='mb-2'>Il cliente della formazione <strong>\"$nome_formazione\"</strong> è stato modificato con successo.</p>";
                    echo "<p class='mb-0'>Nuovo cliente: <strong>\"$nome_cliente\"</strong></p>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-danger text-center mb-5'>";
                    echo "<h4 class='mb-3'><i class='ph-fill ph-warning-circle text-danger'></i> Errore durante l'operazione</h4>";
                    echo "<p class='mb-2'>Non è stato possibile modificare il cliente della formazione <strong>\"$nome_formazione\"</strong>.</p>";
                    echo "<p class='mb-0'><strong>Dettagli errore:</strong> " . esc_html($post_id->get_error_message()) . "</p>";
                    echo "</div>";
                }
                ?>

                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $formazId;?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>