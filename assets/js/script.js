(function($) {
    $(window).on('elementor/frontend/init', function() {
        
        // Function to toggle modal
        window.toggleIceModal = function(id) {
            const $modal = $('#' + id);
            if ($modal.length) {
                $modal.toggleClass('active');
                
                // Toggle body scroll
                if ($modal.hasClass('active')) {
                    $('body').css('overflow', 'hidden');
                } else {
                    $('body').css('overflow', '');
                }
            }
        };

        // Close modal on background click
        $(document).on('click', '.ice-modal-overlay', function(e) {
            if ($(e.target).hasClass('ice-modal-overlay')) {
                $(this).removeClass('active');
                $('body').css('overflow', '');
            }
        });

        // Close on Escape key
        $(document).on('keydown', function(e) {
            if (e.key === "Escape") {
                $('.ice-modal-overlay').removeClass('active');
                $('body').css('overflow', '');
            }
        });

    });
})(jQuery);