<?php
/**
 * RFQ & Contact Form AJAX Email Handler & Lead Storage
 *
 * Handles AJAX form submissions across the website and dispatches formatted
 * notifications simultaneously to marketing@sealandqatar.com and sales@sealandqatar.com.
 * Also stores inquiries securely in WordPress Admin under "Inquiries (RFQ)".
 *
 * @package SealandQatar
 * @version 2.6.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Custom Post Type for Inquiries / RFQ Leads
 */
function sealand_register_inquiries_cpt() {
	$labels = array(
		'name'               => __( 'Inquiries (RFQ)', 'sealandqatar' ),
		'singular_name'      => __( 'RFQ Inquiry', 'sealandqatar' ),
		'menu_name'          => __( 'Inquiries (RFQ)', 'sealandqatar' ),
		'all_items'          => __( 'All Inquiries', 'sealandqatar' ),
		'view_item'          => __( 'View Inquiry', 'sealandqatar' ),
		'search_items'       => __( 'Search Inquiries', 'sealandqatar' ),
		'not_found'          => __( 'No inquiries found', 'sealandqatar' ),
		'not_found_in_trash' => __( 'No inquiries in Trash', 'sealandqatar' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 26,
		'menu_icon'          => 'dashicons-email-alt',
		'supports'           => array( 'title', 'editor' ),
	);

	register_post_type( 'sealand_inquiry', $args );
}
add_action( 'init', 'sealand_register_inquiries_cpt' );

/**
 * Custom Admin Columns for Inquiries CPT
 */
function sealand_inquiry_columns( $columns ) {
	$new_columns = array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Client / Vessel', 'sealandqatar' ),
		'division' => __( 'Division / Service', 'sealandqatar' ),
		'contact'  => __( 'Contact Details', 'sealandqatar' ),
		'date'     => __( 'Date Submitted', 'sealandqatar' ),
	);
	return $new_columns;
}
add_filter( 'manage_sealand_inquiry_posts_columns', 'sealand_inquiry_columns' );

function sealand_inquiry_custom_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'division':
			$div = get_post_meta( $post_id, '_rfq_service', true );
			echo esc_html( $div ? $div : 'General Inquiry' );
			break;
		case 'contact':
			$email = get_post_meta( $post_id, '_rfq_email', true );
			$phone = get_post_meta( $post_id, '_rfq_phone', true );
			if ( $email ) {
				echo '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a><br>';
			}
			if ( $phone ) {
				echo '<a href="' . esc_url( 'tel:' . $phone ) . '">' . esc_html( $phone ) . '</a>';
			}
			break;
	}
}
add_action( 'manage_sealand_inquiry_posts_custom_column', 'sealand_inquiry_custom_column_content', 10, 2 );

/**
 * Handle AJAX RFQ & Form Submissions
 */
function sealand_handle_rfq_ajax_submission() {
	// 1. Security Nonce Check
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'sealand_rfq_nonce' ) ) {
		wp_send_json_error( array(
			'message' => __( 'Security verification failed. Please refresh the page and try again.', 'sealandqatar' ),
		) );
	}

	// 2. Anti-Spam Honeypot Check
	if ( ! empty( $_POST['sealand_honey_check'] ) ) {
		// Bot caught in honeypot
		wp_send_json_error( array(
			'message' => __( 'Spam detection triggered.', 'sealandqatar' ),
		) );
	}

	// 3. Sanitize Inputs
	$name     = isset( $_POST['rfq_name'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_name'] ) ) : '';
	$company  = isset( $_POST['rfq_company'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_company'] ) ) : '';
	$email    = isset( $_POST['rfq_email'] ) ? sanitize_email( wp_unslash( $_POST['rfq_email'] ) ) : '';
	$phone    = isset( $_POST['rfq_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_phone'] ) ) : '';
	$service  = isset( $_POST['rfq_service'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_service'] ) ) : 'Marine Technical Service';
	$message  = isset( $_POST['rfq_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['rfq_message'] ) ) : '';
	$page_url = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : home_url();

	// 4. Basic Validation
	if ( empty( $name ) || ( empty( $email ) && empty( $phone ) ) || empty( $message ) ) {
		wp_send_json_error( array(
			'message' => __( 'Please complete all required fields (Name, Contact Email or Phone, and Specifications).', 'sealandqatar' ),
		) );
	}

	$ip_address   = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'Unknown' );
	$current_time = current_time( 'Y-m-d H:i:s' );

	// 5. Store Lead in WordPress Admin Database
	$post_title = '[' . $service . '] ' . $name . ( $company ? ' (' . $company . ')' : '' );
	$post_id    = wp_insert_post( array(
		'post_type'    => 'sealand_inquiry',
		'post_status'  => 'publish',
		'post_title'   => $post_title,
		'post_content' => wp_kses_post( $message ),
	) );

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_rfq_name', $name );
		update_post_meta( $post_id, '_rfq_company', $company );
		update_post_meta( $post_id, '_rfq_email', $email );
		update_post_meta( $post_id, '_rfq_phone', $phone );
		update_post_meta( $post_id, '_rfq_service', $service );
		update_post_meta( $post_id, '_rfq_page_url', $page_url );
		update_post_meta( $post_id, '_rfq_ip', $ip_address );
	}

	// 6. Dual Email Recipients (Per Client Requirement)
	$recipients = array(
		'marketing@sealandqatar.com',
		'sales@sealandqatar.com',
	);

	$subject = '⚡ New RFQ Inquiry: [' . $service . '] - ' . $name . ( $company ? ' (' . $company . ')' : '' );

	// 7. Branded HTML Email Template
	$email_body = '<!DOCTYPE html>
	<html>
	<head>
		<meta charset="UTF-8">
		<title>' . esc_html( $subject ) . '</title>
	</head>
	<body style="margin: 0; padding: 30px 10px; background-color: #F2F4F7; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; color: #1C1C1C;">
		<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
			<tr>
				<td align="center">
					<table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
						
						<!-- Header -->
						<tr>
							<td style="background-color: #0A2A5E; padding: 25px 30px; text-align: left; border-bottom: 4px solid #E8871E;">
								<span style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #2E8BC0; font-weight: 700; display: block; margin-bottom: 4px;">SEALAND MARINE SERVICES QATAR</span>
								<h1 style="color: #FFFFFF; font-size: 20px; margin: 0; font-weight: 700;">New RFQ / Quotation Request</h1>
							</td>
						</tr>

						<!-- Intro -->
						<tr>
							<td style="padding: 25px 30px 15px; background-color: #FAFCFE; border-bottom: 1px solid #E5E9F0;">
								<p style="margin: 0; font-size: 14px; color: #5A6572; line-height: 1.5;">
									A prospective customer has submitted an inquiry via the website form. Details are listed below for fast review and quotation response.
								</p>
							</td>
						</tr>

						<!-- Details Table -->
						<tr>
							<td style="padding: 20px 30px;">
								<table width="100%" cellspacing="0" cellpadding="10" border="0" style="border-collapse: collapse; font-size: 14px;">
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td width="35%" style="color: #5A6572; font-weight: 600;">Client Name:</td>
										<td width="65%" style="color: #0A2A5E; font-weight: 700;">' . esc_html( $name ) . '</td>
									</tr>
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td style="color: #5A6572; font-weight: 600;">Company / Vessel IMO:</td>
										<td style="color: #1C1C1C; font-weight: 600;">' . esc_html( $company ? $company : 'Not Specified' ) . '</td>
									</tr>
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td style="color: #5A6572; font-weight: 600;">Service Division:</td>
										<td style="color: #0F9B8E; font-weight: 700;">' . esc_html( $service ) . '</td>
									</tr>
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td style="color: #5A6572; font-weight: 600;">Email Address:</td>
										<td><a href="mailto:' . esc_attr( $email ) . '" style="color: #0A2A5E; text-decoration: underline; font-weight: 600;">' . esc_html( $email ? $email : 'Not Provided' ) . '</a></td>
									</tr>
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td style="color: #5A6572; font-weight: 600;">Phone / Duty Contact:</td>
										<td><a href="tel:' . esc_attr( $phone ) . '" style="color: #0A2A5E; text-decoration: underline; font-weight: 600;">' . esc_html( $phone ? $phone : 'Not Provided' ) . '</a></td>
									</tr>
									<tr style="border-bottom: 1px solid #EEF2F6;">
										<td style="color: #5A6572; font-weight: 600;">Submitted Time:</td>
										<td style="color: #1C1C1C;">' . esc_html( $current_time ) . ' (AST / Qatar)</td>
									</tr>
									<tr>
										<td style="color: #5A6572; font-weight: 600;">Source Page:</td>
										<td style="font-size: 12px; color: #5A6572;"><a href="' . esc_url( $page_url ) . '" target="_blank" style="color: #2E8BC0;">' . esc_html( $page_url ) . '</a></td>
									</tr>
								</table>

								<!-- Message Box -->
								<div style="margin-top: 25px; padding: 18px 20px; background-color: #F8F9FA; border-left: 4px solid #E8871E; border-radius: 4px;">
									<span style="display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #5A6572; font-weight: 700; margin-bottom: 8px;">Scope of Work / Part Numbers / Details:</span>
									<p style="margin: 0; font-size: 14px; line-height: 1.6; color: #1C1C1C; white-space: pre-line;">' . esc_html( $message ) . '</p>
								</div>
							</td>
						</tr>

						<!-- Action Row -->
						<tr>
							<td style="padding: 10px 30px 25px; text-align: center;">
								<a href="mailto:' . esc_attr( $email ? $email : 'sales@sealandqatar.com' ) . '?subject=' . rawurlencode( 'RE: RFQ - ' . $service . ' - Sealand Marine Services' ) . '" style="display: inline-block; background-color: #E8871E; color: #FFFFFF; padding: 12px 28px; text-decoration: none; border-radius: 5px; font-weight: 700; font-size: 14px; letter-spacing: 0.5px;">Reply to Customer &rarr;</a>
							</td>
						</tr>

						<!-- Footer -->
						<tr>
							<td style="background-color: #0A2A5E; padding: 18px 30px; text-align: center; color: #F2F4F7; font-size: 12px; line-height: 1.5;">
								<strong>Sealand Marine Services W.L.L.</strong><br>
								Salwa Industrial Area, Street 25, Gate-02, Doha, Qatar<br>
								Website: <a href="https://www.sealandqatar.com" style="color: #2E8BC0; text-decoration: none;">www.sealandqatar.com</a> | 24/7 Duty: +974 6607 3429
							</td>
						</tr>

					</table>
				</td>
			</tr>
		</table>
	</body>
	</html>';

	// 8. Headers
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: Sealand Marine Website <no-reply@sealandqatar.com>',
	);
	if ( ! empty( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	// 9. Dispatch Email via wp_mail()
	$mail_sent = wp_mail( $recipients, $subject, $email_body, $headers );

	// 10. Send JSON Response
	wp_send_json_success( array(
		'message'   => __( 'Thank you! Your quotation request has been received by our commercial team. We will contact you within 60 minutes.', 'sealandqatar' ),
		'mail_sent' => (bool) $mail_sent,
		'post_id'   => $post_id,
	) );
}
add_action( 'wp_ajax_sealand_submit_rfq', 'sealand_handle_rfq_ajax_submission' );
add_action( 'wp_ajax_nopriv_sealand_submit_rfq', 'sealand_handle_rfq_ajax_submission' );
