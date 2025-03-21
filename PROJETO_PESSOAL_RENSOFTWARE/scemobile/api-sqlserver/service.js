const Service = require('node-windows').Service;
const path = require('path');
const fs = require('fs-extra');

const configPath = path.join(process.env.PROGRAMDATA, 'ApiSqlServer', 'config.json');
const pm2Path = path.join(process.env.PROGRAMFILES, 'nodejs', 'pm2.cmd');

// Verifica se já existe configuração
if (!fs.existsSync(configPath)) {
    const defaultConfig = {
        DB_SERVER: process.argv[2] || '',
        DB_DATABASE: process.argv[3] || '',
        API_HOST: process.argv[4] || 'localhost',
        API_PORT: process.argv[5] || '3000'
    };
    fs.ensureDirSync(path.dirname(configPath));
    fs.writeJsonSync(configPath, defaultConfig, { spaces: 2 });
}

const svc = new Service({
    name: 'ApiSqlServer',
    description: 'API SQL Server Service',
    script: pm2Path,
    env: [{
        name: "PM2_HOME",
        value: path.join(process.env.PROGRAMDATA, 'ApiSqlServer', '.pm2')
    }],
    workingDirectory: path.join(process.env.PROGRAMFILES, 'ApiSqlServer'),
    allowServiceLogon: true
});

svc.on('install', () => {
    // Inicia o PM2 com nossa aplicação
    require('child_process').exec(`"${pm2Path}" start ecosystem.config.js`, {
        cwd: path.join(process.env.PROGRAMFILES, 'ApiSqlServer')
    }, (error, stdout, stderr) => {
        if (error) {
            console.error(`Erro ao iniciar PM2: ${error}`);
            return;
        }
        console.log('PM2 iniciado com sucesso');
        svc.start();
    });
});

svc.install(); 