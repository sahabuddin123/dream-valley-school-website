/**
 * Media Library JavaScript Helper
 * Simple vanilla JS for media operations
 */

// Global function to open media popup
window.openMediaPopup = function(inputId = null) {
    const modal = document.getElementById('mediaLibraryModal');
    if (!modal) {
        console.error('Media library modal not found');
        return;
    }

    if (window.mediaPopupState) {
        window.mediaPopupState.callbackInputId = inputId;
        window.mediaPopupState.selectedFile = null;
    }

    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(modal).show();
    }
};

// Global callback (can be overridden in application)
window.mediaCallback = function(url, fileName) {
    console.log('Media selected:', fileName, url);
};

// Global function to open media popup with custom callback
window.openMediaPopupWithCallback = function(callback) {
    const modal = document.getElementById('mediaLibraryModal');
    if (!modal) {
        console.error('Media library modal not found');
        return;
    }

    if (callback && typeof callback === 'function') {
        window.mediaCallback = callback;
    }

    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(modal).show();
    }
};

