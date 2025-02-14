$(document).ready(function () {

    document.getElementById('pro-image').addEventListener('change', readImage, false);

    $(".preview-images-zone").sortable();

    $(document).on('click', '.image-cancel', function () {
        let imagemBanco = $(this).attr('data-banco');
        let idExluir = $(this).attr('data-id');
        let url = $(this).attr('data-url');
        let no = $(this).data('no');
        if (imagemBanco === "1") {
            let elemento = '<input type="hidden" name=imagemExcluida-' + no + ' value="' + idExluir + '@'+url+'"   />';
            $("#imagensExcluidas").append($(elemento));
        }

        $(".preview-image.preview-show-" + no).remove();

    });



});

var num = 1;
function readImage() {
    if (window.File && window.FileList && window.FileReader) {
        var files = event.target.files;
        var output = $(".preview-images-zone");
        let qtdImagensAtual = $('.preview-images-zone').find('.preview-image');
        qtdImagensAtual = qtdImagensAtual.length;

        for (let i = 0; i < 4; i++) {

            let qtdTotalImagens = qtdImagensAtual + i;

            if (qtdTotalImagens < 4) {
                var file = files[i];
                if (file !== undefined) {

                    if (!file.type.match('image')) continue;

                    var picReader = new FileReader();

                    picReader.addEventListener('load', function (event) {
                        var picFile = event.target;
                   
                        var html = '<div class="preview-image preview-show-' + num + '">' +
                            '<div class="image-zone"><img class="img-thumbnail" id="pro-img-' + num + '" src="' + picFile.result + '"></div>' +
                            '<input type="hidden" name="imagemProdutoNovo-' + num+'"  value="' + picFile.result + '"/> ' +
                            '<div class="tools-edit-image"><a href="javascript:void(0)" data-no="' + num + '" class="btn btn-danger image-cancel  btn-circle btn-edit-image"><i class="ti-close"></i></a></div>' +
                            '</div>';

                        output.append(html);
                        num = num + 1;
                    });

                    picReader.readAsDataURL(file);
                }
            }

        }


        $("#pro-image").val('');
    } else {
        console.log('Browser not support');
    }
}