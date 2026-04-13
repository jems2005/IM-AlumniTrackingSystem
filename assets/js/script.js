/**
 * ProAlumni Connect - Main JavaScript File
 * Alumni Tracking System
 */

// Initialize tooltips (Bootstrap 5)
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-dismiss alerts
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // Auto-dismiss after 5 seconds
    });
});

/**
 * Confirm deletion with modal
 */
function confirmDelete(message = 'Are you sure you want to delete this record?') {
    return confirm(message);
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

/**
 * Validate email
 */
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Search functionality
 */
function search(query) {
    if (query.length < 2) {
        console.log('Search query too short');
        return;
    }
    // Implement search logic
}

/**
 * Show loading spinner
 */
function showLoading(element = 'body') {
    document.querySelector(element).innerHTML = '<div class="spinner"></div>';
}

/**
 * Form validation
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(function(input) {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return isValid;
}

/**
 * Export table to CSV
 */
function exportTableToCSV(filename) {
    const table = document.querySelector('table');
    if (!table) {
        alert('No table found!');
        return;
    }

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(function(row) {
        const cells = row.querySelectorAll('td, th');
        const rowData = [];

        cells.forEach(function(cell) {
            rowData.push('"' + cell.textContent.trim() + '"');
        });

        csv.push(rowData.join(','));
    });

    const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
    const link = document.createElement('a');
    link.setAttribute('href', csvContent);
    link.setAttribute('download', filename || 'export.csv');
    link.click();
}

/**
 * Print functionality
 */
function printPage(printAreaId) {
    const printArea = document.getElementById(printAreaId);
    if (!printArea) {
        alert('Print area not found!');
        return;
    }

    const printContents = printArea.innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}

/**
 * Debounce function for search
 */
function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), delay);
    };
}

console.log('ProAlumni Connect - Initialized');