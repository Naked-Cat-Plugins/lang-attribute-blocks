/**
 * Creates a page with blocks in other languages, and a post, and removes both at the end.
 *
 * Runs through ~/.claude/skills/nakedcat-plugin-tests/bin/run-tests.sh, which provides the
 * install, the test admin and the shared helpers.
 */
const fs = require( 'fs' );
const path = require( 'path' );

if ( ! process.env.NAKEDCAT_TESTS_LIB ) {
	throw new Error( 'Run the specs through ~/.claude/skills/nakedcat-plugin-tests/bin/run-tests.sh' );
}
const nc = require( process.env.NAKEDCAT_TESTS_LIB + '/js/helpers.js' );

const FIXTURES = path.join( __dirname, '.fixtures.json' );

// A Group in pt-PT, a renamed Group in fr, a Row (Group variation) in de, and a Group without a language
const CONTENT = [
	'<!-- wp:group {"lang":"pt-PT","dir":"ltr","layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Olá</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
	'<!-- wp:group {"metadata":{"name":"Hero"},"lang":"fr","dir":"ltr","layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Bonjour</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
	'<!-- wp:group {"lang":"de","dir":"ltr","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Hallo</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
	'<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Hello</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
].join( '\n\n' );

/**
 * Create a published post of a type.
 *
 * @param {string} type    Post type.
 * @param {string} content Post content.
 * @return {number} Post ID.
 */
function createPost( type, content ) {
	return Number(
		nc.wpEval(
			`echo wp_insert_post( array( 'post_type' => '${ type }', 'post_status' => 'publish', 'post_title' => 'nakedcat test ${ type }', 'post_content' => base64_decode( '${ Buffer.from( content ).toString( 'base64' ) }' ) ) );`
		)
	);
}

module.exports = async () => {
	const pageId = createPost( 'page', CONTENT );
	const postId = createPost( 'post', '<!-- wp:paragraph --><p>Hello</p><!-- /wp:paragraph -->' );
	fs.writeFileSync( FIXTURES, JSON.stringify( { pageId, postId } ) );
	return async () => {
		nc.wpEval( `wp_delete_post( ${ pageId }, true ); wp_delete_post( ${ postId }, true );` );
		fs.rmSync( FIXTURES, { force: true } );
	};
};
