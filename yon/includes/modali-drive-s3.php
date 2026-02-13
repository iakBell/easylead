<?php
/**
 * Modali per Drive S3
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

// Carica funzioni helper per cartelle S3
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// Ottieni tutte le cartelle dal post type "cartelle"
$cartelle_posts = get_posts(array(
    'post_type' => 'cartelle',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'orderby' => 'title',
    'order' => 'ASC'
));

$has_folders = (count($cartelle_posts) > 0);
?>

<!-- MODALE: Carica File -->
<div class="modal fade" id="nuovoFile" tabindex="-1" aria-labelledby="nuovoFileLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="nuovoFileLabel">Carica file su S3</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo home_url(); ?>/carica-file-s3" method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('carica_file_s3_action', 'carica_file_s3_nonce'); ?>
                <div class="modal-body">
                    <?php if ($has_folders) { ?>
                        <div class="mb-4">
                            <label for='cartellaID' class="form-label">Scegli la cartella</label>
                            <select name='cartellaID' id='cartellaID' class='form-select' required>
                                <option value="">Seleziona una cartella...</option>
                                <?php
                                // Funzione helper per costruire il nome visualizzato con gerarchia
                                function get_cartella_display_name($post, $cartelle_posts, $prefix = '') {
                                    // Se ha un parent, costruisci il percorso completo
                                    if ($post->post_parent > 0) {
                                        foreach ($cartelle_posts as $parent) {
                                            if ($parent->ID == $post->post_parent) {
                                                // Chiama ricorsivamente per il parent e aggiungi il nome corrente
                                                $parent_name = get_cartella_display_name($parent, $cartelle_posts, $prefix);
                                                return $parent_name . ' → ' . $post->post_title;
                                            }
                                        }
                                    }
                                    // Se non ha parent, restituisci solo il nome
                                    return $post->post_title;
                                }
                                
                                foreach ($cartelle_posts as $cartella_post) {
                                    $display_name = get_cartella_display_name($cartella_post, $cartelle_posts);
                                    echo "<option value='" . esc_attr($cartella_post->ID) . "'>" . esc_html($display_name) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="fileUpload" class="form-label">Seleziona file</label>
                            <input type="file" name="fileUpload" id="fileUpload" class="form-control p-4 rounded-3" 
                                   style="border:4px dashed #dee2e6;" required 
                                   onchange="verificaUploadFile()" />
                            <small class="text-muted">Dimensione massima: <?php echo S3_MAX_UPLOAD_SIZE; ?> MB</small>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-warning">
                            <p class="mb-0">Non ci sono cartelle su Cloudflare R2. Per caricare i file devi crearne almeno una.</p>
                        </div>
                    <?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio me-4" data-bs-dismiss="modal">Annulla</button>
                    <?php if ($has_folders) { ?>
                        <button type="submit" class="btn btn-verde d-none" id="btnCaricaAllegato">
                            <i class="ph ph-upload me-2"></i> Carica su S3
                        </button>
                        <div id="uploadProgress" class="d-none">
                            <div class="spinner-border text-verde" role="status">
                                <span class="visually-hidden">Caricamento...</span>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Nuova Cartella -->
<div class="modal fade" id="nuovaCartella" tabindex="-1" aria-labelledby="nuovaCartellaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="nuovaCartellaLabel">Crea nuova cartella S3</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuova-cartella-s3">
                <?php wp_nonce_field('nuova_cartella_s3_action', 'nuova_cartella_s3_nonce'); ?>
                <div class="modal-body">
                    <div class="mb-4">
                        <label for="nuovaCartellaNome" class="form-label">Nome cartella</label>
                        <input type='text' name='nuovaCartellaNome' id='nuovaCartellaNome' class='form-control' required>
                        <small class="text-muted">Il nome verrà usato come identificatore su S3</small>
                    </div>
                    <div class="mb-4">
                        <label for="nuovaCartellaPadre" class="form-label">Cartella padre <small class="text-muted">(opzionale)</small></label>
                        <select name='nuovaCartellaPadre' id='nuovaCartellaPadre' class='form-select'>
                            <option value="0">Nessuna (cartella principale)</option>
                            <?php
                            // Mostra solo le cartelle principali (senza parent)
                            foreach ($cartelle_posts as $cartella_post) {
                                if ($cartella_post->post_parent == 0) {
                                    echo "<option value='" . esc_attr($cartella_post->ID) . "'>" . esc_html($cartella_post->post_title) . "</option>";
                                }
                            }
                            ?>
                        </select>
                        <small class="text-muted">Se selezioni una cartella padre, la nuova cartella sarà creata al suo interno</small>
                    </div>
                    <div class="mb-4">
                        <label for="nuovaCartellaDescr" class="form-label">Descrizione cartella</label>
                        <textarea name='nuovaCartellaDescr' id='nuovaCartellaDescr' class='form-control' rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal" id="nuovaCartellaAnnulla">Annulla</button>
                    <button type="submit" class="btn btn-verde" id="nuovaCartellaBtn">
                        <i class="ph ph-folder-plus me-2"></i> Crea Cartella
                    </button>
                    <div id="nuovaCartellaLoader" class="d-none">
                        <div class="spinner-border spinner-border-sm text-verde" role="status">
                            <span class="visually-hidden">Caricamento...</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Modifica Cartella - DISABILITATA -->
<!-- La modifica delle cartelle S3 non è supportata perché richiederebbe di rinominare tutti i file -->

<!-- MODALE: Rinomina e Modifica Cartella -->
<div class="modal fade" id="rinominaCartella" tabindex="-1" aria-labelledby="rinominaCartellaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="rinominaCartellaLabel">Rinomina e modifica cartella</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-cartella-s3" name="rinominaCartellaForm">
                <?php wp_nonce_field('modifica_cartella_s3_action', 'modifica_cartella_s3_nonce'); ?>
                <div class="modal-body">
                    <input type="hidden" name="rinominaCartellaID" id="rinominaCartellaID">
                    <div class="mb-3">
                        <label for="rinominaCartellaNome" class="form-label">Nome cartella <span class="text-danger">*</span></label>
                        <input type="text" name="rinominaCartellaNome" id="rinominaCartellaNome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="rinominaCartellaDescr" class="form-label">Descrizione cartella</label>
                        <textarea name="rinominaCartellaDescr" id="rinominaCartellaDescr" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal" id="rinominaCartellaAnnulla">Annulla</button>
                    <button type="submit" class="btn btn-verde" id="rinominaCartellaBtn">Salva</button>
                    <div id="rinominaCartellaLoader" class="d-none">
                        <div class="spinner-border spinner-border-sm text-verde" role="status">
                            <span class="visually-hidden">Salvataggio...</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Elimina Cartella -->
<div class="modal fade" id="eliminaCartella" tabindex="-1" aria-labelledby="eliminaCartellaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaCartellaLabel">Elimina cartella</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-cartella-s3">
                <?php wp_nonce_field('elimina_cartella_s3_action', 'elimina_cartella_s3_nonce'); ?>
                <div class="modal-body">
                    <input type='hidden' name='eliminaCartellaID' id='eliminaCartellaID'>
                    <div class="alert alert-danger">
                        <i class="ph ph-warning-circle me-2"></i>
                        Sei sicuro di voler eliminare la cartella <strong><span id="eliminaCartellaNome"></span></strong>?
                    </div>
                    <p class="text-muted small">Questa azione è irreversibile. Puoi eliminare solo cartelle vuote.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">
                        <i class="ph ph-trash me-2"></i> Elimina Cartella
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Elimina File -->
<div class="modal fade" id="eliminaFile" tabindex="-1" aria-labelledby="eliminaFileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaFileLabel">Elimina file</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-file-s3">
                <?php wp_nonce_field('elimina_file_s3_action', 'elimina_file_s3_nonce'); ?>
                <div class="modal-body">
                    <input type='hidden' name='eliminaFileId' id='eliminaFileId'>
                    <div class="alert alert-danger">
                        <i class="ph ph-warning-circle me-2"></i>
                        Sei sicuro di voler eliminare il file <strong><span id="fileDaEliminare"></span></strong>?
                    </div>
                    <p class="text-muted small">Il file verrà eliminato definitivamente da Object Storage S3. Questa azione non può essere annullata.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">
                        <i class="ph ph-trash me-2"></i> Elimina File
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Sposta File -->
<div class="modal fade" id="spostaFile" tabindex="-1" aria-labelledby="spostaFileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="spostaFileLabel">Sposta file</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/sposta-file-s3">
                <?php wp_nonce_field('sposta_file_s3_action', 'sposta_file_s3_nonce'); ?>
                <div class="modal-body">
                    <input type="hidden" name="spostaFileId" id="spostaFileId">
                    <input type="hidden" name="spostaFileCartellaCorrente" id="spostaFileCartellaCorrente">
                    <div class="mb-4">
                        <p>Sposta il file <strong><span id="spostaFileName"></span></strong> in un'altra cartella.</p>
                    </div>
                    <div class="mb-4">
                        <label for="spostaFileCartellaDestinazione" class="form-label">Seleziona cartella di destinazione</label>
                        <select name="spostaFileCartellaDestinazione" id="spostaFileCartellaDestinazione" class="form-select" required>
                            <option value="">Seleziona una cartella...</option>
                            <?php
                            // Funzione helper per costruire il nome visualizzato con gerarchia (riutilizziamo quella sopra)
                            if (!function_exists('get_cartella_display_name')) {
                                function get_cartella_display_name($post, $cartelle_posts, $prefix = '') {
                                    // Se ha un parent, costruisci il percorso completo
                                    if ($post->post_parent > 0) {
                                        foreach ($cartelle_posts as $parent) {
                                            if ($parent->ID == $post->post_parent) {
                                                // Chiama ricorsivamente per il parent e aggiungi il nome corrente
                                                $parent_name = get_cartella_display_name($parent, $cartelle_posts, $prefix);
                                                return $parent_name . ' → ' . $post->post_title;
                                            }
                                        }
                                    }
                                    // Se non ha parent, restituisci solo il nome
                                    return $post->post_title;
                                }
                            }
                            
                            foreach ($cartelle_posts as $cartella_post) {
                                $display_name = get_cartella_display_name($cartella_post, $cartelle_posts);
                                echo "<option value='" . esc_attr($cartella_post->ID) . "'>" . esc_html($display_name) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal" id="spostaFileAnnulla">Annulla</button>
                    <button type="submit" class="btn btn-brand" id="spostaFileBtn">
                        <i class="ph ph-share me-2"></i> Sposta
                    </button>
                    <div id="spostaFileLoader" class="d-none">
                        <div class="spinner-border spinner-border-sm text-brand" role="status">
                            <span class="visually-hidden">Caricamento...</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODALE: Info S3 Drive -->
<div class="modal fade" id="info" tabindex="-1" aria-labelledby="infoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="infoLabel">Drive S3 - Object Storage</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <h5><i class="ph-fill ph-cloud me-2"></i> Cos'è l'Object Storage S3?</h5>
                    <p class="mb-0">L'Object Storage è un servizio cloud che permette di archiviare file in modo sicuro, scalabile e accessibile da qualsiasi luogo. È compatibile con lo standard S3 di Amazon AWS.</p>
                </div>
                
                <h5 class="mt-4">Come funziona questo Drive</h5>
                <p>Il Drive S3 di EasyLead ti permette di:</p>
                <ul>
                    <li><strong>Archiviare file su cloud</strong> - I file sono salvati su un object storage esterno, liberando spazio sul server</li>
                    <li><strong>Organizzare in cartelle</strong> - Crea cartelle per organizzare i tuoi documenti</li>
                    <li><strong>Accesso sicuro</strong> - I file sono protetti e accessibili solo tramite link firmati temporanei</li>
                    <li><strong>Scalabilità</strong> - Non ci sono limiti di spazio, paga solo per quello che usi</li>
                </ul>
                
                <h5 class="mt-4">Per iniziare</h5>
                <ol>
                    <li><strong>Configura S3</strong> - Inserisci le credenziali nel file <code>s3-config.php</code></li>
                    <li><strong>Crea una cartella</strong> - Usa il pulsante <i class="ph ph-folder-plus text-verde"></i></li>
                    <li><strong>Carica i file</strong> - Usa il pulsante <i class="ph ph-file-plus text-verde"></i></li>
                </ol>
                
                <div class="alert alert-warning mt-4">
                    <h6><i class="ph-fill ph-warning me-2"></i> Configurazione richiesta</h6>
                    <p class="mb-2">Per utilizzare questo sistema devi:</p>
                    <ul class="mb-0">
                        <li>Avere un account su un servizio S3 compatibile (AWS S3, MinIO, DigitalOcean Spaces, Backblaze B2, ecc.)</li>
                        <li>Installare AWS SDK: <code>composer require aws/aws-sdk-php</code></li>
                        <li>Configurare le credenziali in <code>s3-config.php</code></li>
                        <li>Attivare S3 impostando <code>S3_ENABLED = true</code></li>
                    </ul>
                </div>
                
                <h5 class="mt-4">Servizi S3 compatibili</h5>
                <div class="row">
                    <div class="col-md-6">
                        <ul>
                            <li><strong>AWS S3</strong> - Il servizio originale di Amazon</li>
                            <li><strong>DigitalOcean Spaces</strong> - Semplice ed economico</li>
                            <li><strong>MinIO</strong> - Self-hosted, open source</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
                            <li><strong>Backblaze B2</strong> - Molto economico</li>
                            <li><strong>Wasabi</strong> - Performance elevate</li>
                            <li><strong>Cloudflare R2</strong> - Senza costi di egress</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-brand" data-bs-dismiss="modal">Ho capito</button>
            </div>
        </div>
    </div>
</div>

<script>
// Verifica file prima dell'upload
function verificaUploadFile() {
    const fileInput = document.getElementById('fileUpload');
    const btnCarica = document.getElementById('btnCaricaAllegato');
    
    if (fileInput && fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const maxSize = <?php echo S3_MAX_UPLOAD_SIZE; ?> * 1024 * 1024; // MB to bytes
        
        if (file.size > maxSize) {
            alert('Il file è troppo grande. Dimensione massima: <?php echo S3_MAX_UPLOAD_SIZE; ?> MB');
            fileInput.value = '';
            if (btnCarica) btnCarica.classList.add('d-none');
        } else {
            if (btnCarica) btnCarica.classList.remove('d-none');
        }
    }
}

// Mostra progress durante upload
jQuery(document).ready(function($) {
    $('form[action*="carica-file-s3"]').on('submit', function() {
        $('#btnCaricaAllegato').addClass('d-none');
        $('#uploadProgress').removeClass('d-none');
    });
    
    // Mostra loader quando si invia il form di creazione cartella
    $('form[action*="nuova-cartella-s3"]').on('submit', function() {
        $('#nuovaCartellaBtn').addClass('d-none');
        $('#nuovaCartellaLoader').removeClass('d-none');
        $('#nuovaCartellaAnnulla').prop('disabled', true);
    });
    
    // Reset loader quando si apre la modale nuova cartella
    $('#nuovaCartella').on('show.bs.modal', function() {
        $('#nuovaCartellaBtn').removeClass('d-none');
        $('#nuovaCartellaLoader').addClass('d-none');
        $('#nuovaCartellaAnnulla').prop('disabled', false);
    });
    
    // Escludi la cartella corrente dal menu a discesa quando si apre la modale spostaFile
    $('#spostaFile').on('show.bs.modal', function() {
        const cartellaCorrenteID = $('#spostaFileCartellaCorrente').val(); // Ora contiene l'ID della cartella
        $('#spostaFileCartellaDestinazione option').each(function() {
            if ($(this).val() === cartellaCorrenteID) {
                $(this).prop('disabled', true).hide();
            } else {
                $(this).prop('disabled', false).show();
            }
        });
        // Reset della selezione
        $('#spostaFileCartellaDestinazione').val('');
        // Reset loader
        $('#spostaFileBtn').removeClass('d-none');
        $('#spostaFileLoader').addClass('d-none');
        $('#spostaFileAnnulla').prop('disabled', false);
    });
    
    // Mostra loader quando si invia il form di spostamento
    $('form[action*="sposta-file-s3"]').on('submit', function() {
        $('#spostaFileBtn').addClass('d-none');
        $('#spostaFileLoader').removeClass('d-none');
        $('#spostaFileAnnulla').prop('disabled', true);
    });
});
</script>

