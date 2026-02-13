<?php
/**
 * Funzione helper per mostrare una pagina di caricamento prima del redirect
 * 
 * @param string $redirectUrl URL di destinazione
 * @param string $message Messaggio opzionale da mostrare
 */
function s3_show_loading_redirect($redirectUrl, $message = 'Operazione completata con successo!') {
    // Previeni accesso diretto
    if (!defined('ABSPATH')) {
        exit;
    }
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Caricamento...</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }
            .loading-container {
                text-align: center;
                background: white;
                padding: 3rem 2rem;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                max-width: 400px;
                width: 90%;
            }
            .spinner {
                border: 4px solid #f3f3f3;
                border-top: 4px solid #667eea;
                border-radius: 50%;
                width: 60px;
                height: 60px;
                animation: spin 1s linear infinite;
                margin: 0 auto 1.5rem;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .message {
                color: #333;
                font-size: 1.1rem;
                margin-bottom: 1rem;
                font-weight: 500;
            }
            .redirect-info {
                color: #666;
                font-size: 0.9rem;
            }
        </style>
    </head>
    <body>
        <div class="loading-container">
            <div class="spinner"></div>
            <div class="message"><?php echo esc_html($message); ?></div>
            <div class="redirect-info">Reindirizzamento in corso...</div>
        </div>
        <script>
            setTimeout(function() {
                window.location.href = <?php echo json_encode($redirectUrl); ?>;
            }, 2000);
        </script>
    </body>
    </html>
    <?php
    exit;
}

