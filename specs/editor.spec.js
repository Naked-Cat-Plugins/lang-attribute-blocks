/**
 * The block editor: the language in the List View, the Block Language panel and the post type's
 * language panel.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );

const nc = require( process.env.NAKEDCAT_TESTS_LIB + '/js/helpers.js' );
const { pageId, postId } = JSON.parse( fs.readFileSync( path.join( __dirname, '.fixtures.json' ), 'utf8' ) );

/**
 * Open a post in the block editor, without the welcome guide.
 *
 * @param {import('@playwright/test').Page} page
 * @param {number}                          id   Post ID.
 */
async function openEditor( page, id ) {
	await nc.login( page );
	await page.goto( `/wp-admin/post.php?post=${ id }&action=edit` );
	await page.waitForFunction( () => window.wp?.data?.select( 'core/editor' )?.getCurrentPostId() );
	await page.evaluate( () => {
		window.wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'welcomeGuide', false );
		window.wp.data.dispatch( 'core/preferences' ).set( 'core', 'welcomeGuide', false );
	} );
}

test( 'List View shows each block language next to its name', async ( { page } ) => {
	await openEditor( page, pageId );
	await page.evaluate( () => window.wp.data.dispatch( 'core/editor' ).setIsListViewOpened( true ) );
	const rows = page.locator( '.block-editor-list-view-leaf[aria-level="1"] .block-editor-list-view-block-select-button' );
	await expect( rows ).toHaveCount( 4 );
	await expect( rows.nth( 0 ) ).toContainText( 'Group (pt-PT)' );
	// A custom name and a variation's title are kept
	await expect( rows.nth( 1 ) ).toContainText( 'Hero (fr)' );
	await expect( rows.nth( 2 ) ).toContainText( 'Row (de)' );
	await expect( rows.nth( 3 ) ).not.toContainText( '(' );
} );

test( 'Block Language panel starts closed', async ( { page } ) => {
	await openEditor( page, pageId );
	await page.evaluate( () => {
		const { select, dispatch } = window.wp.data;
		dispatch( 'core/edit-post' ).openGeneralSidebar( 'edit-post/block' );
		dispatch( 'core/block-editor' ).selectBlock( select( 'core/block-editor' ).getBlockOrder()[ 0 ] );
	} );
	const toggle = page.getByRole( 'button', { name: 'Block Language', exact: true } );
	await expect( toggle ).toBeVisible();
	await expect( toggle ).toHaveAttribute( 'aria-expanded', 'false' );
} );

for ( const [ label, getId, title ] of [
	[ 'page', () => pageId, 'Page Language' ],
	[ 'post', () => postId, 'Post Language' ],
] ) {
	test( `Language panel on a ${ label } is named after its post type`, async ( { page } ) => {
		await openEditor( page, getId() );
		await page.evaluate( () => window.wp.data.dispatch( 'core/edit-post' ).openGeneralSidebar( 'edit-post/document' ) );
		await expect( page.getByRole( 'button', { name: title, exact: true } ) ).toBeVisible();
	} );
}
