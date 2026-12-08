<?php

add_action('wp_enqueue_scripts', function () {
    $is_donation_template = is_page_template('templates/template-donation.php')
        || is_page_template('template-donation.php');

    if (has_block('acf/donation-widget') || $is_donation_template) {
        wp_enqueue_script(
            'donation-widget',
            get_template_directory_uri() . '/' . WMDE_BB_BLOCKS_DIR . '/donation-widget/donation-widget.js',
            [],
            false,
            [
                'in_footer' => true,
                'strategy' => 'defer',
            ]
        );
    }
});
