<?php
/*Template name: genera-otp*/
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
        $generated_otp = null;
        
        // Gestione POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['genera_otp_nonce'])) {
            // Verifica nonce
            if (wp_verify_nonce($_POST['genera_otp_nonce'], 'genera_otp_action')) {
                // Ottieni parametri
                $identifier = isset($_POST['otp_identifier']) ? sanitize_text_field($_POST['otp_identifier']) : '';
                $purpose = isset($_POST['otp_purpose']) ? sanitize_text_field($_POST['otp_purpose']) : 'verification';
                $expiry_minutes = isset($_POST['otp_expiry']) ? intval($_POST['otp_expiry']) : 10;
                
                // Validazione
                if (empty($identifier)) {
                    $message = 'L\'identificatore è obbligatorio.';
                    $message_type = 'error';
                } else {
                    if ($expiry_minutes < 1 || $expiry_minutes > 1440) {
                        $expiry_minutes = 10; // Default
                    }
                    
                    // Genera OTP
                    $result = $otp_manager->generateOTP($identifier, $purpose, $expiry_minutes);
                    
                    if ($result === false) {
                        $message = 'Errore durante la generazione dell\'OTP. Riprova.';
                        $message_type = 'error';
                    } else {
                        $generated_otp = $result;
                        
                        // Determina se è email o telefono
                        $is_email = filter_var($identifier, FILTER_VALIDATE_EMAIL);
                        $is_phone = preg_match('/^\d{6,15}$/', preg_replace('/[\s\-\(\)\+]/', '', $identifier));
                        
                        if ($is_email) {
                            $message = 'OTP generato e inviato via email con successo!';
                        } elseif ($is_phone) {
                            $message = 'OTP generato! Nota: l\'invio SMS non è ancora configurato.';
                        } else {
                            // Prova a trovare l'email dell'utente
                            $user = get_user_by('login', $identifier);
                            if (!$user) {
                                $user = get_user_by('email', $identifier);
                            }
                            if ($user && !empty($user->user_email)) {
                                $message = 'OTP generato e inviato via email con successo!';
                            } else {
                                $message = 'OTP generato con successo! Nota: impossibile determinare il metodo di invio.';
                            }
                        }
                        $message_type = 'success';
                        
                        // Log dell'operazione
                        error_log("OTP generato: ID={$result['id']}, Identifier={$identifier}, Purpose={$purpose}, OTP={$result['otp']}");
                    }
                }
            } else {
                $message = 'Errore di sicurezza. Riprova.';
                $message_type = 'error';
            }
        }
    ?>

<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <a href="<?php echo home_url(); ?>/elenco-otp" class="btn-tondo-b me-3"><i class="ph ph-caret-left"></i></a>
                <h1 class="mb-0 text-black"><strong>Genera Nuovo OTP</strong></h1>
            </div>
            
            <?php if ($message): ?>
                <div class="col-12">
                    <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo esc_html($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($generated_otp): ?>
                <div class="col-12 mb-4">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="ph ph-check-circle"></i> OTP Generato con Successo</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Identificatore:</strong><br>
                                    <span class="font-14"><?php echo esc_html(isset($_POST['otp_identifier']) ? $_POST['otp_identifier'] : ''); ?></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Scopo:</strong><br>
                                    <span class="font-14"><?php echo esc_html(isset($_POST['otp_purpose']) ? $_POST['otp_purpose'] : 'verification'); ?></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>ID OTP:</strong><br>
                                    <span class="font-14">#<?php echo $generated_otp['id']; ?></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Scade il:</strong><br>
                                    <span class="font-14"><?php 
                                        // Formatta la data usando il timezone Europe/Rome
                                        date_default_timezone_set('Europe/Rome');
                                        echo date('d/m/Y H:i', strtotime($generated_otp['expires_at']));
                                        date_default_timezone_set(date_default_timezone_get());
                                    ?></span>
                                </div>
                                <div class="col-12">
                                    <strong>Codice OTP:</strong><br>
                                    <div class="alert alert-info mb-0 mt-2">
                                        <code style="font-size: 2em; font-weight: bold; letter-spacing: 5px; color: #0047B2;">
                                            <?php echo esc_html($generated_otp['otp']); ?>
                                        </code>
                                    </div>
                                    <div class="alert alert-warning mt-2 mb-0">
                                        <i class="ph ph-info"></i> <strong>Nota:</strong> Il codice OTP è stato inviato automaticamente all'indirizzo email o numero di telefono specificato. Se non lo ricevi, controlla la cartella spam o verifica che l'indirizzo/numero sia corretto.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dati OTP</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" name="generaNuovoOTP">
                            <?php wp_nonce_field('genera_otp_action', 'genera_otp_nonce'); ?>
                            
                            <div class="mb-3">
                                <label for="otpIdentifier" class="form-label">Identificatore <span class="text-danger">*</span></label>
                                <input type="text" id="otpIdentifier" name="otp_identifier" class="form-control" 
                                       placeholder="Email, telefono, user_id..." 
                                       value="<?php echo isset($_POST['otp_identifier']) ? esc_attr($_POST['otp_identifier']) : ''; ?>" 
                                       required>
                                <small class="form-text text-muted">Identificatore univoco per questo OTP (es. email, telefono, ID utente)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="otpPurpose" class="form-label">Scopo</label>
                                <select id="otpPurpose" name="otp_purpose" class="form-select">
                                    <option value="verification" <?php echo (isset($_POST['otp_purpose']) && $_POST['otp_purpose'] === 'verification') ? 'selected' : ''; ?>>Verifica</option>
                                    <option value="login" <?php echo (isset($_POST['otp_purpose']) && $_POST['otp_purpose'] === 'login') ? 'selected' : ''; ?>>Login</option>
                                    <option value="password_reset" <?php echo (isset($_POST['otp_purpose']) && $_POST['otp_purpose'] === 'password_reset') ? 'selected' : ''; ?>>Reset Password</option>
                                    <option value="transaction" <?php echo (isset($_POST['otp_purpose']) && $_POST['otp_purpose'] === 'transaction') ? 'selected' : ''; ?>>Transazione</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="otpExpiry" class="form-label">Validità (minuti)</label>
                                <input type="number" id="otpExpiry" name="otp_expiry" class="form-control" 
                                       value="<?php echo isset($_POST['otp_expiry']) ? intval($_POST['otp_expiry']) : 10; ?>" 
                                       min="1" max="1440">
                                <small class="form-text text-muted">Durata in minuti (default: 10, max: 1440 = 24 ore)</small>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="<?php echo home_url(); ?>/elenco-otp" class="btn btn-grigio">Annulla</a>
                                <button type="submit" class="btn btn-verde">Genera OTP</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    } else {
        echo "<div class='wrap pt-0 pt-md-4'><div class='container-fluid'><div class='alert alert-danger'>Non hai i permessi per accedere a questa pagina.</div></div></div>";
    }
} else {
    echo "<div class='wrap pt-0 pt-md-4'><div class='container-fluid'><div class='alert alert-danger'>Devi essere loggato per accedere a questa pagina.</div></div></div>";
}
?>

<?php get_footer();?>
