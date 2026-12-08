<?php

namespace OXI_IMAGE_HOVER_PLUGINS\Classes;

use WP_REST_Request;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Description of Image Hover Rest API
 *
 * @author $biplob018
 */
class ImageApi
{

	private static $instance = null;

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
	public $request;
	public $rawdata;
	public $styleid;
	// instance container
	public $childid;

	public $allowed_tags = [
		'a' => [
			'class' => [],
			'href' => [],
			'rel' => [],
			'title' => [],
			'data-src' => [],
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
		'h3' => [
			'class' => [],
		],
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

	/**
	 * Constructor of plugin class
	 *
	 * @since 9.3.0
	 */
	public function __construct($rawdata = '', $styleid = '', $childid = '')
	{
		global $wpdb;
		$this->parent_table = $wpdb->prefix . 'image_hover_ultimate_style';
		$this->child_table = $wpdb->prefix . 'image_hover_ultimate_list';
		$this->import_table = $wpdb->prefix . 'oxi_div_import';
		$this->rawdata = $rawdata;
		$this->styleid = $styleid;
		$this->childid = $childid;
		$this->build_api();
	}

	public function get_permissions_check()
	{
		return current_user_can( self::plugin_capability() );
	}

	/**
	 * The capability that opens the plugin's admin pages, its AJAX saves and the editor preview.
	 *
	 * It follows "Who can edit" (Settings, Access) but never goes below Editor. A style has no owner, so whoever can
	 * edit one can edit every style on the site, the administrator's too (CVE-2026-118056). Administrator, or no
	 * choice saved, gives manage_options; any other role gives edit_others_posts, which editors and administrators
	 * have, so a site that picked Subscriber, Contributor or Author in an older version now works as Editor.
	 *
	 * @since 9.12.3
	 * @return string
	 */
	public static function plugin_capability() {
		$role = get_role( (string) get_option( 'oxi_image_user_permission' ) );
		if ( ! $role || $role->has_cap( 'manage_options' ) ) {
			return 'manage_options';
		}
		return 'edit_others_posts';
	}

	/**
	 * The roles "Who can edit" may be set to: the ones that can edit other people's posts, or manage the site.
	 *
	 * @since 9.12.3
	 * @return string[] Role keys.
	 */
	public static function allowed_edit_roles() {
		$roles = [];
		foreach ( wp_roles()->role_objects as $key => $role ) {
			if ( $role->has_cap( 'manage_options' ) || $role->has_cap( 'edit_others_posts' ) ) {
				$roles[] = $key;
			}
		}
		return $roles;
	}

	/**
	 * Tolerant JSON decode for stored rawdata.
	 *
	 * Legacy rows (saved before the save path started calling wp_unslash)
	 * are stored with an extra layer of backslash-escaping, e.g.
	 * {\"image_hover_heading\":\"Arcadis\"}. A plain json_decode() returns
	 * null on those, which is why the edit/rearrange modals populated nothing
	 * for users who created their shortcodes on older versions. The render
	 * paths already fall back to stripslashes(); this mirrors that so admin
	 * modals behave identically. New (clean) rawdata decodes on the first try
	 * and is unaffected.
	 *
	 * @param string  $rawdata Raw JSON string from the database.
	 * @param boolean $assoc   Return objects as associative arrays.
	 * @return mixed Decoded value, or null if it cannot be decoded either way.
	 */
	public function decode_rawdata($rawdata, $assoc = true)
	{
		if ('' === $rawdata || null === $rawdata) {
			return null;
		}
		$decoded = json_decode($rawdata, $assoc); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if (null === $decoded && JSON_ERROR_NONE !== json_last_error()) {
			$decoded = json_decode(stripslashes($rawdata), $assoc); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
		if (null === $decoded && JSON_ERROR_NONE !== json_last_error()) {
			// Rows saved while wp_kses_post() ran over the whole JSON string.
			$decoded = json_decode(\OXI_IMAGE_HOVER_PLUGINS\Page\Public_Render::repair_attribute_quotes($rawdata), $assoc); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
		return $decoded;
	}

	/**
	 * Sanitize the rawdata request field.
	 *
	 * Editor saves send a JSON string. Running wp_kses_post() over the whole
	 * JSON rewrites HTML attribute quotes (href=\"x\" becomes href="x") and
	 * stores invalid JSON, which then crashes the render. When rawdata is a
	 * JSON object, each key and string value goes through wp_kses_post() and
	 * the result is encoded again. Anything else is sanitized as before.
	 *
	 * @param string $rawdata Unslashed request value.
	 * @return string
	 */
	public function sanitize_rawdata($rawdata)
	{
		$decoded = json_decode($rawdata, true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if (! is_array($decoded) || empty($decoded)) {
			return wp_kses_post($rawdata);
		}
		$encoded = wp_json_encode($this->kses_json_array($decoded), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		return false === $encoded ? wp_kses_post($rawdata) : $encoded;
	}

	/**
	 * Run wp_kses_post() over every key and string value of a decoded array.
	 *
	 * @param array $data Decoded rawdata.
	 * @return array
	 */
	public function kses_json_array(array $data)
	{
		$clean = [];
		foreach ($data as $key => $value) {
			if (is_string($key)) {
				$key = wp_kses_post($key);
			}
			if (is_array($value)) {
				$value = $this->kses_json_array($value);
			} elseif (is_string($value)) {
				$value = wp_kses_post($value);
			}
			$clean[$key] = $value;
		}
		return $clean;
	}

	/**
	 * Whether custom CSS could close the <style> tag it is printed in.
	 *
	 * Public_Render::inline_render() prints it after replacing &nbsp;, removing <br> and html_entity_decode(), so the
	 * same steps run here (decoding until nothing changes) and any "<" left is refused: </style> and <script>, also
	 * written as &lt; or &#60;. CSS words such as font-style stay allowed.
	 *
	 * @since 9.12.2
	 * @param mixed $css The image-hover-custom-css value, null when missing.
	 * @return bool
	 */
	public function custom_css_is_unsafe( $css ) {
		if ( null === $css ) {
			return false;
		}
		if ( ! is_string( $css ) ) {
			return true;
		}
		$css = str_replace( '<br>', '', str_replace( '&nbsp;', ' ', $css ) );
		for ( $i = 0; $i < 10; $i++ ) {
			$decoded = html_entity_decode( $css );
			if ( $decoded === $css ) {
				break;
			}
			$css = $decoded;
		}
		return false !== strpos( $css, '<' );
	}

	/**
	 * The editor or render class of a style name such as "general-6", or an empty string.
	 *
	 * A style name reaches this from a request, a JSON file or the database. Only the plugin's own
	 * "<type>-<number>" names are accepted, and only when the class exists, so a bad name never
	 * builds a class name or ends the request with a fatal error.
	 *
	 * @since 9.12.4
	 *
	 * @param string $style_name The style name, for example "general-6".
	 * @param string $kind       "Admin" (editor and CSS build) or "Render" (front end).
	 * @return string The class name with a leading backslash, or "".
	 */
	public function module_class( $style_name, $kind = 'Admin' ) {
		if ( ! is_string( $style_name ) || ! preg_match( '/^([A-Za-z]+)-([0-9]+)$/', $style_name, $m ) ) {
			return '';
		}
		$class = '\\OXI_IMAGE_HOVER_PLUGINS\\Modules\\' . ucfirst( strtolower( $m[1] ) ) . '\\' . ( 'Render' === $kind ? 'Render' : 'Admin' ) . '\\Effects' . $m[2];
		return class_exists( $class ) ? $class : '';
	}

	/**
	 * A style name as plain text: no tags, one line.
	 *
	 * @since 9.12.4
	 *
	 * @param mixed $name The posted name.
	 * @return string
	 */
	public function clean_name( $name ) {
		return is_scalar( $name ) ? sanitize_text_field( wp_strip_all_tags( (string) $name ) ) : '';
	}

	/**
	 * Sanitize rawdata that comes from an uploaded JSON file the same way an editor save is sanitized.
	 *
	 * Rows that decode (also the old slashed form) get wp_kses_post() on every key and value and are
	 * stored as clean JSON; a row nothing can decode is stored as it is, the render skips those.
	 *
	 * @since 9.12.4
	 *
	 * @param mixed $rawdata The file's rawdata value.
	 * @return string
	 */
	public function sanitize_import_rawdata( $rawdata ) {
		if ( ! is_string( $rawdata ) ) {
			return '';
		}
		$decoded = $this->decode_rawdata( $rawdata, true );
		if ( ! is_array( $decoded ) ) {
			return $rawdata;
		}
		$encoded = wp_json_encode( $this->kses_json_array( $decoded ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		return false === $encoded ? $rawdata : $encoded;
	}

	public function update_image_hover_plugin()
	{

		global $wpdb;

		// Prepared query without user input still needs placeholders for compliance
		$stylelist = $wpdb->get_results(
			'SELECT * FROM ' . esc_sql($this->parent_table) . ' ORDER BY id ASC',
			ARRAY_A
		);

		foreach ($stylelist as $value) {
			$raw = json_decode($value['rawdata'], true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$raw['image-hover-style-id'] = (int) $value['id'];

			$s = explode('-', $value['style_name']);
			$CLASS = 'OXI_IMAGE_HOVER_PLUGINS\\Modules\\' . ucfirst($s[0]) . '\\Admin\\Effects' . $s[1];

			if (class_exists($CLASS)) {
				$C = new $CLASS('admin');
				$C->template_css_render($raw);
			}
		}

		update_option('image_hover_ultimate_update_complete', 'done');
	}

	/**
	 * Template Style Data
	 *
	 * @since 9.3.0
	 */
	public function post_template_change()
	{
		global $wpdb;

		$rawdata = $this->validate_post();

		if ( '' === $this->module_class( $rawdata ) ) {
			return;
		}

		if ((int) $this->styleid) {
			$wpdb->query(
				$wpdb->prepare(
					'UPDATE ' . esc_sql($this->parent_table) . ' SET style_name = %s WHERE id = %d',
					$rawdata,
					$this->styleid
				)
			);
		}

		return 'success';
	}

	/**
	 * Template Name Change
	 *
	 * @since 9.3.0
	 */
	public function post_template_name()
	{
		global $wpdb;

		$settings = $this->validate_post();
		$name     = $this->clean_name( isset( $settings['addonsstylename'] ) ? $settings['addonsstylename'] : '' );
		$id       = (int) $settings['addonsstylenameid'];

		if ($id) {
			$wpdb->query(
				$wpdb->prepare(
					'UPDATE ' . esc_sql($this->parent_table) . ' SET name = %s WHERE id = %d',
					$name,
					$id
				)
			);

			return 'success';
		}
	}

	/**
	 * Template Name Change
	 *
	 * @since 9.3.0
	 */
	public function post_elements_rearrange_modal_data()
	{
		global $wpdb;

		$styleid = (int) $this->styleid;

		if ($styleid) {
			$child = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d ORDER BY id ASC',
					$styleid
				),
				ARRAY_A
			);

			$render = [];
			foreach ($child as $value) {
				$data                  = $this->decode_rawdata($value['rawdata'], false);
				$render[$value['id']] = $data;
			}

			return wp_json_encode($render);
		}
	}

	/**
	 * Template Name Change
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_rearrange_save_data()
	{
		global $wpdb;

		$params = explode(',', $this->validate_post());

		foreach ($params as $value) {
			$value = (int) $value;

			if ($value) {
				// Get the child row.
				$data = $wpdb->get_row(
					$wpdb->prepare(
						'SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE id = %d',
						$value
					),
					ARRAY_A
				);

				if ($data) {
					// Insert the new reordered row.
					$wpdb->query(
						$wpdb->prepare(
							'INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d, %s)',
							$data['styleid'],
							$data['rawdata']
						)
					);

					$redirect_id = $wpdb->insert_id;

					if (0 === (int) $redirect_id) {
						return;
					}

					// Delete the old row if insert succeeded.
					if ($redirect_id > 0) {
						$wpdb->query(
							$wpdb->prepare(
								'DELETE FROM ' . esc_sql($this->child_table) . ' WHERE id = %d',
								$value
							)
						);
					}
				}
			}
		}

		return 'success';
	}

	public function save_action()
	{

		if (! $this->get_permissions_check()) {
			return new WP_REST_Request('Invalid URL', 422);
			die();
		}

		if (! isset($_REQUEST['_wpnonce']) || ! wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['_wpnonce'])), 'image_hover_ultimate')) {
			return new \WP_Error(
				'invalid_nonce',
				esc_html__('Invalid request.', 'image-hover-effects-ultimate'),
				['status' => 422]
			);
		}

		$functionname = isset($_REQUEST['functionname']) ? sanitize_text_field(wp_unslash($_REQUEST['functionname'])) : '';
		$this->rawdata = isset($_REQUEST['rawdata']) ? $this->sanitize_rawdata(wp_unslash($_REQUEST['rawdata'])) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per value in sanitize_rawdata().
		$this->styleid = isset($_REQUEST['styleid']) ? (int) $_REQUEST['styleid'] : 0;
		$this->childid = isset($_REQUEST['childid']) ? (int) $_REQUEST['childid'] : 0;

		$action_class = 'post_' . sanitize_key($functionname);

		if (method_exists($this, $action_class)) {
			// Escape output safely and echo
			$output = $this->{$action_class}();

			$json = json_decode($output, true); // decode as associative array

			if (null !== $json) {
				// Sanitize each value recursively
				$sanitize_json = function ($data) use (&$sanitize_json) {
					if (is_array($data)) {
						foreach ($data as $key => $value) {
							$data[$key] = $sanitize_json($value);
						}
						return $data;
					} elseif (is_string($data)) {
						return wp_kses_post($data); // sanitize strings, allow safe HTML
					}
					return $data; // leave numbers, booleans, null as-is
				};

				$safe_json = $sanitize_json($json);

				// Output safe JSON
				echo wp_json_encode($safe_json);
			} elseif (filter_var($output, FILTER_VALIDATE_URL)) {
				// Output a URL safely
				echo esc_url_raw(trim($output));
			} else {
				echo wp_kses($output, $this->allowed_tags);
			}
		}

		wp_die(); // proper AJAX termination
	}

	public function array_replace($arr = [], $search = '', $replace = '')
	{
		array_walk(
			$arr,
			function (&$v) use ($search, $replace) {
				$v = str_replace($search, $replace, $v);
			}
		);
		return $arr;
	}

	public function post_create_new()
	{

		global $wpdb;

		$user_input = $this->validate_post();

		$base_path = realpath( OXI_IMAGE_HOVER_PATH );
		$files     = OXI_IMAGE_HOVER_PATH . $user_input['style'];
		$real_file = realpath( $files );

		if ( false === $real_file || 0 !== strpos( $real_file, $base_path . DIRECTORY_SEPARATOR ) ) {
			return;
		}

		if (is_file($files)) {
			$rawdata = file_get_contents($files);
			$file_data = json_decode($rawdata, true);
			$style = $file_data['style'];
			$child = $file_data['child'];
			if (! empty($user_input['name'])) :
				$style['name'] = $this->clean_name( $user_input['name'] );
			endif;
			$CLASS = $this->module_class( isset( $style['style_name'] ) ? $style['style_name'] : '' );
			if ( '' === $CLASS ) {
				return;
			}

			// Ensure rawdata is unslashed before insertion to match safe JSON format
			$style['rawdata'] = is_string($style['rawdata']) ? stripslashes($style['rawdata']) : $style['rawdata'];

			$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->parent_table) . ' (name, style_name, rawdata) VALUES ( %s, %s, %s)', [$style['name'], $style['style_name'], $style['rawdata']]));
			$redirect_id = $wpdb->insert_id;
			if ($redirect_id > 0) :
				$raw = json_decode($style['rawdata'], true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$raw['image-hover-style-id'] = $redirect_id;
				$s = explode('-', $style['style_name']);
				$C = new $CLASS('admin');
				$f = $C->template_css_render($raw);
				foreach ($child as $value) {
					$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d,  %s)', [$redirect_id, $value['rawdata']]));
				}

				$nonce_url = wp_nonce_url(
					admin_url("admin.php?page=oxi-image-hover-ultimate&effects=$s[0]&styleid=$redirect_id"),
					'image_hover_ultimate_url',
					'_wpnonce'
				);

				return html_entity_decode($nonce_url);
			endif;
		}
		return;
	}

	public function validate_post($data = '')
	{
		$rawdata = [];
		if (! empty($data)) :
			$arrfiles = json_decode($data, true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		else :
			$arrfiles = json_decode($this->rawdata, true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		endif;
		if (is_array($arrfiles)) :
			$rawdata = array_map([$this, 'allowed_html'], $arrfiles);
		elseif (empty($data)) :
			$rawdata = $this->allowed_html($this->rawdata);
		else :
			$rawdata = $this->allowed_html($data);
		endif;
		return $rawdata;
	}

	public function allowed_html($rawdata)
	{
		if (is_array($rawdata)) :
			return $rawdata = array_map([$this, 'allowed_html'], $rawdata);
		else :
			return wp_kses($rawdata, $this->allowed_tags);
		endif;
	}

	public function post_layouts_clone()
	{

		global $wpdb;

		$newName = $this->clean_name( $this->validate_post() );

		$styleid = $this->styleid;

		$style = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . esc_sql($this->parent_table) . ' WHERE id = %d', $styleid), ARRAY_A);
		$child = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d ORDER by id ASC', $styleid), ARRAY_A);
		$CLASS = is_array( $style ) ? $this->module_class( $style['style_name'] ) : '';
		if ( '' === $CLASS ) {
			return;
		}

		$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->parent_table) . ' (name, style_name, rawdata) VALUES ( %s, %s, %s)', [$newName, $style['style_name'], $style['rawdata']]));
		$redirect_id = $wpdb->insert_id;
		if ($redirect_id > 0) :
			$raw = json_decode($style['rawdata'], true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$raw['image-hover-style-id'] = $redirect_id;
			$s = explode('-', $style['style_name']);
			$C = new $CLASS('admin');
			$f = $C->template_css_render($raw);
			foreach ($child as $value) {
				$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d,  %s)', [$redirect_id, $value['rawdata']]));
			}
			$nonce_url = wp_nonce_url(
				admin_url("admin.php?page=oxi-image-hover-ultimate&effects=$s[0]&styleid=$redirect_id"),
				'image_hover_ultimate_url',
				'_wpnonce'
			);

			return html_entity_decode($nonce_url);
		endif;
	}

	public function post_json_import($params)
	{

		global $wpdb;

		$style = isset( $params['style'] ) && is_array( $params['style'] ) ? $params['style'] : [];
		$child = isset( $params['child'] ) && is_array( $params['child'] ) ? $params['child'] : [];
		$CLASS = $this->module_class( isset( $style['style_name'] ) ? $style['style_name'] : '' );
		if ( '' === $CLASS || ! isset( $style['rawdata'] ) || ! is_string( $style['rawdata'] ) ) {
			return esc_html__( 'This file is not an Image Hover Effects Ultimate export.', 'image-hover-effects-ultimate' );
		}
		$style['name'] = $this->clean_name( isset( $style['name'] ) ? $style['name'] : '' );
		$raw = json_decode($style['rawdata'], true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( $this->custom_css_is_unsafe( isset( $raw['image-hover-custom-css'] ) ? $raw['image-hover-custom-css'] : null ) ) {
			return esc_html__( 'Custom CSS cannot contain HTML tags or the less than sign. Remove them and save again.', 'image-hover-effects-ultimate' );
		}

		// Ensure rawdata is unslashed before insertion, then sanitized like an editor save.
		$style['rawdata'] = $this->sanitize_import_rawdata( stripslashes( $style['rawdata'] ) );
		$raw = json_decode( $style['rawdata'], true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->parent_table) . ' (name, style_name, rawdata) VALUES ( %s, %s, %s)', [$style['name'], $style['style_name'], $style['rawdata']]));
		$redirect_id = $wpdb->insert_id;
		if ($redirect_id > 0) :
			$raw['image-hover-style-id'] = $redirect_id;
			$s = explode('-', $style['style_name']);
			$C = new $CLASS('admin');
			$f = $C->template_css_render($raw);
			foreach ($child as $value) {
				if ( ! is_array( $value ) || ! isset( $value['rawdata'] ) ) {
					continue;
				}
				$wpdb->query( $wpdb->prepare( 'INSERT INTO ' . esc_sql( $this->child_table ) . ' (styleid, rawdata) VALUES (%d,  %s)', [ $redirect_id, $this->sanitize_import_rawdata( $value['rawdata'] ) ] ) );
			}
			$nonce_url = wp_nonce_url(
				admin_url("admin.php?page=oxi-image-hover-ultimate&effects=$s[0]&styleid=$redirect_id"),
				'image_hover_ultimate_url',
				'_wpnonce'
			);

			return html_entity_decode($nonce_url);
		endif;
	}

	public function post_shortcode_delete()
	{
		global $wpdb;
		$styleid = (int) $this->styleid;
		if ($styleid) :
			$wpdb->query($wpdb->prepare('DELETE FROM ' . esc_sql($this->parent_table) . ' WHERE id = %d', $styleid));
			$wpdb->query($wpdb->prepare('DELETE FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d', $styleid));
			return 'done';
		else :
			return 'Silence is Golden';
		endif;
	}
	/**
	 * Template Modal Data
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_modal_data()
	{

		global $wpdb;

		if ((int) $this->styleid) :
			if ((int) $this->childid) :
				$wpdb->query($wpdb->prepare('UPDATE ' . esc_sql($this->child_table) . ' SET rawdata = %s WHERE id = %d', $this->rawdata, $this->childid));
			else :
				$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d, %s )', [$this->styleid, $this->rawdata]));
			endif;
		endif;
		return 'success';
	}

	/**
	 * Template Rebuild Render
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_rebuild_data()
	{
		global $wpdb;

		$style = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT * FROM ' . esc_sql($this->parent_table) . ' WHERE id = %d',
				$this->styleid
			),
			ARRAY_A
		);

		$child = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d ORDER BY id ASC',
				$this->styleid
			),
			ARRAY_A
		);
		$cls = is_array( $style ) ? $this->module_class( $style['style_name'], 'Render' ) : '';
		if ( '' === $cls ) {
			return;
		}
		$style['rawdata'] = $style['stylesheet'] = $style['font_family'] = '';
		$CLASS = new $cls();
		$CLASS->__construct($style, $child, 'admin');
		return 'success';
	}

	/**
	 * Template Child Delete Data
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_modal_data_delete()
	{
		global $wpdb;
		if ((int) $this->childid) :
			$wpdb->query($wpdb->prepare('DELETE FROM ' . esc_sql($this->child_table) . ' WHERE id = %d ', $this->childid));
			return 'done';
		else :
			return 'Silence is Golden';
		endif;
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_image_user_permission()
	{
		// Who can edit is a site wide access setting: only an administrator changes it, and only to a role from
		// allowed_edit_roles(), so it can't be opened to subscribers again (CVE-2026-118056).
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$rawdata = $this->validate_post();
		$value   = isset( $rawdata['value'] ) && is_string( $rawdata['value'] ) ? sanitize_key( $rawdata['value'] ) : '';
		if ( ! in_array( $value, self::allowed_edit_roles(), true ) ) {
			return;
		}
		update_option( 'oxi_image_user_permission', $value );
		delete_transient( 'oxi_image_user_permission_role' );
		return '<span class="oxi-confirmation-success"></span>';
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_image_hover_ultimate_mobile_device_key()
	{
		return $this->save_site_setting( 'image_hover_ultimate_mobile_device_key', '', 'normal' );
	}

	/**
	 * Save one of the site wide switches on the Settings page.
	 *
	 * They change every page of the site (which assets load, how taps work, the wrapper class), so like
	 * the Danger zone they are for administrators only, whatever "Who can edit" allows. Only the two values
	 * the switch sends are stored; any other posted value becomes the "on" value.
	 *
	 * @since 9.12.4
	 *
	 * @param string $option The option name.
	 * @param string $on     The value stored for on.
	 * @param string $off    The value stored for off.
	 * @return string
	 */
	public function save_site_setting( $option, $on, $off ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '<span class="oxi-confirmation-failed"></span>';
		}
		$rawdata = $this->validate_post();
		$value   = is_array( $rawdata ) && isset( $rawdata['value'] ) && is_scalar( $rawdata['value'] ) ? (string) $rawdata['value'] : '';
		update_option( $option, $value === $off ? $off : $on );
		return '<span class="oxi-confirmation-success"></span>';
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_addons_font_awesome()
	{
		return $this->save_site_setting( 'oxi_addons_font_awesome', 'yes', 'no' );
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_addons_way_points()
	{
		return $this->save_site_setting( 'oxi_addons_way_points', '', 'no' );
	}
	/**
	 * Template Template Render
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_render_data()
	{
		global $wpdb;
		$settings = json_decode($this->rawdata, true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$child = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d ORDER by id ASC', $this->styleid), ARRAY_A);
		$StyleName = is_array( $settings ) && isset( $settings['image-hover-template'] ) ? $settings['image-hover-template'] : '';
		$cls = $this->module_class( $StyleName, 'Render' );
		if ( '' === $cls ) {
			return;
		}
		ob_start();
		$CLASS = new $cls();
		$styledata = [
			'rawdata' => $this->rawdata,
			'id' => $this->styleid,
			'style_name' => $StyleName,
			'stylesheet' => '',
		];
		$CLASS->__construct($styledata, $child, 'admin');
		return ob_get_clean();
	}

	/**
	 * Template Modal Data Edit Form
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_modal_data_edit()
	{
		global $wpdb;
		if ((int) $this->childid) :
			$listdata = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE id = %d ', $this->childid), ARRAY_A);
			$returnfile = $this->decode_rawdata($listdata['rawdata'], true);
			if (! is_array($returnfile)) {
				$returnfile = [];
			}
			$returnfile['shortcodeitemid'] = $this->childid;
			return json_encode($returnfile);
		else :
			return 'Silence is Golden';
		endif;
	}

	/**
	 * Template Modal Data Edit Form
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_modal_data_clone()
	{
		global $wpdb;
		if ((int) $this->childid) :
			$listdata = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE id = %d ', $this->childid), ARRAY_A);
			$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d,  %s)', [$listdata['styleid'], $listdata['rawdata']]));
			$redirect_id = $wpdb->insert_id;
			if ($redirect_id > 0) :
				return 'done';
			endif;
			return 'Silence is Golden';
		else :
			return 'Silence is Golden';
		endif;
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_addons_google_font()
	{
		return $this->save_site_setting( 'oxi_addons_google_font', '', 'no' );
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_addons_custom_parent_class()
	{
		if ( ! current_user_can( 'manage_options' ) ) {
			return '<span class="oxi-confirmation-failed"></span>';
		}
		$rawdata = $this->validate_post();
		$value   = is_array( $rawdata ) && isset( $rawdata['value'] ) && is_scalar( $rawdata['value'] ) ? (string) $rawdata['value'] : '';
		// One or more CSS class names, nothing else.
		$classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $value ) ) ) );
		update_option( 'oxi_addons_custom_parent_class', implode( ' ', $classes ) );
		return '<span class="oxi-confirmation-success"></span>';
	}

	/**
	 * Danger zone: delete all data when the plugin is deleted.
	 *
	 * Destructive, so administrators only, whatever role "Who can edit" allows.
	 *
	 * @since 9.12.0
	 */
	public function post_oxi_image_hover_delete_data_on_uninstall()
	{
		if (! current_user_can('manage_options')) {
			return '<span class="oxi-confirmation-failed"></span>';
		}
		$rawdata = $this->validate_post();
		$value = (is_array($rawdata) && isset($rawdata['value']) && 'yes' === $rawdata['value']) ? 'yes' : 'no';
		update_option(Data_Cleaner::UNINSTALL_OPTION, $value);
		return '<span class="oxi-confirmation-success"></span>';
	}

	/**
	 * Danger zone: delete every shortcode, item and setting right now.
	 *
	 * The typed confirmation is checked here too, not only in the browser.
	 *
	 * @since 9.12.0
	 */
	public function post_oxi_image_delete_all_data()
	{
		if (! current_user_can('manage_options')) {
			return '<span class="oxi-confirmation-failed"></span>';
		}
		$rawdata = $this->validate_post();
		if (! is_array($rawdata) || ! isset($rawdata['confirm']) || 'DELETE' !== $rawdata['confirm']) {
			return '<span class="oxi-confirmation-failed"></span>';
		}
		Data_Cleaner::delete_now();
		return '<span class="oxi-confirmation-success"></span>';
	}

	/**
	 * Admin Settings
	 * @return void
	 */
	public function post_oxi_image_support_massage()
	{
		return $this->save_site_setting( 'oxi_image_support_massage', '', 'no' );
	}

	/**
	 * Generate safe path
	 * @since v1.0.0
	 */
	public function safe_path($path)
	{

		$path = str_replace(['//', '\\\\'], ['/', '\\'], $path);
		return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
	}
	public function post_shortcode_export()
	{
		global $wpdb;
		$styleid = (int) $this->styleid;
		if ($styleid > 0) :
			$style = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . esc_sql($this->parent_table) . ' WHERE id = %d', $styleid), ARRAY_A);
			$child = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . esc_sql($this->child_table) . ' WHERE styleid = %d ORDER by id ASC', $styleid), ARRAY_A);
			$filename = 'image-hover-effects-ultimateand' . $style['id'] . '.json';
			$files = [
				'style' => $style,
				'child' => $child,
			];
			$finalfiles = json_encode($files);
			$this->send_file_headers($filename, strlen($finalfiles));
			@ob_end_clean();
			flush();
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON output for file export, not HTML.
			echo $finalfiles;
			die;
		else :
			return 'Silence is Golden';
		endif;
	}

	/**
	 * Send file headers.
	 *
	 *
	 * @param string $file_name File name.
	 * @param int $file_size File size.
	 */
	private function send_file_headers($file_name, $file_size)
	{
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename=' . $file_name);
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length: ' . $file_size);
	}

	public function post_shortcode_deactive()
	{
		global $wpdb;
		$rawdata = sanitize_key( $this->validate_post() );

		$id = $rawdata . '-' . (int) $this->styleid;
		$effects = $rawdata . '-ultimate';
		if ($this->styleid > 0) :
			$wpdb->query($wpdb->prepare('DELETE FROM ' . esc_sql($this->import_table) . ' WHERE name = %s and type = %s', $id, $effects));
			return 'done';
		else :
			return 'Silence is Golden';
		endif;
	}

	public function post_shortcode_active()
	{
		global $wpdb;
		$rawdata = sanitize_key( $this->validate_post() );
		$id = $rawdata . '-' . (int) $this->styleid;
		$effects = $rawdata . '-ultimate';

		if ($this->styleid > 0) :
			$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->import_table) . ' (type, name) VALUES (%s, %s)', [$effects, $id]));
			$nonce_url = wp_nonce_url(
				admin_url("admin.php?page=oxi-image-hover-ultimate&effects=$rawdata#" . $id),
				'image_hover_ultimate_url',
				'_wpnonce'
			);

			return html_entity_decode($nonce_url);
		else :
			return 'Silence is Golden';
		endif;
	}

	/**
	 * Template Style Data
	 *
	 * @since 9.3.0
	 */
	public function post_elements_template_style()
	{
		global $wpdb;
		$settings = json_decode($this->rawdata, true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		if ( $this->custom_css_is_unsafe( isset( $settings['image-hover-custom-css'] ) ? $settings['image-hover-custom-css'] : null ) ) {
			return esc_html__( 'Custom CSS cannot contain HTML tags or the less than sign. Remove them and save again.', 'image-hover-effects-ultimate' );
		}

		$StyleName = sanitize_text_field($settings['image-hover-template']);
		$stylesheet = '';
		if ((int) $this->styleid) :
			$this->rawdata = str_ireplace( '</style>', '', $this->rawdata );
			$wpdb->query($wpdb->prepare('UPDATE ' . esc_sql($this->parent_table) . ' SET rawdata = %s, stylesheet = %s WHERE id = %d', $this->rawdata, $stylesheet, $this->styleid));
			$cls = $this->module_class( $StyleName );
			if ( '' === $cls ) {
				return;
			}
			$CLASS = new $cls('admin');
			return $CLASS->template_css_render($settings);
		endif;
	}

	public function post_web_import()
	{
		global $wpdb;
		$rawdata   = $this->validate_post();
		$base_path = realpath( OXI_IMAGE_HOVER_PATH . 'template' );
		$files     = OXI_IMAGE_HOVER_PATH . 'template/' . $rawdata . '.json';
		$real_file = realpath( $files );

		if ( false === $base_path || false === $real_file || 0 !== strpos( $real_file, $base_path . DIRECTORY_SEPARATOR ) ) {
			return;
		}

		$params = json_decode( file_get_contents( $real_file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- the plugin's own layout file, path checked above.
		$params = is_array( $params ) && isset( $params[ $this->styleid ] ) ? $params[ $this->styleid ] : [];

		$style = isset( $params['style'] ) && is_array( $params['style'] ) ? $params['style'] : [];
		$child = isset( $params['child'] ) && is_array( $params['child'] ) ? $params['child'] : [];
		$CLASS = $this->module_class( isset( $style['style_name'] ) ? $style['style_name'] : '' );
		if ( '' === $CLASS ) {
			return;
		}

		// Ensure rawdata is unslashed before insertion
		$style['rawdata'] = is_string($style['rawdata']) ? stripslashes($style['rawdata']) : $style['rawdata'];

		$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->parent_table) . ' (name, style_name, rawdata) VALUES ( %s, %s, %s)', [$style['name'], $style['style_name'], $style['rawdata']]));
		$redirect_id = $wpdb->insert_id;
		if ($redirect_id > 0) :
			$raw = json_decode($style['rawdata'], true); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$raw['image-hover-style-id'] = $redirect_id;
			$s = explode('-', $style['style_name']);
			$C = new $CLASS('admin');
			$f = $C->template_css_render($raw);
			foreach ($child as $value) {
				$wpdb->query($wpdb->prepare('INSERT INTO ' . esc_sql($this->child_table) . ' (styleid, rawdata) VALUES (%d,  %s)', [$redirect_id, $value['rawdata']]));
			}
			$nonce_url = wp_nonce_url(
				admin_url("admin.php?page=oxi-image-hover-ultimate&effects=$s[0]&styleid=$redirect_id"),
				'image_hover_ultimate_url',
				'_wpnonce'
			);
			return html_entity_decode($nonce_url);
		endif;
	}

	/**
	 * The classes the old image_hover_ultimate action may build: the three query classes that answer
	 * with the next page of posts or items. Nothing else in the plugin is reachable through it.
	 *
	 * @since 9.12.4
	 * @return string[]
	 */
	public static function ajax_classes() {
		return [
			'\\OXI_IMAGE_HOVER_PLUGINS\\Modules\\Dynamic\\Post_Query',
			'\\OXI_IMAGE_HOVER_PLUGINS\\Modules\\Dynamic\\Layouts_Query',
			'\\OXI_IMAGE_HOVER_PLUGINS\\Modules\\Display\\Files\\Style_1_Post_Query',
		];
	}

	public function ajax_action()
	{

		if (! $this->get_permissions_check()) {
			wp_die();
		}

		$wpnonce = isset($_POST['_wpnonce']) ? sanitize_key(wp_unslash($_POST['_wpnonce'])) : '';

		if (! wp_verify_nonce($wpnonce, 'image_hover_ultimate')) {
			return new \WP_Error(
				'invalid_nonce',
				esc_html__('Invalid request.', 'image-hover-effects-ultimate'),
				['status' => 422]
			);
		}

		$classname = isset($_POST['class']) ? '\\' . str_replace('\\\\', '\\', sanitize_text_field(wp_unslash($_POST['class']))) : '';

		if ( ! in_array( $classname, self::ajax_classes(), true ) ) :
			return new WP_REST_Request('Invalid URL', 422);
		endif;
		$functionname = isset($_POST['functionname']) ? sanitize_text_field(wp_unslash($_POST['functionname'])) : '';

		if ($functionname != '__rest_api_post') :
			return new WP_REST_Request('Invalid URL', 422);
		endif;

		$rawdata  = isset($_POST['rawdata']) ? sanitize_text_field(wp_unslash($_POST['rawdata'])) : '';
		$args     = isset($_POST['args']) && is_array($_POST['args']) ? array_map('sanitize_text_field', wp_unslash($_POST['args'])) : [];
		$optional = isset($_POST['optional']) ? sanitize_text_field(wp_unslash($_POST['optional'])) : '';

		if (! empty($classname) && ! empty($functionname) && class_exists($classname)) :
			$CLASS = new $classname();
			$CLASS->__construct($functionname, $rawdata, $args, $optional);
		endif;
		die();
	}

	public static function instance()
	{
		if (self::$instance == null) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function build_api()
	{
		add_action('wp_ajax_nopriv_image_hover_ultimate', [$this, 'ajax_action']);
		add_action('wp_ajax_image_hover_ultimate', [$this, 'ajax_action']);
		add_action('wp_ajax_image_hover_settings', [$this, 'save_action']);
		add_action('wp_ajax_oxi_image_hover_preview_frame', [$this, 'preview_frame_action']);
		add_action( 'wp_ajax_nopriv_oxi_image_hover_load_more', [ $this, 'load_more_action' ] );
		add_action( 'wp_ajax_oxi_image_hover_load_more', [ $this, 'load_more_action' ] );
	}

	/**
	 * Load More for visitors: the next page of a Display Post style, or of a dynamic (Pro) style.
	 *
	 * Public and read only, like the shortcode itself, so there is no capability check and no nonce (a nonce in a
	 * cached page expires and would break the button). The request carries only the style id and the page number;
	 * the query is built on the server from the style's saved settings (Display\Render\Effects1::load_more_query(),
	 * Compailer::load_more_query()), so a visitor can't change which posts are queried. Only styles with Load More
	 * switched on answer, dynamic styles only with Pro, exactly like their page render.
	 *
	 * @since 9.12.2
	 * @return void
	 */
	public function load_more_action() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- public read only output, see above.
		$styleid = isset( $_POST['styleid'] ) && is_scalar( $_POST['styleid'] ) ? (int) $_POST['styleid'] : 0;
		$page    = isset( $_POST['page'] ) && is_scalar( $_POST['page'] ) ? (int) $_POST['page'] : 0;
		// phpcs:enable WordPress.Security.NonceVerification.Missing
		if ( $styleid < 1 || $page < 2 || $page > 1000 ) {
			wp_die();
		}

		global $wpdb;
		$row = $wpdb->get_row(
			$wpdb->prepare( 'SELECT * FROM ' . esc_sql( $this->parent_table ) . ' WHERE id = %d', $styleid ),
			ARRAY_A
		);
		if ( ! is_array( $row ) ) {
			wp_die();
		}
		$style = json_decode( stripslashes( $row['rawdata'] ), true );
		if ( ! is_array( $style ) ) {
			wp_die();
		}

		if ( 0 === strpos( (string) $row['style_name'], 'display-' ) ) {
			if ( isset( $style['display_post_load_more'] ) && 'yes' === $style['display_post_load_more'] ) {
				$query = \OXI_IMAGE_HOVER_PLUGINS\Modules\Display\Render\Effects1::load_more_query( $style );
				new \OXI_IMAGE_HOVER_PLUGINS\Modules\Display\Files\Style_1_Post_Query( '__rest_api_post', $query['settings'], $query['args'], $page );
			}
		} elseif ( isset( $style['image_hover_dynamic_load'] ) && 'yes' === $style['image_hover_dynamic_load'] && apply_filters( 'oxi-image-hover-plugin-version', false ) ) { // phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores -- the plugin's existing Pro filter, used everywhere.
			$query = \OXI_IMAGE_HOVER_PLUGINS\Modules\Compailer::load_more_query( $style, $styleid );
			if ( $query['posts'] ) {
				new \OXI_IMAGE_HOVER_PLUGINS\Modules\Dynamic\Post_Query( '__rest_api_post', $query['settings'], $query['args'], $page );
			} else {
				new \OXI_IMAGE_HOVER_PLUGINS\Modules\Dynamic\Layouts_Query( '__rest_api_post', $query['settings'], $query['args'], $page );
			}
		}
		wp_die();
	}

	/**
	 * Load preview frame template
	 * @since 10.0.0
	 */
	public function preview_frame_action()
	{
		// The same people as the editor, and only from an editor page that made the link (CVE-2026-118056).
		if ( ! $this->get_permissions_check() || ! check_ajax_referer( 'image_hover_ultimate', '_wpnonce', false ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to preview this style.', 'image-hover-effects-ultimate' ), 403 );
		}
		require_once OXI_IMAGE_HOVER_PATH . 'Page/PreviewFrame.php';
		new \OXI_IMAGE_HOVER_PLUGINS\Page\PreviewFrame();
	}
}
