<?php
/*Template name: elenco otp*/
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
        
        // Gestione azioni
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : '';
        $otp_id = isset($_GET['otp_id']) ? intval($_GET['otp_id']) : 0;
        
        if ($action === 'delete' && $otp_id > 0) {
            if (wp_verify_nonce($_GET['_wpnonce'], 'delete_otp_' . $otp_id)) {
                $otp_manager->deleteOTP($otp_id);
                echo '<script>window.location.href = "' . home_url() . '/elenco-otp?success=deleted";</script>';
                exit;
            }
        }
        
        if ($action === 'invalidate' && $otp_id > 0) {
            if (wp_verify_nonce($_GET['_wpnonce'], 'invalidate_otp_' . $otp_id)) {
                $otp_manager->invalidateOTP($otp_id);
                echo '<script>window.location.href = "' . home_url() . '/elenco-otp?success=invalidated";</script>';
                exit;
            }
        }
        
        // Ottieni statistiche
        $stats = $otp_manager->getStatistics();
        
        // Filtri
        $filters = array();
        if (isset($_GET['filter_used']) && $_GET['filter_used'] !== '') {
            $filters['used'] = intval($_GET['filter_used']);
        }
        if (isset($_GET['filter_purpose']) && !empty($_GET['filter_purpose'])) {
            $filters['purpose'] = sanitize_text_field($_GET['filter_purpose']);
        }
        if (isset($_GET['filter_identifier']) && !empty($_GET['filter_identifier'])) {
            $filters['identifier'] = sanitize_text_field($_GET['filter_identifier']);
        }
        
        // Ottieni OTP
        $otps = $otp_manager->getAllOTPs($filters);
        $total_count = $otp_manager->countOTPs($filters);
        
        // Messaggi di successo
        $success_message = '';
        if (isset($_GET['success'])) {
            switch ($_GET['success']) {
                case 'deleted':
                    $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">OTP eliminato con successo.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    break;
                case 'invalidated':
                    $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">OTP invalidato con successo.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    break;
                case 'generated':
                    $otp_code = isset($_GET['otp_code']) ? sanitize_text_field($_GET['otp_code']) : '';
                    $otp_id = isset($_GET['otp_id']) ? intval($_GET['otp_id']) : 0;
                    if ($otp_code) {
                        $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>OTP generato con successo!</strong><br>
                            <strong>Codice OTP:</strong> <code style="font-size: 1.2em; padding: 5px 10px; background: #f8f9fa; border-radius: 4px;">' . esc_html($otp_code) . '</code><br>
                            <small>ID OTP: #' . $otp_id . '</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>';
                    } else {
                        $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">OTP generato con successo.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    }
                    break;
                case 'validated':
                    $identifier = isset($_GET['identifier']) ? esc_html(urldecode($_GET['identifier'])) : '';
                    $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">OTP validato con successo per: <strong>' . $identifier . '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    break;
            }
        }
        
        // Messaggi di errore
        if (isset($_GET['error'])) {
            $error_message = isset($_GET['message']) ? urldecode($_GET['message']) : 'Si è verificato un errore.';
            $success_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . esc_html($error_message) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    ?>

<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Gestione OTP</strong></h1>
                <button class='bottoncino-verde ms-auto' title="Genera nuovo OTP" data-bs-toggle='modal' data-bs-target='#nuovoOTP'><i class='ph ph-plus'></i></button>
            </div>
            
            <?php echo $success_message; ?>
            
            <!-- STATISTICHE -->
            <div class="col-12 mb-4">
                <div class="row">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-muted mb-2">Totale OTP</h5>
                                <h2 class="mb-0"><?php echo number_format($stats['total']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-muted mb-2">Attivi</h5>
                                <h2 class="mb-0 text-success"><?php echo number_format($stats['active']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-muted mb-2">Usati</h5>
                                <h2 class="mb-0 text-primary"><?php echo number_format($stats['used']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-muted mb-2">Scaduti</h5>
                                <h2 class="mb-0 text-danger"><?php echo number_format($stats['expired']); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- INIZIO FILTRI -->
            <div id="filtri" class="col-12 pt-3 pb-2">
                <div class="d-flex justify-content-start align-items-center">
                    <i class="ph ph-magnifying-glass font-20 me-2"></i>
                    <form method="GET" action="<?php echo home_url(); ?>/elenco-otp" class="d-flex justify-content-start align-items-center">
                        <input type="hidden" name="page_id" value="<?php echo get_the_ID(); ?>">
                        
                        <input name="filter_identifier" type="text" class="form-control me-2 font-14" 
                               value="<?php echo isset($_GET['filter_identifier']) ? esc_attr($_GET['filter_identifier']) : ''; ?>" 
                               placeholder="Identificatore...">
                        
                        <select name="filter_purpose" class="form-select font-14 me-2" onchange="this.form.submit()">
                            <option value="">Tutti gli scopi...</option>
                            <option value="login" <?php echo (isset($_GET['filter_purpose']) && $_GET['filter_purpose'] === 'login') ? 'selected' : ''; ?>>Login</option>
                            <option value="verification" <?php echo (isset($_GET['filter_purpose']) && $_GET['filter_purpose'] === 'verification') ? 'selected' : ''; ?>>Verifica</option>
                            <option value="password_reset" <?php echo (isset($_GET['filter_purpose']) && $_GET['filter_purpose'] === 'password_reset') ? 'selected' : ''; ?>>Reset Password</option>
                            <option value="transaction" <?php echo (isset($_GET['filter_purpose']) && $_GET['filter_purpose'] === 'transaction') ? 'selected' : ''; ?>>Transazione</option>
                        </select>
                        
                        <select name="filter_used" class="form-select font-14 me-2" onchange="this.form.submit()">
                            <option value="">Tutti gli stati...</option>
                            <option value="0" <?php echo (isset($_GET['filter_used']) && $_GET['filter_used'] === '0') ? 'selected' : ''; ?>>Non usati</option>
                            <option value="1" <?php echo (isset($_GET['filter_used']) && $_GET['filter_used'] === '1') ? 'selected' : ''; ?>>Usati</option>
                        </select>
                        
                        <button type="submit" class="bottoncino-brand me-2"><i class="ph ph-magnifying-glass"></i></button>
                        <a href="<?php echo home_url(); ?>/elenco-otp" class="bottoncino-arancione"><i class="ph ph-arrows-clockwise"></i></a>
                    </form>
                </div>
            </div>
            <!-- FINE FILTRI -->
            
            <div class="col-12">
                <div class="table-responsive font-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Identificatore</th>
                                <th scope="col">Codice OTP</th>
                                <th scope="col">Scopo</th>
                                <th scope="col">Creato</th>
                                <th scope="col">Scade</th>
                                <th scope="col">Stato</th>
                                <th scope="col">Tentativi</th>
                                <th scope="col">Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (empty($otps)) {
                                echo '<tr><td colspan="9" class="text-center py-4">Nessun OTP trovato.</td></tr>';
                            } else {
                                foreach ($otps as $otp) {
                                    // Verifica scadenza usando il timezone Europe/Rome
                                    $now_timestamp = current_time('timestamp');
                                    $original_timezone = date_default_timezone_get();
                                    date_default_timezone_set('Europe/Rome');
                                    $expires_timestamp = strtotime($otp->expires_at);
                                    date_default_timezone_set($original_timezone);
                                    $is_expired = $now_timestamp > $expires_timestamp;
                                    $is_active = !$otp->used && !$is_expired;
                                    
                                    $status_class = '';
                                    $status_text = '';
                                    if ($otp->used) {
                                        $status_class = 'text-primary';
                                        $status_text = 'Usato';
                                    } elseif ($is_expired) {
                                        $status_class = 'text-danger';
                                        $status_text = 'Scaduto';
                                    } else {
                                        $status_class = 'text-success';
                                        $status_text = 'Attivo';
                                    }
                                    
                                    echo "<tr class='otp-row'>";
                                    echo "<td>#{$otp->id}</td>";
                                    echo "<td class='otpIdentifier'>{$otp->identifier}</td>";
                                    echo "<td><strong>{$otp->otp_code}</strong></td>";
                                    echo "<td class='otpPurpose'>{$otp->purpose}</td>";
                                    // Formatta le date usando il timezone Europe/Rome
                                    date_default_timezone_set('Europe/Rome');
                                    echo "<td>" . date('d/m/Y H:i', strtotime($otp->created_at)) . "</td>";
                                    echo "<td>" . date('d/m/Y H:i', strtotime($otp->expires_at)) . "</td>";
                                    date_default_timezone_set(date_default_timezone_get());
                                    echo "<td><span class='{$status_class}'><strong>{$status_text}</strong></span></td>";
                                    echo "<td>{$otp->attempts}</td>";
                                    echo "<td>";
                                    echo "<div class='d-flex justify-content-start align-items-center'>";
                                    
                                    if (!$otp->used && !$is_expired) {
                                        $invalidate_url = wp_nonce_url(
                                            home_url() . '/elenco-otp?action=invalidate&otp_id=' . $otp->id,
                                            'invalidate_otp_' . $otp->id
                                        );
                                        echo "<a href='{$invalidate_url}' class='bottoncino-arancione me-2' title='Invalida OTP'><i class='ph-fill ph-prohibit'></i></a>";
                                    }
                                    
                                    $delete_url = wp_nonce_url(
                                        home_url() . '/elenco-otp?action=delete&otp_id=' . $otp->id,
                                        'delete_otp_' . $otp->id
                                    );
                                    echo "<a href='{$delete_url}' class='bottoncino-rosso' title='Elimina OTP' onclick='return confirm(\"Sei sicuro di voler eliminare questo OTP?\");'><i class='ph ph-trash'></i></a>";
                                    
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

<!-- Modal Genera Nuovo OTP -->
<div class="modal fade" id="nuovoOTP" tabindex="-1" aria-labelledby="nuovoOTPLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="nuovoOTPLabel">Genera Nuovo OTP</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php 
                // Trova la pagina con template "genera-otp"
                $genera_otp_page = get_pages(array(
                    'meta_key' => '_wp_page_template',
                    'meta_value' => 'genera-otp.php'
                ));
                if (!empty($genera_otp_page)) {
                    echo get_permalink($genera_otp_page[0]->ID);
                } else {
                    // Fallback: cerca per slug
                    $page = get_page_by_path('genera-otp');
                    if ($page) {
                        echo get_permalink($page->ID);
                    } else {
                        echo home_url() . '/genera-otp';
                    }
                }
            ?>" name="generaNuovoOTP">
                <?php wp_nonce_field('genera_otp_action', 'genera_otp_nonce'); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="otpIdentifier" class="form-label">Identificatore <span class="text-danger">*</span></label>
                        <input type="text" id="otpIdentifier" name="otp_identifier" class="form-control" 
                               placeholder="Email, telefono, user_id..." required>
                        <small class="form-text text-muted">Identificatore univoco per questo OTP (es. email, telefono, ID utente)</small>
                    </div>
                    <div class="mb-3">
                        <label for="otpPurpose" class="form-label">Scopo</label>
                        <select id="otpPurpose" name="otp_purpose" class="form-select">
                            <option value="verification">Verifica</option>
                            <option value="login">Login</option>
                            <option value="password_reset">Reset Password</option>
                            <option value="transaction">Transazione</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="otpExpiry" class="form-label">Validità (minuti)</label>
                        <input type="number" id="otpExpiry" name="otp_expiry" class="form-control" 
                               value="10" min="1" max="1440">
                        <small class="form-text text-muted">Durata in minuti (default: 10, max: 1440 = 24 ore)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Genera OTP</button>
                </div>
            </form>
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
