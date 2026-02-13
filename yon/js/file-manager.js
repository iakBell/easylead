/**
 * File Manager JavaScript
 * Funzionalità avanzate per il file manager
 */

(function($) {
    'use strict';

    // Inizializzazione
    $(document).ready(function() {
        initializeFileManager();
        setupEventListeners();
        setupDragAndDrop();
        setupFileValidation();
    });

    /**
     * Inizializza il file manager
     */
    function initializeFileManager() {
        // Mostra animazioni di caricamento
        showLoadingOverlay();
        
        // Nascondi overlay dopo un breve delay (simula caricamento)
        setTimeout(function() {
            hideLoadingOverlay();
            addFadeInAnimation();
        }, 500);
    }

    /**
     * Configura gli event listeners
     */
    function setupEventListeners() {
        // Gestione modifica cartella
        $(document).on('click', '[data-cartella-id]', function() {
            const cartellaId = $(this).data('cartella-id');
            const cartellaNome = $(this).data('cartella-nome');
            const cartellaDesc = $(this).data('cartella-desc');
            
            $('#modCartellaID').val(cartellaId);
            $('#modCartellaNome').val(cartellaNome);
            $('#modCartellaDescr').val(cartellaDesc);
        });
        
        // Gestione eliminazione cartella
        $(document).on('click', '[data-elimina-id]', function() {
            const eliminaId = $(this).data('elimina-id');
            const eliminaNome = $(this).data('elimina-nome');
            
            $('#eliminaCartellaID').val(eliminaId);
            $('#eliminaCartellaNome').text(eliminaNome);
        });
        
        // Gestione eliminazione file
        $(document).on('click', '[data-file-id]', function() {
            const fileId = $(this).data('file-id');
            const fileName = $(this).data('file-name');
            
            const form = $('#formEliminaFile');
            form.attr('action', siteBaseUrl + '/cancella-file?IDfile=' + encodeURIComponent(fileId) + '&rdc=elenco-file');
            $('#fileDaEliminare').text(fileName);
        });

        // Gestione upload file
        $(document).on('change', 'input[type="file"]', function() {
            const file = this.files[0];
            if (file) {
                validateFile(file);
                updateUploadButton();
            }
        });

        // Conferma eliminazioni
        $(document).on('submit', '#formEliminaFile, form', function(e) {
            const action = $(this).attr('action');
            if (action && (action.includes('/elimina-cartella') || $(this).attr('id') === 'formEliminaFile')) {
                if (!confirm('Sei sicuro di voler eliminare questo elemento?')) {
                    e.preventDefault();
                    return false;
                }
                showLoadingOverlay();
            }
        });

        // Gestione form di creazione/modifica cartelle
        $(document).on('submit', 'form', function(e) {
            const action = $(this).attr('action');
            if (action && (action.includes('/nuova-cartella') || action.includes('/modifica-cartella'))) {
                if (!validateFolderForm(this)) {
                    e.preventDefault();
                    return false;
                }
                showLoadingOverlay();
            }
        });

        // Gestione upload form
        $(document).on('submit', 'form', function(e) {
            const action = $(this).attr('action');
            if (action && action.includes('/carica-file-cartella')) {
                if (!validateUploadForm(this)) {
                    e.preventDefault();
                    return false;
                }
                showLoadingOverlay();
            }
        });
    }

    /**
     * Configura il drag & drop
     */
    function setupDragAndDrop() {
        const dropArea = $('.table-responsive');
        
        // Prevenire comportamento di default
        $(document).on('dragover dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
        });

        $(document).on('dragleave dragend', function(e) {
            e.preventDefault();
            e.stopPropagation();
        });

        // Gestione drop
        $(document).on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                handleFileDrop(files);
            }
        });
    }

    /**
     * Configura la validazione dei file
     */
    function setupFileValidation() {
        // Validazione dimensioni file
        const maxFileSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain', 'text/csv'
        ];

        window.validateFile = function(file) {
            const errors = [];

            // Controllo dimensione
            if (file.size > maxFileSize) {
                errors.push('Il file è troppo grande. Dimensione massima: 10MB');
            }

            // Controllo tipo
            if (!allowedTypes.includes(file.type)) {
                errors.push('Tipo di file non supportato');
            }

            if (errors.length > 0) {
                showAlert(errors.join('<br>'), 'danger');
                return false;
            }

            return true;
        };
    }

    /**
     * Gestisce il drop di file
     */
    function handleFileDrop(files) {
        if (files.length > 1) {
            showAlert('Puoi caricare solo un file alla volta', 'warning');
            return;
        }

        const file = files[0];
        if (!validateFile(file)) {
            return;
        }

        // Apri il modal di upload
        $('#nuovoFile').modal('show');
        
        // Simula la selezione del file
        const input = document.querySelector('input[type="file"]');
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;
        
        // Triggera l'evento change
        $(input).trigger('change');
    }

    /**
     * Valida il form delle cartelle
     */
    function validateFolderForm(form) {
        const nome = $(form).find('input[name*="Nome"]').val().trim();
        const descrizione = $(form).find('textarea[name*="Descr"]').val().trim();

        if (!nome) {
            showAlert('Il nome della cartella è obbligatorio', 'danger');
            return false;
        }

        if (nome.length > 100) {
            showAlert('Il nome della cartella non può superare i 100 caratteri', 'danger');
            return false;
        }

        if (descrizione.length > 500) {
            showAlert('La descrizione non può superare i 500 caratteri', 'danger');
            return false;
        }

        return true;
    }

    /**
     * Valida il form di upload
     */
    function validateUploadForm(form) {
        const fileInput = $(form).find('input[type="file"]')[0];
        const cartellaSelect = $(form).find('select[name="cartellaID"]').val();

        if (!fileInput.files.length) {
            showAlert('Seleziona un file da caricare', 'danger');
            return false;
        }

        if (!cartellaSelect) {
            showAlert('Seleziona una cartella di destinazione', 'danger');
            return false;
        }

        const file = fileInput.files[0];
        return validateFile(file);
    }

    /**
     * Aggiorna il bottone di upload
     */
    function updateUploadButton() {
        const fileInput = document.querySelector('input[type="file"]');
        const uploadBtn = document.getElementById('btnCaricaAllegato');
        
        if (fileInput.files.length > 0) {
            $(uploadBtn).removeClass('d-none');
            showAlert('File selezionato. Clicca "Carica" per procedere.', 'success');
        } else {
            $(uploadBtn).addClass('d-none');
        }
    }

    /**
     * Mostra un alert
     */
    function showAlert(message, type = 'info') {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Rimuovi alert esistenti
        $('.alert').remove();
        
        // Aggiungi il nuovo alert
        $('.wrap').prepend(alertHtml);
        
        // Auto-rimuovi dopo 5 secondi
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }

    /**
     * Mostra overlay di caricamento
     */
    function showLoadingOverlay() {
        if ($('.loading-overlay').length === 0) {
            $('body').append(`
                <div class="loading-overlay">
                    <div class="loading-spinner"></div>
                </div>
            `);
        }
    }

    /**
     * Nasconde overlay di caricamento
     */
    function hideLoadingOverlay() {
        $('.loading-overlay').fadeOut(function() {
            $(this).remove();
        });
    }

    /**
     * Aggiunge animazioni fade-in
     */
    function addFadeInAnimation() {
        $('.table tbody tr, .folder-card').each(function(index) {
            $(this).css({
                'opacity': '0',
                'transform': 'translateY(20px)'
            }).delay(index * 50).animate({
                'opacity': '1',
                'transform': 'translateY(0)'
            }, 300);
        });
    }

    /**
     * Migliora la ricerca nei filtri
     */
    function setupAdvancedSearch() {
        // Debounce per la ricerca
        let searchTimeout;
        
        $('input[name="cercaFileNome"]').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchTerm = $(this).val().toLowerCase();
            
            searchTimeout = setTimeout(function() {
                filterFiles(searchTerm, '.documentoNome');
            }, 300);
        });

        $('input[name="cercaFilePeso"]').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchTerm = $(this).val().toLowerCase();
            
            searchTimeout = setTimeout(function() {
                filterFiles(searchTerm, '.documentoPeso');
            }, 300);
        });
    }

    /**
     * Filtra i file nella tabella
     */
    function filterFiles(searchTerm, selector) {
        $('.documento').each(function() {
            const text = $(this).find(selector).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        // Mostra messaggio se nessun risultato
        const visibleRows = $('.documento:visible').length;
        if (visibleRows === 0 && searchTerm) {
            showAlert('Nessun file trovato con i criteri di ricerca', 'info');
        }
    }

    // Inizializza la ricerca avanzata
    setupAdvancedSearch();

})(jQuery);
