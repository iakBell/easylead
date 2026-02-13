<?php
/*Template name: modifica prodotto*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica prodotto</strong></h1>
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica prodotto</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                    <?php 
// Verifica nonce per sicurezza CSRF
if (!isset($_POST['_wpnonce_modifica_prodotto']) || !wp_verify_nonce($_POST['_wpnonce_modifica_prodotto'], 'modifica_prodotto')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

                        $prodottoId = isset($_POST['prodottoId']) ? intval($_POST['prodottoId']) : 0;
                    // $modprodContent = isset($_POST['modprodContent']) ? sanitize_textarea_field($_POST['modprodContent']) : '';
                    $modProdottoTit = isset($_POST['modProdottoNome']) ? sanitize_text_field($_POST['modProdottoNome']) : '';
                    $modProdottoDisponibile = isset($_POST['modProdottoDisponibile']) ? sanitize_text_field($_POST['modProdottoDisponibile']) : '';
                    // $modProdottoNome = isset($_POST['modProdottoNome']) ? sanitize_text_field($_POST['modProdottoNome']) : '';
                    $modProdottoDescrizione = isset($_POST['modProdottoDescrizione']) ? sanitize_textarea_field($_POST['modProdottoDescrizione']) : '';
                    $modProdottoCodice = isset($_POST['modProdottoCodice']) ? sanitize_text_field($_POST['modProdottoCodice']) : '';
                    $modProdottoEAN = isset($_POST['modProdottoEAN']) ? sanitize_text_field($_POST['modProdottoEAN']) : '';
                    // $modProdottoPrezzo = isset($_POST['modProdottoPrezzo']) ? sanitize_text_field($_POST['modProdottoPrezzo']) : '';
                    $prodPrezzoInternoEuro = isset($_POST['modProdottoPrezzoEuro']) ? intval($_POST['modProdottoPrezzoEuro']) : 0;
                    $prodPrezzoInternoCent = isset($_POST['modProdottoPrezzoCent']) ? intval($_POST['modProdottoPrezzoCent']) : 0;
                    
                    $modProdottoIva = isset($_POST['modProdottoIva']) ? intval($_POST['modProdottoIva']) : 0;
                    $modProdottoMarca = isset($_POST['modProdottoMarca']) ? sanitize_text_field($_POST['modProdottoMarca']) : '';
                    // $modProdottoCategoria = isset($_POST['modProdottoCategoria']) ? intval($_POST['modProdottoCategoria']) : 0;
                    $modProdottoTipologia = isset($_POST['modProdottoTipologia']) ? intval($_POST['modProdottoTipologia']) : 0;
                    $modProdottoListino = isset($_POST['modProdottoListino']) ? intval($_POST['modProdottoListino']) : 0;
                    // $fornitoreListini = $_POST['modFornitoreListini'];

                    $the_queryTipo = new WP_Query( array( 'post_type' => 'tipologie', 'page_id' => $modProdottoTipologia) );
                    if ( $the_queryTipo->have_posts() ) {
                        while ( $the_queryTipo->have_posts() ) {
                            $the_queryTipo->the_post();
                            $tipologiaKategoriaRif = get_post_meta($post->ID, 'tipologiaKategoriaRif', true);
                            // echo "cat rif della tipo: $tipologiaKategoriaRif";
                        }
                    }
                    
                    $post_arr = array(
                        'ID'   => $prodottoId,
                        'post_title'  => $modProdottoTit,
                        'post_status'  => 'publish',
                        'post_type' => 'prodotti',
                        // 'post_content' => $modprodContent,
                        'meta_input' => array(
                            'prodDisponibile' => $modProdottoDisponibile,
                            // 'prodNome' => $modProdottoNome,
                            'prodDescrizione' => $modProdottoDescrizione,
                            'prodCodice' => $modProdottoCodice,
                            'prodEAN' => $modProdottoEAN,
                            // 'prodPrezzo' => $modProdottoPrezzo,
                            'prodPrezzoInternoEuro' => $prodPrezzoInternoEuro,
                            'prodPrezzoInternoCent' => $prodPrezzoInternoCent,
                            'prodIva' => $modProdottoIva,
                            'prodMarca' => $modProdottoMarca,
                            'prodTipologia' => $modProdottoTipologia,
                            'prodCategoria' => $tipologiaKategoriaRif,
                            'prodListino' => $modProdottoListino,
                            )
                        );?>

                    <?php
                    $post_upd = wp_update_post( $post_arr );

                    if (!is_wp_error($post_upd)) {
                        echo "<p class='text-center'>Sto modificando il prodotto: $modProdottoTit ($prodottoId)</p>";
                    } else {
                        echo "<p class='text-center'>ERRORE! NON è stato possibile modificare il prodotto: $modProdottoTit ($prodottoId).<br>Descrizione dell'errore:<br>";
                        echo $post_upd->get_error_message();
                        echo "</p>";
                    }
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/prodotto?prd=<?php echo $prodottoId;?>";
                            }, 3000);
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