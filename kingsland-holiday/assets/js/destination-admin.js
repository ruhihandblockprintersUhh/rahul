/**
 * Destination Admin Scripts
 * Handles image upload functionality for destination taxonomy
 */
jQuery(document).ready(function ($) {
    console.log('Destination admin scripts loaded');
    console.log('kingsland_destination_admin object:', kingsland_destination_admin);

    // Upload destination image
    $(document).on('click', '.upload-destination-image', function (e) {
        e.preventDefault();
        console.log('Upload destination image clicked');
        var button = $(this);
        var container = button.closest('.destination-image-container');
        var input = container.find('input[name="destination_image"]');
        var preview = container.find('.destination-image-preview');

        // Create media frame
        var file_frame = wp.media.frames.file_frame = wp.media({
            title: kingsland_destination_admin.select_image_title,
            button: {
                text: kingsland_destination_admin.use_image_text,
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });

        // Handle image selection
        file_frame.on('select', function () {
            var attachment = file_frame.state().get('selection').first().toJSON();
            console.log('Image selected:', attachment);
            input.val(attachment.url);
            preview.html('<img src="' + attachment.url + '" style="max-width: 200px; max-height: 150px;" />');

            // Add remove button if it doesn't exist
            if (container.find('.remove-destination-image').length === 0) {
                button.after('<button type="button" class="button remove-destination-image">' + kingsland_destination_admin.remove_image_text + '</button>');
            }
        });

        file_frame.open();
    });

    // Remove destination image
    $(document).on('click', '.remove-destination-image', function (e) {
        e.preventDefault();
        console.log('Remove destination image clicked');
        var container = $(this).closest('.destination-image-container');
        container.find('input[name="destination_image"]').val('');
        container.find('.destination-image-preview').html(
            '<div class="no-image-placeholder">' +
            '<i class="dashicons dashicons-format-image"></i>' +
            '<p>' + kingsland_destination_admin.no_image_text + '</p>' +
            '</div>'
        );
        $(this).remove();
    });

    // Form validation on submit
    $('form').on('submit', function () {
        console.log('Form submit intercepted');
        var form = $(this);
        var hasDestinationFields = form.find('input[name="destination_image"]').length > 0;

        if (hasDestinationFields) {
            console.log('Destination form detected');
            // Basic validation - ensure required fields are filled
            var highlightField = form.find('input[name="destination_highlight"]');
            if (highlightField.length > 0 && highlightField.val().trim() === '') {
                alert(kingsland_destination_admin.highlight_required);
                highlightField.focus();
                return false;
            }
        }
        return true;
    });
});
