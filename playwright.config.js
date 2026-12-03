// @ts-check
// Run through ~/.claude/skills/nakedcat-plugin-tests/bin/run-tests.sh . --e2e
const { defineConfig, devices } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: './specs',
	fullyParallel: false,
	workers: 1,
	retries: 0,
	reporter: 'list',
	timeout: 60000,
	// Creates the page and post the specs open, and removes them at the end
	globalSetup: require.resolve( './specs/global-setup.js' ),

	use: {
		...devices[ 'Desktop Chrome' ],
		baseURL: process.env.WP_BASE_URL,
		ignoreHTTPSErrors: true, // the Mac's local dev cert is self-signed
		screenshot: 'only-on-failure',
		// WordPress 7.2's admin animates page changes (View Transitions); reduced motion turns them off.
		contextOptions: { reducedMotion: 'reduce' },
		trace: 'retain-on-failure',
	},
} );
