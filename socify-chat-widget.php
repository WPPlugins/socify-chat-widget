<?php
/**
 * Plugin Name: Socify Chat Widget
 * Description: Embeds the Socify chat widget on your WordPress site. Supports widget key, theme colour, custom icon, panel dimensions, admin visibility toggle, and per-page exclusions.
 * Version: 2.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Plugin URI: https://socifyapp.com
 * Author: VanarX Tech
 * License: GPLv2 or later
 * Text Domain: socify-chat-widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOCIFYCW_VERSION',    '2.0.0' );
define( 'SOCIFYCW_OPTION_KEY', 'socifycw_settings' );

// ---------------------------------------------------------------------------
// The widget.js src — update this path if you self-host the file.
// ---------------------------------------------------------------------------

define( 'SOCIFYCW_WIDGET_SRC', 'https://widget-236451047902-ap-south-1-an.s3.ap-south-1.amazonaws.com/prod/widget.js' );

// ============================================================================
// 1. Default settings & helper
// ============================================================================

function socifycw_get_default_settings() {
	return array(
		// Core
		'widget_key'       => '',
		'enabled'          => 1,

		// Appearance (maps to data-* attributes on the <script> tag)
		'color'            => '#000000',    // data-color
		'width'            => 370,          // data-width  (px)
		'height'           => 470,          // data-height (px)
		'icon_url'         => '',           // data-icon-url

		// Visibility rules
		'hide_for_admins'  => 0,
		'exclude_post_ids' => '',           // comma-separated IDs
	);
}

function socifycw_get_settings() {
	return wp_parse_args( get_option( SOCIFYCW_OPTION_KEY, array() ), socifycw_get_default_settings() );
}

// ============================================================================
// 2. Admin menu + settings page
// ============================================================================

add_action( 'admin_menu', 'socifycw_register_settings_page' );
function socifycw_register_settings_page() {
	add_options_page(
		__( 'Socify Chat Widget', 'socify-chat-widget' ),
		__( 'Socify Chat', 'socify-chat-widget' ),
		'manage_options',
		'socify-chat-widget',
		'socifycw_render_settings_page'
	);
}

add_action( 'admin_init', 'socifycw_register_settings' );
function socifycw_register_settings() {
	register_setting(
		'socifycw_settings_group',
		SOCIFYCW_OPTION_KEY,
		array(
			'sanitize_callback' => 'socifycw_sanitize_settings',
			'default'           => socifycw_get_default_settings(),
		)
	);
}

function socifycw_sanitize_settings( $input ) {
	$defaults = socifycw_get_default_settings();
	$out      = array();

	// Core
	$out['widget_key'] = isset( $input['widget_key'] )
		? sanitize_text_field( trim( $input['widget_key'] ) )
		: $defaults['widget_key'];

	$out['enabled'] = ! empty( $input['enabled'] ) ? 1 : 0;

	// Appearance
	$color = isset( $input['color'] ) ? sanitize_hex_color( $input['color'] ) : '';
	$out['color'] = $color ? $color : $defaults['color'];

	$width  = isset( $input['width'] )  ? absint( $input['width'] )  : 0;
	$height = isset( $input['height'] ) ? absint( $input['height'] ) : 0;
	$out['width']  = ( $width  >= 280 && $width  <= 900 ) ? $width  : $defaults['width'];
	$out['height'] = ( $height >= 300 && $height <= 900 ) ? $height : $defaults['height'];

	$out['icon_url'] = isset( $input['icon_url'] )
		? esc_url_raw( trim( $input['icon_url'] ) )
		: $defaults['icon_url'];

	// Visibility
	$out['hide_for_admins'] = ! empty( $input['hide_for_admins'] ) ? 1 : 0;

	$ids = isset( $input['exclude_post_ids'] ) ? $input['exclude_post_ids'] : '';
	$ids = array_filter( array_map( 'absint', explode( ',', $ids ) ) );
	$out['exclude_post_ids'] = implode( ',', $ids );

	return $out;
}

// ============================================================================
// 3. Settings page HTML
// ============================================================================

function socifycw_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = socifycw_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Socify Chat Widget — Settings', 'socify-chat-widget' ); ?></h1>

		<form method="post" action="options.php">
			<?php settings_fields( 'socifycw_settings_group' ); ?>

			<!-- ── Core ─────────────────────────────────────────────────── -->
			<h2 class="title"><?php esc_html_e( 'General', 'socify-chat-widget' ); ?></h2>
			<table class="form-table" role="presentation">

				<tr>
					<th scope="row">
						<label for="socifycw_widget_key"><?php esc_html_e( 'Widget Key', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="socifycw_widget_key"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[widget_key]"
							value="<?php echo esc_attr( $s['widget_key'] ); ?>"
							class="regular-text"
							placeholder="e.g. 5b403ad7-b048-4abe-9115-5e30d68fe602"
						/>
						<p class="description">
							<?php esc_html_e( 'Found in your Socify dashboard. Required — the widget will not load without this.', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'Enable Widget', 'socify-chat-widget' ); ?></th>
					<td>
						<label>
							<input
								type="checkbox"
								name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[enabled]"
								value="1"
								<?php checked( 1, $s['enabled'] ); ?>
							/>
							<?php esc_html_e( 'Show the chat widget on the front-end', 'socify-chat-widget' ); ?>
						</label>
					</td>
				</tr>

			</table>

			<!-- ── Appearance ───────────────────────────────────────────── -->
			<h2 class="title"><?php esc_html_e( 'Appearance', 'socify-chat-widget' ); ?></h2>
			<table class="form-table" role="presentation">

				<tr>
					<th scope="row">
						<label for="socifycw_color"><?php esc_html_e( 'Brand Colour', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="color"
							id="socifycw_color"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[color]"
							value="<?php echo esc_attr( $s['color'] ); ?>"
						/>
						<p class="description">
							<?php esc_html_e( 'Sets the FAB button colour and user-bubble colour inside the widget (data-color).', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="socifycw_width"><?php esc_html_e( 'Panel Width (px)', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="number"
							id="socifycw_width"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[width]"
							value="<?php echo esc_attr( $s['width'] ); ?>"
							min="280"
							max="900"
							class="small-text"
						/>
						<p class="description">
							<?php esc_html_e( 'Chat panel width in pixels (data-width). Default: 370. Range: 280–900.', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="socifycw_height"><?php esc_html_e( 'Panel Height (px)', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="number"
							id="socifycw_height"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[height]"
							value="<?php echo esc_attr( $s['height'] ); ?>"
							min="300"
							max="900"
							class="small-text"
						/>
						<p class="description">
							<?php esc_html_e( 'Chat panel height in pixels (data-height). Default: 470. Range: 300–900.', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="socifycw_icon_url"><?php esc_html_e( 'Custom FAB Icon URL', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="socifycw_icon_url"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[icon_url]"
							value="<?php echo esc_attr( $s['icon_url'] ); ?>"
							class="large-text"
							placeholder="https://example.com/icon.png"
						/>
						<p class="description">
							<?php esc_html_e( 'Optional. Replaces the default chat bubble icon on the FAB button (data-icon-url). Leave blank to use the built-in icon. If the URL fails to load, the widget falls back to its default icon automatically.', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

			</table>

			<!-- ── Visibility rules ─────────────────────────────────────── -->
			<h2 class="title"><?php esc_html_e( 'Visibility', 'socify-chat-widget' ); ?></h2>
			<table class="form-table" role="presentation">

				<tr>
					<th scope="row"><?php esc_html_e( 'Hide for Admins', 'socify-chat-widget' ); ?></th>
					<td>
						<label>
							<input
								type="checkbox"
								name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[hide_for_admins]"
								value="1"
								<?php checked( 1, $s['hide_for_admins'] ); ?>
							/>
							<?php esc_html_e( 'Don\'t show the widget to logged-in Administrators', 'socify-chat-widget' ); ?>
						</label>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="socifycw_exclude_post_ids"><?php esc_html_e( 'Exclude on Page / Post IDs', 'socify-chat-widget' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="socifycw_exclude_post_ids"
							name="<?php echo esc_attr( SOCIFYCW_OPTION_KEY ); ?>[exclude_post_ids]"
							value="<?php echo esc_attr( $s['exclude_post_ids'] ); ?>"
							class="regular-text"
							placeholder="e.g. 12, 45, 78"
						/>
						<p class="description">
							<?php esc_html_e( 'Comma-separated post/page IDs where the widget should not appear (optional).', 'socify-chat-widget' ); ?>
						</p>
					</td>
				</tr>

			</table>

			<?php submit_button(); ?>
		</form>

		<!-- Live preview hint -->
		<?php if ( ! empty( $s['widget_key'] ) && $s['enabled'] ) : ?>
		<hr/>
		<p style="color:#2271b1;">
			<strong><?php esc_html_e( '✓ Widget is active.', 'socify-chat-widget' ); ?></strong>
			<?php esc_html_e( 'Visit your site\'s front-end to see the chat bubble.', 'socify-chat-widget' ); ?>
		</p>
		<?php elseif ( empty( $s['widget_key'] ) ) : ?>
		<hr/>
		<p style="color:#d63638;">
			<strong><?php esc_html_e( '⚠ Widget Key is required.', 'socify-chat-widget' ); ?></strong>
			<?php esc_html_e( 'Enter your key above and save to activate the widget.', 'socify-chat-widget' ); ?>
		</p>
		<?php endif; ?>
	</div>
	<?php
}

// ============================================================================
// 4. Front-end output
// ============================================================================
// The widget relies on document.currentScript and custom data-* attributes,
// so we output the <script> tag manually in wp_footer rather than using
// wp_enqueue_script() which cannot attach arbitrary data-* attributes.
// ============================================================================

add_action( 'wp_footer', 'socifycw_print_widget_script', 99 );
function socifycw_print_widget_script() {

	// Never run inside wp-admin.
	if ( is_admin() ) {
		return;
	}

	$s = socifycw_get_settings();

	// Must be enabled and have a key.
	if ( empty( $s['enabled'] ) || empty( $s['widget_key'] ) ) {
		return;
	}

	// Respect hide_for_admins.
	if ( ! empty( $s['hide_for_admins'] ) && current_user_can( 'manage_options' ) ) {
		return;
	}

	// Per-page exclusions.
	if ( ! empty( $s['exclude_post_ids'] ) ) {
		$excluded = array_filter( array_map( 'absint', explode( ',', $s['exclude_post_ids'] ) ) );
		if ( is_singular() && in_array( get_the_ID(), $excluded, true ) ) {
			return;
		}
	}

	// Build data-* attribute string.
	$attrs = array(
		'src'             => SOCIFYCW_WIDGET_SRC,
		'data-widget-key' => $s['widget_key'],
		'data-color'      => $s['color'],
		'data-width'      => (string) absint( $s['width'] ),
		'data-height'     => (string) absint( $s['height'] ),
	);

	// Only add data-icon-url when a URL is actually set.
	if ( ! empty( $s['icon_url'] ) ) {
		$attrs['data-icon-url'] = $s['icon_url'];
	}

	// Render the tag.
	$tag = '<script';
	foreach ( $attrs as $attr => $value ) {
		$tag .= ' ' . esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
	}
	$tag .= ' async></script>' . "\n";

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo $tag;
}

// ============================================================================
// 5. "Settings" link on the Plugins list screen
// ============================================================================

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'socifycw_settings_link' );
function socifycw_settings_link( $links ) {
	$url  = admin_url( 'options-general.php?page=socify-chat-widget' );
	$link = '<a href="' . esc_url( $url ) . '">' . __( 'Settings', 'socify-chat-widget' ) . '</a>';
	array_unshift( $links, $link );
	return $links;
}

// ============================================================================
// 6. Activation hook — seed default options
// ============================================================================

register_activation_hook( __FILE__, 'socifycw_on_activate' );
function socifycw_on_activate() {
	if ( false === get_option( SOCIFYCW_OPTION_KEY, false ) ) {
		add_option( SOCIFYCW_OPTION_KEY, socifycw_get_default_settings() );
	}
}

// ============================================================================
// 7. Uninstall — clean up the DB option when the plugin is deleted
// ============================================================================

register_uninstall_hook( __FILE__, 'socifycw_on_uninstall' );
function socifycw_on_uninstall() {
	delete_option( SOCIFYCW_OPTION_KEY );
}
