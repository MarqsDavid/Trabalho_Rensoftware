/**
 *
 */

var mqtt;
var reconnectTimeout = 2000;
var contador = 1;

function MQTTconnect()
{
    if (typeof path == "undefined")
    {
        path = "/mqtt";
    }

    mqtt = new Paho.MQTT.Client(
        host,
        port,
        path,
        "web_" + parseInt(Math.random() * 100, 10)
    );

    var options = {
        timeout: 3,
        useSSL: useTLS,
        cleanSession: cleansession,
        onSuccess: onConnect,
        onFailure: function (message)
        {
            Debug("Connection failed: " + message.errorMessage + "Retrying");

            setTimeout(MQTTconnect, reconnectTimeout);
        },
    };

    mqtt.onConnectionLost = onConnectionLost;
    mqtt.onMessageArrived = onMessageArrived;

    if (username != null)
    {
        options.userName = username;
        options.password = password;
    }

    Debug(
        "Host=" +
        host +
        ", port=" +
        port +
        ", path=" +
        path +
        " TLS = " +
        useTLS +
        " username=" +
        username +
        " password=" +
        password
    );

    mqtt.connect(options);
}

function onConnect()
{
    Debug("Connected to " + host + ":" + port + path);

    mqtt.subscribe(topic, { qos: 0 });
}

function onConnectionLost(response)
{
    setTimeout(MQTTconnect, reconnectTimeout);
    Debug("connection lost: " + response.errorMessage + ". Reconnecting");
}

function onMessageArrived(message)
{
    var topic = message.destinationName;
    var payload = message.payloadString;
    var resultado = JSON.parse(payload);

    Debug(topic);
    Debug(payload);
    Debug(resultado);

    let stopCode = false;
    removeLoadCarregamentoApiBoleto();

    switch (resultado.tipo) 
    {
        case "init":
            resultado.redireciona = null;
            resultado.duracao = 4000;
            resultado.tipo = "success";
            
            $("#modalConsultaDeBoletos").modal("hide");
            break;

        case "success":
            if (resultado.redireciona && resultado.redireciona.length > 0) 
            {
                resultado.duracao = 1000;
            }

            if (!resultado.mensagem) 
            {
                resultado.mensagem = "Consulta demorando muito para retornar resultados, tente novamente";
            }
            break;

        case "error":
            resultado.redireciona = "/";
            resultado.duracao = 1000;
            break;

        case "notifica":
            stopCode = true;
            adicionaLoadCarregamentoApiBoleto(resultado.mensagem);
            break;

        default:
            resultado.duracao = 6000;
            resultado.tipo = "warning";
            resultado.redireciona = null;
            break;
    }

    if (stopCode)
    {
        return;
    }

    if (resultado.redireciona)
    {
        setTimeout(() => 
        {
            if (resultado.redireciona == "/")
            {
                window.location.reload();
            }
            else 
            {
                window.location.href = resultado.redireciona;
            }
        }, resultado.duracao);
    }

    notifica(resultado.tipo, "Atenção", resultado.mensagem, resultado.duracao);
}

function Debug(m)
{
    // console.log(m);
}

function adicionaLoadCarregamentoApiBoleto(msg = null)
{
    if (msg)
    {
        $("#notificacaoConsultaRetornoApi small").html(msg);
    }
    
    $("#notificacaoConsultaRetornoApi").removeClass("d-none");
}

function removeLoadCarregamentoApiBoleto()
{
    $("#notificacaoConsultaRetornoApi").addClass("d-none");
}

$(document).ready(() => { MQTTconnect(); });
