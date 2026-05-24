/**
 * Monev Kurikulum Admin Scripts
 * Integrates WordPress Media Uploader and uploader UI states
 */
jQuery(document).ready(function($) {
    var monev_media_frame;

    // Use event delegation so it works even if rows are dynamically rendered
    $(document).on('click', '.monev-kurikulum-upload-btn', function(e) {
        e.preventDefault();
        
        var $button = $(this);
        var $wrapper = $button.closest('.monev-kurikulum-media-uploader-wrapper');

        // Create the media frame if it doesn't exist
        monev_media_frame = wp.media({
            title: 'Pilih atau Unggah File Monev Kurikulum',
            button: {
                text: 'Gunakan File Ini'
            },
            multiple: false
        });

        // Store current active wrapper in the frame object
        monev_media_frame.activeWrapper = $wrapper;

        // Callback when a file is selected
        monev_media_frame.on('select', function() {
            var attachment = monev_media_frame.state().get('selection').first().toJSON();
            var $activeWrapper = monev_media_frame.activeWrapper;

            // Update hidden inputs
            $activeWrapper.find('.monev-kurikulum-file-id').val(attachment.id);
            $activeWrapper.find('.monev-kurikulum-file-name').val(attachment.filename);

            // Update badge UI
            var $badge = $activeWrapper.find('.monev-kurikulum-file-badge');
            $badge.removeClass('no-file').addClass('has-file');
            $badge.find('.monev-kurikulum-file-badge-text').text(attachment.filename);

            // Show clear button
            $activeWrapper.find('.monev-kurikulum-clear-btn').show();
        });

        // Open the modal
        monev_media_frame.open();
    });

    // Clear file selection
    $(document).on('click', '.monev-kurikulum-clear-btn', function(e) {
        e.preventDefault();
        
        var $button = $(this);
        var $wrapper = $button.closest('.monev-kurikulum-media-uploader-wrapper');

        // Reset inputs
        $wrapper.find('.monev-kurikulum-file-id').val('');
        $wrapper.find('.monev-kurikulum-file-name').val('');

        // Reset badge UI
        var $badge = $wrapper.find('.monev-kurikulum-file-badge');
        $badge.removeClass('has-file').addClass('no-file');
        $badge.find('.monev-kurikulum-file-badge-text').text('Tidak ada file');

        // Hide clear button
        $button.hide();
    });
});
