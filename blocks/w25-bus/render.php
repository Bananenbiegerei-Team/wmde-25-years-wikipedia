<?php
/**
 * W25 Bus Block Template
 *
 * @param array $block The block settings and attributes.
 * @param string $content The block inner HTML (empty).
 * @param bool $is_preview True during AJAX preview.
 * @param (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'w25-bus-' . $block['id'];
if (!empty($block['anchor'])) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'w25-bus';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}

// Load values from ACF fields
$headline = get_field('headline');
$text = get_field('text');
$cta = get_field('cta');
$bus_caption = get_field('bus_caption');
?>
<div id="<?php echo esc_attr($id); ?>" class="overflow-hidden relative <?php echo esc_attr($className); ?>">
    <div class="relative bg-secondary-light">
        <div class="container relative py-8 lg:py-16">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="order-1 lg:order-2 lg:col-span-6">
                    <div class="rounded-xl overflow-hidden">
                    <?php
                    // Include (not get_template_part) so the YouTube template
                    // receives this block's $block variable.
                    include get_template_directory() . '/blocks/w25-bus/video.php';
                    ?>
                    </div>
                </div>
                <div class="order-2 space-y-4 lg:order-1 lg:col-span-6">
                    <?php if ($headline): ?>
                    <h2
                        class="text-2xl lg:text-3xl xl:text-4xl">
                        <?php echo esc_html($headline); ?>
                    </h2>
                    <?php endif; ?>

                    <?php if ($text): ?>
                    <div class="max-w-2xl mb-0 text-xl leading-tight lg:text-2xl font-headings bg-secondary-light">
                        <?php echo nl2br(esc_html($text)); ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($cta): ?>
                        <a href="<?php echo esc_url($cta['url']); ?>" class="btn btn-outline"
                            <?php if ($cta['target']): ?>target="<?php echo esc_attr($cta['target']); ?>"
                            <?php endif; ?>>
                            <?php echo esc_html($cta['title']); ?>
                        </a>
                    <?php endif; ?>
                    <?php if (have_rows('social_media')): ?>
                <?php if ( get_field('social_media_headline') ) : ?>
                <div>
                <h3 class="my-4 text-xl leading-tight xl:text-2xl">
                    <?php echo get_field('social_media_headline'); ?>
                </h3>
                <?php endif; ?>
                <ul class="flex items-center w-full list-none lg:pb-12">
                    <?php while (have_rows('social_media')): the_row();
                        $icon = get_sub_field('icon');
                        $link = get_sub_field('link');
                        if ($icon && $link):
                    ?>
                    <li>
                        <a class="btn btn-ghost btn-sm social-icon-link" href="<?php echo esc_url($link); ?>" target="_blank"
                            rel="noopener noreferrer"
                            onclick="window._paq && window._paq.push(['trackEvent','CTA','Klick','<?php echo esc_url($link); ?>',1])"
                            >
                            <?php
                            $attr = [
                                'class' => 'h-8 w-auto'
                            ];
                            echo wp_get_attachment_image($icon, 'full', false, $attr);
                            ?>
                        </a>
                    </li>
                    <?php
                        endif;
                    endwhile; ?>
                </ul>
                <?php endif; ?>
                </div>
            </div>
            <?php if ($bus_caption): ?>
            <p class="pt-8 text-sm"><?php echo esc_html($bus_caption); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>