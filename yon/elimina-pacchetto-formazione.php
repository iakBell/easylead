<?php
/*Template name: elimina pacchetto formazione*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

$formazId = $_POST['formazId'];
$eliminaPaccNome = $_POST['eliminaPaccNome'];

    $the_queryFormazione = new WP_Query( array( 'post_type' => 'formazione', 'page_id' => $formazId) );
    if ( $the_queryFormazione->have_posts() ) {
        while ( $the_queryFormazione->have_posts() ) {
            $the_queryFormazione->the_post();
            //PACCHETTI
            $formazElencoNomePack = get_post_meta($post->ID, 'formazElencoNomePack', true);
            $formazElencoNomePackArray = explode(",", $formazElencoNomePack);
            $formazElencoNomePackArrayTot = count($formazElencoNomePackArray);
            $formazElencoSecPack = get_post_meta($post->ID, 'formazElencoSecPack', true);
            $formazElencoSecPackArray = explode(",", $formazElencoSecPack);
            $formazElencoErogatoPack = get_post_meta($post->ID, 'formazElencoErogatoPack', true);
            $formazElencoErogatoPackArray = explode(",", $formazElencoErogatoPack);
            $formazElencoScadPack = get_post_meta($post->ID, 'formazElencoScadPack', true);
            $formazElencoScadPackArray = explode(",", $formazElencoScadPack);
        }
    }
    for ($p=0;$p<$formazElencoNomePackArrayTot;$p++) {
        if ($formazElencoNomePackArray[$p]==$eliminaPaccNome) {
            array_splice($formazElencoNomePackArray, $p, 1);
            array_splice($formazElencoSecPackArray, $p, 1);
            array_splice($formazElencoErogatoPackArray, $p, 1);
            array_splice($formazElencoScadPackArray, $p, 1);
            break;
        }
    }
    $formazElencoNomePack = implode(",",$formazElencoNomePackArray);
    $formazElencoSecPack = implode(",",$formazElencoSecPackArray);
    $formazElencoErogatoPack = implode(",",$formazElencoErogatoPackArray);
    $formazElencoScadPack = implode(",",$formazElencoScadPackArray);
    ?>
    <div class="wrap">
        <div class="container">
            <div class="row">
                <div class="col-12 border-bottom mb-3">
                    <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina pacchetto da un'istanza di formazione</strong></h1>
                </div> 
                <div class="col-12 my-5">
                    <?php
                    $post_arr = array(
                        'ID'   => $formazId,
                        'post_status'  => 'publish',
                        'post_type' => 'formazione',
                        'meta_input'   => array(
                        'formazElencoNomePack' => $formazElencoNomePack,
                        'formazElencoSecPack' => $formazElencoSecPack,
                        'formazElencoErogatoPack' => $formazElencoErogatoPack,
                        'formazElencoScadPack' => $formazElencoScadPack,
                            )
                        );        
                        $post_id = wp_update_post( $post_arr );
                        
                        if (!is_wp_error($post_id)) {
                            echo "<p class='text-center mb-5 h4'>Il pacchetto è stato eliminato</p>";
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
                                location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $formazId;?>";
                            }, 2000);
                        </script>
                    </div>
                </div> 
            </div>
        </div>
    </div>
<?php }?>
<?php get_footer('vuoto');?>