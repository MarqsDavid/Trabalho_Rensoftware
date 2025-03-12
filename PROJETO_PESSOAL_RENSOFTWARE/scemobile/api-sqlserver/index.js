require('dotenv').config();
const express = require('express');
const sql = require('mssql');
const cors = require('cors');
const readline = require('readline');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

async function coletarInformacoes() {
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

  return config;
}

async function iniciarServidor() {
  try {
    const config = await coletarInformacoes();
    rl.close();

    const app = express();
    const port = config.API_PORT || 3000;

    app.use(cors());

    const dbConfig = {
      user: config.DB_USER,
      password: config.DB_PASSWORD,
      server: config.DB_SERVER,
      database: config.DB_DATABASE,
      options: {
        encrypt: true, // Dependendo da sua configuração, pode ser necessário ativar o encriptação
        trustServerCertificate: true, // Para evitar problemas de certificado, mas não é recomendado em produção
      },
    };

    //node index.js

    app.get('/venda', async (req, res) => {
      try {
        await sql.connect(dbConfig);
        const codLoja = req.query.codLoja;
        const ipmaquina = req.query.ipmaquina;
        
        const query = `
    SELECT 
     TOP 5
      NV.O_V,
      NV.NUMVENDA, 
      NV.DESCRICAO, 
      NV.QUANTIDADE AS QUANTIDADE,
      NV.UNITARIO1 AS [Valor unitario],
      NV.NVTOTAL AS [Valor total],
      MAX(C.Nome) as Nome,
      MAX(NV.BAIXADO) as BAIXADO,
      MAX(NV2.CODLOJA) as CODLOJA,
      MAX(NV2.NOMEUSUARIO) AS [Atendente],
      NV2.TOTALVENDA,
	    NV2.DATA_FATURAMENTO,
      NV.IP_MAQUINA
    FROM NVENDI2 NV WITH (NOLOCK)
    LEFT JOIN CLIENTES C ON NV.CODCLIENTE = C.CODIGO
    LEFT JOIN NVENDA2 NV2 ON NV.NUMVENDA = NV2.CODIGOVENDA 
    WHERE NV2.CODLOJA = ${codLoja}
    AND NV.IP_MAQUINA = '${ipmaquina}'
    AND NV.O_V = 0
    GROUP BY NV.O_V, NV.NUMVENDA, NV.DESCRICAO, NV.QUANTIDADE, NV.UNITARIO1, NV.NVTOTAL, NV2.TOTALVENDA, NV2.DATA_FATURAMENTO, NV.IP_MAQUINA 
    ORDER BY NV.NUMVENDA DESC`;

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
      SELECT IP_MAQUINA FROM NVENDI2 `;

        const result = await sql.query(query);
        res.json(result.recordset);
      } catch (err) {
        console.error('Erro ao buscar ip maquina:', err.message);
        res.status(500).send(`Erro ao buscar ip maquina: ${err.message}`);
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
