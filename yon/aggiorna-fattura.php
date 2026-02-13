<?php
/*Template name: aggiorna fattura*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    // Verifica CSRF nonce
    if (!isset($_POST['aggiorna_fattura_nonce']) || !wp_verify_nonce($_POST['aggiorna_fattura_nonce'], 'aggiorna_fattura_action')) {
        echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore di sicurezza: verifica nonce fallita.</p></div></div></div></div>";
        exit;
    }

    $fattIdPost = $_POST["fattId"];
    $fatturaContrRif= $_POST['fatturaContrRif'];
    $fatturaNum = $_POST['fatturaNum'];
    $fatturaCambioKli = $_POST['fatturaCambioKli'];
    $fatturaNotaImportoCustom = $_POST['fatturaNotaImportoCustom'];
    $fatturaStatoNew = $_POST['fatturaStatoNew'];
    // echo "fatturaStatoNew: $fatturaStatoNew<br>";
    $fattTitolo = "Fatt. $fatturaNum contr. $fatturaContrRif";
    $fatturaDataEffettiva = $_POST['fatturaDataEffettiva'];
    $fatturaNotaInserimento = $_POST["fatturaNotaInserimento"];
    $fatturaNotaStorno = $_POST["fatturaNotaStorno"];
    $fatturaNotaGenerale = $_POST["fatturaNotaGenerale"];
    $fatturaGestione = $_POST["fatturaGestione"];
    // echo "fatturaStatoNew: $fatturaStatoNew e fatturaGestione: $fatturaGestione";
    $fatturaImportoCustomEuro = $_POST["fatturaImportoCustomEuro"];
    $fatturaImportoCustomCent = $_POST["fatturaImportoCustomCent"];
    if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="") {
        if ($fatturaImportoCustomCent=="") {
            $fatturaImportoCustomCent ="00";
        }
    }
    $fatturaNotaImportoCustom = $_POST["fatturaNotaImportoCustom"];
    $fatturaIDFic = $_POST["fatturaIDFic"];
    $fatturaDataFic = $_POST["fatturaDataFic"];
    $saldoParzialeEuroNew = $_POST["saldoParzialeEuro"];
    $saldoParzialeCentNew = $_POST["saldoParzialeCent"];
    $saldoParzialeDateNew = $_POST["saldoParzialeDate"];
    if (!$saldoParzialeDateNew || $saldoParzialeDateNew=="") {
        $saldoParzialeDateNew = date("Y-m-d");
    }
    $the_queryFattura = new WP_Query( array( 'post_type' => 'fatture','page_id' => $fattIdPost) );
    if ( $the_queryFattura->have_posts() ) {
        while ( $the_queryFattura->have_posts() ) {
            $the_queryFattura->the_post();
            $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
            // echo "fatturaStato originale: $fatturaStato<br>";
            $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
            $fatturaSaldoParzEuroOrig = get_post_meta($post->ID, 'fatturaSaldoParzEuro', true);
            $fatturaSaldoParzCentOrig = get_post_meta($post->ID, 'fatturaSaldoParzCent', true);
            $fatturaSaldoParzDateOrig = get_post_meta($post->ID, 'fatturaSaldoParzDate', true);
        }
    }
    if ($fatturaGestione == "Interna") {
        if ($fatturaStatoNew && $fatturaStatoNew!="") {
            $fatturaStato=$fatturaStatoNew;
        } else {
            $fatturaStato = "Emittibile";
        }
        $fattVerifica=1;
        // echo "SONO NELL'INTERNA, quindifatturaStato: $fatturaStato";
    } else {
        $fatturaStato = "Emittibile";
        if ($fatturaSaldoParzEuroOrig && $fatturaSaldoParzEuroOrig!="") {
            $saldoParzialeEuro = $fatturaSaldoParzEuroOrig."|".$saldoParzialeEuroNew;
            $saldoParzialeCent = $fatturaSaldoParzCentOrig."|".$saldoParzialeCentNew;
            $saldoParzialeDate = $fatturaSaldoParzDateOrig."|".$saldoParzialeDateNew;
            $fatturaStato = "Parzialmente saldata";
        } else {
            $saldoParzialeEuro = $saldoParzialeEuroNew;
            $saldoParzialeCent = $saldoParzialeCentNew;
            $saldoParzialeDate = $saldoParzialeDateNew;
            $fatturaStato = "Emittibile";
        }
        if ($fatturaIDFic && $fatturaIDFic!="0") {
            $fatturaStato = "Emessa";
        }
        if ($fatturaEsitoDataFic && $fatturaEsitoDataFic!="0") {
            $fatturaStato = "Emessa";
        }
        if ($fatturaStatoFic =="paid") {
            $fatturaStato = "Saldata";
        }
        if ($notacreditoIDFic && $notacreditoIDFic!="0") {
            $fatturaStato = "Nota di credito";
        }
        $fattVerifica=1;
        if (!$fatturaNotaImportoCustom || $fatturaNotaImportoCustom=="") {
            if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="" || $fatturaImportoCustomEuro=="0") {
                $fattVerifica=0;
            }
        }
    }
    // echo "fatturaStato finale: $fatturaStato<br>";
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
                    'ID'   => $fattIdPost,
                    'post_title'   => $fattTitolo,
                    'post_status'  => 'publish',
                    'post_type' => 'fatture',
                    'post_author'  => $my_user_id,
                    'meta_input'   => array(
                        'fatturaNum' => $fatturaNum,
                        'fatturaContrRif' => $fatturaContrRif,
                        'fatturaStato' => $fatturaStato,
                        'fatturaDataEffettiva' => $fatturaDataEffettiva,
                        'fatturaNotaInserimento' => $fatturaNotaInserimento,
                        'fatturaNotaStorno' => $fatturaNotaStorno,
                        'fatturaNotaGenerale' => $fatturaNotaGenerale,
                        'fatturaGestione' => $fatturaGestione,
                        'fatturaImportoCustomEuro' => $fatturaImportoCustomEuro,
                        'fatturaImportoCustomCent' => $fatturaImportoCustomCent,
                        'fatturaIDFic' => $fatturaIDFic,
                        'fatturaDataFic' => $fatturaDataFic,
                        'fatturaSaldoParzEuro' => $saldoParzialeEuro,
                        'fatturaSaldoParzCent' => $saldoParzialeCent,
                        'fatturaSaldoParzDate' => $saldoParzialeDate,
                        'fatturaCambioKli' => $fatturaCambioKli,
                        'fatturaNotaImportoCustom' => $fatturaNotaImportoCustom
                    )
                );
                
                if ($fattTitolo && $fattTitolo !="" && $fattVerifica==1) {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Fattura $fattTitolo è stata aggiornata</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON AGGIORNATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>";
                        }, 2500);
                    </script>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>