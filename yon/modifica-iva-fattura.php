<?php
/*Template name: modifica iva fattura*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Verifica che l'utente abbia i permessi necessari
    if ($ruolo != "amministrazione" && $ruolo != "administrator") {
        ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica IVA Fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari per accedere a questa pagina.</p>
            </div>
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
<?php
        exit;
    }
    ?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica IVA Fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['modifica_iva_fattura_nonce']) || !wp_verify_nonce($_POST['modifica_iva_fattura_nonce'], 'modifica_iva_fattura_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

$fattIdPost = isset($_POST['fattIdPost']) ? intval($_POST['fattIdPost']) : 0;
$fatturaIva = isset($_POST['fatturaIva']) ? sanitize_text_field($_POST['fatturaIva']) : '';

// Verifica che il post esista e sia di tipo 'fatture'
$post = get_post($fattIdPost);
if (!$post || $post->post_type !== 'fatture') {
    echo "<p class='text-center text-danger mb-5 h4'>Errore: Fattura non trovata.</p>";
} else {
    // Aggiorna il custom field fatturaIva
    if ($fatturaIva !== '') {
        update_post_meta($fattIdPost, 'fatturaIva', $fatturaIva);
        echo "<p class='text-center mb-5 h4'>L'aliquota IVA della fattura è stata modificata in <span class='text-black font-600'>$fatturaIva%</span></p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>Errore: Valore IVA non valido.</p>";
    }
}
?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost; ?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php } else { 
    get_template_part('pagina-riservata');
 }?>
<?php get_footer('vuoto');?>

