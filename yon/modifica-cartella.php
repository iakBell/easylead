<?php
/*Template name: modifica cartella*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica cartella</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
<?php 
// Verifica nonce per sicurezza
if (!isset($_POST['modifica_cartella_nonce']) || !wp_verify_nonce($_POST['modifica_cartella_nonce'], 'modifica_cartella_action')) {
    wp_die('Errore di sicurezza. Operazione non autorizzata.');
}

$modCartellaID = isset($_POST['modCartellaID']) ? intval($_POST['modCartellaID']) : 0;
$modCartellaNome = isset($_POST['modCartellaNome']) ? sanitize_text_field($_POST['modCartellaNome']) : '';
$modCartellaDescr = isset($_POST['modCartellaDescr']) ? sanitize_textarea_field($_POST['modCartellaDescr']) : '';

$post_arr = array(
    'ID'   => $modCartellaID,
    'post_title'   => $modCartellaNome,
    'post_status'  => 'publish',
    'post_type' => 'folder',
    'post_author'  => $my_user_id,
    'post_excerpt'  => $modCartellaDescr,
    
);

if ($modCartellaID && $modCartellaID !="" ) {
    $post_id = wp_update_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>La cartella <span class='text-black font-600'>$modCartellaNome</span> è stata modificata</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Cartella non modificata</p>";
}
if (!is_wp_error($post_id)) {
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
    echo $post_id->get_error_message();
    echo "</p>";
}
?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-file";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>