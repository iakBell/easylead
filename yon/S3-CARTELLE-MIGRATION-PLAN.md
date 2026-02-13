# Piano di Migrazione: Cartelle S3 con Post Type WordPress

## Obiettivo
Sostituire la gestione delle cartelle S3 basata su prefissi/opzioni WordPress con i post type "cartelle" di WordPress.

## Vantaggi
- ✅ Le cartelle esistono sempre come post WordPress (no problemi con cartelle vuote)
- ✅ Rinomina = semplice cambio titolo del post
- ✅ Eliminazione = eliminazione del post WordPress
- ✅ Supporto gerarchie tramite `post_parent`
- ✅ Descrizione già supportata (excerpt)
- ✅ Query WordPress native per filtrare/ordinare
- ✅ Meta fields per informazioni aggiuntive

## Struttura Dati

### Post Type "cartelle"
- `post_title`: Nome della cartella
- `post_excerpt`: Descrizione della cartella
- `post_parent`: ID cartella padre (per sottocartelle)
- Meta fields opzionali:
  - `s3_folder_slug`: Slug S3 (per retrocompatibilità)
  - `s3_folder_path`: Percorso completo su S3

### File S3
- Meta field: `s3_file_cartella_id` (ID del post "cartelle")
- Su S3: i file possono essere organizzati in una struttura basata sul nome della cartella o piatta

## Modifiche Necessarie

### 1. `nuova-cartella-s3.php`
- Crea un post type "cartelle" invece di usare solo S3
- Genera uno slug S3 basato sul nome della cartella
- Salva lo slug come meta field `s3_folder_slug`

### 2. `carica-file-s3.php`
- Accetta `cartellaID` (ID del post "cartelle") invece di nome cartella
- Salva `s3_file_cartella_id` come meta field del file
- Usa lo slug S3 della cartella per l'upload

### 3. `elenco-drive-s3.php`
- Usa `get_posts('post_type=cartelle')` invece di `listFolders()`
- Per ogni cartella, recupera i file con meta query `s3_file_cartella_id`
- Mantiene la struttura gerarchica tramite `post_parent`

### 4. `modifica-cartella-s3.php`
- Modifica il titolo del post invece di rinominare su S3
- Aggiorna lo slug S3 se necessario
- Aggiorna i meta fields dei file collegati

### 5. `elimina-cartella-s3.php`
- Elimina il post "cartelle"
- Opzionalmente elimina i file S3 collegati o li sposta

### 6. `sposta-file-s3.php`
- Aggiorna il meta field `s3_file_cartella_id` del file
- Sposta fisicamente il file su S3 se necessario

## Funzioni Helper da Creare

```php
// Ottiene lo slug S3 di una cartella
function get_s3_folder_slug($cartella_id) {
    $slug = get_post_meta($cartella_id, 's3_folder_slug', true);
    if (empty($slug)) {
        // Genera slug dal titolo
        $title = get_the_title($cartella_id);
        $slug = sanitize_file_name($title);
        update_post_meta($cartella_id, 's3_folder_slug', $slug);
    }
    return $slug;
}

// Ottiene i file S3 di una cartella
function get_s3_files_by_cartella($cartella_id) {
    // Query per trovare file con meta field s3_file_cartella_id
    // Oppure usa una tabella custom se necessario
}

// Crea struttura gerarchica cartelle
function get_cartelle_hierarchy() {
    $cartelle = get_posts(array(
        'post_type' => 'cartelle',
        'posts_per_page' => -1,
        'post_status' => 'publish'
    ));
    // Organizza per gerarchia usando post_parent
}
```

## Migrazione Dati Esistenti

Se ci sono cartelle esistenti gestite con il vecchio sistema:
1. Crea post "cartelle" per ogni cartella esistente
2. Genera slug S3 basato sul nome
3. Collega i file esistenti alle nuove cartelle (se possibile)

## Note
- I file su S3 possono mantenere la struttura attuale (prefissi) o essere riorganizzati
- La struttura gerarchica può essere gestita tramite `post_parent` o tramite slug S3 con "/"
- Considera se mantenere retrocompatibilità con il sistema attuale
