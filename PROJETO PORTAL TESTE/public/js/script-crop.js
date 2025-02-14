  
$('#process').hide();

$('#processloand').hide();


function fileSelectHandler(cod) {

    var codigoFuncionario = cod;

    var superior = 999999999;
    var inferior = 1;

    var numPossibilidades = superior - inferior; 
    var aleat = Math.random() * numPossibilidades; 
    var aleat = Math.floor(aleat); 
    var rand = (parseInt(inferior) + aleat);

    var btnUpload = $('#arquivo');

    new AjaxUpload(btnUpload, {
        action : "/system/lib/ajax/upload-file.php",
        name: "uploadfile",
        data: {'namerand' : rand},

        onSubmit: function(file, extension){

            $('#modalimagem').hide();
            $('#process').show();
            $('#processloand').show();
            

        },

        onComplete: function(file, result){

            if(result != 'success'){
                $('#crop_container2').remove();
                $('#info').append(''+result+'');

            }else{

        var datatime = new Date(); //data hora
        var dataAno =  datatime.getFullYear();
        
        var host = location.host;
        var url = location.href;

        var str = file;
        var extensao = str.substr(-4);

        $('#result').append('<img src="http://'+host+'/uploads/img/temp/'+rand+extensao+'"/>');

        var img = $("#result img")[0];
        var widthH, heightH;
        
        $("<img/>").attr("src", $(img).attr("src")).load(function() {
            widthH  = this.width;   
            heightH = this.height; 
          


            var cropzoom2 = $('#crop_container2').cropzoom({
                width:  430,
                height: 320,
                bgColor: '#ffffff',
                enableZoom:true,
                zoomSteps:1,
                expose:{
                    slidersOrientation: 'horizontal',
                    movementSteps: 1,
                    zoomElement: '#zoom',
                    rotationElement: '#rot',
                    elementMovement:'#movement'
                },
            selector:{        
                  w: 220,
                  h: 227,
                  maxWidth: 220,
                  maxHeight: 227,
                  centered:true,
                  borderColor: '#428bca',
                  borderColorHover: '#357ebd',
                  startWithOverlay: false,
                  hideOverlayOnDragAndResize: true,
                  onSelectorResizeStop: true 
            },
            image:{
                source: 'http://'+host+'/uploads/img/temp/'+rand+extensao+'',
                width:  widthH,
                height: heightH,
                minZoom:10,
                maxZoom:100,
                useStartZoomAsMinZoom:true,
                snapToContainer:true
            }
          });
          
        
        $('#modalimagem').show();
        $('#process').hide();
        $('#processloand').hide();


        $('#restore2').click(function(){
                cropzoom2.restore();
        });







  $('#infoSelector').hide();
  $('#arquivo').hide();

  var r = file;
  var extss = r.substr(-3);

  var rext = null;
  if(extss === ''){rext = 0}
    if (extss === 'jpg'){rext = 1}
        if (extss === 'png'){rext = 2}
            if (extss === 'gif'){rext = 3}

                $('#alt').append('<a  class="btn btn-default" id="alterar" onclick="alterarimag('+rand+', '+rext+')" ><span class="glyphicon glyphicon-edit"></span> Alterar imagem</a>');


                $('#crop2').click(function(){ 

                $('#modalimagem').hide();
                $('#process').show();
                $('#processloand').show();
                
                cropzoom2.send('/perfilUsuario/cropimagem/2014/2','POST',{
                    codigo: codigoFuncionario,
                    nomeimg: rand+extensao
                },
                function(rta){
                    location.href=""+url+"";
                });

            });

            });
        
        }

    

    } 
    
    
});

};

function alterarimag(img, ext) {

    $('#modalimagem').hide();
    $('#process').show();
    $('#processloand').show();
    
    var url2 = location.href;

    var ex = ext;
    if (ex === 0){rex = ''}
        if (ex === 1){rex = 'jpg'}
            if (ex === 2){rex = 'png'}
                if (ex === 3){rex = 'gif'}

                    $.ajax({
                      type: 'POST',
                      url : '/system/lib/ajax/upload-file.php',
                      data: {'nameimagematual' : img, 'extenssaoimg' : rex}
                  }).done(function() {
                      location.href=""+url2+"/alt/show";
                  });

};




  
  






        



   
    
    


        
        
