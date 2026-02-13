<?php
/*Template name: valida-otp*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    if ($ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "agentehr") { 
        
        // Carica OTPManager
        require_once(get_template_directory() . '/includes/OTPManager.php');
        $otp_manager = new OTPManager();
        
        $message = '';
        $message_type = '';
        $validation_result = null;
        
        // Gestione richiesta AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // Richiesta AJAX - rispondi con JSON
            $identifier = isset($_POST['identifier']) ? sanitize_text_field($_POST['identifier']) : '';
            $otp_code = isset($_POST['otp_code']) ? sanitize_text_field($_POST['otp_code']) : '';
            $purpose = isset($_POST['purpose']) ? sanitize_text_field($_POST['purpose']) : null;
            
            if (empty($identifier) || empty($otp_code)) {
                wp_send_json(array(
                    'valid' => false,
                    'message' => 'Identificatore e codice OTP sono obbligatori'
                ));
            }
            
            $result = $otp_manager->validateOTP($identifier, $otp_code, $purpose);
            error_log("Validazione OTP (AJAX): Identifier={$identifier}, OTP={$otp_code}, Valid=" . ($result['valid'] ? 'true' : 'false'));
            wp_send_json($result);
            exit;
        }
        
        // Gestione POST normale
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valida_otp_nonce'])) {
            if (wp_verify_nonce($_POST['valida_otp_nonce'], 'valida_otp_action')) {
                $identifier = isset($_POST['identifier']) ? sanitize_text_field($_POST['identifier']) : '';
                $otp_code = isset($_POST['otp_code']) ? sanitize_text_field($_POST['otp_code']) : '';
                $purpose = isset($_POST['purpose']) ? sanitize_text_field($_POST['purpose']) : null;
                
                if (empty($identifier) || empty($otp_code)) {
                    $message = 'Identificatore e codice OTP sono obbligatori.';
                    $message_type = 'error';
                } else {
                    $validation_result = $otp_manager->validateOTP($identifier, $otp_code, $purpose);
                    
                    if ($validation_result['valid']) {
                        $message = 'OTP validato con successo!';
                        $message_type = 'success';
                    } else {
                        $message = $validation_result['message'];
                        $message_type = 'error';
                    }
                    
                    error_log("Validazione OTP: Identifier={$identifier}, OTP={$otp_code}, Valid=" . ($validation_result['valid'] ? 'true' : 'false'));
                }
            } else {
                $message = 'Errore di sicurezza. Riprova.';
                $message_type = 'error';
            }
        }
    ?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Valida OTP</strong></h1>
                <a href="<?php echo home_url(); ?>/elenco-otp" class="btn btn-secondary ms-auto">Torna all'elenco</a>
            </div>
            
            <?php if ($message): ?>
                <div class="col-12">
                    <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo esc_html($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($validation_result && $validation_result['valid']): ?>
                <div class="col-12 mb-4">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="ph ph-check-circle"></i> OTP Valido</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Identificatore:</strong> <?php echo esc_html(isset($_POST['identifier']) ? $_POST['identifier'] : ''); ?></p>
                            <p class="mb-2"><strong>Scopo:</strong> <?php echo esc_html($validation_result['purpose']); ?></p>
                            <p class="mb-0"><strong>ID OTP:</strong> #<?php echo $validation_result['otp_id']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dati Validazione</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" name="validaOTP" id="validaOTPForm">
                            <?php wp_nonce_field('valida_otp_action', 'valida_otp_nonce'); ?>
                            
                            <div class="mb-3">
                                <label for="identifier" class="form-label">Identificatore <span class="text-danger">*</span></label>
                                <input type="text" id="identifier" name="identifier" class="form-control" 
                                       placeholder="Email, telefono, user_id..." 
                                       value="<?php echo isset($_POST['identifier']) ? esc_attr($_POST['identifier']) : ''; ?>" 
                                       required>
                                <small class="form-text text-muted">Identificatore utilizzato per generare l'OTP</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="otp_code" class="form-label">Codice OTP <span class="text-danger">*</span></label>
                                <input type="text" id="otp_code" name="otp_code" class="form-control" 
                                       placeholder="123456" 
                                       value="<?php echo isset($_POST['otp_code']) ? esc_attr($_POST['otp_code']) : ''; ?>" 
                                       maxlength="6" 
                                       pattern="[0-9]{6}" 
                                       required>
                                <small class="form-text text-muted">Inserisci il codice OTP a 6 cifre</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="purpose" class="form-label">Scopo (opzionale)</label>
                                <select id="purpose" name="purpose" class="form-select">
                                    <option value="">Tutti gli scopi</option>
                                    <option value="verification" <?php echo (isset($_POST['purpose']) && $_POST['purpose'] === 'verification') ? 'selected' : ''; ?>>Verifica</option>
                                    <option value="login" <?php echo (isset($_POST['purpose']) && $_POST['purpose'] === 'login') ? 'selected' : ''; ?>>Login</option>
                                    <option value="password_reset" <?php echo (isset($_POST['purpose']) && $_POST['purpose'] === 'password_reset') ? 'selected' : ''; ?>>Reset Password</option>
                                    <option value="transaction" <?php echo (isset($_POST['purpose']) && $_POST['purpose'] === 'transaction') ? 'selected' : ''; ?>>Transazione</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="<?php echo home_url(); ?>/elenco-otp" class="btn btn-secondary">Annulla</a>
                                <button type="submit" class="btn btn-primary">Valida OTP</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Supporto per validazione AJAX (opzionale)
jQuery(document).ready(function($) {
    $('#validaOTPForm').on('submit', function(e) {
        // Il form viene inviato normalmente via POST
        // Se vuoi usare AJAX, decommenta il codice qui sotto e commenta il submit normale
        /*
        e.preventDefault();
        
        var formData = {
            action: 'valida_otp',
            identifier: $('#identifier').val(),
            otp_code: $('#otp_code').val(),
            purpose: $('#purpose').val(),
            ajax: '1'
        };
        
        $.ajax({
            url: '<?php echo home_url(); ?>/valida-otp',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.valid) {
                    alert('OTP valido!');
                    // Ricarica la pagina con i dati
                    location.reload();
                } else {
                    alert('OTP non valido: ' + response.message);
                }
            },
            error: function() {
                alert('Errore durante la validazione.');
            }
        });
        */
    });
});
</script>

<?php
    } else {
        echo "<div class='wrap pt-0 pt-md-4'><div class='container-fluid'><div class='alert alert-danger'>Non hai i permessi per accedere a questa pagina.</div></div></div>";
    }
} else {
    echo "<div class='wrap pt-0 pt-md-4'><div class='container-fluid'><div class='alert alert-danger'>Devi essere loggato per accedere a questa pagina.</div></div></div>";
}
?>

<?php get_footer();?>
