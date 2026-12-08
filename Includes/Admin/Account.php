<?php

namespace OXI_IMAGE_HOVER_PLUGINS\Includes\Admin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Brands the Freemius Account page, and keeps the quiet pages free of admin notices.
 *
 * Freemius renders this page from its own template, so nothing in the SDK
 * is edited. Its "templates/account.php" filter (meant for wrapping the
 * template) adds the plugin header and a scoping wrapper, and
 * assets/backend/css/account.css restyles the page inside that wrapper.
 *
 * @since 9.12.0
 */
class Account {

    /**
     * Plugin pages that show no admin notices at all (the Flipbox rule, 9.12.4).
     *
     * @since 9.12.4
     */
    const NO_NOTICE_PAGES = [
        'oxi-image-hover-ultimate-account',
        'oxi-image-hover-ultimate-affiliation',
        'oxi-image-hover-ultimate-settings',
        'image-hover-ultimate-getting-started',
    ];

    public function __construct() {
        if ( ! function_exists( 'oxilab_iheu_v' ) ) {
            return;
        }
        $fs = oxilab_iheu_v();
        // The page only has one tab, so the tab bar adds nothing.
        $fs->add_filter( 'hide_account_tabs', '__return_true' );
        $fs->add_filter( 'templates/account.php', [ $this, 'wrap' ] );
        add_filter( 'admin_body_class', [ $this, 'body_class' ] );
        // Runs just before WordPress prints admin notices.
        add_action( 'in_admin_header', [ $this, 'hide_notices' ], 1000 );
    }

    /**
     * The admin page that is open, from ?page=.
     *
     * @since 9.12.4
     * @return string
     */
    public static function current_page() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads which admin page is open.
        return isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
    }

    /**
     * Whether the open page shows no admin notices: Account, Affiliation, Settings, Getting Started, and the
     * editor (?effects=<type>&styleid=<id>, which shares the Image Hover page slug).
     *
     * @since 9.12.4
     * @return bool
     */
    public static function is_quiet_page() {
        $page = self::current_page();
        if ( in_array( $page, self::NO_NOTICE_PAGES, true ) ) {
            return true;
        }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads which admin page is open.
        return 'oxi-image-hover-ultimate' === $page && ! empty( $_GET['effects'] ) && ! empty( $_GET['styleid'] );
    }

    /**
     * No admin notices on Account, Affiliation, Settings, Getting Started and the editor: other plugins' banners
     * and nags (and Freemius' own) only crowd these pages. Same rule as Flipbox 3.1.2.
     *
     * @since 9.12.4
     * @return void
     */
    public function hide_notices() {
        if ( ! self::is_quiet_page() ) {
            return;
        }
        remove_all_actions( 'admin_notices' );
        remove_all_actions( 'all_admin_notices' );
        remove_all_actions( 'user_admin_notices' );
        remove_all_actions( 'network_admin_notices' );
    }

    /**
     * Mark the pages that load admin-menu.css (Account, Getting Started) so
     * it can make the plugin header full width there.
     *
     * @param string $classes Admin body classes.
     * @return string
     */
    public function body_class( $classes ) {
        $pages = [ 'oxi-image-hover-ultimate-account', 'oxi-image-hover-ultimate-affiliation', 'image-hover-ultimate-getting-started' ];
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( in_array( self::current_page(), $pages, true ) ) {
            $classes .= ' oxi-iheu-menu-page';
        }
        // notices.css hides any notice these pages still get some other way.
        if ( self::is_quiet_page() ) {
            $classes .= ' oxi-iheu-no-notices';
        }
        return $classes;
    }

    /**
     * Wrap the Freemius account template.
     *
     * @param string $html Rendered Freemius template.
     * @return string
     */
    public function wrap( $html ) {
        ob_start();
        // The plugin's header menu, same as on the other plugin pages.
        apply_filters( 'oxi-image-hover-plugin/admin_menu', true );

        // account.css shows this label after the version number, as a CSS
        // string, so it needs CSS string escaping before HTML escaping.
        $is_premium = apply_filters( 'oxi-image-hover-plugin-version', false ) != false;
        $label      = '"' . addcslashes( __( 'Premium version', 'image-hover-effects-ultimate' ), '"\\' ) . '"';
        ?>
        <div class="oxi-iheu-settings oxi-iheu-account<?php echo $is_premium ? ' is-premium' : ''; ?>" style="<?php echo esc_attr( '--iheu-premium-label: ' . $label ); ?>">
            <header class="oxi-iheu-set-hero">
                <img class="oxi-iheu-set-hero-logo" src="<?php echo esc_url( OXI_IMAGE_HOVER_URL . 'image/logo.png' ); ?>" alt="" width="52" height="52">
                <div class="oxi-iheu-set-hero-text">
                    <h1 class="oxi-iheu-set-title"><?php esc_html_e( 'Account', 'image-hover-effects-ultimate' ); ?></h1>
                    <p class="oxi-iheu-set-subtitle"><?php esc_html_e( 'Your Image Hover Effects license, billing details and invoices.', 'image-hover-effects-ultimate' ); ?></p>
                </div>
                <a class="oxi-iheu-set-btn is-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=oxi-image-hover-ultimate-settings' ) ); ?>">
                    <span class="dashicons dashicons-admin-generic" aria-hidden="true"></span><?php esc_html_e( 'Settings', 'image-hover-effects-ultimate' ); ?>
                </a>
            </header>
            <hr class="wp-header-end">
        <?php
        return ob_get_clean() . $html . '</div>';
    }
}
