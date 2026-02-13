<?php
/*Template name: nuovo utente*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuovo utente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                $nuovoUtenteLogin = $_POST['nuovoUtenteLogin'];
                $nuovoUtentePassword = $_POST['nuovoUtentePassword'];
                $nuovoUtenteRuolo = $_POST['nuovoUtenteRuolo'];
                $nuovoUtenteNome = $_POST['nuovoUtenteNome'];
                $nuovoUtenteCognome = $_POST['nuovoUtenteCognome'];
                $nuovoUtenteEmail = $_POST['nuovoUtenteEmail'];
                $nuovoUtenteResp = $_POST['nuovoUtenteResp'];
                $nuovoUtenteSM = $_POST['nuovoUtenteSM'];
                $dispName = "$nuovoUtenteNome $nuovoUtenteCognome";

                $userdata = array(
                    'ID' 					=> 0, 	//(int) User ID. If supplied, the user will be updated.
                    'user_pass'				=> $nuovoUtentePassword, 	//(string) The plain-text user password.
                    'user_login' 			=> $nuovoUtenteLogin, 	//(string) The user's login username.
                    'user_nicename' 		=> $nuovoUtenteLogin, 	//(string) The URL-friendly user name.
                    'user_email' 			=> $nuovoUtenteEmail, 	//(string) The user email address.
                    'display_name' 			=> $dispName, 	//(string) The user's display name. Default is the user's username.
                    'nickname' 				=> $nuovoUtenteLogin, 	//(string) The user's nickname. Default is the user's username.
                    'first_name' 			=> $nuovoUtenteNome, 	//(string) The user's first name. For new users, will be used to build the first part of the user's display name if $display_name is not specified.
                    'last_name' 			=> $nuovoUtenteCognome, 	//(string) The user's last name. For new users, will be used to build the second part of the user's display name if $display_name is not specified.
                    'show_admin_bar_front' 	=> false, 	//(string|bool) Whether to display the Admin Bar for the user on the site's front end. Default true.
                    'role' 					=> $nuovoUtenteRuolo, 	//(string) User's role.
                    // 'reseller' 					=> $nuovoUtenteResp, 	//(string) User's role.
                    // 'salesmanager' 					=> $nuovoUtenteSM, 	//(string) User's role.
                
                );

                $user_id = wp_insert_user( $userdata ) ;

                // On success.
                if ( ! is_wp_error( $user_id ) ) {
                    echo "Sto registrando il nuovo user (". $user_id.")";
                    update_user_meta( $user_id, 'reseller', $_POST['nuovoUtenteResp'] );
                    update_user_meta( $user_id, 'salesmanager', $_POST['nuovoUtenteSM'] );
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-utente?ut=<?php echo $user_id;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>