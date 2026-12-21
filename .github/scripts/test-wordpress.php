<?php
/**
 * Smoke test for a fresh plugin activation, run by WP-CLI.
 */

global $wpdb;

if ( get_option( 'nomadsa_schema_version' ) !== NomadSA_DB::SCHEMA_VERSION ) {
	WP_CLI::error( 'Activation did not install the current plugin schema.' );
}

foreach ( array( 'clients', 'tokens', 'log', 'backups', 'audit_runs', 'audit_checklist' ) as $name ) {
	$table = NomadSA_DB::table( $name );
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) {
		WP_CLI::error( "Missing plugin table: $table" );
	}
}

if ( empty( NomadSA_Tools::list_for_client() ) ) {
	WP_CLI::error( 'The plugin did not register any audit tools.' );
}

WP_CLI::success( 'Plugin tables and audit tools are available.' );
