var fontSize = function (context)
{
    var ui = $.summernote.ui;
    var button = ui.button({
        contents: '<i class="note-icon-font note-recent-color"/> Formatação do paragrafo',
        tooltip: 'Formatação do paragrafo',
        click: function ()
        {
            context.invoke('editor.fontSize', '15in');
            context.invoke('editor.lineHeight', '18pt');
            context.invoke('editor.justifyFull', 'justify');
            $('.note-editable p').css('text-indent', '0.5in');
            $('.note-editable p').css('font-family', 'Arial,Helvetica Neue,Helvetica,sans-serif');
        }
    });
    
    return button.render();
}