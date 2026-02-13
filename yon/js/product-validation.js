/**
 * Validazione client-side per la gestione prodotti
 * Migliora l'UX con feedback immediato e validazione real-time
 */

class ProductValidator {
    constructor() {
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.setupFormValidation();
    }
    
    bindEvents() {
        // Validazione real-time sui campi
        document.addEventListener('DOMContentLoaded', () => {
            this.setupRealTimeValidation();
            this.setupFormSubmission();
        });
    }
    
    setupRealTimeValidation() {
        const form = document.querySelector('form[name="registraNuovoProdotto"]');
        if (!form) return;
        
        // Validazione nome prodotto
        const nomeField = form.querySelector('input[name="nuovoProdottoNome"]');
        if (nomeField) {
            nomeField.addEventListener('blur', () => this.validateNome(nomeField));
            nomeField.addEventListener('input', () => this.clearError(nomeField));
        }
        
        // Validazione prezzo
        const prezzoEuroField = form.querySelector('input[name="nuovoProdottoPrezzoEuro"]');
        const prezzoCentField = form.querySelector('input[name="nuovoProdottoPrezzoCent"]');
        
        if (prezzoEuroField) {
            prezzoEuroField.addEventListener('blur', () => this.validatePrezzo(prezzoEuroField, prezzoCentField));
            prezzoEuroField.addEventListener('input', () => this.clearError(prezzoEuroField));
        }
        
        if (prezzoCentField) {
            prezzoCentField.addEventListener('blur', () => this.validatePrezzo(prezzoEuroField, prezzoCentField));
            prezzoCentField.addEventListener('input', () => this.clearError(prezzoCentField));
        }
        
        // Validazione IVA
        const ivaField = form.querySelector('input[name="nuovoProdottoIva"]');
        if (ivaField) {
            ivaField.addEventListener('blur', () => this.validateIVA(ivaField));
            ivaField.addEventListener('input', () => this.clearError(ivaField));
        }
        
        // Validazione EAN
        const eanField = form.querySelector('input[name="nuovoProdottoEAN"]');
        if (eanField) {
            eanField.addEventListener('blur', () => this.validateEAN(eanField));
            eanField.addEventListener('input', () => this.clearError(eanField));
        }
        
        // Validazione tipologia
        const tipologiaField = form.querySelector('select[name="nuovoProdottoTipologia"]');
        if (tipologiaField) {
            tipologiaField.addEventListener('change', () => this.validateTipologia(tipologiaField));
        }
    }
    
    setupFormSubmission() {
        const form = document.querySelector('form[name="registraNuovoProdotto"]');
        if (!form) return;
        
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (this.validateForm()) {
                this.showLoadingState();
                form.submit();
            } else {
                this.showFormErrors();
            }
        });
    }
    
    validateForm() {
        const form = document.querySelector('form[name="registraNuovoProdotto"]');
        if (!form) return false;
        
        let isValid = true;
        
        // Validazione nome
        const nomeField = form.querySelector('input[name="nuovoProdottoNome"]');
        if (!this.validateNome(nomeField)) isValid = false;
        
        // Validazione tipologia
        const tipologiaField = form.querySelector('select[name="nuovoProdottoTipologia"]');
        if (!this.validateTipologia(tipologiaField)) isValid = false;
        
        // Validazione prezzo
        const prezzoEuroField = form.querySelector('input[name="nuovoProdottoPrezzoEuro"]');
        const prezzoCentField = form.querySelector('input[name="nuovoProdottoPrezzoCent"]');
        if (!this.validatePrezzo(prezzoEuroField, prezzoCentField)) isValid = false;
        
        // Validazione IVA
        const ivaField = form.querySelector('input[name="nuovoProdottoIva"]');
        if (!this.validateIVA(ivaField)) isValid = false;
        
        // Validazione EAN
        const eanField = form.querySelector('input[name="nuovoProdottoEAN"]');
        if (!this.validateEAN(eanField)) isValid = false;
        
        return isValid;
    }
    
    validateNome(field) {
        if (!field) return true;
        
        const value = field.value.trim();
        if (!value) {
            this.showError(field, 'Il nome del prodotto è obbligatorio.');
            return false;
        }
        
        if (value.length < 2) {
            this.showError(field, 'Il nome deve essere di almeno 2 caratteri.');
            return false;
        }
        
        if (value.length > 255) {
            this.showError(field, 'Il nome non può superare i 255 caratteri.');
            return false;
        }
        
        this.showSuccess(field);
        return true;
    }
    
    validateTipologia(field) {
        if (!field) return true;
        
        const value = field.value;
        if (!value || value === '0') {
            this.showError(field, 'La tipologia è obbligatoria.');
            return false;
        }
        
        this.showSuccess(field);
        return true;
    }
    
    validatePrezzo(euroField, centField) {
        let isValid = true;
        
        if (euroField) {
            const euroValue = parseFloat(euroField.value) || 0;
            if (euroValue < 0) {
                this.showError(euroField, 'Il prezzo in euro non può essere negativo.');
                isValid = false;
            } else if (euroValue > 999999) {
                this.showError(euroField, 'Il prezzo in euro non può superare 999999.');
                isValid = false;
            } else {
                this.showSuccess(euroField);
            }
        }
        
        if (centField) {
            const centValue = parseInt(centField.value) || 0;
            if (centValue < 0) {
                this.showError(centField, 'I centesimi non possono essere negativi.');
                isValid = false;
            } else if (centValue > 99) {
                this.showError(centField, 'I centesimi non possono superare 99.');
                isValid = false;
            } else {
                this.showSuccess(centField);
            }
        }
        
        return isValid;
    }
    
    validateIVA(field) {
        if (!field) return true;
        
        const value = parseFloat(field.value) || 0;
        if (value < 0) {
            this.showError(field, 'La percentuale IVA non può essere negativa.');
            return false;
        }
        
        if (value > 100) {
            this.showError(field, 'La percentuale IVA non può superare 100.');
            return false;
        }
        
        this.showSuccess(field);
        return true;
    }
    
    validateEAN(field) {
        if (!field || !field.value.trim()) return true;
        
        const value = field.value.trim();
        if (!/^[0-9]*$/.test(value)) {
            this.showError(field, 'Il codice EAN deve contenere solo numeri.');
            return false;
        }
        
        if (value.length > 20) {
            this.showError(field, 'Il codice EAN non può superare i 20 caratteri.');
            return false;
        }
        
        this.showSuccess(field);
        return true;
    }
    
    showError(field, message) {
        this.clearError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback d-block';
        errorDiv.textContent = message;
        
        field.classList.add('is-invalid');
        field.parentNode.appendChild(errorDiv);
    }
    
    showSuccess(field) {
        this.clearError(field);
        field.classList.add('is-valid');
    }
    
    clearError(field) {
        field.classList.remove('is-invalid', 'is-valid');
        const errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    showFormErrors() {
        // Scroll al primo errore
        const firstError = document.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
        
        // Mostra messaggio generale
        this.showAlert('Correggi gli errori evidenziati prima di procedere.', 'warning');
    }
    
    showLoadingState() {
        const submitButton = document.querySelector('button[type="button"][onclick*="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="ph ph-spinner ph-spin me-2"></i>Creazione in corso...';
        }
        
        // Mostra loading overlay
        this.showAlert('Creazione del prodotto in corso...', 'info');
    }
    
    showAlert(message, type = 'info') {
        // Rimuovi alert esistenti
        const existingAlert = document.querySelector('.alert-temporary');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-temporary alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="ph ph-${this.getIconForType(type)} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const form = document.querySelector('form[name="registraNuovoProdotto"]');
        if (form) {
            form.insertBefore(alertDiv, form.firstChild);
        }
    }
    
    getIconForType(type) {
        const icons = {
            'success': 'check-circle',
            'danger': 'x-circle',
            'warning': 'warning',
            'info': 'info'
        };
        return icons[type] || 'info';
    }
    
    setupFormValidation() {
        // Aggiungi classi Bootstrap per la validazione
        const form = document.querySelector('form[name="registraNuovoProdotto"]');
        if (form) {
            form.classList.add('needs-validation');
        }
    }
}

// Inizializza il validatore quando il DOM è pronto
document.addEventListener('DOMContentLoaded', () => {
    new ProductValidator();
});

// Funzioni helper per compatibilità con il codice esistente
function validateProductForm() {
    const validator = new ProductValidator();
    return validator.validateForm();
}

// Migliora la funzione di submit esistente
function submitProductForm() {
    const validator = new ProductValidator();
    if (validator.validateForm()) {
        validator.showLoadingState();
        document.registraNuovoProdotto.submit();
    }
}
