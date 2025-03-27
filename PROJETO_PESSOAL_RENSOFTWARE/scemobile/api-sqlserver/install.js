const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const readline = require('readline');
const crypto = require('crypto');

const INSTALL_DIR = 'C:\\ApiSqlServer';
const CONFIG_FILE = path.join(INSTALL_DIR, 'config.json');

function pergunta(questao) {
    return new Promise(resolve => {
        const rl = readline.createInterface({
            input: process.stdin,
            output: process.stdout
        });
        rl.question(questao, (resposta) => {
            rl.close();
            resolve(resposta);
        });
    });
}

function encryptFile(inputPath, outputPath, key) {
    const algorithm = 'aes-256-cbc';
    const iv = crypto.randomBytes(16);
    const cipher = crypto.createCipheriv(algorithm, Buffer.from(key), iv);
    
    const input = fs.readFileSync(inputPath);
    const encrypted = Buffer.concat([iv, cipher.update(input), cipher.final()]);
    
    fs.writeFileSync(outputPath, encrypted);
}

function decryptAndExecute(encryptedPath, keyPath) {
    const algorithm = 'aes-256-cbc';
    const key = fs.readFileSync(keyPath);
    const data = fs.readFileSync(encryptedPath);
    const iv = data.slice(0, 16);
    const encryptedData = data.slice(16);
    
    const decipher = crypto.createDecipheriv(algorithm, key, iv);
    const decrypted = Buffer.concat([decipher.update(encryptedData), decipher.final()]);
    
    return decrypted.toString();
}

async function instalar() {
    console.log('=================================');
    console.log('Instalador da API SQL Server');
    console.log('=================================\n');

    try {
        // Criar diretório de instalação
        if (!fs.existsSync(INSTALL_DIR)) {
            fs.mkdirSync(INSTALL_DIR, { recursive: true });
        }

        // Coletar informações
        const config = {
            DB_USER: 'SUPERSCERG',
            DB_PASSWORD: 'S35SUP5RSRG',
            DB_SERVER: await pergunta('Digite o servidor do banco: '),
            DB_DATABASE: await pergunta('Digite o nome do banco: '),
            API_HOST: await pergunta('Digite o IP da API : ') || 'localhost',
            API_PORT: await pergunta('Digite a porta da API (Enter para 3000): ') || '3000'
        };

        // Criptografar o arquivo de configuração
        const encryptionKey = crypto.randomBytes(32);
        const keyPath = path.join(INSTALL_DIR, '.key');
        fs.writeFileSync(keyPath, encryptionKey);
        
        const configEncPath = path.join(INSTALL_DIR, 'config.enc');
        
        // Criar um arquivo temporário com as configurações
        const tempConfigPath = path.join(INSTALL_DIR, 'temp_config.json');
        fs.writeFileSync(tempConfigPath, JSON.stringify(config, null, 2));
        
        // Criptografar o arquivo temporário
        encryptFile(tempConfigPath, configEncPath, encryptionKey);
        
        // Remover o arquivo temporário
        fs.unlinkSync(tempConfigPath);

        // Copiar e criptografar index.js
        console.log('\nCopiando e protegendo arquivos...');
        const tempIndexPath = path.join(INSTALL_DIR, 'index.js');
        const encryptedIndexPath = path.join(INSTALL_DIR, 'index.enc');
        
        fs.copyFileSync(path.join(__dirname, 'index.js'), tempIndexPath);
        encryptFile(tempIndexPath, encryptedIndexPath, encryptionKey);
        fs.unlinkSync(tempIndexPath);

        // Criar ecosystem.config.js
        const ecosystemContent = `
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

function decryptAndExecute(encryptedPath, keyPath) {
    const algorithm = 'aes-256-cbc';
    const key = fs.readFileSync(keyPath);
    const data = fs.readFileSync(encryptedPath);
    const iv = data.slice(0, 16);
    const encryptedData = data.slice(16);
    
    const decipher = crypto.createDecipheriv(algorithm, key, iv);
    const decrypted = Buffer.concat([decipher.update(encryptedData), decipher.final()]);
    
    return decrypted.toString();
}

module.exports = {
    apps: [{
        name: "api-sqlserver",
        script: path.join(__dirname, 'index.enc'),
        interpreter: 'node',
        interpreter_args: '-e "' + decryptAndExecute(path.join(__dirname, 'index.enc'), path.join(__dirname, '.key')) + '"',
        env: {
            NODE_ENV: "production",
        },
        watch: false,
        instances: 1,
        autorestart: true,
        max_memory_restart: '1G'
    }]
};`;
        fs.writeFileSync(path.join(INSTALL_DIR, 'ecosystem.config.js'), ecosystemContent);

        // Criar package.json
        const packageContent = {
            name: "api-sqlserver",
            version: "1.0.0",
            main: "index.js",
            dependencies: {
                "express": "^4.18.2",
                "mssql": "^9.1.1",
                "cors": "^2.8.5"
            }
        };
        fs.writeFileSync(path.join(INSTALL_DIR, 'package.json'), JSON.stringify(packageContent, null, 2));

        // Criar arquivo batch de inicialização
        const batchContent = `@echo off
echo Iniciando API SQL Server...
cd "${INSTALL_DIR}"
pm2 start ecosystem.config.js
pause`;
        fs.writeFileSync(path.join(INSTALL_DIR, 'start-api.bat'), batchContent);

        // Instalar dependências
        console.log('\nInstalando dependências...');
        process.chdir(INSTALL_DIR);
        execSync('npm install', { stdio: 'inherit' });
        execSync('npm install pm2 -g', { stdio: 'inherit' });

        // Criar atalhos
        const startupFolder = path.join(process.env.APPDATA, 'Microsoft', 'Windows', 'Start Menu', 'Programs', 'Startup');
        const desktopFolder = path.join(process.env.USERPROFILE, 'Desktop');

        const vbsContent = `
Set WshShell = CreateObject("WScript.Shell")

' Criar atalho do Painel Admin na pasta C:\\ApiSqlServer
Set oShellLink = WshShell.CreateShortcut("C:\\ApiSqlServer\\Painel Admin.lnk")
oShellLink.TargetPath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe"
oShellLink.Arguments = "http://${config.API_HOST}:${config.API_PORT}/admin.html"
oShellLink.WorkingDirectory = "C:\\ApiSqlServer"
oShellLink.Save

' Criar atalho da API na pasta Startup
Set oShellLink = WshShell.CreateShortcut("${path.join(startupFolder, 'API SQL Server.lnk')}")
oShellLink.TargetPath = "C:\\ApiSqlServer\\start-api.bat"
oShellLink.WorkingDirectory = "C:\\ApiSqlServer"
oShellLink.Save`;

        const vbsPath = path.join(INSTALL_DIR, 'create-shortcuts.vbs');
        fs.writeFileSync(vbsPath, vbsContent);
        execSync(`cscript //nologo "${vbsPath}"`, { stdio: 'inherit' });
        fs.unlinkSync(vbsPath);

        // Iniciar a API
        console.log('\nIniciando a API...');
        try {
            execSync('pm2 delete api-sqlserver', { stdio: 'ignore' });
        } catch (error) {
            // Ignora erro se não houver instância para deletar
        }

        execSync('pm2 start ecosystem.config.js', { stdio: 'inherit' });
        execSync('pm2 save', { stdio: 'inherit' });

        // Ocultar todos os arquivos críticos
        try {
            const { exec } = require('child_process');
            exec(`attrib +h "${encryptedIndexPath}"`, () => {});
            exec(`attrib +h "${keyPath}"`, () => {});
            exec(`attrib +h "${configEncPath}"`, () => {});
        } catch (error) {
            console.log('Aviso: Não foi possível ocultar alguns arquivos');
        }

        console.log('\n=================================');
        console.log('Instalação concluída com sucesso!');
        console.log('=================================');
        console.log(`\nAPI instalada em: ${INSTALL_DIR}`);
        console.log(`API rodando em: http://${config.API_HOST}:${config.API_PORT}`);
        console.log('\nAtalhos foram criados na Área de Trabalho e na Inicialização do Windows');
        console.log('\nStatus da API:');
        execSync('pm2 status', { stdio: 'inherit' });
        
        await pergunta('\nPressione Enter para finalizar...');

        // Criar arquivo admin.html
        const adminHtmlContent = `
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração da API SQL Server</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-card { transition: all 0.3s ease; }
        .status-card:hover { transform: translateY(-5px); }
        .config-section { display: none; }
        .config-section.active { display: block; }
        #mainContent { display: none; }
        #loginScreen { display: block; }
    </style>
</head>
<body class="bg-light">
    <!-- Tela de Login -->
    <div id="loginScreen" class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center">Login Administração</h4>
                    </div>
                    <div class="card-body">
                        <form id="loginForm">
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha do Dia</label>
                                <input type="password" class="form-control" id="senha" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div id="mainContent">
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <span class="navbar-brand mb-0 h1">API SQL Server - Administração</span>
            </div>
        </nav>

        <div class="container mt-4">
            <!-- Status da API -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card status-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Status da API</h5>
                            <p id="apiStatus" class="card-text">Carregando...</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card status-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Configuração Atual</h5>
                            <p id="currentConfig" class="card-text">Carregando...</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card status-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Ações</h5>
                            <button class="btn btn-primary me-2" onclick="checkStatus()">Atualizar Status</button>
                            <button class="btn btn-warning" onclick="resetConfig()">Redefinir Config</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulário de Configuração -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Configuração da API</h5>
                    <form id="configForm" class="mt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Servidor do Banco</label>
                                <input type="text" class="form-control" id="dbServer" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nome do Banco</label>
                                <input type="text" class="form-control" id="dbName" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">IP da API</label>
                                <input type="text" class="form-control" id="apiHost" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Porta da API</label>
                                <input type="number" class="form-control" id="apiPort" required>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-success">Salvar Configurações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Função para verificar a senha
        function verificarSenha(senha) {
            const data = new Date();
            const dia = data.getDate();
            const mes = data.getMonth() + 1;
            const senhaDoDia = (dia * mes + 2012).toString();
            return senha === senhaDoDia;
        }

        // Handler do formulário de login
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const senha = document.getElementById('senha').value;
            
            if (verificarSenha(senha)) {
                document.getElementById('loginScreen').style.display = 'none';
                document.getElementById('mainContent').style.display = 'block';
                // Chamar checkStatus após login bem-sucedido
                checkStatus();
            } else {
                alert('Senha incorreta!');
            }
        });

        async function checkStatus() {
            try {
                const response = await fetch('/status');
                const data = await response.json();
                
                document.getElementById('apiStatus').innerHTML = \`
                    <span class="text-success">Online</span>
                \`;
                
                document.getElementById('currentConfig').innerHTML = \`
                    <strong>Servidor:</strong> \${data.config.server}<br>
                    <strong>Banco:</strong> \${data.config.database}<br>
                    <strong>Host:</strong> \${data.config.apiHost}<br>
                    <strong>Porta:</strong> \${data.config.apiPort}
                \`;

                // Preencher formulário
                document.getElementById('dbServer').value = data.config.server;
                document.getElementById('dbName').value = data.config.database;
                document.getElementById('apiHost').value = data.config.apiHost;
                document.getElementById('apiPort').value = data.config.apiPort;
            } catch (error) {
                document.getElementById('apiStatus').innerHTML = \`
                    <span class="text-danger">Offline</span>
                \`;
            }
        }

        async function resetConfig() {
            if (!confirm('Tem certeza que deseja redefinir as configurações? A API será reiniciada.')) {
                return;
            }

            try {
                const response = await fetch('/reset-config', {
                    method: 'POST'
                });
                const data = await response.json();
                alert(data.message);
                setTimeout(checkStatus, 5000); // Verificar status após 5 segundos
            } catch (error) {
                alert('Erro ao redefinir configurações');
            }
        }

        document.getElementById('configForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const config = {
                DB_SERVER: document.getElementById('dbServer').value,
                DB_DATABASE: document.getElementById('dbName').value,
                API_HOST: document.getElementById('apiHost').value,
                API_PORT: document.getElementById('apiPort').value
            };

            try {
                const response = await fetch('/update-config', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(config)
                });
                
                const data = await response.json();
                alert(data.message);
                
                if (data.success) {
                    setTimeout(checkStatus, 5000);
                }
            } catch (error) {
                alert('Erro ao atualizar configurações');
            }
        });

        // Verificar status inicial
        checkStatus();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
`;

        fs.writeFileSync(path.join(INSTALL_DIR, 'admin.html'), adminHtmlContent);

    } catch (error) {
        console.error('Erro durante a instalação:', error);
        await pergunta('\nPressione Enter para finalizar...');
        process.exit(1);
    }
}

instalar(); 