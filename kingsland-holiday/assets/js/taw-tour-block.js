(function (blocks, element, editor, components, blockEditor) {
    var el = element.createElement;
    var InspectorControls = blockEditor.InspectorControls;
    var MediaUpload = blockEditor.MediaUpload;
    var PanelBody = components.PanelBody;
    var SelectControl = components.SelectControl;
    var TextControl = components.TextControl;
    var Button = components.Button;

    blocks.registerBlockType('taw/tour-affiliate', {
        title: 'Tour Affiliate Product',
        icon: 'airplane',
        category: 'widgets',
        attributes: {
            template: { type: 'string', default: 'template1' },
            title: { type: 'string', default: 'Amazing Tour Package' },
            url: { type: 'string', default: '' },
            image: { type: 'string', default: '' },
            price: { type: 'string', default: '' },
            days: { type: 'string', default: '' }
        },

        edit: function (props) {
            var atts = props.attributes;

            return [
                el(InspectorControls, {},
                    el(PanelBody, { title: 'Tour Settings' },
                        el(SelectControl, {
                            label: 'Template Style',
                            value: atts.template,
                            options: [
                                { label: 'Template 1 (Horizontal Banner)', value: 'template1' },
                                { label: 'Template 2 (Vertical Banner)', value: 'template2' }
                            ],
                            onChange: function (value) { props.setAttributes({ template: value }); }
                        }),
                        el(TextControl, {
                            label: 'Tour Title',
                            value: atts.title,
                            onChange: function (value) { props.setAttributes({ title: value }); }
                        }),
                        el(TextControl, {
                            label: 'Affiliate URL',
                            value: atts.url,
                            onChange: function (value) { props.setAttributes({ url: value }); }
                        }),
                        el(MediaUpload, {
                            onSelect: function (media) { props.setAttributes({ image: media.url }); },
                            allowedTypes: ['image'],
                            render: function (obj) {
                                return el(Button, { onClick: obj.open, isPrimary: true },
                                    atts.image ? 'Change Image' : 'Select Image'
                                );
                            }
                        }),
                        el(TextControl, {
                            label: 'Price',
                            value: atts.price,
                            onChange: function (value) { props.setAttributes({ price: value }); }
                        }),
                        el(TextControl, {
                            label: 'Days',
                            value: atts.days,
                            onChange: function (value) { props.setAttributes({ days: value }); }
                        })
                    )
                ),
                // Template 1: Horizontal Banner Layout
                atts.template === 'template1' ? 
                    el('div', { className: 'tour-widget ' + atts.template },
                        atts.image && el('img', { src: atts.image, alt: atts.title }),
                        el('div', { className: 'content' },
                            el('h3', {}, atts.title),
                            el('p', {}, atts.days + ' Days'),
                            el('strong', {}, atts.price),
                            el('a', { href: atts.url, target: '_blank', rel: 'noopener noreferrer' }, 'Book Now')
                        )
                    ) :
                // Template 2: Vertical Banner Layout
                    el('div', { className: 'tour-widget ' + atts.template },
                        atts.image && el('img', { src: atts.image, alt: atts.title }),
                        el('h3', {}, atts.title),
                        el('p', {}, atts.days + ' Days'),
                        el('strong', {}, atts.price),
                        el('a', { href: atts.url, target: '_blank', rel: 'noopener noreferrer' }, 'Book Now')
                    )
            ];
        },

        save: function (props) {
            var atts = props.attributes;

            // Template 1: Horizontal Banner Layout
            if (atts.template === 'template1') {
                return el('div', { className: 'tour-widget ' + atts.template },
                    atts.image && el('img', { src: atts.image, alt: atts.title }),
                    el('div', { className: 'content' },
                        el('h3', {}, atts.title),
                        el('p', {}, atts.days + ' Days'),
                        el('strong', {}, atts.price),
                        el('a', { href: atts.url, target: '_blank', rel: 'noopener noreferrer' }, 'Book Now')
                    )
                );
            }
            
            // Template 2: Vertical Banner Layout
            return el('div', { className: 'tour-widget ' + atts.template },
                atts.image && el('img', { src: atts.image, alt: atts.title }),
                el('h3', {}, atts.title),
                el('p', {}, atts.days + ' Days'),
                el('strong', {}, atts.price),
                el('a', { href: atts.url, target: '_blank', rel: 'noopener noreferrer' }, 'Book Now')
            );
        }
    });
})(
    window.wp.blocks,
    window.wp.element,
    window.wp.editor,
    window.wp.components,
    window.wp.blockEditor
);
