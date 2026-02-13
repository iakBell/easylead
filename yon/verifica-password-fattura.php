<?php
/*Template name: verifica password fattura*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    // Verifica CSRF nonce
    if (!isset($_POST['verifica_password_fattura_nonce']) || !wp_verify_nonce($_POST['verifica_password_fattura_nonce'], 'verifica_password_fattura_action')) {
        echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore di sicurezza: verifica nonce fallita.</p></div></div></div></div>";
        exit;
    }

    $contrId = $_POST["contrId"];
    $passwordRata = $_POST['passwordRata'];
    $numeroRataDaSbloccare = $_POST["numeroRataDaSbloccare"];

    $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti','page_id' => $contrId) );
    if ( $the_queryContratti->have_posts() ) {
        while ( $the_queryContratti->have_posts() ) {
            $the_queryContratti->the_post();
            $contrattoRataPassword = get_post_meta($post->ID, 'contrattoRataPassword', true);
        }
    }
    
    // Verifica se la password è corretta
    $fattVerifica = ($passwordRata == $contrattoRataPassword) ? 1 : 0;
    
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Verifica password</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                if ($fattVerifica==1) {
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Password corretta</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>Password errata</p>";?>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/contratto?contr=<?php echo $contrId;?>";
                        }, 2500);
                    </script>
                <?php } ?>
                
                <?php if ($fattVerifica==1) { ?>
                <p class="text-center">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Verifica in corso...</p>
                    <form id="redirectForm" method="POST" action="<?php echo home_url(); ?>/contratto?contr=<?php echo esc_attr($contrId); ?>">
                        <input type="hidden" name="permessoFatturare" value="<?php echo esc_attr($numeroRataDaSbloccare); ?>">
                    </form>
                    <script>
                        setTimeout(function() {
                            document.getElementById('redirectForm').submit();
                        }, 2500);
                    </script>
                </p>
                <?php } ?>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>