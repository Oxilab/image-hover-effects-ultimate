<?php

namespace OXI_IMAGE_HOVER_PLUGINS\Includes\Admin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Brands the Freemius Affiliation page (the Flipbox design in the plugin's colours).
 *
 * Same approach as the Account page: Freemius' "/forms/affiliation.php"
 * filter wraps its template with the plugin header, a hero and a
 * "How it works" card, and assets/backend/css/affiliation.css restyles the
 * template inside that wrapper. The SDK is not edited, so its application
 * form and its submit keep working as shipped.
 *
 * @since 9.12.4
 */
class Affiliation {

    public function __construct() {
        if ( ! function_exists( 'oxilab_iheu_v' ) ) {
            return;
        }
        oxilab_iheu_v()->add_filter( '/forms/affiliation.php', [ $this, 'wrap' ] );
    }

    /**
     * Wrap the Freemius affiliation template.
     *
     * @param string $html Rendered Freemius template.
     * @return string
     */
    public function wrap( $html ) {
        $fs        = oxilab_iheu_v();
        $terms     = $fs->get_affiliate_terms();
        $affiliate = $fs->get_affiliate();

        // Freemius formats it, for example "20%" or "$20".
        $commission = is_object( $terms ) ? $terms->get_formatted_commission() : '';
        $is_active  = is_object( $affiliate ) && $affiliate->is_active();

        ob_start();
        // The plugin's header menu, same as on the other plugin pages.
        apply_filters( 'oxi-image-hover-plugin/admin_menu', true ); // phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores -- the plugin's existing header menu hook, used by every plugin page.
        ?>
        <div class="oxi-iheu-settings oxi-iheu-account oxi-iheu-affiliation">
            <header class="oxi-iheu-set-hero">
                <img class="oxi-iheu-set-hero-logo" src="<?php echo esc_url( OXI_IMAGE_HOVER_URL . 'image/logo.png' ); ?>" alt="" width="52" height="52">
                <div class="oxi-iheu-set-hero-text">
                    <h1 class="oxi-iheu-set-title"><?php esc_html_e( 'Affiliate Program', 'image-hover-effects-ultimate' ); ?></h1>
                    <p class="oxi-iheu-set-subtitle">
                        <?php
                        if ( '' !== $commission ) {
                            /* translators: %s: commission, for example 20% */
                            echo esc_html( sprintf( __( 'Recommend Image Hover Effects and earn %s commission on every sale you refer.', 'image-hover-effects-ultimate' ), $commission ) );
                        } else {
                            esc_html_e( 'Recommend Image Hover Effects and earn a commission on every sale you refer.', 'image-hover-effects-ultimate' );
                        }
                        ?>
                    </p>
                </div>
                <?php if ( '' !== $commission ) : ?>
                    <div class="oxi-iheu-aff-rate">
                        <span class="oxi-iheu-aff-rate-value"><?php echo esc_html( $commission ); ?></span>
                        <span class="oxi-iheu-aff-rate-label"><?php esc_html_e( 'commission', 'image-hover-effects-ultimate' ); ?></span>
                    </div>
                <?php endif; ?>
            </header>
            <hr class="wp-header-end">
            <div class="oxi-iheu-aff-layout">
                <div class="oxi-iheu-aff-main">
        <?php
        $before = ob_get_clean();

        ob_start();
        ?>
                </div>
                <aside class="oxi-iheu-aff-aside">
                    <div class="oxi-iheu-aff-card">
                        <h2 class="oxi-iheu-aff-card-title"><?php esc_html_e( 'How it works', 'image-hover-effects-ultimate' ); ?></h2>
                        <ol class="oxi-iheu-aff-steps">
                            <li>
                                <strong><?php esc_html_e( 'Apply', 'image-hover-effects-ultimate' ); ?></strong>
                                <span><?php esc_html_e( 'Fill in the short application form and accept the program terms.', 'image-hover-effects-ultimate' ); ?></span>
                            </li>
                            <li>
                                <strong><?php esc_html_e( 'Get approved', 'image-hover-effects-ultimate' ); ?></strong>
                                <span><?php esc_html_e( 'We review every application and reply within 14 days.', 'image-hover-effects-ultimate' ); ?></span>
                            </li>
                            <li>
                                <strong><?php esc_html_e( 'Share and earn', 'image-hover-effects-ultimate' ); ?></strong>
                                <span><?php esc_html_e( 'Get your referral link from the affiliate area. Commissions are paid monthly in USD via PayPal.', 'image-hover-effects-ultimate' ); ?></span>
                            </li>
                        </ol>
                        <?php if ( $is_active ) : ?>
                            <a class="oxi-iheu-set-btn is-primary" href="https://users.freemius.com/login" target="_blank" rel="noopener">
                                <span class="dashicons dashicons-external" aria-hidden="true"></span><?php esc_html_e( 'Open affiliate area', 'image-hover-effects-ultimate' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </div>
        <?php
        return $before . $html . ob_get_clean();
    }
}
