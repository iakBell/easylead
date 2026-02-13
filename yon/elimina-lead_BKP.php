<?php
/*Template name: elimina lead*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $leadID = $_POST["idLeadElimina"];
    $leadTit = $_POST["titoloLeadElimina"];

$post_arr = array(
        'ID'   => $leadID,
        'post_title'   => $leadTit,
        'post_status'  => 'draft',
        'post_type' => 'leads',
        'post_author'  => $my_user_id,
    ); ?>

<div class="container">
    <div class="row">
        <div class="col-12 border-bottom mb-3">
            <h1 class="py-3 text-center mb-0 pt-4"><strong>Elimino lead <?php echo $leadTit;?></strong></h1>
        </div> 
        <div class="col-12 my-5">
            <?php if ($leadID && $leadID !="" ) {
                $post_id = wp_update_post( $post_arr );
                echo "<p class='text-center mb-5 h4'>Il lead $leadTit è stato eliminato</p>";
            } else {
                echo "<p class='text-center text-danger mb-5 h4'>Il lead $leadTit NON è stato eliminato</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-leads";
                        }, 4000);
                    </script>
                </div>
        </div> 
    </div>
</div>

<?php } ?>

<?php get_footer('vuoto');?>