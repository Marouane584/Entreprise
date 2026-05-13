// ===== APP INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les tooltips Bootstrap
    initTooltips();

    // Initialiser les popovers Bootstrap
    initPopovers();

    // Ajouter animations aux éléments au chargement
    animateOnScroll();

    // Initialiser les icônes Font Awesome
    if (typeof FontAwesome !== 'undefined') {
        FontAwesome.config.observeMutations = true;
    }
});

// ===== TOOLTIPS =====
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => {
        new bootstrap.Tooltip(el);
    });
}

// ===== POPOVERS =====
function initPopovers() {
    const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
    popovers.forEach(el => {
        new bootstrap.Popover(el);
    });
}

// ===== SCROLL ANIMATIONS =====
function animateOnScroll() {
    const elements = document.querySelectorAll('[data-animate]');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        });

        elements.forEach(el => observer.observe(el));
    } else {
        // Fallback pour les navigateurs sans support
        elements.forEach(el => {
            el.classList.add('animate-fade-in-up');
        });
    }
}

// ===== FORM VALIDATION =====
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity() === false) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    }
}

// ===== CONFIRMATION DIALOG =====
function confirmerSuppression(id) {
    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
    document.getElementById('confirmDeleteBtn').onclick = function() {
        document.getElementById('form-delete-' + id).submit();
    };
    modal.show();
}

// ===== TOASTS =====
function showToast(message, type = 'info') {
    const toastHtml = `
        <div class="toast" role="alert">
            <div class="toast-header bg-${type} text-white">
                <i class="fas fa-${getIconForType(type)}"></i>
                <strong class="me-auto ms-2">Notification</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    const container = document.getElementById('toastContainer') || createToastContainer();
    container.insertAdjacentHTML('beforeend', toastHtml);
    
    const toast = new bootstrap.Toast(container.lastElementChild);
    toast.show();
    
    setTimeout(() => {
        container.lastElementChild.remove();
    }, 5000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

function getIconForType(type) {
    const icons = {
        'success': 'check-circle',
        'danger': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

// ===== MODAL HELPERS =====
function showModal(modalId) {
    const modal = new bootstrap.Modal(document.getElementById(modalId));
    modal.show();
}

function hideModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) modal.hide();
}

// ===== DARK MODE TOGGLE =====
function toggleDarkMode() {
    const htmlElement = document.documentElement;
    const isDark = htmlElement.getAttribute('data-bs-theme') === 'dark';
    
    if (isDark) {
        htmlElement.removeAttribute('data-bs-theme');
        localStorage.setItem('theme', 'light');
    } else {
        htmlElement.setAttribute('data-bs-theme', 'dark');
        localStorage.setItem('theme', 'dark');
    }
}

// Charger le thème sauvegardé
function loadTheme() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
    }
}

// Exécuter au chargement
loadTheme();

// ===== PAGINATION HELPERS =====
function goToPage(pageNumber) {
    const url = new URL(window.location);
    url.searchParams.set('page', pageNumber);
    window.location = url.toString();
}

// ===== FILTER HELPERS =====
function applyFilters(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.submit();
    }
}

function clearFilters(returnUrl) {
    window.location = returnUrl;
}

// ===== LOADING STATE =====
function setLoadingState(buttonId, isLoading = true) {
    const button = document.getElementById(buttonId);
    if (button) {
        if (isLoading) {
            button.disabled = true;
            button.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Chargement...`;
        } else {
            button.disabled = false;
            button.innerHTML = button.getAttribute('data-original-html') || 'Soumettre';
        }
    }
}

// Sauvegarder le HTML original des boutons
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('button[type="submit"]').forEach(btn => {
        btn.setAttribute('data-original-html', btn.innerHTML);
    });
});

// ===== UTILITY FUNCTIONS =====
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Copié dans le presse-papiers!', 'success');
    }).catch(() => {
        showToast('Erreur lors de la copie', 'danger');
    });
}

function formatDate(dateString, format = 'fr-FR') {
    const date = new Date(dateString);
    return date.toLocaleDateString(format);
}

// ===== EXPORT FUNCTION =====
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    let csv = [];
    
    // Headers
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent);
    csv.push(headers.join(','));
    
    // Rows
    Array.from(table.querySelectorAll('tbody tr')).forEach(tr => {
        const row = Array.from(tr.querySelectorAll('td')).map(td => td.textContent);
        csv.push(row.join(','));
    });
    
    // Download
    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', filename);
    link.click();
}

// ===== PRINT FUNCTION =====
function printPage(elementId) {
    const printContents = document.getElementById(elementId).innerHTML;
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}

// ===== SEARCH HIGHLIGHT =====
function highlightSearchTerms(searchTerm) {
    if (!searchTerm) return;
    
    const elements = document.querySelectorAll('body *');
    const regex = new RegExp(searchTerm, 'gi');
    
    elements.forEach(el => {
        if (el.children.length === 0 && el.textContent) {
            el.innerHTML = el.innerHTML.replace(regex, match => `<mark>${match}</mark>`);
        }
    });
}

// ===== NOTIFICATION SYSTEM =====
class Notification {
    constructor(message, type = 'info', duration = 5000) {
        this.message = message;
        this.type = type;
        this.duration = duration;
        this.show();
    }

    show() {
        const alertClass = `alert-${this.type}`;
        const alertHtml = `
            <div class="alert alert-dismissible fade show ${alertClass} animate-slide-in-left" role="alert">
                <i class="fas fa-${this.getIcon()}"></i>
                ${this.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('[data-notification-container]') || this.createContainer();
        container.insertAdjacentHTML('beforeend', alertHtml);
        
        if (this.duration > 0) {
            setTimeout(() => {
                container.lastElementChild.remove();
            }, this.duration);
        }
    }

    createContainer() {
        const container = document.createElement('div');
        container.setAttribute('data-notification-container', 'true');
        container.style.position = 'fixed';
        container.style.top = '100px';
        container.style.right = '20px';
        container.style.zIndex = '9999';
        container.style.minWidth = '300px';
        document.body.appendChild(container);
        return container;
    }

    getIcon() {
        const icons = {
            'success': 'check-circle',
            'danger': 'exclamation-circle',
            'warning': 'exclamation-triangle',
            'info': 'info-circle'
        };
        return icons[this.type] || 'info-circle';
    }
}

// Export pour utilisation globale
window.Notification = Notification;
window.showToast = showToast;
window.validateForm = validateForm;
window.toggleDarkMode = toggleDarkMode;
window.goToPage = goToPage;
window.applyFilters = applyFilters;
window.clearFilters = clearFilters;
window.setLoadingState = setLoadingState;
window.copyToClipboard = copyToClipboard;
window.formatDate = formatDate;
window.exportTableToCSV = exportTableToCSV;
window.printPage = printPage;
window.highlightSearchTerms = highlightSearchTerms;
window.showModal = showModal;
window.hideModal = hideModal;
