import './bootstrap';

//Use summernote (editor de texto)
$('#content').summernote({
    height: 300,
    lang: 'es-ES',
    toolbar: [
        ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
        ['font', ['strikethrough', 'superscript', 'subscript']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'table', 'picture']],
        ['misc', ['fullscreen', 'codeview', 'help']]
    ]
});

//add select2
$('.select2').select2();