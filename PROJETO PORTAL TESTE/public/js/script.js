$('#process').hide();

$('#processloand').hide();

function fileSelectHandler(codigoFunc, y) {

    var yR = y;

    var oFile = $('#arquivo')[0].files[0];

    var rFilter = /^(image\/jpeg|image\/png)$/i;

    if (!rFilter.test(oFile.type)) {
        $('.result2').hide();
        $('#info').text('Por favor, selecione um arquivo de imagem válido (jpg ou png)').show();
        return false;
    }


    else if (oFile.size >= 1024 * 2048) {
        $('#info').text('Selecione uma imagem menor!');
        return false;
    }

    else {
        $('.result2').show();
        $('#info').hide();

        var oImage = document.getElementById('preview');


        var oReader = new FileReader();

        oReader.onload = function (e) {

            oImage.src = e.target.result;
            oImage.onload = function () {

                var img = oImage.src;

                var cropzoom2 = $('#crop_container2').cropzoom({
                    width: 430,
                    height: 320,
                    bgColor: '#ffffff',
                    enableZoom: true,
                    zoomSteps: 1,
                    expose: {
                        slidersOrientation: 'horizontal',
                        movementSteps: 1,
                        zoomElement: '#zoom',
                        rotationElement: '#rot',
                        elementMovement: '#movement'
                    },
                    selector: {
                        w: 220,
                        h: 227,
                        maxWidth: 220,
                        maxHeight: 227,
                        centered: true,
                        borderColor: '#428bca',
                        borderColorHover: '#357ebd',
                        startWithOverlay: false,
                        hideOverlayOnDragAndResize: true,
                        onSelectorResizeStop: true
                    },
                    image: {
                        source: '' + img + '',
                        width: oImage.width,
                        height: oImage.height,
                        minZoom: 10,
                        maxZoom: 100,
                        useStartZoomAsMinZoom: true,
                        snapToContainer: true
                    }
                });

                $('#restore2').click(function () {
                    cropzoom2.restore();
                });

                $('#crop2').click(function () {
                    $('#modalimagem').hide();
                    $('#process').show();
                    $('#processloand').show();
                    cropzoom2.send('/perfilUsuario/cropimagem/' + yR + '/2', 'POST', {
                        codigoFuncionario: codigoFunc,
                        extensao: oFile.type
                    },
                        function (rta) {
                            location.reload(document.referrer);
                        });
                    return false;
                });



            };


        };

        oReader.readAsDataURL(oFile);
    }
};

