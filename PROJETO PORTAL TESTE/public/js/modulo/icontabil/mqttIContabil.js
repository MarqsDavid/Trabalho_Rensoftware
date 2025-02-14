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

    mqtt.subscribe(topic, {
        qos: 0
    });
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

    switch (resultado.tipo) 
    {
        case "success":
            notifica("Sucesso", resultado.mensagem, false, "success", true, 2000, null, null);
            break;

        case "dados":
            let obj = JSON.parse(resultado.mensagem);
            let url = window.location.origin;
            let ano = new Date().getFullYear();

            if (obj.tipo)
            {
                if (obj.tipo == "download")
                {
                    $("#modalProgressoProcessoDownload .msgLoad").html(obj.mensagem);
                    return;
                }
            }

            if (obj.mensagem)
            {
                notifica("Sucesso", obj.mensagem, false, "success", true, 2000, null, null);
            }

            if (obj.url)
            {
                if (obj.rota)
                {
                    url += `/iContabil/${obj.rota}/${ano}/11?link=${obj.url}`;
                }
                else 
                {
                    url += obj.url;
                }
                
                window.open(url, "_blank");
                setTimeout(() => { recarregaPagina(1); }, 2000);
            }
            break;

        default:
            notifica("Falha", resultado.mensagem, false, "error", true, 4000, null, null);
            setTimeout(() => { recarregaPagina(1); }, 4000);
            break;
    }
}

function Debug(m)
{
    // console.log(m);
}

$(document).ready(() => { MQTTconnect(); });