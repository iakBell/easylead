<?php
/*Template name: modifica campagna*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; 
    
    $campID = $_POST['campID'];
    $campTit = $_POST['campTit'];
    $gestoreCampagna = $_POST['gestoreCampagna'];
    $osservatoreCampagna = $_POST['osservatoreCampagna'];
    $listaResellerCampagna = $_POST['listaResellerCampagna'];
    $listaAgentiCampagna = $_POST['listaAgentiCampagna'];
    $StConfTitolo_Completo = $_POST['StConfTitolo_Completo'];
    $StConfAttivo_Completo = $_POST['StConfAttivo_Completo'];
    $StConfEN_Completo = $_POST['StConfEN_Completo'];
    $StConfER_Completo = $_POST['StConfER_Completo'];
    $StConfAg_Completo = $_POST['StConfAg_Completo'];
    $StConfEC_Completo = $_POST['StConfEC_Completo'];
    $StConfEAlt_Completo = $_POST['StConfEAlt_Completo'];
    $StConfElenchiEAlt_Completo = $_POST['StConfElenchiEAlt_Completo'];  
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica campagna</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 

    

    if ($campID && $campID !="") {
        // MODIFICA
        $post_arr = array(
            'ID'   => $campID,
            'post_title'   => $campTit,
            'post_status'  => 'publish',
            'post_type' => 'campagne',
            'post_author'  => $my_user_id,
            'meta_input'   => array(
                'gestoreCampagna' => $gestoreCampagna,
                'osservatoreCampagna' => $osservatoreCampagna,
                'listaResellerCampagna' => $listaResellerCampagna,
                'listaAgentiCampagna' => $listaAgentiCampagna,
                'StConfTitolo_Completo' => $StConfTitolo_Completo,
                'StConfAttivo_Completo' => $StConfAttivo_Completo,
                'StConfEN_Completo' => $StConfEN_Completo,
                'StConfER_Completo' => $StConfER_Completo,
                'StConfAg_Completo' => $StConfAg_Completo,
                'StConfEC_Completo' => $StConfEC_Completo,
                'StConfEAlt_Completo' => $StConfEAlt_Completo,
                'StConfElenchiEAlt_Completo' => $StConfElenchiEAlt_Completo,
                )
            );
            
        } else {
            // NUOVA
            $post_arr = array(
            'post_title'   => $campTit,
            'post_status'  => 'publish',
            'post_type' => 'campagne',
            'post_author'  => $my_user_id,
            'meta_input'   => array(
                'gestoreCampagna' => $gestoreCampagna,
                'osservatoreCampagna' => $osservatoreCampagna,
                'listaResellerCampagna' => $listaResellerCampagna,
                'listaAgentiCampagna' => $listaAgentiCampagna,
                'StConfTitolo_Completo' => $StConfTitolo_Completo,
                'StConfAttivo_Completo' => $StConfAttivo_Completo,
                'StConfEN_Completo' => $StConfEN_Completo,
                'StConfER_Completo' => $StConfER_Completo,
                'StConfAg_Completo' => $StConfAg_Completo,
                'StConfEC_Completo' => $StConfEC_Completo,
                'StConfEAlt_Completo' => $StConfEAlt_Completo,
                'StConfElenchiEAlt_Completo' => $StConfElenchiEAlt_Completo,
                )
            );
        }

if ($gestoreCampagna && $gestoreCampagna !="" ) {
    if ($campID && $campID!="") {
        $post_id = wp_insert_post( $post_arr );
    } else {
        $post_id = wp_update_post( $post_arr );
    }
    echo "<p class='text-center mb-5 h4'>La campagna è stata registrata</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>La campagna non è stata registrata</p>";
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
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>