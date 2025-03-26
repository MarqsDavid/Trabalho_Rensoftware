const fs = require('fs');
const path = require('path');

// Lê o conteúdo do index.js
const indexJs = fs.readFileSync(path.join(__dirname, 'index.js'), 'utf8');

module.exports = {
    indexJs
}; 