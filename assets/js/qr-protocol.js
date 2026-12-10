/**
 * QR Protocol Utilities
 * Handles chunking, checksums, and Base64 conversion.
 */

const QRProtocol = {
    VERSION: 1,

    // Generate a unique session ID
    generateSessionId: function() {
        return Math.random().toString(36).substring(2, 10);
    },

    // Simple CRC32 for chunk validation (keeps payload small)
    crc32: function(str) {
        let crc = 0 ^ (-1);
        for (let i = 0; i < str.length; i++) {
            let byte = str.charCodeAt(i);
            crc = (crc >>> 8) ^ this._crcTable[(crc ^ byte) & 0xFF];
        }
        return (crc ^ (-1)) >>> 0;
    },

    _crcTable: (function() {
        let c;
        let crcTable = [];
        for(let n = 0; n < 256; n++){
            c = n;
            for(let k = 0; k < 8; k++){
                c = ((c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1));
            }
            crcTable[n] = c;
        }
        return crcTable;
    })(),

    // Convert ArrayBuffer to Base64 (binary safe)
    bufferToBase64: function(buffer) {
        let binary = '';
        const bytes = new Uint8Array(buffer);
        const len = bytes.byteLength;
        for (let i = 0; i < len; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary);
    },

    // Convert Base64 to ArrayBuffer
    base64ToBuffer: function(base64) {
        const binary_string = window.atob(base64);
        const len = binary_string.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binary_string.charCodeAt(i);
        }
        return bytes.buffer;
    },

    // Asynchronous SHA-256 hash for the entire file (Secure context required for crypto.subtle)
    // Fallback to simple size validation if crypto.subtle is not available.
    calculateFileHash: async function(arrayBuffer) {
        if (window.crypto && window.crypto.subtle) {
            const hashBuffer = await window.crypto.subtle.digest('SHA-256', arrayBuffer);
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
            return hashHex.substring(0, 16); // Take first 16 chars to save space
        }
        // Fallback: Just return file size as a basic sanity check
        return "size_" + arrayBuffer.byteLength;
    }
};
