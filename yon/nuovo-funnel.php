<?php
/*Template name: nuovo funnel*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuovo funnel</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
$funnelNome = $_POST['funnelNuovoNome'];
$funnelVisibile = $_POST['funnelNuovoVisibile'];

$post_arr = array(
    'post_title'   => $funnelNome,
    'post_status'  => 'publish',
    'post_type' => 'funnel',
    'post_author'  => $my_user_id,
    'meta_input'   => array(
        'funnelVisibile' => $funnelVisibile,
    )
);

?>

<?php

if ($funnelNome && $funnelNome !="" ) {
    $post_id = wp_insert_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>Il funnel <span class='text-black font-600'>$funnelNome</span> è stato registrato!</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Funnel non registrato</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-funnel";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>