<?php
/*Template name: nuova risorsa*/
?>
<?php get_header('vuoto');?>
<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova risorsa</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                                
                <?php 
                $nuovaRisorsaNome = $_POST['nuovaRisorsaNome'];
                $nuovaRisorsaUser = $_POST['nuovaRisorsaUser'];
                $nuovaRisorsaCognome = $_POST['nuovaRisorsaCognome'];
                $nuovaRisorsaDataNascita = $_POST['nuovaRisorsaDataNascita'];
                $nuovaRisorsaComuneNascita = $_POST['nuovaRisorsaComuneNascita'];
                $nuovaRisorsaProvNascita = $_POST['nuovaRisorsaProvNascita'];
                $nuovaRisorsaCittadinanza = $_POST['nuovaRisorsaCittadinanza'];
                $nuovaRisorsaCF = $_POST['nuovaRisorsaCF'];
                $nuovaRisorsaIndirizzoresidenza = $_POST['nuovaRisorsaIndirizzoresidenza'];
                $nuovaRisorsaComuneResidenza = $_POST['nuovaRisorsaComuneResidenza'];
                $nuovaRisorsaProvResidenza = $_POST['nuovaRisorsaProvResidenza'];
                $nuovaRisorsaCAPResidenza = $_POST['nuovaRisorsaCAPResidenza'];
                $nuovaRisorsaTelefono = $_POST['nuovaRisorsaTelefono'];
                $nuovaRisorsaEmail = $_POST['nuovaRisorsaEmail'];
                $nuovaRisorsaRagSoc = $_POST['nuovaRisorsaRagSoc'];
                $nuovaRisorsaDataAssunzione = $_POST['nuovaRisorsaDataAssunzione'];
                $nuovaRisorsaInquadramento = $_POST['nuovaRisorsaInquadramento'];
                $nuovaRisorsaLivello = $_POST['nuovaRisorsaLivello'];
                $nuovaRisorsaTipoContratto = $_POST['nuovaRisorsaTipoContratto'];
                $nuovaRisorsaDurataContratto = $_POST['nuovaRisorsaDurataContratto'];
                $nuovaRisorsaDataScadenzaContratto = $_POST['nuovaRisorsaDataScadenzaContratto'];
                $nuovaRisorsaMensile = $_POST['nuovaRisorsaMensile'];
                $nuovaRisorsaRAL = $_POST['nuovaRisorsaRAL'];
                $nuovaRisorsaStato = $_POST['nuovaRisorsaStato'];
                $nuovaRisorsaPosizione = $_POST['nuovaRisorsaPosizione'];
                $nuovaRisorsaResp = $_POST['nuovaRisorsaResp'];
                $nuovaRisorsaStoricoDatePosizioni = $_POST['nuovaRisorsaStoricoDatePosizioni'];
                $nuovaRisorsaTitolo = "$nuovaRisorsaNome $nuovaRisorsaCognome";

                echo "<p>Creo nuova risorsa... $nuovaRisorsaDataAssunzione</p>";
                $post_arr = array(
                    'post_title'   => $nuovaRisorsaTitolo,
                    'post_status'  => 'publish',
                    'post_type' => 'risorse',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'risorsaNome' => $nuovaRisorsaNome,
                        'risorsaUser' => $nuovaRisorsaUser,
                        'risorsaCognome' => $nuovaRisorsaCognome,
                        'risorsaDataNascita' => $nuovaRisorsaDataNascita,
                        'risorsaComuneNascita' => $nuovaRisorsaComuneNascita,
                        'risorsaProvNascita' => $nuovaRisorsaProvNascita,
                        'risorsaCittadinanza' => $nuovaRisorsaCittadinanza,
                        'risorsaCF' => $nuovaRisorsaCF,
                        'risorsaIndirizzoResidenza' => $nuovaRisorsaIndirizzoresidenza,
                        'risorsaComuneResidenza' => $nuovaRisorsaComuneResidenza,
                        'risorsaProvResidenza' => $nuovaRisorsaProvResidenza,
                        'risorsaCAPResidenza' => $nuovaRisorsaCAPResidenza,
                        'risorsaTelefono' => $nuovaRisorsaTelefono,
                        'risorsaEmail' => $nuovaRisorsaEmail,
                        'risorsaResp' => $nuovaRisorsaResp,
                        'risorsaElencoRagSoc' => $nuovaRisorsaRagSoc,
                        'risorsaElencoDateAss' => $nuovaRisorsaDataAssunzione,
                        'risorsaInquadramento' => $nuovaRisorsaInquadramento,
                        'risorsaLivello' => $nuovaRisorsaLivello,
                        'risorsaTipoContratto' => $nuovaRisorsaTipoContratto,
                        'risorsaDurataContratto' => $nuovaRisorsaDurataContratto,
                        'risorsaDataScadenzaContratto' => $nuovaRisorsaDataScadenzaContratto,
                        'risorsaMensile' => $nuovaRisorsaMensile,
                        'risorsaRAL' => $nuovaRisorsaRAL,
                        'risorsaStato' => $nuovaRisorsaStato,
                        'risorsaStoricoPosizioni' => $nuovaRisorsaPosizione,
                        'risorsaStoricoDatePosizioni' => $nuovaRisorsaStoricoDatePosizioni,
                        'risorsaAlert' => '',
                    )
                );

                ?>

                <?php

                if ($nuovaRisorsaNome && $nuovaRisorsaNome !="" && $nuovaRisorsaCognome && $nuovaRisorsaCognome !="") {
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>La risorsa <span class='text-black font-600'>$nuovaRisorsaTitolo</span> è stata registrata!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>RISORSA NON REGISTRATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-risorse";
                        }, 2500);
                    </script>
                </div>

            </div> 
        </div>
    </div>
</div>

<?php } else {
    get_template_part('pagina-riservata');
 } ?>

<?php get_footer('vuoto');?>