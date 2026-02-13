<?php
/*Template name: crea fattura*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";
// CONTIENE ERRORE/I
$fattContrID= $_POST['fattContrID'];
$NumFatt = $_POST['NumFatt'];
$fattTitolo = "Fatt. $NumFatt contr. $fattContrID";
$dataOggi = date_create("now");
$dataOggiV = date_format($dataOggi,"d/m/Y");
$ImportoRata = $_POST['ImportoRata'];
// echo $dataOggiV;
// CARICARE CONTRATTO PER RECUPERARE ELENCO FATTURE 
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registrazione nuova fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // registro la fattura
                $post_arr = array(
                    'post_title'   => $fattTitolo,
                    'post_status'  => 'publish',
                    'post_type' => 'fatture',
                    'post_author'  => $my_user_id,
                    'meta_input'   => array(
                        'fatturaContrRif' => $fattContrID,
                        'fatturaNum' => $NumFatt,
                        'fatturaStato' => "Emittibile",
                        'fatturaDataEffettiva' => $dataOggiV,
                        'fatturaImportoNetto' => $ImportoRata
                    )
                );
                
                if ($fattTitolo && $fattTitolo !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Fattura $fattTitolo è stato creata</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON REGISTRATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/contratto?contr=<?php echo $fattContrID;?>";
                        }, 3000);
                    </script>
                </div>
                <p class="text-center">
                    
                </p>
            </div> 
        </div>
    </div>
</div>
<?PHP } ?>
<?php get_footer('vuoto');?>