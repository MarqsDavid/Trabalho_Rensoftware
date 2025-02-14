var mqtt;
var reconnectTimeout = 2000;
var contador = 1;

function MQTTconnect() {
    if (typeof path == "undefined") {
        path = '/mqtt';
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
        onFailure: function (message) {
            $('#status').val("Connection failed: " + message.errorMessage + "Retrying");
            setTimeout(MQTTconnect, reconnectTimeout);
        }
    };

    mqtt.onConnectionLost = onConnectionLost;
    mqtt.onMessageArrived = onMessageArrived;

    if (username != null) {
        options.userName = username;
        options.password = password;
    }
    console.log("Host=" + host + ", port=" + port + ", path=" + path + " TLS = " + useTLS + " username=" + username + " password=" + password);
    mqtt.connect(options);
}

function onConnect() {
    $('#status').val('Connected to ' + host + ':' + port + path);
    // Connection succeeded; subscribe to our topic
    mqtt.subscribe(topic, {
        qos: 0
    });
    $('#topic').val(topic);
}

function onConnectionLost(response) {
    setTimeout(MQTTconnect, reconnectTimeout);
    $('#status').val("connection lost: " + responseObject.errorMessage + ". Reconnecting");

};

function onMessageArrived(message) {

    var topic = message.destinationName;
    var payload = message.payloadString;
    var resultado = JSON.parse(payload);
    $('#ws').empty();

    console.log(topic);
    console.log(payload);
    console.log(resultado);

    if (resultado.tipo == 'cliente') {

        if (resultado.funcao == 'ScriptSQL') {

            $.each(JSON.parse(resultado.resposta), function (index, value) {

                $.each(value, function (chave, valor) {

                    $('#ws').append('<li class="list-group-item"><strong>' + chave + '</strong> - ' + valor + '</li>');
                });

            });
        }

        if (resultado.funcao == 'InfoMaquina') {

            $.each(JSON.parse(resultado.resposta), function (chave, valor) {

                $('#ws').append('<li class="list-group-item"><strong>' + chave + '</strong> - ' + valor + '</li>');
            });
        }


    }

};

$(document).ready(function () {
    MQTTconnect();
});