<?php
/**
 * PHPUnit bootstrap: the shared Naked Cat Plugins test library does the work.
 *
 * @package NakedCatPlugins\LangAttr
 */

$nakedcatplugins_lang_attr_tests_lib = getenv( 'NAKEDCAT_TESTS_LIB' ) ? getenv( 'NAKEDCAT_TESTS_LIB' ) : getenv( 'HOME' ) . '/.claude/skills/nakedcat-plugin-tests';
if ( ! file_exists( $nakedcatplugins_lang_attr_tests_lib . '/php/bootstrap.php' ) ) {
	fwrite( STDERR, "The nakedcat-plugin-tests library was not found at {$nakedcatplugins_lang_attr_tests_lib}. Set NAKEDCAT_TESTS_LIB.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
	exit( 1 );
}
require $nakedcatplugins_lang_attr_tests_lib . '/php/bootstrap.php';

require_once __DIR__ . '/TestCase.php';
