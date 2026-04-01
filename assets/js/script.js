/**
 * ========================================
 * FILE: assets/js/script.js
 * ========================================
 * Deskripsi: JavaScript helper functions
 * ========================================
 */

// Validasi form sebelum submit
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    for (let input of inputs) {
        if (input.value.trim() === '') {
            alert('Field ' + (input.placeholder || input.name) + ' tidak boleh kosong!');
            input.focus();
            return false;
        }
    }
    return true;
}

// Format tanggal ke format Indonesia (DD-MM-YYYY)
function formatTanggal(dateString) {
    const date = new Date(dateString);
    const hari = String(date.getDate()).padStart(2, '0');
    const bulan = String(date.getMonth() + 1).padStart(2, '0');
    const tahun = date.getFullYear();
    return hari + '-' + bulan + '-' + tahun;
}

// Format jam (HH:MM)
function formatJam(timeString) {
    const time = new Date(timeString);
    const jam = String(time.getHours()).padStart(2, '0');
    const menit = String(time.getMinutes()).padStart(2, '0');
    return jam + ':' + menit;
}

// Copy text ke clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Nomor tracking disalin ke clipboard!');
    }).catch(() => {
        alert('Gagal menyalin ke clipboard');
    });
}

// Show/Hide element
function toggle(elementId) {
    const element = document.getElementById(elementId);
    if (element.style.display === 'none') {
        element.style.display = 'block';
    } else {
        element.style.display = 'none';
    }
}

// Clear form
function clearForm(formId) {
    const form = document.getElementById(formId);
    form.reset();
}

// Konfirmasi sebelum action
function confirm_action(message) {
    return confirm(message);
}

// Print halaman
function printPage() {
    window.print();
}

// Reload halaman
function reloadPage() {
    location.reload();
}

// Redirect ke halaman lain
function redirect(url) {
    window.location.href = url;
}

// Event listener untuk form submit dengan validasi
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[data-validate="true"]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required], textarea[required], select[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (input.value.trim() === '') {
                    input.style.borderColor = '#e74c3c';
                    isValid = false;
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap isi semua field yang diperlukan!');
            }
        });
    });
});

// Real-time word counter untuk textarea
function countWords(textareaId) {
    const textarea = document.getElementById(textareaId);
    const count = textarea.value.trim().split(/\s+/).filter(w => w.length > 0).length;
    
    const counter = document.getElementById(textareaId + '_counter');
    if (counter) {
        counter.textContent = 'Kata: ' + count;
    }
}

// Character counter untuk input
function countChars(inputId, maxLength) {
    const input = document.getElementById(inputId);
    const counter = document.getElementById(inputId + '_counter');
    
    if (counter) {
        counter.textContent = input.value.length + ' / ' + maxLength;
    }
    
    if (input.value.length > maxLength) {
        input.value = input.value.substring(0, maxLength);
    }
}

// Export table to CSV
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    let csv = [];
    
    // Get headers
    const headers = table.querySelectorAll('th');
    let headerRow = [];
    headers.forEach(header => {
        headerRow.push(header.textContent);
    });
    csv.push(headerRow.join(','));
    
    // Get rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        let rowData = [];
        const cells = row.querySelectorAll('td');
        cells.forEach(cell => {
            rowData.push('"' + cell.textContent + '"');
        });
        csv.push(rowData.join(','));
    });
    
    // Download CSV
    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', filename + '.csv');
    link.click();
}

// Disable tombol setelah submit (prevent double submit)
function disableButtonOnSubmit(buttonId) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.addEventListener('click', function() {
            setTimeout(() => {
                this.disabled = true;
                this.textContent = 'Loading...';
            }, 100);
        });
    }
}

// Show loading spinner
function showLoading() {
    const loader = document.getElementById('loader');
    if (loader) {
        loader.style.display = 'block';
    }
}

// Hide loading spinner
function hideLoading() {
    const loader = document.getElementById('loader');
    if (loader) {
        loader.style.display = 'none';
    }
}

// Search table
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    const rows = table.querySelectorAll('tbody tr');
    const filter = input.value.toLowerCase();
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}

// Sort table column
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const cellA = a.cells[columnIndex].textContent.trim();
        const cellB = b.cells[columnIndex].textContent.trim();
        
        if (!isNaN(cellA) && !isNaN(cellB)) {
            return parseInt(cellA) - parseInt(cellB);
        }
        return cellA.localeCompare(cellB);
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

// Tooltip
function showTooltip(elementId, message) {
    const element = document.getElementById(elementId);
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = message;
    tooltip.style.position = 'absolute';
    tooltip.style.background = '#333';
    tooltip.style.color = 'white';
    tooltip.style.padding = '5px 10px';
    tooltip.style.borderRadius = '4px';
    tooltip.style.fontSize = '12px';
    tooltip.style.whiteSpace = 'nowrap';
    tooltip.style.zIndex = '1000';
    
    element.parentElement.appendChild(tooltip);
    
    setTimeout(() => {
        tooltip.remove();
    }, 3000);
}

// Keyboard shortcut
document.addEventListener('keydown', function(e) {
    // Ctrl+S = Save
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.click();
        }
    }
    
    // Escape = Clear form
    if (e.key === 'Escape') {
        const form = document.querySelector('form');
        if (form) {
            form.reset();
        }
    }
});

console.log('Script.js loaded successfully');
