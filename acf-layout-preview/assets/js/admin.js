jQuery(function ($) {

    // Floating Preview Container
    const preview = $('<div class="acf-layout-preview-popup"></div>');
    $('body').append(preview);

    // Show floating preview on hover
    $(document).on('mouseenter', '.acf-fc-popup a', function () {
        const layout = $(this).data('layout');
        if (!layout) return;

        const imageUrl = acfLayoutPreview.images[layout];
        if (imageUrl) {
            preview.html(`<img src="${imageUrl}" alt="${layout}">`);
            preview.show();
        }
    });

    // Track mouse position
    $(document).on('mousemove', '.acf-fc-popup a', function (e) {
        preview.css({
            top: e.pageY + 20,
            left: e.pageX + 20
        });
    });

    // Hide on mouse leave
    $(document).on('mouseleave', '.acf-fc-popup a', function () {
        preview.hide();
    });

    // Intercept "Add Row" popup specifically for the "page_sections" flexible content field
    $(document).on('click', '.acf-field-flexible-content[data-name="page_sections"] .acf-actions a, .acf-field-flexible-content[data-name="page_sections"] .acf-actions .button', function (e) {
        // Wait 15ms for ACF to dynamically generate and insert .acf-fc-popup into the DOM
        setTimeout(function () {
            const $popup = $('.acf-fc-popup');
            if (!$popup.length) return;

            // Hide the default popup immediately so it is not visible
            $popup.addClass('acf-layout-preview-hidden');

            // Parse available layouts from the default popup
            const layouts = [];
            $popup.find('a').each(function () {
                const $link = $(this);
                layouts.push({
                    layout: $link.data('layout'),
                    label: $link.text().trim(),
                    el: $link
                });
            });

            if (!layouts.length) return;

            // Build our beautiful visual modal catalog HTML
            const $modal = $(`
                <div class="acf-layout-catalog-modal">
                    <div class="acf-layout-catalog-backdrop"></div>
                    <div class="acf-layout-catalog-container">
                        <div class="acf-layout-catalog-header">
                            <h3>Component Catalog</h3>
                            <div class="acf-layout-catalog-search-wrap">
                                <input type="text" class="acf-layout-catalog-search" placeholder="Search components..." autofocus />
                            </div>
                            <button class="acf-layout-catalog-close" aria-label="Close catalog">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="m13.06 12 6.47-6.47-1.06-1.06L12 10.94 5.53 4.47 4.47 5.53 10.94 12l-6.47 6.47 1.06 1.06L12 13.06l6.47 6.47 1.06-1.06L13.06 12Z"></path></svg>
                            </button>
                        </div>
                        <div class="acf-layout-catalog-body">
                            <div class="acf-layout-catalog-grid"></div>
                        </div>
                    </div>
                </div>
            `);

            const $grid = $modal.find('.acf-layout-catalog-grid');

            // Render each layout inside the catalog grid
            layouts.forEach(function (item) {
                const imageUrl = acfLayoutPreview.images[item.layout] || '';
                const imageHtml = imageUrl
                    ? `<img src="${imageUrl}" alt="${item.label}">`
                    : `<div class="acf-layout-catalog-placeholder"><span>${item.label}</span></div>`;

                const $card = $(`
                    <div class="acf-layout-catalog-card" data-layout="${item.layout}">
                        <div class="acf-layout-catalog-image-wrap">
                            ${imageHtml}
                            <div class="acf-layout-catalog-btn">Add Component</div>
                        </div>
                        <div class="acf-layout-catalog-info">
                            <h4>${item.label}</h4>
                        </div>
                    </div>
                `);

                // Store element reference on the card element
                $card.data('el', item.el);

                $grid.append($card);
            });

            // Append modal to body
            $('body').append($modal);

            // Focus search field
            $modal.find('.acf-layout-catalog-search').focus();

            // Real-time search filter logic
            $modal.on('input', '.acf-layout-catalog-search', function () {
                const query = $(this).val().toLowerCase().trim();
                $modal.find('.acf-layout-catalog-card').each(function () {
                    const $card = $(this);
                    const layoutId = $card.data('layout').toLowerCase();
                    const labelText = $card.find('h4').text().toLowerCase();

                    if (layoutId.includes(query) || labelText.includes(query)) {
                        $card.show();
                    } else {
                        $card.hide();
                    }
                });
            });

            // Handle card selection
            $modal.on('click', '.acf-layout-catalog-card', function () {
                const $origLink = $(this).data('el');
                if ($origLink && $origLink.length) {
                    $origLink.trigger('click'); // Click original ACF link to trigger built-in insertion
                }
                closeCatalog();
            });

            // Function to close/cleanup the modal
            function closeCatalog() {
                $modal.fadeOut(200, function () {
                    $modal.remove();
                });
                // Also remove the original ACF popup to ensure clean state
                $popup.remove();
            }

            // Close handlers
            $modal.on('click', '.acf-layout-catalog-close, .acf-layout-catalog-backdrop', function (e) {
                e.preventDefault();
                closeCatalog();
            });

            // ESC key close support
            $(document).one('keydown.acfCatalogClose', function (e) {
                if (e.key === 'Escape') {
                    closeCatalog();
                }
            });

        }, 15);
    });

});

