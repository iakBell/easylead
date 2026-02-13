<?php
/* Template per il form di aggiornamento descrizione prodotto */

// Verifica che WordPress sia caricato
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Verifica che l'utente sia autenticato e abbia i permessi
if (!current_user_can('edit_posts')) {
    wp_die(__('Non hai i permessi per accedere a questa pagina.', 'text-domain'));
}

// Gestione messaggi di feedback
$message = '';
$message_type = '';

if (isset($_GET['updated']) && $_GET['updated'] === '1') {
    $prodotto_id = isset($_GET['prodotto_id']) ? intval($_GET['prodotto_id']) : 0;
    $message = sprintf(__('Descrizione del prodotto ID %d aggiornata con successo!', 'text-domain'), $prodotto_id);
    $message_type = 'success';
}

// Recupera la lista dei prodotti per la selezione
$prodotti = get_posts(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'numberposts' => -1,
    'orderby' => 'title',
    'order' => 'ASC'
));

get_header();
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4"><?php _e('Aggiorna Descrizione Prodotto', 'text-domain'); ?></h1>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo esc_html($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="post" action="<?php echo esc_url(get_permalink()); ?>">
                        <?php wp_nonce_field('aggiorna_descrizione_prodotto', 'aggiorna_descrizione_nonce'); ?>
                        
                        <div class="mb-3">
                            <label for="prodottoP" class="form-label"><?php _e('Seleziona Prodotto', 'text-domain'); ?></label>
                            <select name="prodottoP" id="prodottoP" class="form-select" required>
                                <option value=""><?php _e('-- Seleziona un prodotto --', 'text-domain'); ?></option>
                                <?php foreach ($prodotti as $prodotto): ?>
                                    <option value="<?php echo esc_attr($prodotto->ID); ?>">
                                        <?php echo esc_html($prodotto->post_title); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="htmlP" class="form-label"><?php _e('Nuova Descrizione', 'text-domain'); ?></label>
                            <textarea name="htmlP" id="htmlP" class="form-control" rows="10" required 
                                      placeholder="<?php _e('Inserisci la nuova descrizione del prodotto...', 'text-domain'); ?>"></textarea>
                            <div class="form-text">
                                <?php _e('Puoi utilizzare HTML per formattare il testo.', 'text-domain'); ?>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <?php _e('Aggiorna Descrizione', 'text-domain'); ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mt-4">
                <h3><?php _e('Istruzioni', 'text-domain'); ?></h3>
                <ol>
                    <li><?php _e('Seleziona il prodotto dalla lista', 'text-domain'); ?></li>
                    <li><?php _e('Inserisci la nuova descrizione nel campo di testo', 'text-domain'); ?></li>
                    <li><?php _e('Clicca su "Aggiorna Descrizione" per salvare le modifiche', 'text-domain'); ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
// Carica la descrizione esistente quando si seleziona un prodotto
document.getElementById('prodottoP').addEventListener('change', function() {
    const prodottoId = this.value;
    const descrizioneField = document.getElementById('htmlP');
    
    if (prodottoId) {
        // Mostra indicatore di caricamento
        descrizioneField.value = 'Caricamento...';
        
        // Richiesta AJAX per recuperare la descrizione esistente
        fetch(`<?php echo admin_url('admin-ajax.php'); ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=get_prodotto_descrizione&prodotto_id=${prodottoId}&nonce=<?php echo wp_create_nonce('get_prodotto_descrizione'); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                descrizioneField.value = data.data.descrizione;
            } else {
                descrizioneField.value = 'Errore nel caricamento della descrizione';
            }
        })
        .catch(error => {
            descrizioneField.value = 'Errore di connessione';
            console.error('Error:', error);
        });
    } else {
        descrizioneField.value = '';
    }
});
</script>

<?php
get_footer();
?>





































