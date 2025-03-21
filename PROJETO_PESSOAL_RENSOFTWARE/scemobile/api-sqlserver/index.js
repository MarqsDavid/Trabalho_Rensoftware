require('dotenv').config();
const express = require('express');
const sql = require('mssql');
const cors = require('cors');
const readline = require('readline');
const ConfigManager = require('./config-manager');
const path = require('path');
const fs = require('fs-extra');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

async function coletarInformacoes() {
  // Tenta carregar configuração existente
  const configSalva = await ConfigManager.loadConfig();
  if (configSalva) {
    return configSalva;
  }

  const perguntas = {
    DB_SERVER: 'Digite o servidor do banco: ',
    DB_DATABASE: 'Digite o nome do banco: ',
    API_HOST: 'Digite o IP da API: ',
    API_PORT: 'Digite a porta da API (pressione Enter para usar 3000): '
  };

  const config = {
    DB_USER: 'SUPERSCERG',
    DB_PASSWORD: 'S35SUP5RSRG'
  };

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

  // Salva a configuração
  await ConfigManager.saveConfig(config);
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

    // Rota para resetar configurações
    app.post('/reset-config', async (req, res) => {
      try {
        const configPath = path.join(process.env.PROGRAMDATA, 'ApiSqlServer', 'config.json');
        
        // Remove o arquivo de configuração
        await fs.remove(configPath);
        
        // Reinicia o processo usando PM2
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

    // Rota para verificar status
    app.get('/status', (req, res) => {
      res.json({ 
        status: 'online',
        config: {
          server: config.DB_SERVER,
          database: config.DB_DATABASE,
          apiHost: config.API_HOST,
          apiPort: config.API_PORT
        }
      });
    });

    const dbConfig = {
      server: config.DB_SERVER,
      port: 1433,
      user: 'SUPERSCERG',
      password: 'S35SUP5RSRG',
      database: config.DB_DATABASE,
      options: {
        encrypt: true,
        trustServerCertificate: true,
        cryptoCredentialsDetails: {
            minVersion: 'TLSv1'
        }
      }
    };

    //node index.js

    app.get('/venda', async (req, res) => {
      try {
        await sql.connect(dbConfig);
        const codLoja = req.query.codLoja;
        const ipmaquina = req.query.ipmaquina;

        const query = `
WITH UltimaVenda AS (
  SELECT MAX(NUMVENDA) as UltimoNumero
  FROM NVENDI2
  WHERE IP_MAQUINA = '${ipmaquina} '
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
left join ORCPARC o on o.TITULO = nv.NUMVENDA
left join PAGTO pg on  pg.CODIGO = o.FORMPAGTO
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
`;

        const result = await sql.query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro específico:', err.message);
        res.status(500).send(`Erro ao buscar dados da venda: ${err.message}`);
      } finally {
        sql.close();
      }
    });

    app.get('/ipmaquina', async (req, res) => {
      try {
        await sql.connect(dbConfig);
        const query = `
      SELECT IP_MAQUINA
FROM NVENDI2
WHERE data BETWEEN DATEADD(DAY, -2, GETDATE()) AND GETDATE();`;

        const result = await sql.query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao buscar ip maquina:', err.message);
        res.status(500).send(`Erro ao buscar ip maquina: ${err.message}`);
      } finally {
        sql.close();
      }
    });

    app.get('/notificacoes', async (req, res) => {
      try {
        await sql.connect(dbConfig);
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

        const result = await sql.query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro específico:', err.message);
        res.status(500).send(`Erro ao buscar notificações: ${err.message}`);
      } finally {
        sql.close();
      }
    });

    app.get('/formaspagamento', async (req, res) => {
      try {
        await sql.connect(dbConfig);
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

        const result = await sql.query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao buscar formas de pagamento:', err.message);
        res.status(500).send(`Erro ao buscar formas de pagamento: ${err.message}`);
      } finally {
        sql.close();
      }
    });

    app.listen(port, () => {
      console.log(`API rodando em http://${config.API_HOST}:${port}`);
    });

  } catch (error) {
    console.error('Erro ao iniciar o servidor:', error);
    process.exit(1);
  }
}

iniciarServidor();
