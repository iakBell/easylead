<?php
/*Template name: modifica utente*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifico utente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                $utenteId = $_POST['utenteId'];
                $modUtentePassword = $_POST['modUtentePassword'];
                $modUtenteLogin = $_POST['modUtenteLogin'];
                $modUtenteRuolo = $_POST['modUtenteRuolo'];
                $modUtenteNome = $_POST['modUtenteNome'];
                $modUtenteCognome = $_POST['modUtenteCognome'];
                $modUtenteEmail = $_POST['modUtenteEmail'];
                $modUtenteResp = isset( $_POST['modUtenteResp'] ) ? sanitize_text_field( wp_unslash( $_POST['modUtenteResp'] ) ) : '';
                $modUtenteSM = isset( $_POST['modUtenteSM'] ) ? sanitize_text_field( wp_unslash( $_POST['modUtenteSM'] ) ) : '';
                $modUtenteNegozio = isset( $_POST['modUtenteNegozio'] ) ? absint( $_POST['modUtenteNegozio'] ) : 0;
                $dispName = "$modUtenteNome $modUtenteCognome";
                
                $userdata = array(
                    'ID' 					=> $utenteId, 	//(int) User ID. If supplied, the user will be updated.
                    'user_pass'				=> $modUtentePassword, 	//(string) The plain-text user password.
                    'user_login' 			=> $modUtenteLogin, 	//(string) The user's login username.
                    'user_nicename' 		=> $modUtenteLogin, 	//(string) The URL-friendly user name.
                    'user_email' 			=> $modUtenteEmail, 	//(string) The user email address.
                    'display_name' 			=> $dispName, 	//(string) The user's display name. Default is the user's username.
                    'nickname' 				=> $modUtenteLogin, 	//(string) The user's nickname. Default is the user's username.
                    'first_name' 			=> $modUtenteNome, 	//(string) The user's first name. For new users, will be used to build the first part of the user's display name if $display_name is not specified.
                    'last_name' 			=> $modUtenteCognome, 	//(string) The user's last name. For new users, will be used to build the second part of the user's display name if $display_name is not specified.
                    'show_admin_bar_front' 	=> false, 	//(string|bool) Whether to display the Admin Bar for the user on the site's front end. Default true.
                    'role' 					=> $modUtenteRuolo, 	//(string) User's role.
                    // 'reseller' 					=> $nuovoUtenteResp, 	//(string) User's role.
                    // 'salesmanager' 					=> $nuovoUtenteSM, 	//(string) User's role.
                
                );

                $user_id = wp_update_user( $userdata ) ;

                // On success.
                if ( ! is_wp_error( $user_id ) ) {
                    echo "Sto modificando lo user (". $user_id.")";
                    update_user_meta( $user_id, 'reseller', $modUtenteResp );
                    update_user_meta( $user_id, 'salesmanager', $modUtenteSM );
                    update_user_meta( $user_id, 'negozio_rif', $modUtenteNegozio );
                } else {
                    echo "ERRORE";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-utente?ut=<?php echo $utenteId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>