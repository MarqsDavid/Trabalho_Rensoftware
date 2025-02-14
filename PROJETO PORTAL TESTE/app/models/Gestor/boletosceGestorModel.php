<?php

class boletosceGestorModel extends Model
{
    public $_tabela = "titulos";
    public $statusRetorno = null;
    public $mensagemRetorno = null;

    public function enviarEmailParaClienteComBoletos($dados)
    {
        set_time_limit(0);

        try {
            $where = "titulos.tem_boleto = 1 AND titulos.boleto != '' AND titulos.email_enviado = 0 AND year(titulos.data_vencimento) = {$dados["ano"]} AND month(titulos.data_vencimento) = {$dados["mes"]} AND titulos.origem = '{$dados["tipo"]}' AND titulos.pagamento <= 0";
            $resultadoBusca = $this->read(
                null,
                [
                    "c.codigo" => "",
                    "c.nome" => "",
                    "c.email" => "",
                    "c.cnpjCpf" => "",
                    "titulos.boleto as url_boleto" => "",
                    "titulos.codigo_lancamento as codigoTitulo" => ""
                ],
                "titulos",
                "inner join cliente c on c.codigo = titulos.codigo_cliente",
                $where
            );

            $dataHoraInicioProcesso = date("Y-m-d H:i:s");

            $filaModel = new filaEmailsGestorModel();
            $filaModel->Gravar([
                "status" => 1,
                "nome" => "Envio de e-mail de boleto mensalidade SCE - " . date("d/m/Y H:i:s"),
                "inicio_envio" => $dataHoraInicioProcesso,
                "tamanho" => count($resultadoBusca),
            ]);

            $codigoFila = $filaModel->codigoMax("fila_controle");

            if (count($resultadoBusca) > 0) {
                $statusEnvio = 0;

                foreach ($resultadoBusca as $valor) {
                    $filaModel->GravarItemFila([
                        "codigo_fila" => $codigoFila,
                        "codigo_cliente" => $valor["codigo"],
                        "status" => $statusEnvio,
                    ]);

                    $statusEnvio = 1;
                    $resultadoEnvioEmail = $this->enviarEmailConfirmacaoBoleto($valor);

                    if (!empty($resultadoEnvioEmail) && strpos($resultadoEnvioEmail, "200") > -1) {
                        $model = new Model();
                        $model->update("titulos", ["email_enviado" => 1], "codigo_cliente = {$valor['codigo']} AND codigo_lancamento = {$valor['codigoTitulo']}");
                    }

                    $filaModel->AtualizarItemFila(["status" => $statusEnvio], " codigo_fila = {$codigoFila} AND codigo_cliente = {$valor['codigo']} ");
                }
            }

            $filaModel->_tabela = "fila_controle";
            $filaModel->Atualizar(["status" => 2, "fim_envio" => date("Y-m-d H:i:s"),], " codigo = {$codigoFila} ");

            $this->mensagemRetorno = "Envio de email finalizado com sucesso.";
            $this->statusRetorno = true;
        } catch (\Exception $e) {
            $filaModel->_tabela = "fila_controle";
            $filaModel->Atualizar(["status" => 3, "fim_envio" => date("Y-m-d H:i:s"),], " codigo = {$codigoFila} ");

            $this->mensagemRetorno = "Envio de email finalizado, falha no envio de email.";
            $this->statusRetorno = false;
        }

        return $this->statusRetorno;
    }

    private function enviarEmailConfirmacaoBoleto($dados)
    {
        try {
            $url = Model::configuracao()["urlApi"]["apiServico"];
            $url .= "/financeiroBoleto/enviarEmailBoletoCliente";

            $head = [
                "token_app" => "pidcVHuKvq2DHJWwvN9hs",
                "codigoCliente" => $dados["codigo"],
                "cnpjCpfCliente" => $dados["cnpjCpf"],
                "codigoTitulo" => $dados["codigoTitulo"]
            ];
            $body = [
                "codigoCliente" => $dados["codigo"],
                "codigoTitulo" => $dados["codigoTitulo"],
                "email" => $dados['email']
            ];

            $api = new apiService();
            $resultado = $api->post($url, $body, $head);

            return $resultado;
        } catch (Exception $e) {
            return false;
        }
    }

    public function enviarEmailComBoletoPorCodigoTitulo($codigoLancamento, $codigoCliente, $email, $cnpjCpf)
    {

        $conversao = new conversaoHelper();

        $dados = [
            'codigo' => $codigoCliente,
            'codigoTitulo' => $codigoLancamento,
            'email' => $email,
            'cnpjCpf' => $conversao->soNumero($cnpjCpf)
        ];

        $resultadoEnvioEmail = $this->enviarEmailConfirmacaoBoleto($dados);
    }

    public function atualizarContaBancariaClienteSce()
    {
        try {
            $contaBancariaModel = new contaBancariaModel();
            $contaBancariaPadrao = $contaBancariaModel->read(null, ["codigo" => ""], null, null, "tipo_produto_faturamento = 0"); // Enterprise

            if (empty($contaBancariaPadrao)) {
                $this->statusRetorno = false;
                $this->mensagemRetorno = "Nehhuma conta configurada para definição padrão.";
                return $this->statusRetorno;

            }

            $model = new Model();
        
            $where = "clienteEasyren = 0 AND ativo = 1";
            $codigoContaBancaria = $contaBancariaPadrao[0]['codigo'];
            $model->update("cliente", ["codigo_contaBancaria" => $codigoContaBancaria], $where);
            
            
        } catch (Exception $e) {
            $this->statusRetorno = false;
            $this->mensagemRetorno = "Falha ao tentar definir conta padrão";
        }

         return $this->statusRetorno;
    }

    public function atualizarContaBancariaClienteSceAll()
    {
        try {
            $contaBancariaModel = new contaBancariaModel();
            $contaBancariaPadrao = $contaBancariaModel->read(null, ["codigo" => ""], null, null, "tipo_produto_faturamento = 0"); // Enterprise

            if (empty($contaBancariaPadrao)) {
                $this->statusRetorno = false;
                $this->mensagemRetorno = "Nehhuma conta configurada para definição padrão.";
                return $this->statusRetorno;

            }

            $model = new Model();
        
            $where = "clienteEasyren = 0";
            $codigoContaBancaria = $contaBancariaPadrao[0]['codigo'];
            $model->update("cliente", ["codigo_contaBancaria" => $codigoContaBancaria], $where);
            
            
        } catch (Exception $e) {
            $this->statusRetorno = false;
            $this->mensagemRetorno = "Falha ao tentar definir conta padrão";
        }

         return $this->statusRetorno;
    }
}
