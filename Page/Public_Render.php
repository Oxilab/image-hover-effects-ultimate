<?php

namespace OXI_IMAGE_HOVER_PLUGINS\Page;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Description of Public
 *
 * @author $biplob018
 */
class Public_Render {


    /**
     * Current Elements id
     *
     * @since 9.3.0
     */
    public $oxiid;

    /**
     * Current Elements Style Data
     *
     * @since 9.3.0
     */
    public $style = [];

    /**
     * Current Elements Style Full
     *
     * @since 9.3.0
     */
    public $dbdata = [];

    /**
     * Current Elements multiple list data
     *
     * @since 9.3.0
     */
    public $child = [];

    /**
     * Current Elements Global CSS Data
     *
     * @since 9.3.0
     */
    public $CSSDATA = [];

    /**
     * Current Elements Global CSS Data
     *
     * @since 9.3.0
     */
    public $inline_css;

    /**
     * Current Elements Global JS Handle
     *
     * @since 9.3.0
     */
    public $JSHANDLE = 'oxi-image-hover';

    /**
     * Current Elements Global DATA WRAPPER
     *
     * @since 9.3.0
     */
    public $WRAPPER;

    /**
     * Current Elements Admin Control
     *
     * @since 9.3.0
     */
    public $admin;

    /**
     * load constructor
     *
     * @since 9.3.0
     */

    /**
     * Define $wpdb
     *
     * @since 9.3.0
     */
    public $wpdb;

    /**
     * Database Parent Table
     *
     * @since 9.3.0
     */
    public $parent_table;

    /**
     * Database Import Table
     *
     * @since 9.3.0
     */
    public $import_table;

    /**
     * Database Import Table
     *
     * @since 9.3.0
     */
    public $child_table;
    public $dynamicPost;
    public $dynamicCarousel;
    public $dynamicLoad;

    /**
     * CSS collected after wp_head has fired, output in wp_footer
     */
    public static $pending_late_css = [];

    /**
     * Module CSS URLs to inject as <link> elements for Elementor editor/preview via wp_footer
     */
    public static $pending_editor_links = [];

    /**
     * load css and js hooks
     *
     * @since 9.3.0
     */
    public function hooks() {
        $is_elementor_edit = class_exists( '\\Elementor\\Plugin' )
            && isset( \Elementor\Plugin::$instance )
            && isset( \Elementor\Plugin::$instance->editor )
            && \Elementor\Plugin::$instance->editor->is_edit_mode();

        $is_elementor_preview = class_exists( '\\Elementor\\Plugin' )
            && isset( \Elementor\Plugin::$instance )
            && isset( \Elementor\Plugin::$instance->preview )
            && method_exists( \Elementor\Plugin::$instance->preview, 'is_preview_mode' )
            && \Elementor\Plugin::$instance->preview->is_preview_mode();

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $is_elementor_ajax = wp_doing_ajax()
            && class_exists( '\\Elementor\\Plugin' )
            && ! empty( $_REQUEST['action'] )
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            && in_array( $_REQUEST['action'], [ 'elementor_ajax', 'elementor_render_widget' ], true );

        // In ANY Elementor context (editor page load, preview iframe, AJAX
        // widget re-render) the module-specific CSS/JS enqueued by public_css()
        // and public_jquery() may not be output by WordPress — either because
        // wp_head already fired (full page) or because wp_footer never fires
        // (AJAX). We snapshot the queue, diff it, and echo raw <link>/<script>
        // tags directly so they are always present in the rendered output.
        $is_elementor_context = $is_elementor_ajax || $is_elementor_edit || $is_elementor_preview;
        $is_direct_output = $is_elementor_context || is_admin();

        if ( $is_direct_output ) {
            $styles_before  = wp_styles()->queue;
            $scripts_before = wp_scripts()->queue;
        }

        $this->public_frontend_loader();
        $this->public_jquery();
        $this->public_css();
        $this->render();

        // The style's Google Fonts are queued here, before the direct output below, so an Elementor canvas render
        // (AJAX, no wp_footer) prints their links too; before, the canvas showed a fallback font.
        $admin_css = ( null === $this->CSSDATA || '' === $this->CSSDATA ) && 'admin' === $this->admin;
        if ( ! $admin_css ) {
            $fonts = isset( $this->dbdata['font_family'] ) && '' !== $this->dbdata['font_family'] ? $this->dbdata['font_family'] : '[]';
            $this->font_familly_validation( json_decode( $fonts, true ) );
        }

        // Output any newly-enqueued CSS/JS files as direct <link>/<script> tags.
        if ( $is_direct_output ) {
            $new_styles  = array_diff( wp_styles()->queue, $styles_before );
            $new_scripts = array_diff( wp_scripts()->queue, $scripts_before );

            foreach ( $new_styles as $handle ) {
                $obj = wp_styles()->registered[ $handle ] ?? null;
                if ( $obj && ! empty( $obj->src ) ) {
                    $src = $obj->src;
                    $ver = $obj->ver ? $obj->ver : '';
                    if ( $ver ) {
                        $src = add_query_arg( 'ver', $ver, $src );
                    }
                    echo '<link rel="stylesheet" id="' . esc_attr( $handle ) . '-css" href="' . esc_url( $src ) . '" media="all" />';
                }
            }

            foreach ( $new_scripts as $handle ) {
                $obj = wp_scripts()->registered[ $handle ] ?? null;
                if ( $obj && ! empty( $obj->src ) ) {
                    $src = $obj->src;
                    $ver = $obj->ver ? $obj->ver : '';
                    if ( $ver ) {
                        $src = add_query_arg( 'ver', $ver, $src );
                    }
                    echo '<script src="' . esc_url( $src ) . '" id="' . esc_attr( $handle ) . '-js"></script>';
                }
            }
        }

        $inlinecss = $this->inline_public_css() . $this->inline_css . $this->style['image-hover-custom-css'];
        $inlinejs   = $this->inline_public_jquery();

        if ( $admin_css ) {
            $name  = explode( '-', $this->dbdata['style_name'] );
            $cls   = '\OXI_IMAGE_HOVER_PLUGINS\Modules\\' . ucfirst( $name[0] ) . '\Admin\\Effects' . ( isset( $name[1] ) ? $name[1] : '' );
            if ( class_exists( $cls ) ) {
                $CLASS = new $cls( 'admin' );
                $inlinecss .= $CLASS->inline_template_css_render( $this->style );
            }
        } else {
            $inlinecss .= $this->CSSDATA;
        }

        if ( ! empty( $inlinejs ) ) {
            if ( $this->admin === 'admin' || $this->admin === 'web' || true === $this->dynamicLoad ) {
                $jquery = '(function ($) { setTimeout(function () {' . $inlinejs . '}, 2000); })(jQuery);';
            } else {
                $jquery = '(function ($) { setTimeout(function () {' . $inlinejs . '}, 500); })(jQuery);';
            }

            if ( $is_direct_output ) {
                echo '<script>' . $jquery . '</script>';
            } else {
                wp_add_inline_script( $this->JSHANDLE, $jquery );
            }
        }

        if ( ! empty( $inlinecss ) ) {
            $css = self::safe_css( html_entity_decode( str_replace( '<br>', '', str_replace( '&nbsp;', ' ', $inlinecss ) ) ) );

            if ( $is_direct_output ) {
                echo '<style id="oxi-iheu-inline-css-' . esc_attr( $this->oxiid ) . '">' . $css . '</style>';
            } elseif ( $this->admin === 'admin' ) {
                wp_add_inline_style( 'oxi-image-hover', $css );
            } else {
                self::$pending_late_css[] = [ 'css' => $css ];
            }
        }
    }
    /**
     * load current element render since 9.3.0
     *
     * @since 9.3.0
     */
    public function render() {
        if ( $this->admin == 'request' ) :
            $this->default_render( $this->style, $this->child, $this->admin );
        else :
			?>
            <div class="oxi-addons-container noLightbox <?php echo esc_attr( $this->WRAPPER ); ?> <?php echo esc_attr( get_option( 'oxi_addons_custom_parent_class' ) ); ?>" id="<?php echo esc_attr( $this->WRAPPER ); ?>">
                <div class="oxi-addons-row">
                    <?php
                    $this->default_render( $this->style, $this->child, $this->admin );
                    ?>
                </div>
            </div>
			<?php
        endif;
    }

	/**
		* front end loader css and js
		*
		* @since 9.3.0
		*/
    public function public_frontend_loader() {
        wp_enqueue_script( 'jquery' );
        wp_enqueue_style( 'oxi-animation', OXI_IMAGE_HOVER_URL . 'assets/frontend/css/animation.css', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        wp_enqueue_style( 'oxi-image-hover', OXI_IMAGE_HOVER_URL . 'assets/frontend/css/style.css', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        
        // Prepare dependencies for oxi-image-hover script
        $animation_dependencies = array( 'jquery' );
        
        if ( get_option( 'oxi_addons_way_points' ) != 'no' ) {
            wp_enqueue_script( 'waypoints.min', OXI_IMAGE_HOVER_URL . 'assets/frontend/js/waypoints.min.js', array( 'jquery' ), OXI_IMAGE_HOVER_PLUGIN_VERSION, true );
            $animation_dependencies[] = 'waypoints.min';
        }
        
        $touch = get_option( 'image_hover_ultimate_mobile_device_key' );
        if ( $touch != 'normal' ) {
            wp_enqueue_script( 'oxi-image-hover-touch', OXI_IMAGE_HOVER_URL . 'assets/frontend/js/touch.js', array( 'jquery' ), OXI_IMAGE_HOVER_PLUGIN_VERSION, true );
        }
        
        wp_enqueue_script( 'oxi-image-hover', OXI_IMAGE_HOVER_URL . 'assets/frontend/js/oxi-jquery.js', $animation_dependencies, OXI_IMAGE_HOVER_PLUGIN_VERSION, true );
    }

    public function oxi_addons_admin_edit_delete_clone( $param ) {
        ?>
        <div class="oxi-addons-admin-absulote">
            <div class="oxi-addons-admin-absulate-edit">
                <button class="btn btn-primary shortcode-addons-template-item-edit" type="button" value="<?php echo esc_attr( $param ); ?>" title="Edit">Edit</button>
            </div>
            <div class="oxi-addons-admin-absulate-clone">
                <button class="btn btn-secondary shortcode-addons-template-item-clone" type="button" value="<?php echo esc_attr( $param ); ?>" title="Clone">Clone</button>
            </div>
            <div class="oxi-addons-admin-absulate-delete">
                <button class="btn btn-danger shortcode-addons-template-item-delete" type="submit" value="<?php echo esc_attr( $param ); ?>" title="Delete">Delete</button>
            </div>
        </div>
		<?php
    }

    /**
     * A saved setting as a number, for the values a layout calculates with.
     *
     * PHP 8 stops with a fatal TypeError when it calculates with an empty or text value (PHP 7 only warned and used
     * 0), so one cleared number field ended the whole page right after the gallery. Empty and text values count as 0
     * here, the number PHP 7 used; real numbers give the same result as before.
     *
     * @since 9.12.2
     * @param mixed $value A saved setting.
     * @return float
     */
    public function num( $value ) {
        return is_scalar( $value ) ? (float) $value : 0.0;
    }

    /**
     * Height as a percentage of width, for the item ratio of styles saved before 9.3.0.
     *
     * A width of 0 or empty gives 0 instead of a fatal "Division by zero" on PHP 8.
     *
     * @since 9.12.2
     * @param mixed $height Saved height.
     * @param mixed $width  Saved width.
     * @return float|int
     */
    public function percent( $height, $width ) {
        $width = $this->num( $width );
        return 0.0 === $width ? 0 : $this->num( $height ) / $width * 100;
    }

    /**
     * A saved value as a JavaScript string, quotes included, for the inline scripts of the effects.
     *
     * Quotes, backslashes and line breaks are escaped and < > are written as < >, so a saved value can
     * never end the string or the script tag (CVE-2026-118056). Slashes stay as they are: without < they can't
     * close a tag.
     *
     * @since 9.12.3
     * @param mixed $value Saved value.
     * @return string
     */
    public function js_string( $value ) {
        $json = wp_json_encode( is_scalar( $value ) ? (string) $value : '', JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
        return false === $json ? '""' : $json;
    }

    /**
     * A saved number for the inline scripts of the effects: the value as saved when it is a number, otherwise the
     * fallback, so text can never become code (CVE-2026-118056).
     *
     * @since 9.12.3
     * @param mixed     $value    Saved value.
     * @param int|float $fallback Used when the value is empty or not a number.
     * @return string
     */
    public function js_number( $value, $fallback = 0 ) {
        return is_numeric( $value ) ? trim( (string) $value ) : (string) $fallback;
    }

    /**
     * old empty old render
     *
     * @since 9.3.0
     */
    public function old_render() {
        echo '';
    }

    /**
     * After old_render() converted a pre 9.3 row, render it in the same request (9.12.5).
     *
     * The conversion only writes the row and its items; before, the first view of such a style was empty and the
     * next one showed it. Re-reads the row, and when the conversion gave it a rawdata, loads it like a current row.
     *
     * @return void
     */
    public function render_converted_row() {
        if ( ! is_array( $this->dbdata ) || ! array_key_exists( 'id', $this->dbdata ) || ! $this->wpdb ) {
            return;
        }
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- the table name comes from $wpdb->prefix through esc_sql().
        $fresh = $this->wpdb->get_row( $this->wpdb->prepare( 'SELECT * FROM ' . esc_sql( $this->parent_table ) . ' WHERE id = %d', $this->oxiid ), ARRAY_A );
        if ( ! is_array( $fresh ) || empty( $fresh['rawdata'] ) ) {
            return;
        }
        $this->dbdata = $fresh;
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- the table name comes from $wpdb->prefix through esc_sql().
        $this->child = $this->normalize_child_rawdata( (array) $this->wpdb->get_results( $this->wpdb->prepare( 'SELECT * FROM ' . esc_sql( $this->child_table ) . ' WHERE styleid = %d ORDER BY id ASC', $this->oxiid ), ARRAY_A ) );
        $this->loader();
    }

    /**
     * load public jquery
     *
     * @since 9.3.0
     */
    public function public_jquery() {
        echo '';
    }

    /**
     * load public css
     *
     * @since 9.3.0
     */
    public function public_css() {
        echo '';
    }

    /**
     * load inline public jquery
     *
     * @since 9.3.0
     */
    public function inline_public_jquery() {
        echo '';
    }

    /**
     * load inline public css
     *
     * @since 9.3.0
     */
    public function inline_public_css() {
        echo '';
    }

    /**
     * load default render
     *
     * @since 9.3.0
     */
    public function default_render( $style, $child, $admin ) {
        echo '';
    }

    /**
     * load default render
     *
     * @since 9.3.0
     */
    public function Json_Decode( $rawdata ) {
        return $rawdata != '' ? json_decode( stripcslashes( $rawdata ), true ) : [];
    }

    /**
     * Tolerant decode for stored rawdata JSON.
     *
     * Tries the historical stripslashes() decode first, so every row that
     * rendered before still decodes exactly the same way. Rows that need
     * something else:
     * - plain JSON whose values contain quotes (HTML attributes), which
     *   stripslashes() breaks;
     * - rows saved while wp_kses_post() ran over the whole JSON string and
     *   left attribute quotes unescaped (href="x" inside a JSON string).
     *
     * @param mixed $rawdata Raw JSON string from the database.
     * @return array|null Decoded array, or null if it cannot be recovered.
     */
    public static function decode_rawdata_array( $rawdata ) {
        if ( ! is_string( $rawdata ) || '' === $rawdata ) {
            return null;
        }
        $candidates = [
            stripslashes( $rawdata ),
            $rawdata,
            html_entity_decode( stripslashes( $rawdata ), ENT_QUOTES ),
            self::repair_attribute_quotes( $rawdata ),
        ];
        foreach ( $candidates as $candidate ) {
            $decoded = json_decode( $candidate, true );
            if ( is_array( $decoded ) ) {
                return $decoded;
            }
        }
        return null;
    }

    /**
     * Re-escape bare quotes inside JSON string values.
     *
     * A JSON structural quote always sits next to { [ , : (before) or
     * : , } ] (after). Any other unescaped quote belongs to a value, e.g.
     * an HTML attribute that wp_kses_post() rewrote from href=\"x\" to
     * href="x". Callers must check that the result decodes.
     *
     * @param string $rawdata Broken JSON string.
     * @return string
     */
    public static function repair_attribute_quotes( $rawdata ) {
        return (string) preg_replace( '/(?<![\\\\{\[,:])"(?![:,}\]])/', '\\"', $rawdata );
    }

    /**
     * CSS that can't close the <style> tag it is printed in.
     *
     * Every "</" becomes "<\/": the browser no longer sees an end tag, and inside a CSS string "\/" is
     * just "/", so the CSS keeps its meaning. Used at every point where saved CSS goes into a <style> tag.
     *
     * @since 9.12.4
     *
     * @param mixed $css The CSS.
     * @return string
     */
    public static function safe_css( $css ) {
        return str_replace( '</', '<\\/', (string) $css );
    }

    /**
     * Make each child row decodable by the render modules.
     *
     * Modules decode child rows with json_decode( stripslashes( rawdata ) ).
     * Rows that already decode that way are left untouched. Rows that only
     * decode another way are re-encoded so that stripslashes() returns clean
     * JSON. Rows that cannot be decoded at all are skipped, like the Filter
     * module already does, instead of crashing the page.
     *
     * @param array $child Child rows from the database.
     * @return array
     */
    public function normalize_child_rawdata( array $child ) {
        foreach ( $child as $key => $row ) {
            if ( ! is_array( $row ) || ! isset( $row['rawdata'] ) || ! is_string( $row['rawdata'] ) ) {
                continue;
            }
            if ( is_array( json_decode( stripslashes( $row['rawdata'] ), true ) ) ) {
                continue;
            }
            $decoded = self::decode_rawdata_array( $row['rawdata'] );
            $encoded = is_array( $decoded ) ? wp_json_encode( $decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : false;
            if ( false === $encoded ) {
                unset( $child[ $key ] );
                continue;
            }
            $child[ $key ]['rawdata'] = addslashes( $encoded );
        }
        return $child;
    }

    public function name_converter( $data ) {
        $data = str_replace( '_', ' ', $data );
        $data = str_replace( '-', ' ', $data );
        $data = str_replace( '+', ' ', $data );
        return esc_attr( ucwords( $data ) );
    }

    public function font_familly_validation( $data = [] ) {
        $api = get_option( 'oxi_addons_google_font' );
        if ( $api == 'no' ) :
            return;
        endif;
        foreach ( $data as $value ) {
            wp_enqueue_style( '' . $value . '', 'https://fonts.googleapis.com/css?family=' . $value . '', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        }
    }

    public function font_familly( $data = '' ) {
        $api = get_option( 'oxi_addons_google_font' );
        if ( $api != 'no' ) :
            wp_enqueue_style( '' . $data . '', 'https://fonts.googleapis.com/css?family=' . $data . '', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        endif;
        $data = str_replace( '+', ' ', $data );
        $data = explode( ':', $data );
        return '"' . esc_attr( $data[0] ) . '"';
    }

    public function admin_name_validation( $data ) {
        $data = str_replace( '_', ' ', $data );
        $data = str_replace( '-', ' ', $data );
        $data = str_replace( '+', ' ', $data );
        return esc_attr( ucwords( $data ) );
    }

    public function array_render( $id, $style ) {
        if ( array_key_exists( $id, $style ) ) :
            return $style[ $id ];
        endif;
    }

    public function media_render( $id = '', $style = [] ) {
        $url = '';
        if ( array_key_exists( $id . '-select', $style ) ) :
            if ( $style[ $id . '-select' ] == 'media-library' ) :
                $url = $style[ $id . '-image' ];
            else :
                $url = $style[ $id . '-url' ];
            endif;
            if ( array_key_exists( $id . '-image-alt', $style ) && $style[ $id . '-image-alt' ] != '' ) :
                echo 'src="' . esc_url( $url ) . '" alt="' . esc_html( $style[ $id . '-image-alt' ] ) . '" ';
            else :
                echo 'src="' . esc_url( $url ) . '" ';
            endif;
        endif;
    }

	public function check_media_render( $id, $style ) {

        $url = '';
        if ( array_key_exists( $id . '-select', $style ) ) :
            if ( $style[ $id . '-select' ] == 'media-library' ) :
                $url = $style[ $id . '-image' ];
            else :
                $url = $style[ $id . '-url' ];
            endif;
            if ( ! empty( $url ) ) :
                return true;
            endif;
        endif;
        return false;
    }

    public function media_background_render( $id, $style ) {
        $url = '';
        if ( array_key_exists( $id . '-select', $style ) ) :
            if ( $style[ $id . '-select' ] == 'media-library' ) :
                $url = $style[ $id . '-image' ];
            else :
                $url = $style[ $id . '-url' ];
            endif;
        endif;
        return esc_url( $url );
    }


    public function font_awesome_render( $data ) {
        $fadata = get_option( 'oxi_addons_font_awesome' );
        if ( $fadata != 'no' ) :
            wp_enqueue_style( 'font-awsome.min', OXI_IMAGE_HOVER_URL . 'assets/frontend/css/font-awsome.min.css', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        endif;
        echo '<i class="' . esc_attr( $data ) . ' oxi-icons"></i>';
    }

    public function mob_column_render( $id, $style ) {

        if ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-2' ) :
            return 'oxi-bt-col-sm-6';
        elseif ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-8' ) :
            return 'oxi-bt-col-sm-6';
        elseif ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-1' ) :
            return 'oxi-bt-col-sm-6';
        else :
            return 'oxi-bt-col-sm-12';
        endif;
    }

    public function column_render( $id, $style ) {
        $file = $style[ $id . '-lap' ] . ' ';
        if ( ! array_key_exists( $id . '-tab', $style ) || $style[ $id . '-tab' ] == '' ) :
            $file .= $this->tab_column_render( $id, $style ) . ' ';
        else :
            $file .= $style[ $id . '-tab' ] . ' ';
        endif;
        if ( ! array_key_exists( $id . '-mob', $style ) || $style[ $id . '-mob' ] == '' ) :
            $file .= $this->mob_column_render( $id, $style ) . ' ';
        else :
            $file .= $style[ $id . '-mob' ] . ' ';
        endif;
        echo esc_attr( $file );
    }

	public function tab_column_render( $id, $style ) {
        if ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-8' ) :
            return 'oxi-bt-col-md-3';
        elseif ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-5' ) :
            return 'oxi-bt-col-md-6';
        elseif ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-4' ) :
            return 'oxi-bt-col-md-6';
        elseif ( $style[ $id . '-lap' ] == 'oxi-bt-col-lg-3' ) :
            return 'oxi-bt-col-md-6';
        else :
            return 'oxi-bt-col-md-12';
        endif;
    }

	public function checkurl_render( $id, $style ) {

        if ( array_key_exists( $id . '-url', $style ) && $style[ $id . '-url' ] != '' ) :
            return true;
        endif;
        return false;
    }

	public function url_render( $id, $style ) {

        if ( array_key_exists( $id . '-url', $style ) && $style[ $id . '-url' ] != '' ) :
            echo ' href="' . esc_url( $style[ $id . '-url' ] ) . '"';
            if ( array_key_exists( $id . '-target', $style ) && $style[ $id . '-target' ] != '0' ) :
                echo ' target="_blank"';
            endif;
            if ( array_key_exists( $id . '-follow', $style ) && $style[ $id . '-follow' ] != '0' ) :
                echo ' rel="nofollow"';
            endif;
            if ( array_key_exists( $id . '-id', $style ) && $style[ $id . '-id' ] ) :
                echo ( $style[ $id . '-id' ] != '' ? ' id="' . esc_attr( $style[ $id . '-id' ] ) . '"' : '' );
            endif;
        endif;
    }

    public function background_render( $id, $style, $class ) {
        $backround = '';
        if ( array_key_exists( $id . '-color', $style ) ) :
            $color = $style[ $id . '-color' ];
            if ( array_key_exists( $id . '-img', $style ) && $style[ $id . '-img' ] != '0' ) :
                if ( strpos( strtolower( $color ), 'gradient' ) === false ) :
                    $color = 'linear-gradient(0deg, ' . $color . ' 0%, ' . $color . ' 100%)';
                endif;
                if ( $style[ $id . '-select' ] == 'media-library' ) :
                    $backround .= $class . '{background: ' . $color . ', url(\'' . $style[ $id . '-image' ] . '\') ' . $style[ $id . '-repeat' ] . ' ' . $style[ $id . '-position' ] . ';
                                           background-attachment: ' . $style[ $id . '-attachment' ] . ';
                                           background-size:  ' . $style[ $id . '-size-lap' ] . ';}';
                    $backround .= '@media only screen and (min-width : 669px) and (max-width : 993px){';
                    $backround .= $class . '{background-size:  ' . $style[ $id . '-size-tab' ] . ';}';
                    $backround .= '}';
                    $backround .= '@media only screen and (max-width : 668px){';
                    $backround .= $class . '{background-size:  ' . $style[ $id . '-size-mob' ] . ';}';
                    $backround .= '}';
                else :
                    $backround .= $class . '{background: ' . $color . ', url(\'' . $style[ $id . '-url' ] . '\') ' . $style[ $id . '-repeat' ] . ' ' . $style[ $id . '-position' ] . ';
                                           background-attachment: ' . $style[ $id . '-attachment' ] . ';
                                           background-size:  ' . $style[ $id . '-size-lap' ] . ';}';
                    $backround .= '@media only screen and (min-width : 669px) and (max-width : 993px){';
                    $backround .= $class . '{background-size:  ' . $style[ $id . '-size-tab' ] . ';}';
                    $backround .= '}';
                    $backround .= '@media only screen and (max-width : 668px){';
                    $backround .= $class . '{background-size:  ' . $style[ $id . '-size-mob' ] . ';}';
                    $backround .= '}';
                endif;
            else :
                $backround .= $class . '{background: ' . $color . ';}';
            endif;
        endif;
        return $backround;
    }

	public function animation_render( $id, $style ) {

        if ( array_key_exists( $id . '-type', $style ) && $style[ $id . '-type' ] != '' ) :
            echo 'sa-data-animation="' . esc_attr( $style[ $id . '-type' ] );
            // The Looping switch saves "yes"; " infinite" is a second class, matched by .animated.infinite in animation.css.
            if ( array_key_exists( $id . '-looping', $style ) && 'yes' === $style[ $id . '-looping' ] ) :
                echo ' infinite';
            endif;
            echo '"';
            echo ( array_key_exists( $id . '-offset-size', $style ) ? ' sa-data-animation-offset="' . esc_attr( $style[ $id . '-offset-size' ] ) . '%"' : '' );
            echo ( array_key_exists( $id . '-delay-size', $style ) ? ' sa-data-animation-delay="' . esc_attr( $style[ $id . '-delay-size' ] ) . 'ms"' : '' );
            echo ( array_key_exists( $id . '-duration-size', $style ) ? ' sa-data-animation-duration="' . esc_attr( $style[ $id . '-duration-size' ] ) . 'ms"' : '' );
        endif;
    }

    public function CatStringToClassReplacce( $string, $number = '000' ) {
        $entities = [ 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't' ];
        $replacements = [ '!', '*', "'", '(', ')', ';', ':', '@', '&', '=', '+', '$', ',', '/', '?', '%', '#', '[', ']', ' ' ];
        return 'sa_STCR_' . str_replace( $replacements, $entities, urlencode( $string ) ) . $number;
    }

    public function old_column_render( $d, $type ) {
        if ( $d == 'image-ultimate-responsive-1' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-12';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-12';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-12';
            endif;
        elseif ( $d == 'image-ultimate-responsive-2' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-6';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-6';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-12';
            endif;
        elseif ( $d == 'image-ultimate-responsive-3' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-4';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-6';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-12';
            endif;
        elseif ( $d == 'image-ultimate-responsive-4' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-3';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-6';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-12';
            endif;
        elseif ( $d == 'image-ultimate-responsive-5' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-3';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-6';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-12';
            endif;
        elseif ( $d == 'image-ultimate-responsive-6' ) :
            if ( $type == 'lap' ) :
                return 'oxi-bt-col-lg-2';
            elseif ( $type == 'tab' ) :
                return 'oxi-bt-col-md-3';
            elseif ( $type == 'mob' ) :
                return 'oxi-bt-col-sm-6';
            endif;
        endif;
    }

    public function old_button_alignment_render( $d ) {
        if ( $d == 'float: left;' ) :
            return 'left';
        elseif ( $d == 'margin: 0 auto;' ) :
            return 'center';
        elseif ( $d == 'float: right;' ) :
            return 'right';
        endif;
    }

    public function old_alignment_render( $d ) {
        if ( $d == 'vertical-align: top;text-align: left;' ) :
            return 'image-hover-align-top-top';
        elseif ( $d == 'vertical-align: top;text-align: center;' ) :
            return 'image-hover-align-top-center';
        elseif ( $d == 'vertical-align: top;text-align: right;' ) :
            return 'image-hover-align-top-right';
        elseif ( $d == 'vertical-align: middle;text-align: left;' ) :
            return 'image-hover-align-center-left';
        elseif ( $d == 'vertical-align: middle;text-align: center;' ) :
            return 'image-hover-align-center-center';
        elseif ( $d == 'vertical-align: middle;text-align: right;' ) :
            return 'image-hover-align-center-right';
        elseif ( $d == 'vertical-align: bottom;text-align: left;' ) :
            return 'image-hover-align-bottom-left';
        elseif ( $d == 'vertical-align: bottom;text-align: center;' ) :
            return 'image-hover-align-bottom-center';
        elseif ( $d == 'vertical-align: bottom;text-align: right;' ) :
            return 'image-hover-align-bottom-right';
        endif;
    }

    public function __construct( array $dbdata = [], array $child = [], $admin = 'user' ) {
        if ( count( $dbdata ) > 0 ) :
            global $wpdb;
            $this->dbdata = $dbdata;
            $this->admin = $admin;
            $this->wpdb = $wpdb;
            $this->parent_table = $this->wpdb->prefix . 'image_hover_ultimate_style';
            $this->child_table = $this->wpdb->prefix . 'image_hover_ultimate_list';

            if ( array_key_exists( 'id', $this->dbdata ) ) :
                $this->oxiid = (int) $this->dbdata['id'];
            else :
                $this->oxiid = wp_rand( 100000, 200000 );
            endif;
            if ( ! empty( $dbdata['rawdata'] ) ) :
                $this->child = $this->normalize_child_rawdata( $child );
                $this->loader();
            else :
                // A pre 9.3 row: the style is a "|" string in css and each item sits in the columns of its row, with
                // an empty rawdata. old_render() of the module converts both from those columns and writes the row
                // and its items in the current shape, so the items must reach it as they are (9.12.5: before, the
                // normaliser dropped every item with an empty rawdata first, and such a style lost all its items).
                $this->child = $child;
                $this->old_loader();
                $this->render_converted_row();
            endif;
        endif;
    }
    public function allowed_html_sanitize( $rawdata ) {
        $allowed_tags = [
            'a' => [
                'class' => [],
                'href' => [],
                'rel' => [],
                'title' => [],
            ],
            'abbr' => [
                'title' => [],
            ],
            'b' => [],
            'br' => [],
            'blockquote' => [
                'cite' => [],
            ],
            'cite' => [
                'title' => [],
            ],
            'code' => [],
            'del' => [
                'datetime' => [],
                'title' => [],
            ],
            'dd' => [],
            'div' => [
                'class' => [],
                'title' => [],
                'style' => [],
                'id' => [],
            ],
            'table' => [
                'class' => [],
                'id' => [],
                'style' => [],
            ],
            'button' => [
                'class' => [],
                'type' => [],
                'value' => [],
            ],
            'thead' => [],
            'tbody' => [],
            'tr' => [],
            'td' => [],
            'dt' => [],
            'em' => [],
            'h1' => [],
            'h2' => [],
            'h3' => [],
            'h4' => [],
            'h5' => [],
            'h6' => [],
            'i' => [
                'class' => [],
            ],
            'img' => [
                'alt' => [],
                'class' => [],
                'height' => [],
                'src' => [],
                'width' => [],
            ],
            'li' => [
                'class' => [],
                'id' => [],
            ],
            'ol' => [
                'class' => [],
            ],
            'p' => [
                'class' => [],
            ],
            'q' => [
                'cite' => [],
                'title' => [],
            ],
            'span' => [
                'class' => [],
                'title' => [],
                'style' => [],
            ],
            'strike' => [],
            'strong' => [],
            'ul' => [
                'class' => [],
            ],
        ];

        echo wp_kses( (string) $rawdata, $allowed_tags );
    }

    public function text_render( $data ) {
        $text = str_replace(
            'spTac',
            '&nbsp;',
            str_replace( 'spBac', '<br>', html_entity_decode( (string) $data ) )
        );
        
        $safe_text = wp_kses_post( $text );
        echo do_shortcode( $safe_text );
    }

    public function return_text( $data ) {
        $text = str_replace(
            'spTac',
            '&nbsp;',
            str_replace( 'spBac', '<br>', html_entity_decode( (string) $data ) )
        );
        
        $safe_text = wp_kses_post( $text );
        return do_shortcode( $safe_text );
    }

    public function custom_font_awesome_render( $data ) {
        $fadata = get_option( 'oxi_addons_font_awesome' );
        if ( $fadata != 'no' ) :
            wp_enqueue_style( 'font-awsome.min', OXI_IMAGE_HOVER_URL . 'assets/frontend/css/font-awsome.min.css', false, OXI_IMAGE_HOVER_PLUGIN_VERSION );
        endif;
        return '<i class="' . esc_attr( $data ) . ' oxi-icons"></i>';
    }

    /**
     * Current element loader
     *
     * @since 9.3.0
     */
    public function loader() {
        $this->style = self::decode_rawdata_array( $this->dbdata['rawdata'] );
        $this->CSSDATA = $this->dbdata['stylesheet'];
        $this->WRAPPER = 'oxi-image-hover-wrapper-' . $this->dbdata['id'];
        $this->hooks();
    }

    /**
     * load old data since 1.7
     *
     * @since 9.3.0
     */
    public function old_loader() {
        $this->old_render();
    }
}
