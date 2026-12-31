<?php
/**
 * Offers new versions published on GitHub in WordPress, hence in tools such as MainWP.
 */
namespace Create2be\FormEnhancements\Updates;

defined( 'ABSPATH' ) || exit;

// Same value as the Update URI header. Also the base of every address used below.
const REPOSITORY = 'https://github.com/Create2be/create2be-divi-form-enhancements';
// Installation folder and main file. Must never change.
const SLUG = 'create2be-divi-form-enhancements';

add_filter( 'update_plugins_github.com', __NAMESPACE__ . '\\offer_update', 10, 3 );
add_filter( 'plugins_api', __NAMESPACE__ . '\\update_details', 10, 3 );

/**
 * Reads the description of the latest release. Published by .github/workflows/release.yml.
 * No GitHub API call, hence no quota. WordPress limits how often updates are checked.
 */
function latest_release(): ?array {
	$response = wp_safe_remote_get( REPOSITORY . '/releases/latest/download/update.json', array(
		'timeout' => 5,
		'limit_response_size' => 8192,
		'user-agent' => 'WordPress', // The default value would disclose the site address.
	) );
	if ( wp_remote_retrieve_response_code( $response ) !== 200 ) {
		return null;
	}
	$release = json_decode( wp_remote_retrieve_body( $response ), true, 4 );
	foreach ( array( 'version', 'requires', 'requires_php', 'tested' ) as $key ) {
		if ( ! is_string( $release[ $key ] ?? null ) || ! preg_match( '/^\d+(\.\d+){1,3}$/D', $release[ $key ] ) ) {
			return null;
		}
	}
	// Built here, so that the release file cannot point to another address.
	$release['package'] = REPOSITORY . '/releases/download/' . $release['version'] . '/' . basename( REPOSITORY ) . '.zip';
	return $release;
}

function offer_update( $update, $plugin, $file ) {
	if ( ( $plugin['UpdateURI'] ?? '' ) !== REPOSITORY || $file !== plugin_basename( __DIR__ . '/' . SLUG . '.php' ) ) {
		return $update;
	}
	$release = latest_release();
	return $release ? array( 'slug' => SLUG, 'url' => REPOSITORY ) + $release : $update;
}

/** Content of the "View details" window. */
function update_details( $result, $action, $args ) {
	if ( $action !== 'plugin_information' || ( ( (object) $args )->slug ?? '' ) !== SLUG ) {
		return $result;
	}
	$release = latest_release();
	if ( ! $release ) {
		return new \WP_Error( 'c2b_release', __( 'An error has occurred. Please reload the page and try again.' ) );
	}
	$plugin = get_file_data( __DIR__ . '/' . SLUG . '.php', array( 'name' => 'Plugin Name' ) );
	return (object) ( array(
		'name' => $plugin['name'],
		'slug' => SLUG,
		'author' => '<a href="https://create2.be">Create2be</a>',
		'homepage' => REPOSITORY,
		'download_link' => $release['package'],
		'sections' => array(
			'changelog' => '<p><a href="' . esc_url( REPOSITORY . '/releases' ) . '" target="_blank" rel="noopener">GitHub</a></p>',
		),
	) + $release );
}
