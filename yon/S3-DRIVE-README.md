# Drive S3 - Sistema di gestione file con Object Storage

Sistema completo per la gestione di file su Object Storage compatibile S3, integrato in WordPress.

## 📁 File Creati

### File Principali
- `elenco-drive-s3.php` - Interfaccia utente principale (Template WordPress)
- `s3-config.php` - File di configurazione S3
- `includes/S3Manager.php` - Classe per gestire operazioni S3
- `includes/s3-custom-post-types.php` - Registrazione custom post types
- `includes/modali-drive-s3.php` - Modali per le operazioni

### File di Gestione Backend
- `carica-file-s3.php` - Upload file su S3
- `nuova-cartella-s3.php` - Creazione cartella
- `modifica-cartella-s3.php` - Modifica cartella
- `elimina-cartella-s3.php` - Eliminazione cartella
- `elimina-file-s3.php` - Eliminazione file da S3

## 🚀 Installazione

### 1. Installa AWS SDK for PHP

Il sistema richiede AWS SDK. Installalo con Composer:

```bash
cd /Users/iacopo/Documents/SITI/edg-crm.it/staging/yon/
composer require aws/aws-sdk-php
```

Se non hai Composer, installalo da: https://getcomposer.org/

### 2. Registra i Custom Post Types

Apri `functions.php` e aggiungi questa riga (verso l'inizio del file):

```php
require_once(get_template_directory() . '/includes/s3-custom-post-types.php');
```

### 3. Configura le Credenziali S3

Apri il file `s3-config.php` e compila le credenziali:

```php
define('S3_ENABLED', true); // Imposta a true per attivare
define('S3_ACCESS_KEY', 'la-tua-access-key');
define('S3_SECRET_KEY', 'la-tua-secret-key');
define('S3_BUCKET_NAME', 'nome-del-bucket');
define('S3_REGION', 'eu-west-1'); // o la tua regione
```

#### Per servizi compatibili S3 (non AWS):

```php
define('S3_ENDPOINT', 'https://endpoint.esempio.com');
define('S3_USE_PATH_STYLE', true); // per MinIO
```

### 4. Crea la Pagina WordPress

1. Vai in **Pagine > Aggiungi Pagina**
2. Titolo: "Drive S3" (o come preferisci)
3. Template: Seleziona **"elenco drive s3"**
4. Pubblica la pagina

### 5. Verifica Permessi

Assicurati che i file PHP siano eseguibili e che WordPress possa scrivere nella directory uploads.

## 🔧 Servizi S3 Supportati

### AWS S3 (Amazon)
```php
define('S3_REGION', 'eu-west-1');
define('S3_ENDPOINT', ''); // Lascia vuoto
```

### DigitalOcean Spaces
```php
define('S3_REGION', 'fra1'); // o nyc3, sgp1, etc.
define('S3_ENDPOINT', 'https://fra1.digitaloceanspaces.com');
define('S3_USE_PATH_STYLE', false);
```

### MinIO (Self-Hosted)
```php
define('S3_REGION', 'us-east-1'); // regione di default
define('S3_ENDPOINT', 'http://localhost:9000'); // o il tuo endpoint
define('S3_USE_PATH_STYLE', true);
```

### Backblaze B2
```php
define('S3_REGION', 'us-west-004'); // o la tua regione
define('S3_ENDPOINT', 'https://s3.us-west-004.backblazeb2.com');
```

### Cloudflare R2
```php
define('S3_REGION', 'auto');
define('S3_ENDPOINT', 'https://account-id.r2.cloudflarestorage.com');
```

### Wasabi
```php
define('S3_REGION', 'eu-central-1'); // o la tua regione
define('S3_ENDPOINT', 'https://s3.eu-central-1.wasabisys.com');
```

## 📝 Configurazioni Avanzate

### Bucket Pubblico vs Privato

Se il bucket è **pubblico** e vuoi usare URL diretti:
```php
define('S3_PUBLIC_URL', 'https://bucket-name.s3.amazonaws.com');
```

Se il bucket è **privato**, lascia vuoto e il sistema genererà URL firmati temporanei:
```php
define('S3_PUBLIC_URL', '');
define('S3_SIGNED_URL_EXPIRY', 3600); // 1 ora
```

### Limitazioni Upload

```php
define('S3_MAX_UPLOAD_SIZE', 100); // MB
```

### Tipi di File Consentiti

Modifica l'array in `s3-config.php`:
```php
define('S3_ALLOWED_TYPES', [
    'image/jpeg', 'image/png',
    'application/pdf',
    // aggiungi altri tipi MIME
]);
```

### Debug

Per attivare il logging:
```php
define('S3_DEBUG', true);
```

## 🎯 Come Funziona

### Struttura su S3

I file vengono organizzati così:
```
bucket-name/
  └── easylead-drive/
      ├── cartella-1/
      │   ├── file1.pdf
      │   └── file2.jpg
      └── cartella-2/
          └── documento.docx
```

### Database WordPress

Il sistema usa 2 custom post types:

1. **cartelle-s3**: Organizzazione logica
   - post_title: Nome cartella
   - post_excerpt: Descrizione
   - post_name: Slug (usato come path su S3)

2. **file-s3**: Metadata dei file
   - post_title: Nome file
   - Meta: cartella_id, s3_key, file_size, file_mime, s3_url

## 🔐 Sicurezza

### Nonce Security

Tutti i form usano WordPress nonce per prevenire CSRF.

### Verifica Permessi

```php
if (!is_user_logged_in()) {
    wp_redirect(home_url('/wp-login.php'));
    exit;
}
```

### Validazione File

- Controllo tipo MIME
- Controllo dimensione massima
- Sanitizzazione nome file

## 🐛 Troubleshooting

### Errore: "AWS SDK non trovato"

Installa AWS SDK:
```bash
composer require aws/aws-sdk-php
```

### Errore: "S3 non configurato"

Verifica in `s3-config.php`:
- `S3_ENABLED` deve essere `true`
- Credenziali corrette
- Nome bucket corretto

### Errore: "Access Denied"

Verifica i permessi del bucket:
- L'utente IAM deve avere permessi: `s3:PutObject`, `s3:GetObject`, `s3:DeleteObject`, `s3:ListBucket`

### Errore: "SignatureDoesNotMatch"

Verifica:
- Access Key e Secret Key corrette
- Regione corretta
- Endpoint corretto (per servizi non-AWS)

### File non si carica

Verifica:
- Dimensione file < limite configurato
- Tipo file nella whitelist
- Permessi PHP upload
- `upload_max_filesize` e `post_max_size` in php.ini

## 📊 Monitoraggio

### Log delle Operazioni

Il sistema logga le operazioni principali:
- Upload file
- Eliminazione file
- Creazione/modifica/eliminazione cartelle

I log sono visibili in WordPress Admin > Strumenti > Log (se hai un plugin di logging)

### Amministrazione

Vai in WordPress Admin:
- **Cartelle S3**: Visualizza e gestisci cartelle
- **File S3**: Visualizza metadata dei file

## 🔄 Migrazione da Storage Locale

Se hai file nel sistema attuale e vuoi migrarli su S3:

1. Crea uno script di migrazione
2. Per ogni file:
   - Scaricalo localmente
   - Usa `S3Manager->uploadFile()`
   - Crea record in `file-s3`
   - Elimina file locale

## 💾 Backup

**Importante**: Fai backup regolari del database WordPress, che contiene i metadata dei file!

Per backup S3:
- AWS S3: Usa versioning e replication
- Altri servizi: Verifica le opzioni di backup disponibili

## 🎨 Personalizzazioni

### Cambiare Icone

Le icone dei file sono in `elenco-drive-s3.php`:
```php
$icone = array(
    "pdf" => "pdf",
    "doc" => "doc",
    // personalizza qui
);
```

### Cambiare Stili

Gli stili sono ereditati dal tema principale. Puoi aggiungere CSS personalizzato.

### Webhook/Notifiche

Puoi aggiungere hook dopo le operazioni:
```php
do_action('s3_file_uploaded', $filePostId, $s3Key);
```

## 📞 Supporto

Per problemi o domande:
1. Verifica questo README
2. Controlla i log di errore
3. Verifica la configurazione S3

## 📜 Licenza

Questo sistema è parte del tema WordPress personalizzato per EasyLead.

---

**Versione**: 1.0.0
**Data**: Dicembre 2025
**Compatibilità**: WordPress 5.0+, PHP 7.4+

