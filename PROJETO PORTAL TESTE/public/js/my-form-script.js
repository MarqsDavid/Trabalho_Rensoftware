/**
 * Created by saan on 10/6/13.
 */
var TS_AJAX_FORM ={

    /*ERROR Message Display Element Reference*/
    MY_MESSAGE_ERR : $(".my-message-error"),

    /*SUCCESS Message Display Element Reference*/
    MY_MESSAGE_SUC : $(".my-message-success"),

    /*Shows the input message and hides it in 5 seconds*/
    showMessage:function(msg, type){

        var message = (type === 'ERR')? this.MY_MESSAGE_ERR : this.MY_MESSAGE_SUC,

            txt = $(message).find('a');

        $(txt).html(msg);

        message.fadeIn('fast',function(){

            message.fadeOut(5000);
        })
    },
    /*
     *Handler: success, Once the form is submitted and response
     *arrives, it will be activated.
     */
    successHandler: function(responseText, statusText, xhr, form){

        $('.ts-file-panel .progress-bar').width('100%');
        $('.ts-hidden-bar').delay(1000).fadeOut('fast'); 
        $('.ts-file-panel .alert-success').show();
    },
    /*
     *responseText, statusText, xhr, $form: beforeSubmit, for validation   Let, title and roll is your required field.
     *Let's show an error message if these fields are blank.
     */
    beforeSubmitHandler:function(arr, form, options){

        var isValid = true;

        $.each(arr,function(index, aField){

            if('filename' === aField.name && aField.value === ""){

                TS_AJAX_FORM.showMessage("Selecione um arquivo.", "ERR");

                isValid = false;
            }
        });

        if(isValid){
            $('.ts-hidden-bar').fadeIn();
        }
        return isValid;
    },
    handleUploadProgress: function(event, position, total, percentComplete ){ 

        $('.ts-file-panel .progress-bar').width(percentComplete+'%');
         $('.ts-file-panel .progress-bar').html('Aguarde carregando...');
        
    },
    /*Initializing Ajax Form*/
    initMyAjaxForm:function(){

        $("#my-detail-form").ajaxForm({

            beforeSubmit:this.beforeSubmitHandler,

            success:this.successHandler,

            clearForm:true,

            uploadProgress:this.handleUploadProgress

        });
    }
};
/*My Small Tutorial: Execution point*/
$(document).ready(function(){
    TS_AJAX_FORM.initMyAjaxForm()
});
