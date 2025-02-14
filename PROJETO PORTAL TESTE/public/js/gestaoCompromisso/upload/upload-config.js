$(function ()
{
  /*
   * For the sake keeping the code clean and the examples simple this file
   * contains only the plugin configuration & callbacks.
   * 
   * UI functions ui_* can be located in: demo-ui.js
   */
  $('#drag-and-drop-zone').dmUploader({ //
    url: urlUpload,
    maxFileSize: 0, // 3 Megs
    //queue: false, // essa função permite multiplos uploads
    onDragEnter: function ()
    {
      // Happens when dragging something over the DnD area
      this.addClass('active');
    },
    onDragLeave: function ()
    {
      // Happens when dragging something OUT of the DnD area
      this.removeClass('active');
    },
    onInit: function ()
    {
      // Plugin is ready to use
      ui_add_log('Penguin initialized :)', 'info');
    },
    onComplete: function ()
    {
      // All files in the queue are processed (success or error)
      ui_add_log('Todos os uploads foram concluídos');
    },
    onNewFile: function (id, file)
    {
      // When a new file is added using the file selector or the DnD area
      ui_add_log('New file added #' + id);
      ui_multi_add_file(id, file);
    },
    onBeforeUpload: function (id)
    {
      // about tho start uploading a file
      ui_add_log('Starting the upload of #' + id);
      ui_multi_update_file_status(id, 'uploading', 'Carregando arquivo...');
      ui_multi_update_file_progress(id, 0, '', true);
    },
    onUploadCanceled: function (id)
    {
      // Happens when a file is directly canceled by the user.
      ui_multi_update_file_status(id, 'warning', 'Cancelado');
      ui_multi_update_file_progress(id, 0, 'warning', false);
    },
    onUploadProgress: function (id, percent)
    {
      // Updating file progress
      if (percent > 0)
      {
        $("input.text-branco[type='file']").parent().html(`
          <div>
            <img src="/public/img/loading.gif" alt="loading..." height="25">
            Enviando arquivo ...
          </div>
        `);
        $(".file-input-name").css("display", "none");
      }

      if (percent >= 99)
      {
        setTimeout(reloadPage(), 100);
      }

      ui_multi_update_file_progress(id, percent);
    },
    onUploadSuccess: function (id, data)
    {
      // A file was successfully uploaded
      ui_add_log('Server Response for file #' + id + ': ' + JSON.stringify(data));
      ui_add_log('Upload of file #' + id + ' COMPLETED', 'success');
      ui_multi_update_file_status(id, 'success', 'Concluído');
      ui_multi_update_file_progress(id, 100, 'success', false);

      reloadPage();
    },
    onUploadError: function (id, xhr, status, message)
    {
      ui_multi_update_file_status(id, 'danger', message);
      ui_multi_update_file_progress(id, 0, 'danger', false);
    },
    onFallbackMode: function ()
    {
      // When the browser doesn't support this plugin :(
      ui_add_log('Plugin cant be used here, running Fallback callback', 'danger');
    },
    onFileSizeError: function (file)
    {
      ui_add_log('File \'' + file.name + '\' cannot be added: size excess limit', 'danger');
    }
  });
});