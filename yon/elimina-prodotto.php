<?php
/*Template name: elimina prodotto*/
?>
    <?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Verifica che l'utente abbia i permessi necessari
    if ($ruolo != "gestore" && $ruolo != "amministrazione" && $ruolo != "administrator") {
        ?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina prodotto</strong></h1>
            </div> 
            <div class="col-12 mb-5">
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
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina prodotto</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                    <?php 
// Verifica nonce per sicurezza CSRF
if (!isset($_POST['elimina_prodotto_nonce']) || !wp_verify_nonce($_POST['elimina_prodotto_nonce'], 'elimina_prodotto_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

                        $eliminaProdottoID = isset($_POST['eliminaProdottoID']) ? intval($_POST['eliminaProdottoID']) : 0;
                    // cercare in tutti i listini che lo contengono e toglierlo
                    $post_arr = array(
                        'ID'   => $eliminaProdottoID,
                        'post_status'  => 'draft',
                        'post_type' => 'prodotti',
                        );?>

                    <?php
                    if ($eliminaProdottoID && $eliminaProdottoID!="" && $eliminaProdottoID!="0") {
                        $post_upd = wp_update_post( $post_arr );
                    }

                    if (!is_wp_error($post_upd)) {
                        echo "<p class='text-center'>Prodotto eliminato</p>";
                        //ora va tolto da tutti i listini in cui si trova
                        // INIZIO CANCELLAZIONE DAI LISTINI
                        $the_queryListino = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish') );
                        if ( $the_queryListino->have_posts() ) {
                            while ( $the_queryListino->have_posts() ) {
                                $the_queryListino->the_post();
                                $listinoID = get_the_ID();
                                $listinoTit = get_the_title();
                                $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                $listinoElencoProdArray = explode(",",$listinoElencoProd);
                                $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                                $prodPresente=in_array($eliminaProdottoID,$listinoElencoProdArray);
                                if ($prodPresente && $prodPresente!="") {   
                                    $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                                    $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
                                    $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                                    $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);   
                                    for ($ql=0;$ql<$listinoElencoProdArrayTot;$ql++) {
                                        if ($listinoElencoProdArray[$ql]==$eliminaProdottoID) {
                                               array_splice($listinoElencoProdArray, $ql, 1);
                                               array_splice($listinoElencoProdEuroArray, $ql, 1);
                                               array_splice($listinoElencoProdCentArray, $ql, 1);
                                        }
                                    }
                                    $listinoElencoProd = implode(",",$listinoElencoProdArray);
                                    $listinoElencoProdEuro = implode(",",$listinoElencoProdEuroArray);
                                    $listinoElencoProdCent = implode(",",$listinoElencoProdCentArray);
                                    $post_arrList = array(
                                        'ID' => $listinoID,
                                        'post_status'  => 'publish',
                                        'post_type' => 'listini',
                                        'post_author'  => get_current_user_id(),
                                        'meta_input'   => array(
                                            'listinoElencoProd' => $listinoElencoProd,
                                            'listinoElencoProdEuro' => $listinoElencoProdEuro,
                                            'listinoElencoProdCent' => $listinoElencoProdCent,
                                    )
                                    );
                                    $post_idList = wp_update_post( $post_arrList );
                                    echo "<p>Il prodotto è stato eliminato dal listino $listinoTit</p>";
                                }
                            }
                            unset($ql);
                            unset($post_arrList);
                            unset($post_idList);
                        }
                        // FINE CANCELLAZIONE DAI LISTINI
                        // INIZIO CANCELLAZIONE DAI PREVENTIVI
                        $the_queryPreventivi = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish') );
                        if ( $the_queryPreventivi->have_posts() ) {
                            while ( $the_queryPreventivi->have_posts() ) {
                                $the_queryPreventivi->the_post();
                                $prevID = get_the_ID();
                                $prevTit = get_the_title();
                                $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                                $prevElencoProdArray = explode(",",$prevElencoProd);
                                $prevElencoProdArrayTot = count($prevElencoProdArray);
                                
                                $prodPresentePrev=in_array($eliminaProdottoID,$prevElencoProdArray);
                                if ($prodPresentePrev && $prodPresentePrev!="") {
                                    $prevListRifProd = get_post_meta($post->ID, 'prevListRifProd', true);
                                    $prevListRifProdArray = explode(",",$prevListRifProd);
                                    $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
                                    $prevElencoQtaProdArray = explode(",",$prevElencoQtaProd);
                                    $prevElencoIvaProd = get_post_meta($post->ID, 'prevElencoIvaProd', true);
                                    $prevElencoIvaProdArray = explode(",",$prevElencoIvaProd);
                                    $prevElencoScontoProd = get_post_meta($post->ID, 'prevElencoScontoProd', true);
                                    $prevElencoScontoProdArray = explode(",",$prevElencoScontoProd);
                                    $prevElencoTipoScontoProd = get_post_meta($post->ID, 'prevElencoTipoScontoProd', true);
                                    $prevElencoTipoScontoProdArray = explode(",",$prevElencoTipoScontoProd);
                                    for ($qp=0;$qp<$prevElencoProdArrayTot;$qp++) {
                                        if ($prevElencoProdArray[$qp]==$eliminaProdottoID) {
                                               array_splice($prevElencoProdArray, $qp, 1);
                                               array_splice($prevElencoQtaProdArray, $qp, 1);
                                               array_splice($prevElencoIvaProdArray, $qp, 1);
                                               array_splice($prevElencoScontoProdArray, $qp, 1);
                                               array_splice($prevElencoTipoScontoProdArray, $qp, 1);
                                        }
                                    }
                                    $prevElencoProd = implode(",",$prevElencoProdArray);
                                    $prevListRifProd = implode(",",$prevListRifProdArray);
                                    $prevElencoQtaProd = implode(",",$prevElencoQtaProdArray);
                                    $prevElencoIvaProd = implode(",",$prevElencoIvaProdArray);
                                    $prevElencoScontoProd = implode(",",$prevElencoScontoProdArray);
                                    $prevElencoTipoScontoProd = implode(",",$prevElencoTipoScontoProdArray);
                                    $post_arrPrev = array(
                                        'ID' => $prevID,
                                        'post_status'  => 'publish',
                                        'post_type' => 'preventivi',
                                        'post_author'  => get_current_user_id(),
                                        'meta_input'   => array(
                                            'prevElencoProd' => $prevElencoProd,
                                            'prevListRifProd' => $prevListRifProd,
                                            'prevElencoQtaProd' => $prevElencoQtaProd,
                                            'prevElencoIvaProd' => $prevElencoIvaProd,
                                            'prevElencoScontoProd' => $prevElencoScontoProd,
                                            'prevElencoTipoScontoProd' => $prevElencoTipoScontoProd,
                                    )
                                    );
                                    $post_idPrev = wp_update_post( $post_arrPrev );
                                    echo "<p>Il prodotto è stato eliminato dal preventivo $prevTit</p>";
                                }
                            }
                            unset($qp);
                            unset($post_arrPrev);
                            unset($post_idPrev);
                        }
                        // FINE CANCELLAZIONE DAI PREVENTIVI
                    } else {
                        echo "<p class='text-center'>ERRORE! NON è stato possibile eliminare il prodotto.<br>Descrizione dell'errore:<br>";
                        echo $post_upd->get_error_message();
                        echo "</p>";
                    }
                    ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-prodotti";
                        }, 2500);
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