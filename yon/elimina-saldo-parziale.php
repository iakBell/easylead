<?php
/*Template name: elimina saldo parziale*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Controllo autorizzazione: solo amministrazione e administrator
    if (!in_array('administrator', $current_user->roles) && !in_array('amministrazione', $current_user->roles)) {
        echo "<div class='mt-5 text-center w-100'><h2>Accesso negato</h2><p>Non hai i permessi necessari per visualizzare questa pagina.</p><p>Questa pagina è riservata agli amministratori.</p></div>";
        get_footer('vuoto');
        exit;
    }
    // echo "<div class='ms-5'>Salve $my_user</div>";

   $fattId = $_GET["fattId"];
   $saldoParzID = $_GET["saldoParzID"];
    
    $the_queryFattura = new WP_Query( array( 'post_type' => 'fatture','page_id' => $fattId) );
    if ( $the_queryFattura->have_posts() ) {
        while ( $the_queryFattura->have_posts() ) {
            $the_queryFattura->the_post();
            $fatturaSaldoParzEuro = get_post_meta($post->ID, 'fatturaSaldoParzEuro', true);
            $fatturaSaldoParzCent = get_post_meta($post->ID, 'fatturaSaldoParzCent', true);
            $fatturaSaldoParzDate = get_post_meta($post->ID, 'fatturaSaldoParzDate', true);
        }
    }
    echo "$fatturaSaldoParzEuro<br>";
    $fatturaSaldoParzEuroArray = explode("|", $fatturaSaldoParzEuro);
    $fatturaSaldoParzCentArray = explode("|", $fatturaSaldoParzCent);
    $fatturaSaldoParzDateArray = explode("|", $fatturaSaldoParzDate);
    
    // Se $saldoParzID = 0, rimuovi solo il primo elemento (indice 0)
    // Altrimenti rimuovi 1 elemento a partire dall'indice $saldoParzID
    $offset = $saldoParzID;
    $length = 1; // Rimuovi sempre 1 elemento
    
    array_splice($fatturaSaldoParzEuroArray, $offset, $length);
    array_splice($fatturaSaldoParzCentArray, $offset, $length);
    array_splice($fatturaSaldoParzDateArray, $offset, $length);
    
    $fatturaSaldoParzEuroNew = implode("|", $fatturaSaldoParzEuroArray);
    echo "$fatturaSaldoParzEuroNew<br>";
    $fatturaSaldoParzCentNew = implode("|", $fatturaSaldoParzCentArray);
    $fatturaSaldoParzDateNew = implode("|", $fatturaSaldoParzDateArray);
    // CARICARE CONTRATTO PER RECUPERARE ELENCO FATTURE 
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registrazione nuova fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php //echo "$fattIdPost $fatturaNotaInserimento $fatturaNotaStorno $fatturaNotaGenerale data: $fatturaDataEffettiva";?>
                <?php
                // registro la fattura
                $post_arr = array(
                    'ID'   => $fattId,
                    'meta_input'   => array(
                        'fatturaSaldoParzEuro' => $fatturaSaldoParzEuroNew,
                        'fatturaSaldoParzCent' => $fatturaSaldoParzCentNew,
                        'fatturaSaldoParzDate' => $fatturaSaldoParzDateNew
                    )
                );
                
                if ($fattId && $fattId !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Saldo parziale è stato eliminato</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>SALDO PARZIALE NON ELIMINATO</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }    
                ?>

                <p class="text-center">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattId;?>";
                        }, 2000);
                    </script>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>