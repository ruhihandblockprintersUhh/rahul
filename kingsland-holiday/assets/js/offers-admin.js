/**
 * Kingsland Holiday - Special Offers Admin JavaScript
 * Enhanced version with multiple offer types and improved UX
 */
jQuery(document).ready(function ($) {
    let offerIndex = $('#offers-list .offer-item').length;

    // Add new offer
    $('#add-offer').click(function (e) {
        e.preventDefault();

        const newOfferHtml = `
            <div class="offer-item" data-index="${offerIndex}">
                <div class="offer-header">
                    <h3>Offer #${offerIndex + 1}</h3>
                    <button type="button" class="button-link delete-offer">Delete</button>
                </div>
                
                <table class="form-table">
                    <tr>
                        <th><label for="offer_title_${offerIndex}">Title</label></th>
                        <td><input type="text" name="offers[${offerIndex}][title]" id="offer_title_${offerIndex}" value="" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="offer_description_${offerIndex}">Description</label></th>
                        <td><textarea name="offers[${offerIndex}][description]" id="offer_description_${offerIndex}" rows="3" class="large-text"></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="offer_type_${offerIndex}">Offer Type</label></th>
                        <td>
                            <div class="offer-type-selector">
                                <div class="offer-type-option">
                                    <input type="radio" name="offers[${offerIndex}][offer_type]" id="offer_type_general_${offerIndex}" value="general" checked>
                                    <label for="offer_type_general_${offerIndex}">General (All Pages)</label>
                                </div>
                                <div class="offer-type-option">
                                    <input type="radio" name="offers[${offerIndex}][offer_type]" id="offer_type_package_${offerIndex}" value="package">
                                    <label for="offer_type_package_${offerIndex}">Package Banner</label>
                                </div>
                                <div class="offer-type-option">
                                    <input type="radio" name="offers[${offerIndex}][offer_type]" id="offer_type_homepage_${offerIndex}" value="homepage">
                                    <label for="offer_type_homepage_${offerIndex}">Homepage Only</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="offer_discount_${offerIndex}">Discount %</label></th>
                        <td><input type="number" name="offers[${offerIndex}][discount_percent]" id="offer_discount_${offerIndex}" value="0" min="0" max="100" class="small-text"> %</td>
                    </tr>
                    <tr>
                        <th><label for="offer_badge_text_${offerIndex}">Badge Text</label></th>
                        <td><input type="text" name="offers[${offerIndex}][badge_text]" id="offer_badge_text_${offerIndex}" value="" class="regular-text" placeholder="e.g., 25% OFF"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_badge_color_${offerIndex}">Badge Color</label></th>
                        <td><input type="color" name="offers[${offerIndex}][badge_color]" id="offer_badge_color_${offerIndex}" value="#ff6b35"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_validity_${offerIndex}">Validity</label></th>
                        <td><input type="text" name="offers[${offerIndex}][validity]" id="offer_validity_${offerIndex}" value="" class="regular-text" placeholder="e.g., Limited Time, For Groups 8+"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_start_date_${offerIndex}">Start Date</label></th>
                        <td><input type="date" name="offers[${offerIndex}][start_date]" id="offer_start_date_${offerIndex}" value="" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_end_date_${offerIndex}">End Date</label></th>
                        <td><input type="date" name="offers[${offerIndex}][end_date]" id="offer_end_date_${offerIndex}" value="" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_background_${offerIndex}">Background Image</label></th>
                        <td>
                            <input type="hidden" name="offers[${offerIndex}][background_image]" id="offer_background_${offerIndex}" value="">
                            <button type="button" class="button upload-image" data-index="${offerIndex}">Select Image</button>
                            <button type="button" class="button remove-image" data-index="${offerIndex}" style="display:none;">Remove</button>
                            <div class="image-preview" id="preview_${offerIndex}"></div>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="offer_cta_text_${offerIndex}">Button Text</label></th>
                        <td><input type="text" name="offers[${offerIndex}][cta_text]" id="offer_cta_text_${offerIndex}" value="Claim Offer" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_cta_url_${offerIndex}">Button URL</label></th>
                        <td><input type="url" name="offers[${offerIndex}][cta_url]" id="offer_cta_url_${offerIndex}" value="" class="regular-text" placeholder="https://"></td>
                    </tr>
                    <tr>
                        <th><label for="offer_active_${offerIndex}">Active</label></th>
                        <td>
                            <label>
                                <input type="checkbox" name="offers[${offerIndex}][is_active]" id="offer_active_${offerIndex}" value="1" checked>
                                Show this offer on the website
                            </label>
                        </td>
                    </tr>
                </table>
            </div>
        `;

        $('#offers-list').append(newOfferHtml);
        offerIndex++;

        // Show success message
        showNotice('New offer added! Configure it below and save when ready.', 'success');
    });

    // Delete offer
    $(document).on('click', '.delete-offer', function (e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this offer?')) {
            $(this).closest('.offer-item').fadeOut(300, function () {
                $(this).remove();
                updateOfferNumbers();
            });
            showNotice('Offer deleted successfully!', 'info');
        }
    });

    // Update offer numbers after deletion
    function updateOfferNumbers() {
        $('#offers-list .offer-item').each(function (index) {
            $(this).find('.offer-header h3').text('Offer #' + (index + 1));
        });
    }

    // Media upload functionality
    $(document).on('click', '.upload-image', function (e) {
        e.preventDefault();
        const button = $(this);
        const index = button.data('index');

        // Check if wp.media is available
        if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
            alert('Media library not available. Please refresh the page.');
            return;
        }

        const mediaUploader = wp.media({
            title: 'Choose Offer Background Image',
            button: {
                text: 'Use Image'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });

        mediaUploader.on('select', function () {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#offer_background_' + index).val(attachment.url);
            $('#preview_' + index).html('<img src="' + attachment.url + '" style="max-width: 200px; margin-top: 10px; border-radius: 4px;">');
            $('.remove-image[data-index="' + index + '"]').show();

            showNotice('Image selected successfully!', 'success');
        });

        mediaUploader.open();
    });

    // Remove image
    $(document).on('click', '.remove-image', function (e) {
        e.preventDefault();
        const index = $(this).data('index');
        $('#offer_background_' + index).val('');
        $('#preview_' + index).html('');
        $(this).hide();

        showNotice('Image removed successfully!', 'info');
    });

    // Auto-generate badge text based on discount percentage
    $(document).on('input', 'input[name*="[discount_percent]"]', function () {
        const discountValue = parseInt($(this).val()) || 0;
        const index = $(this).attr('id').match(/offer_discount_(\d+)/)[1];
        const badgeField = $('#offer_badge_text_' + index);

        if (discountValue > 0 && badgeField.val() === '') {
            badgeField.val(discountValue + '% OFF');
        }
    });

    // Show admin notices
    function showNotice(message, type = 'info') {
        const noticeClass = type === 'success' ? 'notice-success' : type === 'error' ? 'notice-error' : 'notice-info';
        const notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');

        $('.wrap h1').after(notice);

        // Auto-dismiss after 3 seconds
        setTimeout(function () {
            notice.fadeOut(300, function () {
                $(this).remove();
            });
        }, 3000);
    }

    // Form validation before submit
    $('form').on('submit', function (e) {
        let hasActiveOffer = false;
        let hasValidOffers = false;

        // Check if at least one offer is active and has a title
        $('.offer-item').each(function () {
            const title = $(this).find('input[name*="[title]"]').val();
            const isActive = $(this).find('input[name*="[is_active]"]').is(':checked');

            if (title.trim() !== '') {
                hasValidOffers = true;
                if (isActive) {
                    hasActiveOffer = true;
                }
            }
        });

        if (!hasValidOffers) {
            e.preventDefault();
            alert('Please add at least one offer with a title.');
            return false;
        }

        if (!hasActiveOffer) {
            if (!confirm('No offers are currently active. Are you sure you want to continue?')) {
                e.preventDefault();
                return false;
            }
        }

        // Show loading state
        $(this).find('input[type="submit"]').prop('disabled', true).val('Saving...');
    });

    // Initialize sortable offers (if needed)
    if (typeof $.fn.sortable !== 'undefined') {
        $('#offers-list').sortable({
            handle: '.offer-header h3',
            placeholder: 'offer-placeholder',
            axis: 'y',
            tolerance: 'pointer',
            update: function () {
                updateOfferNumbers();
            }
        });
    }

    // Live preview functionality
    $(document).on('input change', '.offer-item input, .offer-item textarea, .offer-item select', function () {
        const offerItem = $(this).closest('.offer-item');
        updateOfferPreview(offerItem);
    });

    function updateOfferPreview(offerItem) {
        // This function can be extended to show live preview of offers
        // For now, just update the header if title changes
        const title = offerItem.find('input[name*="[title]"]').val();
        const index = offerItem.data('index');

        if (title.trim() !== '') {
            offerItem.find('.offer-header h3').text('Offer #' + (index + 1) + ': ' + title);
        } else {
            offerItem.find('.offer-header h3').text('Offer #' + (index + 1));
        }
    }

    // Initialize existing offers
    $('.offer-item').each(function () {
        updateOfferPreview($(this));
    });

    console.log('✅ Kingsland Offers Admin initialized');
});
