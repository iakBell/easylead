<?php
/*Template name: modifica risorsa*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica risorsa</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                                
                <?php 
                $risorsaId = $_POST['risorsaId'];
                $modrisorsaNome = $_POST['modrisorsaNome'];
                $modrisorsaCognome = $_POST['modrisorsaCognome'];
                $modrisorsaDataNascita = $_POST['modrisorsaDataNascita'];
                $modrisorsaComuneNascita = $_POST['modrisorsaComuneNascita'];
                $modrisorsaProvNascita = $_POST['modrisorsaProvNascita'];
                $modrisorsaCittadinanza = $_POST['modrisorsaCittadinanza'];
                $modrisorsaCF = $_POST['modrisorsaCF'];
                $modrisorsaIndirizzoResidenza = $_POST['modrisorsaIndirizzoResidenza'];
                $modrisorsaComuneResidenza = $_POST['modrisorsaComuneResidenza'];
                $modrisorsaProvResidenza = $_POST['modrisorsaProvResidenza'];
                $modrisorsaCAPResidenza = $_POST['modrisorsaCAPResidenza'];
                $modrisorsaTelefono = $_POST['modrisorsaTelefono'];
                $modrisorsaEmail = $_POST['modrisorsaEmail'];
                $modrisorsaRagSoc = $_POST['modrisorsaRagSoc'];
                $modrisorsaDataAssunzione = $_POST['modrisorsaDataAssunzione'];
                $modrisorsaPosizione = $_POST['modrisorsaPosizione'];
                $modrisorsaLivello = $_POST['modrisorsaLivello'];
                $modrisorsaTipoContratto = $_POST['modrisorsaTipoContratto'];
                $modrisorsaOrarioLavoro = $_POST['modrisorsaOrarioLavoro'];
                $modRisorsaDurataContratto = $_POST['modRisorsaDurataContratto'];
                $modrisorsaDataScadenzaContratto = $_POST['modrisorsaDataScadenzaContratto'];
                $modrisorsaMensile = $_POST['modrisorsaMensile'];
                $modrisorsaRAL = $_POST['modrisorsaRAL'];
                $modrisorsaStato = $_POST['modrisorsaStato'];
                $modrisorsaResp = $_POST['modrisorsaResp'];
                $modrisorsaUser = $_POST['modrisorsaUser'];
                $modRisorsaTit = "$modrisorsaNome $modrisorsaCognome";

                echo "<p>Modifico risorsa...</p>";
                $post_arr = array(
                    'ID' => $risorsaId,
                    'post_title'   => $modRisorsaTit,
                    'post_status'  => 'publish',
                    'post_type' => 'risorse',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'risorsaNome' => $modrisorsaNome,
                        'risorsaCognome' => $modrisorsaCognome,
                        'risorsaDataNascita' => $modrisorsaDataNascita,
                        'risorsaComuneNascita' => $modrisorsaComuneNascita,
                        'risorsaProvNascita' => $modrisorsaProvNascita,
                        'risorsaCittadinanza' => $modrisorsaCittadinanza,
                        'risorsaCF' => $modrisorsaCF,
                        'risorsaIndirizzoResidenza' => $modrisorsaIndirizzoResidenza,
                        'risorsaComuneResidenza' => $modrisorsaComuneResidenza,
                        'risorsaProvResidenza' => $modrisorsaProvResidenza,
                        'risorsaCAPResidenza' => $modrisorsaCAPResidenza,
                        'risorsaTelefono' => $modrisorsaTelefono,
                        'risorsaEmail' => $modrisorsaEmail,
                        'risorsaRagSoc' => $modrisorsaRagSoc,
                        'risorsaDataAssunzione' => $modrisorsaDataAssunzione,
                        'risorsaPosizione' => $modrisorsaPosizione,
                        'risorsaLivello' => $modrisorsaLivello,
                        'risorsaTipoContratto' => $modrisorsaTipoContratto,
                        'risorsaOrarioLavoro' => $modrisorsaOrarioLavoro,
                        'risorsaDurataContratto' => $modRisorsaDurataContratto,
                        'risorsaDataScadenzaContratto' => $modrisorsaDataScadenzaContratto,
                        'risorsaMensile' => $modrisorsaMensile,
                        'risorsaRAL' => $modrisorsaRAL,
                        'risorsaStato' => $modrisorsaStato,
                        'risorsaUser' => $modrisorsaUser,
                        'risorsaResp' => $modrisorsaResp,
                    )
                );

                ?>

                <?php
    echo "modRisorsaDurataContratto: $modRisorsaDurataContratto";
                if ($modrisorsaNome && $modrisorsaNome !="" && $modrisorsaCognome && $modrisorsaCognome !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>La risorsa <span class='text-black font-600'>$modRisorsaTit</span> è stata modificata!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>RISORSA NON MODIFICATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/risorsa?rsr=<?php echo $risorsaId;?>";
                        }, 3500);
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