<?php
/**
 * Uninstall handler.
 *
 * Runs when the plugin is deleted from the WordPress admin. Phase 0 stores no
 * options, custom tables or scheduled events, so there is nothing to clean up
 * yet. Future phases (e.g. a product-seeder flag) should remove their data here.
 *
 * @package SMG\Appliances
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Nothing persistent to remove yet.
