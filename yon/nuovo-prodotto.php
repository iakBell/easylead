<?php
/*Template name: nuovo prodotto*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Crea nuovo prodotto</strong></h1>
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Crea nuovo prodotto</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                <?php 
// Verifica nonce per sicurezza CSRF
if (!isset($_POST['nuovo_prodotto_nonce']) || !wp_verify_nonce($_POST['nuovo_prodotto_nonce'], 'nuovo_prodotto_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}
                
                // Validazione e sanitizzazione dei dati POST
                $nuovoProdottoNome = isset($_POST['nuovoProdottoNome']) ? sanitize_text_field($_POST['nuovoProdottoNome']) : '';
                $nuovoProdottoContent = isset($_POST['nuovoProdottoContent']) ? sanitize_textarea_field($_POST['nuovoProdottoContent']) : '';
                $nuovoProdottoDescrizione = isset($_POST['nuovoProdottoDescrizione']) ? sanitize_textarea_field($_POST['nuovoProdottoDescrizione']) : '';
                $nuovoProdottoDisponibile = isset($_POST['nuovoProdottoDisponibile']) ? sanitize_text_field($_POST['nuovoProdottoDisponibile']) : '';
                $nuovoProdottoCodice = isset($_POST['nuovoProdottoCodice']) ? sanitize_text_field($_POST['nuovoProdottoCodice']) : '';
                $nuovoProdottoEAN = isset($_POST['nuovoProdottoEAN']) ? sanitize_text_field($_POST['nuovoProdottoEAN']) : '';
                $prodPrezzoInternoEuro = isset($_POST['nuovoProdottoPrezzoEuro']) ? intval($_POST['nuovoProdottoPrezzoEuro']) : 0;
                $prodPrezzoInternoCent = isset($_POST['nuovoProdottoPrezzoCent']) ? intval($_POST['nuovoProdottoPrezzoCent']) : 0;
                $nuovoProdottoIva = isset($_POST['nuovoProdottoIva']) ? intval($_POST['nuovoProdottoIva']) : 0;
                $nuovoProdottoMarca = isset($_POST['nuovoProdottoMarca']) ? sanitize_text_field($_POST['nuovoProdottoMarca']) : '';
                $nuovoProdottoTipologia = isset($_POST['nuovoProdottoTipologia']) ? intval($_POST['nuovoProdottoTipologia']) : 0;
                $nuovoProdottoListino = isset($_POST['nuovoProdottoListino']) ? intval($_POST['nuovoProdottoListino']) : 0;
                // echo "id tipologia: $nuovoProdottoTipologia";
                // deduco la categoria
                $the_queryTipo = new WP_Query( array( 'post_type' => 'tipologie', 'page_id' => $nuovoProdottoTipologia) );
                if ( $the_queryTipo->have_posts() ) {
                    while ( $the_queryTipo->have_posts() ) {
                        $the_queryTipo->the_post();
                        $tipologiaKategoriaRif = get_post_meta($post->ID, 'tipologiaKategoriaRif', true);
                        // echo "cat rif della tipo: $tipologiaKategoriaRif";
                    }
                }

                $post_arr = array(
                    'post_title'  => $nuovoProdottoNome,
                    'post_status'  => 'publish',
                    'post_type' => 'prodotti',
                    'post_content' => $nuovoProdottoContent,
                    'meta_input' => array(
                        'prodDisponibile' => $nuovoProdottoDisponibile,
                        'prodDescrizione' => $nuovoProdottoDescrizione,
                        'prodCodice' => $nuovoProdottoCodice,
                        'prodEAN' => $nuovoProdottoEAN,
                        'prodPrezzoInternoEuro' => $prodPrezzoInternoEuro,
                        'prodPrezzoInternoCent' => $prodPrezzoInternoCent,
                        'prodIva' => $nuovoProdottoIva,
                        'prodMarca' => $nuovoProdottoMarca,
                        'prodTipologia' => $nuovoProdottoTipologia,
                        'prodCategoria' => $tipologiaKategoriaRif,
                    )
                );?>

                <?php
                $post_new = wp_insert_post( $post_arr );

                if (!is_wp_error($post_new)) {
                    echo "<p class='text-center'>Sto creando il prodotto: $nuovoProdottoNome</p>";
                    //avvertire il listino che è stato scelto dal prodotto
                    //devo quindi prima caricarlo per ottenre la lista prodotti esistente
                    // CARICO TUTTI I LISTINI
                    if ($nuovoProdottoListino && $nuovoProdottoListino !="" && $nuovoProdottoListino !="0") {
                        $the_queryListino = new WP_Query( array( 'post_type' => 'listini', 'page_id' => $nuovoProdottoListino ) );
                        if ( $the_queryListino->have_posts() ) {
                            while ( $the_queryListino->have_posts() ) {
                                $the_queryListino->the_post();
                                $listinoId = get_the_ID();
                                $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                                $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                            }
                        }
                        //ora aggiorno la lista prodotti, euro e cent (euro e cent = 0)
                        if ($listinoElencoProd && $listinoElencoProd!="") {
                            $listinoElencoProd .= ",".$post_new;
                            $listinoElencoProdEuro .= ",0";
                            $listinoElencoProdCent .= ",00";
                        } else {
                            $listinoElencoProd = $post_new;
                            $listinoElencoProdEuro = "0";
                            $listinoElencoProdCent = "00";
                        }
                        $post_arrList = array(
                            'ID'  => $listinoId,
                            'post_type' => 'listini',
                            'meta_input' => array(
                                'listinoElencoProd' => $listinoElencoProd,
                                'listinoElencoProdEuro' => $listinoElencoProdEuro,
                                'listinoElencoProdCent' => $listinoElencoProdCent,
                                )
                            );
                            $post_newList = wp_update_post( $post_arrList );
                        }
                } else {
                    echo "<p class='text-center'>ERRORE! NON è stato possibile creare il prodotto $nuovoProdottoNome.<br>Descrizione dell'errore:<br>";
                    echo $post_new->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/prodotto?prd=<?php echo $post_new;?>";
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