<?php
$donation_event_label = ($donation_widget_context ?? 'block') === 'page_header'
    ? 'Spenden Formular – Page Header'
    : 'Spenden Formular – Block';
?>
<form action="https://spenden.wikimedia.de/donation/new" method="get" target="_blank"
    class="font-bold donation-widget-form">
    <input type="hidden" name="piwik_campaign" value="wikimedia_de">
    <input type="hidden" name="piwik_kwd" value="<?php echo esc_attr($donation_event_label); ?>">
    <fieldset class="p-0 m-0 mb-5 border-0">
        <legend class="p-0 mb-2 font-bold"><?php _e('Wie häufig möchten Sie spenden?', BB_TEXT_DOMAIN); ?>
        </legend>
        <div x-data="{ interval: '0' }"
            class="relative flex h-[47px] flex-row border border-gray-400 rounded-lg shadow-[inset_0_2px_4px_0_rgba(0,0,0,0.15)] donation-widget-interval">
            <div class="absolute top-0.5 bottom-0.5 left-0.5 w-[calc((100%-0.25rem)/3)] transition-transform duration-200 ease-out bg-white rounded-md shadow-sm pointer-events-none motion-reduce:transition-none"
                :class="{
                    'translate-x-0': interval === '0',
                    'translate-x-full': interval === '1',
                    'translate-x-[200%]': interval === '12',
                }" aria-hidden="true"></div>

            <label
                class="relative z-10 flex items-center justify-center flex-1 h-full gap-2 px-3 rounded-md cursor-pointer">
                <input type="radio" name="interval" value="0" x-model="interval" checked
                    class="sr-only peer">
                <span
                    class="rounded peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300 peer-focus-visible:ring-offset-2"><?php _e('Einmalig', BB_TEXT_DOMAIN); ?></span>
            </label>
            <label
                class="relative z-10 flex items-center justify-center flex-1 h-full gap-2 px-3 rounded-md cursor-pointer">
                <input type="radio" name="interval" value="1" x-model="interval" class="sr-only peer">
                <span
                    class="rounded peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300 peer-focus-visible:ring-offset-2"><?php _e('Monatlich', BB_TEXT_DOMAIN); ?></span>
            </label>
            <label
                class="relative z-10 flex items-center justify-center flex-1 h-full gap-2 px-3 rounded-md cursor-pointer">
                <input type="radio" name="interval" value="12" x-model="interval" class="sr-only peer">
                <span
                    class="rounded peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300 peer-focus-visible:ring-offset-2"><?php _e('Jährlich', BB_TEXT_DOMAIN); ?></span>
            </label>
        </div>
    </fieldset>

    <fieldset class="p-0 m-0 mb-5 border-0">
        <legend class="p-0 mb-2 font-bold"><?php _e('Wieviel möchten Sie spenden?', BB_TEXT_DOMAIN); ?>
        </legend>
        <div class="items-end gap-2 mb-2 space-y-2 lg:flex donation-widget-amounts md:space-y-0">
            <div class="flex flex-1 gap-2">
                <?php foreach ($donation_amounts as $i => $amount): ?>
            <div class="flex-1">
                <label
                    class="flex items-center h-[47px] gap-2 px-3 bg-white border border-gray-400 rounded-lg cursor-pointer">
                    <input type="radio" name="amount" value="<?= esc_attr($amount * 100) ?>"
                        <?= $i === 0 ? 'checked' : '' ?> class="text-primary">
                    <?= esc_html($amount) ?> €
                </label>
            </div>
            <?php endforeach; ?>
            </div>
            <label class="relative gap-2 shrink">
                <div class="relative top-auto left-auto w-full mt-2 font-normal lg:left-0 lg:absolute lg:-top-8 lg:mt-0 lg:w-auto">
                    <?php _e('Wunschbetrag', BB_TEXT_DOMAIN); ?>
                </div>
                <input type="number" min="1" step="1"
                    class="px-3 h-[47px] placeholder-gray-700 border border-gray-400 rounded-lg donation-widget-custom-amount w-full lg:w-auto"
                    placeholder="<?php esc_attr_e('z. B. 10 €', BB_TEXT_DOMAIN); ?>">
            </label>
        </div>
    </fieldset>

    <button type="submit" class="matomo-track px-6 btn btn-primary btn-xxl btn-error"
        data-event-label="<?= esc_attr($donation_event_label) ?>">
        <span class="w-full text-center md:w-auto"><?php _e('Spenden', BB_TEXT_DOMAIN); ?></span>
    </button>
</form>
