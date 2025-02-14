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
            notifica("success", "Sucesso", resultado.mensagem, 750, null);

            setTimeout(() =>
            {
                recarregaPagina(1);
            }, 750);
            break;

        default:
            notifica("error", "Atenção", resultado.mensagem, 4000, null);

            setTimeout(() =>
            {
                recarregaPagina(1);
            }, 4000);
            break;
    }
}

function Debug(m)
{
    // console.log(m);
}

$(document).ready(() =>
{
    MQTTconnect();
});