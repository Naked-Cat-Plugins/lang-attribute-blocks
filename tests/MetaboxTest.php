<?php
/**
 * The classic editor metabox.
 *
 * @package NakedCatPlugins\LangAttr
 */

namespace NakedCatPlugins\LangAttr\Tests;

/**
 * The metabox is named after the post type it is on.
 */
final class MetaboxTest extends TestCase {

	/**
	 * The classic editor's post screen, with the metaboxes registered there put back afterwards.
	 */
	protected function setUp(): void {
		parent::setUp();
		$boxes  = $GLOBALS['wp_meta_boxes'] ?? null;
		$screen = $GLOBALS['current_screen'] ?? null;
		$this->on_teardown(
			function () use ( $boxes, $screen ) {
				$GLOBALS['wp_meta_boxes']  = $boxes; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				$GLOBALS['current_screen'] = $screen; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			}
		);
		require_once ABSPATH . 'wp-admin/includes/template.php';
		require_once ABSPATH . 'wp-admin/includes/screen.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-screen.php';
		$GLOBALS['current_screen'] = new class() { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			/**
			 * Not the block editor.
			 *
			 * @return bool
			 */
			public function is_block_editor() {
				return false;
			}

			/**
			 * In wp-admin.
			 *
			 * @return bool
			 */
			public function in_admin() {
				return true;
			}
		};
	}

	/**
	 * "Page Language" on pages, "Post Language" on posts.
	 */
	public function test_title_names_the_post_type(): void {
		$this->plugin->add_classic_editor_metabox();
		$this->assertSame( 'Page Language', $GLOBALS['wp_meta_boxes']['page']['side']['default']['nakedcatplugins_page_language']['title'] );
		$this->assertSame( 'Post Language', $GLOBALS['wp_meta_boxes']['post']['side']['default']['nakedcatplugins_page_language']['title'] );
	}
}
