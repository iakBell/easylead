<?php
/*Template name: Form aggiorna descrizione prodotto - Esempio*/

// Verifica autenticazione
if (!is_user_logged_in() || !current_user_can('edit_posts')) {
    wp_die('Accesso negato');
}

// Ottieni ID prodotto (esempio: da URL o parametro)
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$product = get_post($product_id);

if (!$product || $product->post_type !== 'product') {
    wp_die('Prodotto non trovato');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aggiorna Descrizione Prodotto</title>
    <?php wp_head(); ?>
</head>
<body>

<div class="container">
    <h2>Aggiorna Descrizione Prodotto: <?php echo esc_html($product->post_title); ?></h2>
    
    <form id="update-product-form" method="POST" action="<?php echo admin_url('admin-ajax.php'); ?>">
        <!-- Nonce per CSRF protection -->
        <?php wp_nonce_field('update_product_description', '_wpnonce'); ?>
        
        <!-- Campo nascosto per l'ID prodotto -->
        <input type="hidden" name="prodottoP" value="<?php echo esc_attr($product_id); ?>">
        
        <!-- Campo per il contenuto HTML -->
        <div class="form-group">
            <label for="htmlP">Descrizione Prodotto:</label>
            <textarea id="htmlP" name="htmlP" rows="10" cols="50" class="form-control"><?php echo esc_textarea($product->post_content); ?></textarea>
        </div>
        
        <!-- Pulsante di invio -->
        <button type="submit" class="btn btn-primary">Aggiorna Descrizione</button>
    </form>
    
    <!-- Area per i messaggi -->
    <div id="message-area" style="margin-top: 20px;"></div>
</div>

<script>
document.getElementById('update-product-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'update_product_description');
    
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageArea = document.getElementById('message-area');
        if (data.success) {
            messageArea.innerHTML = '<div class="alert alert-success">' + data.data.message + '</div>';
        } else {
            messageArea.innerHTML = '<div class="alert alert-danger">Errore: ' + data.data + '</div>';
        }
    })
    .catch(error => {
        document.getElementById('message-area').innerHTML = '<div class="alert alert-danger">Errore di connessione</div>';
    });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
