<?php
/**
 * Plugin Name:       Vedarr Construction Cost Calculator
 * Description:       A modern dynamic Gutenberg block for calculating construction costs for WooCommerce products using ACF.
 * Version:           1.0.0
 * Author:            Vedarr
 * Text Domain:       vedarr-ccc
 * Requires at least: 6.0
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the block using the metadata loaded from the `block.json` file.
 */
function vedarr_ccc_register_block() {
	register_block_type_from_metadata(
		__DIR__ . '/build',
		array(
			'render_callback' => 'vedarr_ccc_render_callback',
		)
	);
}
add_action( 'init', 'vedarr_ccc_register_block' );

/**
 * Render callback for the dynamic block.
 */
function vedarr_ccc_render_callback( $attributes, $content, $block ) {
	if ( ! is_product() ) {
		return '';
	}

	// Helper to clean numeric values
	$clean_number = function( $val ) {
		if ( ! $val ) return 0;
		$val = preg_replace( '/[^0-9\.-]/', '', str_replace( ',', '', (string)$val ) );
		return floatval( $val );
	};

	$product_id = get_the_ID();
	$area_field = isset( $attributes['areaField'] ) ? $attributes['areaField'] : 'area';
	$raw_area   = get_field( $area_field, $product_id );
	$area       = $clean_number( $raw_area );

	if ( $area <= 0 ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<div style="border:1px dashed red; padding:10px; background:#fff; color:#d63638;">Vedarr Calculator: Area field "' . esc_html($area_field) . '" is empty or zero for this product. Calculation aborted.</div>';
		}
		return '';
	}

	// Tiers and fields configuration
	$tiers = array( 'basic', 'standard', 'luxury' );
	$items = array(
		'substructure' => 'Substructure',
		'superstructure' => 'Superstructure',
		'roof' => 'Roof',
		'doors' => 'Doors',
		'windows' => 'Windows',
		'finishes' => 'Finishes',
		'decorations' => 'Decorations',
		'plumbing' => 'Plumbing Installations',
		'electrical' => 'Electrical Installations',
	);

	$data = array();
	$debug_info = array( 'area' => $area, 'calculations' => array() );

	foreach ( $tiers as $tier ) {
		$tier_total = 0;
		$tier_data  = array();
		$attr_key   = "{$tier}Multipliers";
		$multipliers = isset( $attributes[$attr_key] ) ? $attributes[$attr_key] : array();

		foreach ( $items as $key => $label ) {
			// Logic:
			// 1. Check if an ACF field exists for this specific tier/item (legacy/override)
			// 2. Otherwise use the multiplier set in the block settings
			$acf_value = get_field( "{$tier}_{$key}", $product_id );
			
			if ( $acf_value !== null && $acf_value !== false && $acf_value !== '' ) {
				$multiplier = $clean_number( $acf_value );
				$source = 'ACF Override';
			} else {
				$multiplier = isset( $multipliers[$key] ) ? floatval( $multipliers[$key] ) : 0;
				$source = 'Block Setting';
			}

			$cost = $area * $multiplier;
			
			$tier_data[] = array(
				'label'     => $label,
				'cost'      => $cost,
				'formatted' => wc_price( $cost ),
			);
			$tier_total += $cost;

			$debug_info['calculations'][] = array(
				'tier' => $tier,
				'item' => $key,
				'multiplier' => $multiplier,
				'source' => $source,
				'cost' => $cost
			);
		}

		$data[ $tier ] = array(
			'items' => $tier_data,
			'total' => $tier_total,
			'formatted_total' => wc_price( $tier_total ),
		);
	}

	// Check if user is restricted (subscriber or not logged in)
	$is_logged_in = is_user_logged_in();
	$is_restricted = ! $is_logged_in || in_array( 'subscriber', (array) wp_get_current_user()->roles );
	
	// Get WASM subscription product ID and generate upgrade URL
	$wasm_settings = get_option( 'wasm_settings' );
	$premium_product_id = isset( $wasm_settings['product_id'] ) ? $wasm_settings['product_id'] : 0;
	$upgrade_url = $premium_product_id ? home_url( '/checkout/?add-to-cart=' . $premium_product_id ) : '#';
	
	// WooCommerce My Account URL for login
	$login_url = class_exists( 'WooCommerce' ) ? get_permalink( get_option('woocommerce_myaccount_page_id') ) : wp_login_url( get_permalink() );

	// Prepare additional config for JS
	$config = array(
		'data'          => $data,
		'is_restricted' => $is_restricted,
		'upgrade_url'   => $upgrade_url,
		'login_url'     => $login_url,
		'is_logged_in'  => $is_logged_in,
	);

	// Enqueue frontend assets
	wp_enqueue_style(
		'vedarr-ccc-style',
		plugins_url( '/assets/style.css', __FILE__ ),
		array(),
		filemtime( plugin_dir_path( __FILE__ ) . '/assets/style.css' )
	);

	wp_enqueue_script(
		'vedarr-ccc-calculator',
		plugins_url( '/assets/calculator.js', __FILE__ ),
		array(),
		filemtime( plugin_dir_path( __FILE__ ) . '/assets/calculator.js' ),
		true
	);

	// Pass data to JS
	$calculator_id = uniqid( 'vedarr_ccc_' );
	wp_add_inline_script(
		'vedarr-ccc-calculator',
		'window.' . $calculator_id . ' = ' . wp_json_encode( $config ) . ';',
		'before'
	);

	ob_start();
	include plugin_dir_path( __FILE__ ) . 'render/render.php';
	
	// Add debug info for admins
	if ( current_user_can( 'manage_options' ) && isset($_GET['debug_ccc']) ) {
		echo '<div style="background:#fff; color:#000; padding:15px; border:2px solid #2271b1; margin-top:20px; font-family:monospace; font-size:12px; max-height:400px; overflow:auto; border-radius:4px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">';
		echo '<h3 style="margin-top:0;">Vedarr Calculator Debug</h3>';
		echo '<strong>Area:</strong> ' . esc_html($area) . '<br><br>';
		echo '<table style="width:100%; border-collapse:collapse;">';
		echo '<thead><tr style="text-align:left; border-bottom:1px solid #ddd;"><th>Tier</th><th>Item</th><th>Multiplier</th><th>Source</th><th>Cost</th></tr></thead><tbody>';
		foreach($debug_info['calculations'] as $calc) {
			echo "<tr style='border-bottom:1px solid #eee;'><td>{$calc['tier']}</td><td>{$calc['item']}</td><td>{$calc['multiplier']}</td><td><small>{$calc['source']}</small></td><td>" . wc_price($calc['cost']) . "</td></tr>";
		}
		echo '</tbody></table>';
		echo '</div>';
	}
	
	return ob_get_clean();
}

/**
 * Restrict block to Product post type in the editor.
 */
function vedarr_ccc_allowed_block_types( $allowed_block_types, $editor_context ) {
	if ( 'product' !== $editor_context->post->post_type ) {
		// This logic is usually handled via block.json's "parent" or "supports"
		// but block registration can also filter it.
	}
	return $allowed_block_types;
}
