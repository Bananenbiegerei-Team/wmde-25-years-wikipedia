<?php

/* ACF BLOCK: Donation Widget
 * A real <form method="get"> to spenden.wikimedia.de/donation/new — the browser builds the
 * query string natively from each input's name/value on submit, so there's no
 * JS URL-building. donation-widget.js only keeps the preset-amount radios
 * and the custom-amount field mutually exclusive. The custom field has no
 * `name` until submit, so a blank Wunschbetrag cannot send a second amount=.
 *
 * NOTE: unlike the original per-button design, this form never asks for a
 * payment type (PPL/CC/SEPA) — the real spenden.wikimedia.de widget doesn't
 * either, it's presumably chosen on their own next page. So there's no `ap=`
 * param here at all, and no more unverified ap-value mapping to worry about.
 * The `amount=` param is in cents, but the UI is euro-denominated. Preset
 * button values are baked to cents in markup; the custom-amount field is
 * converted from euros to cents by JS right before submit (see
 * donation-widget.js).
 */

if (!function_exists('bb_render_donation_widget')) {
    function bb_render_donation_widget($is_editor_preview = false) {
        $block_title_own = get_field('block_title');
        $background_image_own = get_field('backround_image');

        $block_title = $block_title_own ?: get_field('donation_widget_default_title', 'option');
        $background_image_id = $background_image_own ?: get_field('donation_widget_default_image', 'option');
        $background_image_url = $background_image_id ? wp_get_attachment_image_url($background_image_id, 'large') : '';
        $donation_amounts = [5, 15, 50];

        if ($is_editor_preview) {
            $options_default_label = __('Options-Standard', BB_TEXT_DOMAIN);
            ?>
<div class="p-6 mb-5 bg-red-200 border bb-donation-widget-block-admin lg:mb-10 rounded-2xl">
    <p class="mb-2 text-lg font-bold"><?php _e('Wikimedia Donation Widget', BB_TEXT_DOMAIN); ?></p>
    <p class="mb-3">
        <?php _e('Zeigt im Frontend das echte Spendenformular. Titel, Beschreibung und Hintergrundbild kommen standardmäßig aus den Theme Options und können hier im Block überschrieben werden.', BB_TEXT_DOMAIN); ?>
    </p>
    <ul class="space-y-1">
        <li>
            <strong><?php _e('Titel', BB_TEXT_DOMAIN); ?>:</strong>
            <?= esc_html($block_title ?: '—') ?>
            <?php if (!$block_title_own): ?><em
                class="text-gray-500">(<?= esc_html($options_default_label) ?>)</em><?php endif; ?>
        </li>
        <li>
            <strong><?php _e('Hintergrundbild', BB_TEXT_DOMAIN); ?>:</strong>
            <?= $background_image_id ? esc_html__('gesetzt', BB_TEXT_DOMAIN) : '—' ?>
            <?php if (!$background_image_own): ?><em
                class="text-gray-500">(<?= esc_html($options_default_label) ?>)</em><?php endif; ?>
        </li>
    </ul>
</div>
<?php
            return;
        }
        ?>

<div class="relative mb-5 overflow-hidden md:py-12 md:px-6 bb-donation-widget-block lg:mb-10">
    <?php if ($background_image_url): ?>
    <img src="<?= esc_url($background_image_url) ?>" alt="" role="presentation" aria-hidden="true"
        class="absolute inset-0 hidden object-cover w-full h-full md:block">
    <?php endif; ?>
    <div class="relative container">
        <div class="max-w-xl p-3 md:pt-6 md:pb-10 md:px-10 bg-red-50 rounded-2xl">

            <?php if ($block_title): ?>
            <h2 class="mb-4 text-3xl md:text-5xl"><?= esc_html($block_title) ?></h2>
            <?php endif; ?>

            <?php $donation_widget_context = 'block'; ?>
            <?php include __DIR__ . '/donation-widget-form.php'; ?>
        </div>
    </div>

</div>
<?php
    }
}
bb_render_donation_widget(isset($is_preview) ? $is_preview : false);