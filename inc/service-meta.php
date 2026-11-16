<?php
/**
 * Service Division Meta Box & Selector
 *
 * Allows page editors in WordPress Admin to explicitly assign a technical service division
 * to any page using the Service Detail Template, or leave it on Auto-Detect.
 *
 * @package SealandQatar
 * @version 2.6.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Service Division Meta Box
 */
function sealand_register_service_meta_box() {
	add_meta_box(
		'sealand_service_division_meta',
		__( 'Sealand Service Division Selector', 'sealandqatar' ),
		'sealand_render_service_meta_box',
		'page',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sealand_register_service_meta_box' );

/**
 * Render the Service Division Meta Box
 *
 * @param WP_Post $post Current post object.
 */
function sealand_render_service_meta_box( $post ) {
	wp_nonce_field( 'sealand_save_service_meta', 'sealand_service_meta_nonce' );

	$current_key = get_post_meta( $post->ID, '_sealand_service_key', true );

	$divisions = array(
		''                           => __( '-- Auto-Detect from Title / Slug (Default) --', 'sealandqatar' ),
		'hydraulic-trading-services' => __( '1. Hydraulic Trading & Services', 'sealandqatar' ),
		'ship-chandelling'           => __( '2. Ship Chandelling & Marine Supply', 'sealandqatar' ),
		'marine-engineering'         => __( '3. Marine Engineering & Machining', 'sealandqatar' ),
		'fuel-injection'             => __( '4. Fuel Injection & Spare Parts', 'sealandqatar' ),
		'generator-servicing'        => __( '5. Generator Servicing & Repair', 'sealandqatar' ),
		'navigation-systems'         => __( '6. Navigation & Vessel Traffic Systems', 'sealandqatar' ),
	);
	?>
	<p style="font-size: 13px; color: #555; margin-bottom: 10px;">
		<?php esc_html_e( 'Select the technical division this page represents when using the "Service Detail Template". If set to Auto-Detect, the template matches the page title or slug automatically.', 'sealandqatar' ); ?>
	</p>
	<select name="sealand_service_key" id="sealand_service_key" style="width: 100%; padding: 6px; border-radius: 4px;">
		<?php foreach ( $divisions as $key => $label ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current_key, $key ); ?>>
				<?php echo esc_html( $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p style="font-size: 12px; color: #777; margin-top: 8px;">
		<em><?php esc_html_e( 'Tip: Make sure "Service Detail Template" is selected under Page Attributes on the right.', 'sealandqatar' ); ?></em>
	</p>
	<?php
}

/**
 * Save the Service Division Meta Box Value
 *
 * @param int $post_id Post ID.
 */
function sealand_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['sealand_service_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['sealand_service_meta_nonce'], 'sealand_save_service_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sealand_service_key'] ) ) {
		$service_key = sanitize_key( $_POST['sealand_service_key'] );
		if ( empty( $service_key ) ) {
			delete_post_meta( $post_id, '_sealand_service_key' );
		} else {
			update_post_meta( $post_id, '_sealand_service_key', $service_key );
		}
	}
}
add_action( 'save_post_page', 'sealand_save_service_meta' );
