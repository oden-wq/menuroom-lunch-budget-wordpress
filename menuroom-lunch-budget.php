<?php
/**
 * Plugin Name: MenuRoom Lunch Budget
 * Plugin URI: https://github.com/oden-wq/menuroom-lunch-budget-wordpress
 * Description: Compare restaurant and packed lunches using your own prices. No account, API or external requests.
 * Version: 1.0.2
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: WebFinance
 * Author URI: https://menuroom.com/
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: menuroom-lunch-budget
 *
 * @package menuroom_lunch_budget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the local widget assets. */
function menuroom_lunch_budget_register_assets() {
	wp_register_style( 'menuroom-lunch-budget', plugins_url( 'assets/widget.css', __FILE__ ), array(), '1.0.2' );
	wp_register_script( 'menuroom-lunch-budget', plugins_url( 'assets/widget.js', __FILE__ ), array(), '1.0.2', true );
}
add_action( 'wp_enqueue_scripts', 'menuroom_lunch_budget_register_assets' );

/**
 * Render an independent local-only calculator.
 *
 * @param array $atts Shortcode attributes.
 * @return string Widget HTML.
 */
function menuroom_lunch_budget_render( $atts = array() ) {
	$atts = shortcode_atts( array( 'show_link' => 'no' ), $atts, 'menuroom_lunch_budget' );
	menuroom_lunch_budget_register_assets();
	wp_enqueue_style( 'menuroom-lunch-budget' );
	wp_enqueue_script( 'menuroom-lunch-budget' );
	$messages = array(
		'invalid' => __( 'Use whole lunch days and make restaurant days no greater than planned days. Prices must be between 0 and 100,000.', 'menuroom-lunch-budget' ),
		'mixed' => __( 'Planned lunch cost', 'menuroom-lunch-budget' ),
		'all' => __( 'All restaurant lunches', 'menuroom-lunch-budget' ),
		'difference' => __( 'Difference versus all restaurant lunches', 'menuroom-lunch-budget' ),
		'packedDays' => __( 'Packed lunch days', 'menuroom-lunch-budget' ),
		'average' => __( 'Average cost per lunch', 'menuroom-lunch-budget' ),
		'ready' => __( 'Result ready.', 'menuroom-lunch-budget' ),
		'empty' => __( 'Enter your values, then select Calculate.', 'menuroom-lunch-budget' ),
		'calculate' => __( 'Calculate', 'menuroom-lunch-budget' ),
		'download' => __( 'Download result', 'menuroom-lunch-budget' ),
		'noscript' => __( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'menuroom-lunch-budget' ),
	);
	ob_start();
	?>
<section class="wfp-tool wp-exclude-emoji menuroom_lunch_budget-tool" aria-label="<?php echo esc_attr__( 'MenuRoom Lunch Budget', 'menuroom-lunch-budget' ); ?>" data-messages="<?php echo esc_attr( wp_json_encode( $messages ) ); ?>">
<h3><?php esc_html_e( 'MenuRoom Lunch Budget', 'menuroom-lunch-budget' ); ?></h3>
<p><?php esc_html_e( 'Enter all prices in the same currency, including drinks and fees you want to compare. This does not retrieve menus or exchange rates.', 'menuroom-lunch-budget' ); ?></p>
<form>
<label><span><?php esc_html_e( 'Planned lunch days', 'menuroom-lunch-budget' ); ?></span><input data-field="days" type="number" value="20" min="1" max="366" step="1" required></label>
<label><span><?php esc_html_e( 'Restaurant lunch days', 'menuroom-lunch-budget' ); ?></span><input data-field="out" type="number" value="8" min="0" max="366" step="1" required></label>
<label><span><?php esc_html_e( 'Restaurant lunch price', 'menuroom-lunch-budget' ); ?></span><input data-field="restaurant" type="number" value="125.50" min="0" max="100000" step="0.01" required></label>
<label><span><?php esc_html_e( 'Packed lunch price', 'menuroom-lunch-budget' ); ?></span><input data-field="packed" type="number" value="35.20" min="0" max="100000" step="0.01" required></label>
<label><span><?php esc_html_e( 'Currency', 'menuroom-lunch-budget' ); ?></span><select data-field="currency"><option>SEK</option><option>EUR</option><option>USD</option><option>GBP</option><option>DKK</option><option>NOK</option></select></label>
<div class="wfp-wide wfp-actions"><button type="submit"><?php esc_html_e( 'Calculate', 'menuroom-lunch-budget' ); ?></button><button type="button" data-action="download" disabled><?php esc_html_e( 'Download result', 'menuroom-lunch-budget' ); ?></button></div>
</form>
<p class="wfp-error wp-exclude-emoji" role="alert" data-error></p>
<div class="wfp-result"><p class="wp-exclude-emoji" role="status" aria-live="polite" data-status><?php esc_html_e( 'Enter your values, then select Calculate.', 'menuroom-lunch-budget' ); ?></p><textarea class="wp-exclude-emoji" data-result readonly aria-label="<?php echo esc_attr__( 'Calculated result', 'menuroom-lunch-budget' ); ?>" hidden></textarea></div>
<noscript><p><?php esc_html_e( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'menuroom-lunch-budget' ); ?></p></noscript>
<?php if ( in_array( strtolower( $atts['show_link'] ), array( 'yes', 'true', '1' ), true ) ) : ?>
<p><a href="https://menuroom.com/"><?php esc_html_e( 'MenuRoom — restaurant menus and lunch inspiration', 'menuroom-lunch-budget' ); ?></a></p>
<?php endif; ?>
</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'menuroom_lunch_budget', 'menuroom_lunch_budget_render' );
