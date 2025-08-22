jQuery(document).ready(function ($) {
    let testimonialIndex = $('#testimonials-container .testimonial-item').length;

    // Add new testimonial
    $('#add-testimonial').click(function () {
        const newTestimonialHtml = `
            <div class="testimonial-item" data-index="${testimonialIndex}">
                <div class="testimonial-header">
                    <h3>Testimonial #${testimonialIndex + 1}</h3>
                    <button type="button" class="button-link delete-testimonial" style="color: #dc3232;">Delete</button>
                </div>
                
                <table class="form-table">
                    <tr>
                        <th><label for="testimonial_name_${testimonialIndex}">Customer Name</label></th>
                        <td><input type="text" name="testimonials[${testimonialIndex}][name]" id="testimonial_name_${testimonialIndex}" value="" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_location_${testimonialIndex}">Location</label></th>
                        <td><input type="text" name="testimonials[${testimonialIndex}][location]" id="testimonial_location_${testimonialIndex}" value="" class="regular-text" placeholder="City, Country"></td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_tour_name_${testimonialIndex}">Tour Package</label></th>
                        <td><input type="text" name="testimonials[${testimonialIndex}][tour_name]" id="testimonial_tour_name_${testimonialIndex}" value="" class="regular-text" placeholder="Package Name"></td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_tour_date_${testimonialIndex}">Tour Date</label></th>
                        <td><input type="text" name="testimonials[${testimonialIndex}][tour_date]" id="testimonial_tour_date_${testimonialIndex}" value="" class="regular-text" placeholder="March 2024"></td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_review_${testimonialIndex}">Review Text</label></th>
                        <td><textarea name="testimonials[${testimonialIndex}][review]" id="testimonial_review_${testimonialIndex}" rows="4" class="large-text" required></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_avatar_${testimonialIndex}">Customer Photo</label></th>
                        <td>
                            <input type="hidden" name="testimonials[${testimonialIndex}][avatar]" id="testimonial_avatar_${testimonialIndex}" value="">
                            <button type="button" class="button upload-avatar" data-index="${testimonialIndex}">Select Photo</button>
                            <button type="button" class="button remove-avatar" data-index="${testimonialIndex}" style="display:none;">Remove</button>
                            <div class="avatar-preview" id="avatar_preview_${testimonialIndex}"></div>
                            <p class="description">Optional: Upload a customer photo. If not provided, an avatar with initials will be shown.</p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="testimonial_active_${testimonialIndex}">Active</label></th>
                        <td>
                            <label>
                                <input type="checkbox" name="testimonials[${testimonialIndex}][is_active]" id="testimonial_active_${testimonialIndex}" value="1" checked>
                                Show this testimonial on the website
                            </label>
                        </td>
                    </tr>
                </table>
            </div>
        `;

        $('#testimonials-container').append(newTestimonialHtml);
        testimonialIndex++;

        // Re-number testimonial titles
        updateTestimonialNumbers();
    });

    // Delete testimonial
    $(document).on('click', '.delete-testimonial', function () {
        if (confirm('Are you sure you want to delete this testimonial?')) {
            $(this).closest('.testimonial-item').remove();
            updateTestimonialNumbers();
        }
    });

    // Upload avatar
    $(document).on('click', '.upload-avatar', function (e) {
        e.preventDefault();

        const button = $(this);
        const index = button.data('index');

        const frame = wp.media({
            title: 'Select Customer Photo',
            button: {
                text: 'Use this photo'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });

        frame.on('select', function () {
            const attachment = frame.state().get('selection').first().toJSON();
            $('#testimonial_avatar_' + index).val(attachment.url);
            $('#avatar_preview_' + index).html('<img src="' + attachment.url + '" style="max-width: 100px; height: auto; border-radius: 50%;">');
            $('.remove-avatar[data-index="' + index + '"]').show();
        });

        frame.open();
    });

    // Remove avatar
    $(document).on('click', '.remove-avatar', function (e) {
        e.preventDefault();

        const index = $(this).data('index');
        $('#testimonial_avatar_' + index).val('');
        $('#avatar_preview_' + index).html('');
        $(this).hide();
    });

    function updateTestimonialNumbers() {
        $('#testimonials-container .testimonial-item').each(function (index) {
            $(this).find('.testimonial-header h3').text('Testimonial #' + (index + 1));
        });
    }

    // Form validation
    $('#testimonials-form').on('submit', function (e) {
        let hasError = false;

        $('.testimonial-item').each(function () {
            const name = $(this).find('input[name*="[name]"]').val();
            const review = $(this).find('textarea[name*="[review]"]').val();

            if (!name.trim() || !review.trim()) {
                alert('Please fill in customer name and review for all testimonials.');
                hasError = true;
                return false;
            }
        });

        if (hasError) {
            e.preventDefault();
        }
    });
});
