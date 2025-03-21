const Service = require('node-windows').Service;
const path = require('path');

const svc = new Service({
    name: 'API SQL Server',
    description: 'Serviço da API SQL Server',
    script: path.join(__dirname, 'index.js'),
    nodeOptions: [],
    workingDirectory: __dirname,
    allowServiceLogon: true
});

svc.on('install', () => {
    svc.start();
    console.log('Serviço instalado e iniciado com sucesso!');
});

svc.on('error', (error) => {
    console.error('Erro no serviço:', error);
});

svc.install(); 