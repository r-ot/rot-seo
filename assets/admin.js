(function ($) {
    'use strict';
    $(document).on('click', '#rot-seo-image-select', function (event) {
        event.preventDefault();
        var frame = wp.media({ title: 'Open Graph Bild auswählen', button: { text: 'Dieses Bild verwenden' }, library: { type: 'image' }, multiple: false });
        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#rot-seo-image-id').val(attachment.id);
            var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            $('.rot-seo-image-preview').empty().append($('<img>', { src: url, alt: '' }));
        });
        frame.open();
    });
    $(document).on('click', '#rot-seo-image-remove', function (event) {
        event.preventDefault();
        $('#rot-seo-image-id').val('');
        $('.rot-seo-image-preview').empty();
    });
})(jQuery);
