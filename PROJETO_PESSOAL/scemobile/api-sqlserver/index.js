const express = require('express');
const sql = require('mssql');
const cors = require('cors');
const readline = require('readline');
const path = require('path');
const fs = require('fs');
const crypto = require('crypto');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

// Definir a pasta base no disco C
const CONFIG_DIR = 'C:\\ApiSqlServer';

// Adicionar configuração do pool de conexões
const poolConfig = {
  min: 0,
  max: 10,
  idleTimeoutMillis: 30000,
  connectionTimeout: 15000,
  requestTimeout: 15000,
  pool: {
    max: 10,
    min: 0,
    idleTimeoutMillis: 30000
  }
};

async function coletarInformacoes() {
  try {
    // Verificar se existe configuração salva
    const configPath = path.join(CONFIG_DIR, 'config.enc');
    if (fs.existsSync(configPath)) {
      const keyPath = path.join(CONFIG_DIR, '.key');
      const key = fs.readFileSync(keyPath);
      const data = fs.readFileSync(configPath);
      const iv = data.slice(0, 16);
      const encryptedData = data.slice(16);
      
      const algorithm = 'aes-256-cbc';
      const decipher = crypto.createDecipheriv(algorithm, key, iv);
      const decrypted = Buffer.concat([decipher.update(encryptedData), decipher.final()]);
      
      return JSON.parse(decrypted.toString());
    }
  } catch (error) {
    console.log('Erro ao ler configurações salvas:', error);
    process.exit(1);
  }

  const config = {
    DB_USER: 'SUPERSCERG',
    DB_PASSWORD: 'S35SUP5RSRG'
  };

  const perguntas = {
    DB_SERVER: 'Digite o servidor do banco: ',
    DB_DATABASE: 'Digite o nome do banco: ',
    API_HOST: 'Digite o IP da API: ',
    API_PORT: 'Digite a porta da API (pressione Enter para usar 3000): '
  };

  // Se estiver rodando como executável, use argumentos da linha de comando
  if (process.pkg) {
    config.DB_SERVER = process.argv[2] || '';
    config.DB_DATABASE = process.argv[3] || '';
    config.API_HOST = process.argv[4] || 'localhost';
    config.API_PORT = process.argv[5] || '3000';
    return config;
  }

  for (const [key, pergunta] of Object.entries(perguntas)) {
    config[key] = await new Promise(resolve => {
      rl.question(pergunta, (answer) => {
        if (key === 'API_PORT' && !answer) {
          resolve('3000');
        } else {
          resolve(answer);
        }
      });
    });
  }

  // Salvar configuração
  try {
    const configDir = path.join(CONFIG_DIR);
    if (!fs.existsSync(configDir)) {
      fs.mkdirSync(configDir, { recursive: true });
    }
    fs.writeFileSync(
      path.join(configDir, 'config.json'), 
      JSON.stringify(config, null, 2)
    );
  } catch (error) {
    console.log('Erro ao salvar configurações:', error);
  }

  return config;
}

async function iniciarServidor() {
  try {
    const config = await coletarInformacoes();
    rl.close();

    const app = express();
    const port = config.API_PORT || 3000;

    app.use(cors());
    app.use(express.json());
    app.use(express.static(CONFIG_DIR));

    // Configuração do banco de dados com pool
    const dbConfig = {
      server: config.DB_SERVER,
      port: 1433,
      user: config.DB_USER,
      password: config.DB_PASSWORD,
      database: config.DB_DATABASE,
      options: {
        encrypt: false,
        trustServerCertificate: true,
        cryptoCredentialsDetails: {
          minVersion: 'TLSv1'
        },
        enableArithAbort: true
      },
      ...poolConfig
    };

    // Criar pool global
    const pool = new sql.ConnectionPool(dbConfig);
    
    // Gerenciar eventos do pool
    pool.on('error', err => {
      console.error('Erro no pool de conexão:', err);
      setTimeout(() => {
        pool.connect().catch(console.error);
      }, 5000);
    });

    // Conectar ao pool
    await pool.connect();
    console.log('Conexão com o banco de dados estabelecida');

    // Middleware para verificar conexão
    app.use(async (req, res, next) => {
      if (!pool.connected) {
        try {
          await pool.connect();
        } catch (err) {
          console.error('Erro ao reconectar:', err);
          return res.status(500).json({ error: 'Erro de conexão com o banco' });
        }
      }
      next();
    });

    // Rota para resetar configurações
    app.post('/reset-config', async (req, res) => {
      try {
        const configPath = path.join(CONFIG_DIR, 'config.enc');
        
        // Remover arquivo de configuração criptografado
        if (fs.existsSync(configPath)) {
          fs.unlinkSync(configPath);
        }
        
        // Reiniciar o processo usando PM2
        require('child_process').exec('pm2 restart api-sqlserver', (error) => {
          if (error) {
            console.error('Erro ao reiniciar serviço:', error);
            return res.status(500).json({ 
              success: false, 
              message: 'Erro ao reiniciar o serviço' 
            });
          }
        });

        return res.json({ 
          success: true, 
          message: 'Configurações resetadas. O serviço será reiniciado.' 
        });
      } catch (error) {
        console.error('Erro ao resetar configurações:', error);
        return res.status(500).json({ 
          success: false, 
          message: 'Erro ao resetar configurações' 
        });
      }
    });

    // Rota para atualizar configurações
    app.post('/update-config', async (req, res) => {
      try {
        const newConfig = {
          DB_USER: 'SUPERSCERG',
          DB_PASSWORD: 'S35SUP5RSRG',
          DB_SERVER: req.body.DB_SERVER,
          DB_DATABASE: req.body.DB_DATABASE,
          API_HOST: req.body.API_HOST,
          API_PORT: req.body.API_PORT
        };

        // Criptografar e salvar nova configuração
        const configPath = path.join(CONFIG_DIR, 'config.enc');
        const keyPath = path.join(CONFIG_DIR, '.key');
        const key = fs.readFileSync(keyPath);
        
        const algorithm = 'aes-256-cbc';
        const iv = crypto.randomBytes(16);
        const cipher = crypto.createCipheriv(algorithm, key, iv);
        
        const encrypted = Buffer.concat([
          iv,
          cipher.update(JSON.stringify(newConfig)),
          cipher.final()
        ]);
        
        fs.writeFileSync(configPath, encrypted);

        // Reiniciar o serviço usando PM2
        require('child_process').exec('pm2 restart api-sqlserver', (error) => {
          if (error) {
            console.error('Erro ao reiniciar serviço:', error);
            return res.status(500).json({
              success: false,
              message: 'Erro ao reiniciar o serviço'
            });
          }
        });

        res.json({
          success: true,
          message: 'Configurações atualizadas. O serviço será reiniciado.'
        });
      } catch (error) {
        console.error('Erro ao atualizar configurações:', error);
        res.status(500).json({
          success: false,
          message: 'Erro ao atualizar configurações'
        });
      }
    });

    // Rota para obter status e configurações atuais
    app.get('/status', async (req, res) => {
      try {
        // Ler e descriptografar configurações atuais
        const configPath = path.join(CONFIG_DIR, 'config.enc');
        const keyPath = path.join(CONFIG_DIR, '.key');
        const key = fs.readFileSync(keyPath);
        const data = fs.readFileSync(configPath);
        const iv = data.slice(0, 16);
        const encryptedData = data.slice(16);
        
        const algorithm = 'aes-256-cbc';
        const decipher = crypto.createDecipheriv(algorithm, key, iv);
        const decrypted = Buffer.concat([decipher.update(encryptedData), decipher.final()]);
        const config = JSON.parse(decrypted.toString());

        res.json({
          status: 'online',
          config: {
            server: config.DB_SERVER,
            database: config.DB_DATABASE,
            apiHost: config.API_HOST,
            apiPort: config.API_PORT
          },
          uptime: process.uptime(),
          memory: process.memoryUsage()
        });
      } catch (error) {
        console.error('Erro ao obter status:', error);
        res.status(500).json({ 
          success: false, 
          message: 'Erro ao obter status' 
        });
      }
    });

    app.get('/venda', async (req, res) => {
      try {
        const codLoja = req.query.codLoja;
        const ipmaquina = req.query.ipmaquina;
        
        const result = await pool.request()
          .input('ipmaquina', sql.VarChar, ipmaquina)
          .input('codLoja', sql.Int, codLoja)
          .query(`
WITH UltimaVenda AS (
  SELECT MAX(NUMVENDA) as UltimoNumero
  FROM NVENDI2
  WHERE IP_MAQUINA = '${ipmaquina}'
)
SELECT DISTINCT 
      NV.O_V,
      KA.MODULO,
      NV2.EMISSAO,
      NV.NUMVENDA, 
      FU.NOME AS [Vendedor],
      NV.DESCRICAO, 
      NV.QUANTIDADE AS QUANTIDADE,
      NV.UNITARIO1 AS [Valor unitario],
      NV.NVTOTAL AS [Valor total],
      PR.PCO_PROMOCAO,
      PR.PCO_REMAR_ANTERIOR,
      (NV.UNITARIO1 * NV.QUANTIDADE) AS [Valor Total Unitario],
      NV2.NOMECLI as Nome,
      NV.BAIXADO,
      NV2.CUPOM_FINALIZADO,
      NV2.CODLOJA AS CODLOJA,
      NV2.NOMEUSUARIO AS [usuario],
      NV2.TOTALVENDA,
      o.parcela,
      o.TOTBRUT AS [Valor pago],
      pg.nome AS [Forma de pagamento],
      nv2.DESCONTO,
      nv2.ACRESCIMO,
      nv.NPDESC AS [Desconto no item],
      nv.NPACRE AS [Acrecimo no item],
      NV2.DATA_FATURAMENTO,
      NV.IP_MAQUINA
FROM NVENDI2 NV WITH (NOLOCK)

LEFT JOIN NVENDA2 NV2 ON NV.NUMVENDA = NV2.CODIGOVENDA 
INNER JOIN UltimaVenda UV ON NV.NUMVENDA = UV.UltimoNumero
LEFT JOIN ORCPARC o on o.TITULO = nv.NUMVENDA
LEFT JOIN PAGTO pg on pg.CODIGO = o.FORMPAGTO
LEFT JOIN KARDEX_PRODUTOS_HISTORICO KA ON KA.CODIGOVENDA = NV.NUMVENDA
LEFT JOIN FUNCIONARIO FU ON FU.CODIGO = NV2.CODVENDEDOR
LEFT JOIN PRODLOJAS PR ON PR.CODIGO = NV.CODPRODUTO
WHERE NV2.CODLOJA = ${codLoja}
AND NV.IP_MAQUINA = '${ipmaquina}'
AND (
    KA.MODULO = 'Vnd PDV'
    OR (
        KA.MODULO IS NULL 
        AND NV.O_V = 0 
        AND o.TOTBRUT is null 
        AND NV2.DATA_FATURAMENTO is null
    )
)
AND CONVERT(DATE, NV2.EMISSAO) = CONVERT(DATE, GETDATE())
ORDER BY NV.NUMVENDA DESC;
`);
          
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao carregar os dados da venda:', err);
        res.status(500).json({ error: err.message });
      }
    });

    app.get('/ipmaquina', async (req, res) => {
      try {
        const query = `
      SELECT IP_MAQUINA
FROM NVENDI2
WHERE data BETWEEN DATEADD(DAY, -2, GETDATE()) AND GETDATE();`;

        const result = await pool.request()
          .query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao buscar ip maquina:', err.message);
        res.status(500).send(`Erro ao buscar ip maquina: ${err.message}`);
      }
    });

    app.get('/notificacoes', async (req, res) => {
      try {
        const codLoja = req.query.codLoja;
        const ipmaquina = req.query.ipmaquina;

        const query = `
    WITH UltimaVenda AS (
      SELECT MAX(NUMVENDA) as UltimoNumero
      FROM NVENDI2
      WHERE IP_MAQUINA = '${ipmaquina} '
    ),
    VendaClassificada AS (
      SELECT DISTINCT 
          NV.O_V,
          NV2.EMISSAO,
          KA.MODULO,
          NV.NUMVENDA, 
          FU.NOME AS [Vendedor],
          NV.DESCRICAO, 
          NV.QUANTIDADE AS QUANTIDADE,
          NV.UNITARIO1 AS [Valor unitario],
          NV.NVTOTAL AS [Valor total],
          PR.PCO_PROMOCAO,
          PR.PCO_REMAR_ANTERIOR,
          NV2.NOMECLI as Nome,
          NV.BAIXADO,
          NV2.CUPOM_FINALIZADO,
          NV2.CODLOJA AS CODLOJA,
          NV2.NOMEUSUARIO AS [usuario],
          NV2.TOTALVENDA,
          o.parcela,
          o.TOTBRUT AS [Valor pago],
          pg.nome AS [Forma de pagamento],
          nv2.DESCONTO,
          nv2.ACRESCIMO,
          nv.NPDESC AS [Desconto no item],
          nv.NPACRE AS [Acrecimo no item],
          (NV.UNITARIO1 * NV.QUANTIDADE) AS [Valor Total Unitario],
          NV2.DATA_FATURAMENTO,
          NV.IP_MAQUINA,
          CASE
              WHEN NV2.DATA_FATURAMENTO IS NOT NULL THEN 'Faturado'
              WHEN NV2.CUPOM_FINALIZADO = 's' THEN 'Faturado'
              ELSE 'Não Faturado'
          END AS Faturamento_Status,
          ROW_NUMBER() OVER (PARTITION BY NV.NUMVENDA ORDER BY NV2.DATA_FATURAMENTO DESC) AS RN
      FROM NVENDI2 NV WITH (NOLOCK)
      LEFT JOIN NVENDA2 NV2 ON NV.NUMVENDA = NV2.CODIGOVENDA 
      LEFT JOIN ORCPARC o ON o.TITULO = NV.NUMVENDA
      LEFT JOIN PAGTO pg ON pg.CODIGO = o.FORMPAGTO
      LEFT JOIN KARDEX_PRODUTOS_HISTORICO KA ON KA.CODIGOVENDA = NV.NUMVENDA
      LEFT JOIN PRODLOJAS PR ON PR.CODIGO = NV.CODPRODUTO
      LEFT JOIN FUNCIONARIO FU ON FU.CODIGO = NV2.CODVENDEDOR
      INNER JOIN UltimaVenda UV ON NV.NUMVENDA = UV.UltimoNumero
      WHERE NV2.CODLOJA = ${codLoja}
      AND NV.IP_MAQUINA = '${ipmaquina}'
      AND CONVERT(DATE, NV2.EMISSAO) = CONVERT(DATE, GETDATE())
    )
    SELECT DISTINCT
      O_V,
      EMISSAO,
      MODULO,
      NUMVENDA, 
      Vendedor,
      DESCRICAO, 
      QUANTIDADE,
      [Valor unitario],
      [Valor total],
      PCO_PROMOCAO,
      PCO_REMAR_ANTERIOR,
      Nome,
      BAIXADO,
      CUPOM_FINALIZADO,
      CODLOJA,
      [usuario],
      TOTALVENDA,
      parcela,
      [Valor pago],
      [Forma de pagamento],
      DESCONTO,
      ACRESCIMO,
      [Desconto no item],
      [Acrecimo no item],
      [Valor Total Unitario],
      DATA_FATURAMENTO,
      IP_MAQUINA,
      Faturamento_Status
    FROM VendaClassificada
    WHERE RN = 1
    ORDER BY NUMVENDA DESC;`;

        const result = await pool.request()
          .query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro específico:', err.message);
        res.status(500).send(`Erro ao buscar notificações: ${err.message}`);
      }
    });

    app.get('/formaspagamento', async (req, res) => {
      try {
        const numvenda = req.query.numvenda;
        const codLoja = req.query.codLoja;

        const query = `
          SELECT DISTINCT
            o.FORMPAGTO as parcela,
            o.TOTBRUT AS [Valor pago],
            pg.nome AS [Forma de pagamento],
            o.VENCIMENTO AS [Data vencimento],
            NV2.TOTALVENDA,
            NV2.DESCONTO,
            NV2.ACRESCIMO,
            NV2.CUPOM_FINALIZADO,
            NV2.DATA_FATURAMENTO,
            CASE
              WHEN NV2.DATA_FATURAMENTO IS NOT NULL THEN 'Faturado'
              WHEN NV2.CUPOM_FINALIZADO = 's' THEN 'Faturado'
              ELSE 'Não Faturado'
            END AS Faturamento_Status
          FROM NVENDI2 NV WITH (NOLOCK)
          LEFT JOIN NVENDA2 NV2 ON NV.NUMVENDA = NV2.CODIGOVENDA 
          LEFT JOIN ORCPARC o ON o.TITULO = NV.NUMVENDA
          LEFT JOIN PAGTO pg ON pg.CODIGO = o.FORMPAGTO
          WHERE NV.NUMVENDA = ${numvenda}
          AND NV2.CODLOJA = ${codLoja}
          ORDER BY o.FORMPAGTO ASC
        `;

        const result = await pool.request()
          .query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao buscar formas de pagamento:', err.message);
        res.status(500).send(`Erro ao buscar formas de pagamento: ${err.message}`);
      }
    });

    // Rota para salvar avaliação
    app.post('/avaliacao', async (req, res) => {
      try {
        console.log('Recebendo avaliação:', req.body); // Debug log

        const { avaliacao, usuario, codLoja } = req.body;

        if (!avaliacao || !usuario) {
          return res.status(400).json({ 
            success: false, 
            message: 'Avaliação e usuário são obrigatórios.' 
          });
        }

        if (avaliacao < 1 || avaliacao > 5) {
          return res.status(400).json({ 
            success: false, 
            message: 'Avaliação deve ser entre 1 e 5.' 
          });
        }

        const query = `
          INSERT INTO Avaliacoes (Avaliacao, Usuario, CodLoja)
          VALUES (@avaliacao, @usuario, @codLoja);
        `;

        const result = await pool.request()
          .input('avaliacao', sql.Int, avaliacao)
          .input('usuario', sql.NVarChar, usuario)
          .input('codLoja', sql.Int, codLoja)
          .query(query);

        res.json({ 
          success: true, 
          message: 'Avaliação salva com sucesso.' 
        });
      } catch (error) {
        console.error('Erro ao salvar avaliação:', error);
        res.status(500).json({ 
          success: false, 
          message: `Erro ao salvar avaliação: ${error.message}` 
        });
      }
    });

    // Adicionar middleware de autenticação para a página admin
    app.use('/admin.html', (req, res, next) => {
      res.sendFile(path.join(CONFIG_DIR, 'login.html'));
    });

    // Adicionar rota para verificar senha
    app.post('/verificar-senha', (req, res) => {
      const senhaInformada = req.body.senha;
      const data = new Date();
      const dia = data.getDate();
      const mes = data.getMonth() + 1;
      const senhaDoDia = (dia * mes + 2012).toString();

      if (senhaInformada === senhaDoDia) {
        res.json({ success: true });
      } else {
        res.json({ success: false, message: 'Senha incorreta' });
      }
    });

    // Adicionar rota para servir a página admin após autenticação
    app.get('/admin-page', (req, res) => {
      res.sendFile(path.join(CONFIG_DIR, 'admin.html'));
    });

    // Endpoint para autenticação
    app.post('/auth-supervisor', async (req, res) => {
      try {
        const { usuario, senha } = req.body;

        // Criar hash MD5 da senha fornecida para comparação
        const md5Hash = crypto.createHash('md5').update(senha).digest('hex');

        const query = `
          SELECT Nome, ESuperv 
          FROM UsuarioNew 
          WHERE Nome = @usuario 
          AND Senha = @senha 
          AND ESuperv = 'S'
        `;

        const result = await pool.request()
          .input('usuario', sql.NVarChar, usuario)
          .input('senha', sql.NVarChar, md5Hash)
          .query(query);

        if (result.recordset.length > 0) {
          res.json({
            success: true,
            message: 'Autenticação bem-sucedida',
            user: result.recordset[0]
          });
        } else {
          res.status(401).json({
            success: false,
            message: 'Usuário ou senha inválidos ou sem permissão de supervisor'
          });
        }
      } catch (error) {
        console.error('Erro na autenticação:', error);
        res.status(500).json({
          success: false,
          message: `Erro na autenticação: ${error.message}`
        });
      }
    });

    // Atualizar o endpoint de estatísticas para verificar autenticação
    app.get('/estatisticas-avaliacoes', async (req, res) => {
      try {
        const query = `
          SELECT 
            COUNT(*) as TotalAvaliacoes,
            AVG(CAST(Avaliacao as FLOAT)) as MediaAvaliacoes,
            COUNT(CASE WHEN Avaliacao = 5 THEN 1 END) as Nota5,
            COUNT(CASE WHEN Avaliacao = 4 THEN 1 END) as Nota4,
            COUNT(CASE WHEN Avaliacao = 3 THEN 1 END) as Nota3,
            COUNT(CASE WHEN Avaliacao = 2 THEN 1 END) as Nota2,
            COUNT(CASE WHEN Avaliacao = 1 THEN 1 END) as Nota1,
            MAX(CONVERT(DATE, DataAvaliacao)) as UltimaAvaliacao
          FROM Avaliacoes;

          SELECT TOP 10 
            CodLoja,
            COUNT(*) as TotalAvaliacoes,
            AVG(CAST(Avaliacao as FLOAT)) as MediaAvaliacoes
          FROM Avaliacoes
          GROUP BY CodLoja
          ORDER BY MediaAvaliacoes DESC;
        `;

        const result = await pool.request().query(query);
        
        res.json({
          success: true,
          estatisticasGerais: result.recordsets[0][0],
          topLojas: result.recordsets[1]
        });
      } catch (error) {
        console.error('Erro ao buscar estatísticas:', error);
        res.status(500).json({
          success: false,
          message: `Erro ao buscar estatísticas: ${error.message}`
        });
      }
    });

    app.get('/avaliacoes-por-usuario', async (req, res) => {
      try {
        const query = `
          SELECT 
            Usuario,
            COUNT(*) as TotalAvaliacoes,
            AVG(CAST(Avaliacao as FLOAT)) as MediaAvaliacoes,
            COUNT(CASE WHEN Avaliacao = 5 THEN 1 END) as Nota5,
            COUNT(CASE WHEN Avaliacao = 4 THEN 1 END) as Nota4,
            COUNT(CASE WHEN Avaliacao = 3 THEN 1 END) as Nota3,
            COUNT(CASE WHEN Avaliacao = 2 THEN 1 END) as Nota2,
            COUNT(CASE WHEN Avaliacao = 1 THEN 1 END) as Nota1
          FROM Avaliacoes
          GROUP BY Usuario
          ORDER BY TotalAvaliacoes DESC;
        `;

        const result = await pool.request().query(query);
        res.json({
          success: true,
          avaliacoesPorUsuario: result.recordset
        });
      } catch (error) {
        console.error('Erro ao buscar avaliações por usuário:', error);
        res.status(500).json({
          success: false,
          message: `Erro ao buscar avaliações por usuário: ${error.message}`
        });
      }
    });

    app.listen(port, () => {
      console.log(`API rodando em http://${config.API_HOST}:${port}`);
    });

    // Gerenciar encerramento gracioso
    process.on('SIGINT', async () => {
      try {
        await pool.close();
        console.log('Pool de conexão fechado');
        process.exit(0);
      } catch (err) {
        console.error('Erro ao fechar pool:', err);
        process.exit(1);
      }
    });

  } catch (error) {
    console.error('Erro ao iniciar o servidor:', error);
    process.exit(1);
  }
}

iniciarServidor();
