<?php
/**
 * Plugin Name: Estreat NDPA 72-Hour Breach Clock & CAR Deadline Calculator
 * Plugin URI:  https://estreat.ng/tools/breach-clock/
 * Description: Embeds deterministic Nigeria Data Protection Act (NDPA) 2023 72-hour WAT breach notification and GAID 2025 Article 10 Compliance Audit Return (CAR) deadline calculators via shortcodes with zero external tracking.
 * Version:     1.0.0
 * Author:      Estreat Solutions Limited
 * Author URI:  https://estreat.ng/
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: estreat-ndpa-breach-clock
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ESTREAT_NDPA_WP_VERSION', '1.0.0' );

function estreat_ndpa_enqueue_assets() {
    wp_register_script(
        'estreat-ndpa-calculators',
        plugins_url( 'assets/calculators.js', __FILE__ ),
        array(),
        ESTREAT_NDPA_WP_VERSION,
        true
    );
    wp_register_style(
        'estreat-ndpa-calculators',
        plugins_url( 'assets/calculators.css', __FILE__ ),
        array(),
        ESTREAT_NDPA_WP_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'estreat_ndpa_enqueue_assets' );

function estreat_ndpa_breach_clock_shortcode() {
    wp_enqueue_script( 'estreat-ndpa-calculators' );
    wp_enqueue_style( 'estreat-ndpa-calculators' );

    ob_start();
    ?>
    <div class="estreat-ndpa-widget" data-estreat-widget="breach-clock">
        <h3><?php echo esc_html__( 'NDPA 2023 72-Hour Breach Notification Clock (WAT)', 'estreat-ndpa-breach-clock' ); ?></h3>
        <p><?php echo esc_html__( 'Enter when your organisation became aware of the personal data breach (West Africa Time, UTC+1) to compute the NDPA section 40 statutory 72-hour notification deadline.', 'estreat-ndpa-breach-clock' ); ?></p>
        <label>
            <span><?php echo esc_html__( 'Awareness Date & Time (WAT):', 'estreat-ndpa-breach-clock' ); ?></span>
            <input type="datetime-local" class="estreat-breach-input" />
        </label>
        <button type="button" class="estreat-btn estreat-breach-calc"><?php echo esc_html__( 'Calculate 72-Hour Deadline', 'estreat-ndpa-breach-clock' ); ?></button>
        <div class="estreat-result" aria-live="polite"></div>
        <p class="estreat-note"><?php echo esc_html__( 'Reference tool by Estreat Solutions Limited (Lagos, Nigeria). Estreat is a software company, not a licensed DPCO or law firm.', 'estreat-ndpa-breach-clock' ); ?></p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'estreat_ndpa_breach_clock', 'estreat_ndpa_breach_clock_shortcode' );

function estreat_ndpa_car_deadline_shortcode() {
    wp_enqueue_script( 'estreat-ndpa-calculators' );
    wp_enqueue_style( 'estreat-ndpa-calculators' );

    ob_start();
    ?>
    <div class="estreat-ndpa-widget" data-estreat-widget="car-deadline">
        <h3><?php echo esc_html__( 'NDPC Compliance Audit Return (CAR) Deadline Checker (GAID 2025)', 'estreat-ndpa-breach-clock' ); ?></h3>
        <p><?php echo esc_html__( 'Check your annual 31 March vs 15-month initial CAR filing obligation under GAID 2025 Article 10(7) and 10(8).', 'estreat-ndpa-breach-clock' ); ?></p>
        <label>
            <span><?php echo esc_html__( 'Incorporation Date:', 'estreat-ndpa-breach-clock' ); ?></span>
            <input type="date" class="estreat-car-date" />
        </label>
        <label>
            <span><?php echo esc_html__( 'DCPMI Tier:', 'estreat-ndpa-breach-clock' ); ?></span>
            <select class="estreat-car-tier">
                <option value="UHL">Ultra-High Level (UHL)</option>
                <option value="EHL">Extra-High Level (EHL)</option>
                <option value="OHL">Ordinary-High Level (OHL)</option>
            </select>
        </label>
        <button type="button" class="estreat-btn estreat-car-calc"><?php echo esc_html__( 'Check CAR Filing Rule', 'estreat-ndpa-breach-clock' ); ?></button>
        <div class="estreat-result" aria-live="polite"></div>
        <p class="estreat-note"><?php echo esc_html__( 'Reference tool by Estreat Solutions Limited. Confirm filing eligibility and statutory notices with a licensed Nigerian DPCO.', 'estreat-ndpa-breach-clock' ); ?></p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'estreat_ndpa_car_deadline', 'estreat_ndpa_car_deadline_shortcode' );
