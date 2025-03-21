const Service = require('node-windows').Service;
const path = require('path');

const svc = new Service({
    name: 'API SQL Server',
    script: path.join(__dirname, 'index.js')
});

svc.on('uninstall', () => {
    console.log('Serviço desinstalado com sucesso!');
});

svc.uninstall(); 