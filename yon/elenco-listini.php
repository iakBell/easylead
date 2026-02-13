<?php
/*Template name: elenco listini*/
?>
<?php get_header();?>


<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    
    ?>

<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
    
                <h1 class="mb-0"><strong>Listini</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button class='ms-auto me-3 bottoncino-verde' title="aggiungi nuovo listino" data-bs-toggle='modal' data-bs-target='#listinoNuovo'><i class='ph ph-plus'></i></button>
                <?php } ?>
            </div>
            <div class="col-12">
                <div class="table-responsive font-14">
                    <table class="table">
                        <thead>
                            <tr id='elenco_emitt'>
                                <th scope="col">Nome</th>
                                <th scope="col">Fornitore</th>
                                <th scope="col">Visibilità</th>
                                <th scope="col">Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // LOOP PRINCIPALE EMITTENTI
                            $the_queryEmitt = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish') );
                            if ( $the_queryEmitt->have_posts() ) {
                                while ( $the_queryEmitt->have_posts() ) {
                                    $the_queryEmitt->the_post();
                                    $listinoId = get_the_ID();
                                    $listinoTit = get_the_title();
                                    $listinoVisibile = get_post_meta($post->ID, 'listinoVisibile', true);
                                    $listinoFornitoreRif = get_post_meta($post->ID, 'listinoFornitoreRif', true);
                                    $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                    if ($listinoElencoProd && $listinoElencoProd!="") {
                                        $listinoElencoProdArray = explode(",",$listinoElencoProd);
                                        $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                                        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                                        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                                    }
                                    // INIZIO SCHEDA LISTINO
                                    echo "<tr id='listino_$listinoId'>";
                                        echo "<td>";
                                            echo "<span class='listinoNome'>$listinoTit</span>";
                                        echo "</td>";
                                        echo "<td>";
                                        if ($listinoFornitoreRif && $listinoFornitoreRif!="") {
                                            $the_queryFornitori = new WP_Query( array( 'post_type' => 'fornitori', 'page_id' => $listinoFornitoreRif) );
                                            if ( $the_queryFornitori->have_posts() ) {
                                                while ( $the_queryFornitori->have_posts() ) {
                                                    $the_queryFornitori->the_post();
                                                    $fornitoreId = get_the_ID();
                                                    $fornitoreTit = get_the_title();
                                                    echo "<span class='listinoFornitore'>$fornitoreTit</span>";
                                                }
                                            }
                                        } else {
                                            echo "<span class='listinoFornitore'>Nessun fornitore</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>";
                                            echo "<span class='listinoVisibilita'>$listinoVisibile</span>";
                                        echo "</td>";
                                        // AZIONI
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") {
                                                    // echo "<a href='/emittente?k=$emittId' class='bottoncino-brand mx-2'><i class='ph-bold ph-eye'></i></a>";
                                                    // echo "<button onclick='jQuery(\"#modListino_$listinoId\").toggle();' title='vedi prodotti di questo listino' class='bottoncino-brand mx-2'><i class='ph-bold ph-list-checks'></i></button>";
                                                    echo "<a href='".home_url()."/listino?lstn=$listinoId' title='modifica e aggiungi prodotti a questo listino' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></a>";
                                                    echo "<button onclick='listinoElimina($listinoId)' class='bottoncino-rosso mx-2 d-none'><i class='ph-bold ph-trash'></i></button>";
                                                }
                                            echo "</div>";
                                        echo "</td>";
                                    
                                    echo "</tr>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="scegliProdotti" tabindex="-1" aria-labelledby="scegliProdottiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="scegliProdottiLabel">Scegli prodotti per questo lisitno</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuova-emittente" name="registraNuovaEmitt" onsubmit="return false;">
                <div class="modal-body">
                    <?php
                    // INIZIO CERCA PRODOTTI
                    $the_queryTuttiProdotti = new WP_Query( array( 'post_type' => 'prodotti', 'post_status' => 'publish') );
                    if ( $the_queryTuttiProdotti->have_posts() ) {
                        while ( $the_queryTuttiProdotti->have_posts() ) {
                            $the_queryTuttiProdotti->the_post();
                            $prodottiId = get_the_ID();
                            $prodottiTitolo = get_the_title();
                            $prodottiNome = get_post_meta($post->ID, 'prodNome', true);
                            $prodottiListino = get_post_meta($post->ID, 'prodListino', true);
                            $prodottiListinoArray = explode(",",$prodottiListino);
                            $prodottiListinoArrayTot = count($prodottiListinoArray);
                            echo "$prodottiTitolo<br>";
                        }
                    }
                    ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Chiudi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="listinoNuovo" tabindex="-1" aria-labelledby="listinoNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="listinoNuovoLabel">Nuovo listino</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuovo-listino" name="registraNuovoListino" onsubmit="return false;">
                <?php wp_nonce_field('nuovo_listino_action', 'nuovo_listino_nonce'); ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-12">
                            <label for="listinoNuovoNome" class="form-label">Nome</label>
                            <input type="text" id="listinoNuovoNome" name="listinoNuovoNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-4">
                            <label for="listinoNuovoVisibile" class="form-label">Visibile</label>
                            <select name="listinoNuovoVisibile" class="form-select">
                                <option value="si" selected>sì</option>
                                <option value="no">no</option>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-8">
                            <label for="listinoNuovoFornitore" class="form-label">Fornitore</label>
                            <select name="listinoNuovoFornitore" class="form-select">
                                <?php 
                                $the_queryTuttiFornitori = new WP_Query( array( 'post_type' => 'fornitori', 'post_status' => 'publish' ) );
                                if ( $the_queryTuttiFornitori->have_posts() ) {
                                    while ( $the_queryTuttiFornitori->have_posts() ) {
                                        $the_queryTuttiFornitori->the_post();
                                        $fornID = get_the_ID();
                                        $fornTit = get_the_title();
                                        echo "<option value='$fornID' selected>$fornTit</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <p class="text-center"><em>Salva il listino e poi potrai <strong>aggiungere i prodotti</strong></em></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.registraNuovoListino.submit()">Registra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php } else {
    get_template_part('pagina-riservata');
 }?>

<script>
jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
</script>

<?php get_footer('vuoto');?>