<?php
/*Template name: log movimenti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Log movimenti</strong></h1>
                    <a class='ms-auto bottoncino-brand' href="<?php echo home_url(); ?>/elenco-movimenti" title="Elenco movimenti"><i class="ph ph-arrows-left-right"></i></a>
                </div>
                <div class="col-12">
                    <div id="logMovContenuto">
                        <?php
                        if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                            $the_queryMovimenti = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
                            if ($the_queryMovimenti->have_posts()) {
                                while ($the_queryMovimenti->have_posts()) {
                                    $the_queryMovimenti->the_post();
                                    $movTitolo = get_the_title();
                                    $movContenuto = get_the_content();
                                    if ($movContenuto == "" || $movContenuto == null) {
                                        $movContenuto = "<p>Nessun log disponibile per questo movimento</p>";
                                    }
                                    echo "<div class='movContenuto'><strong>$movTitolo</strong><br>$movContenuto</div>";
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php 
} else { 
    get_template_part('pagina-riservata');
 } ?>

<?php get_footer('vuoto');?>