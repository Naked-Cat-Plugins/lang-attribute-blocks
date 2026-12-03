<?php
/**
 * The faint front-end outline for elements in the page's own language.
 *
 * @package NakedCatPlugins\LangAttr
 */

namespace NakedCatPlugins\LangAttr\Tests;

/**
 * With highlighting on, elements whose lang is the page's own get a faint outline.
 */
final class HighlightTest extends TestCase {

	/**
	 * The plugin's style handle.
	 */
	private const HANDLE = 'nakedcatplugins-lang-attribute-blocks-style';

	/**
	 * Highlighting on, an administrator logged in, the style not enqueued yet.
	 */
	protected function setUp(): void {
		parent::setUp();
		$this->add_test_filter( 'pre_option_nakedcatplugins_lang_attr_highlight_blocks', '__return_true' );
		$this->log_in_as_admin();
		wp_deregister_style( self::HANDLE );
		$this->on_teardown(
			function () {
				wp_deregister_style( self::HANDLE );
			}
		);
	}

	/**
	 * The inline CSS added to the plugin's style on a page.
	 *
	 * @param int $post_id The page ID.
	 * @return string
	 */
	private function inline_css( int $post_id ): string {
		$this->go_to_page( $post_id );
		$this->plugin->enqueue_frontend_assets();
		return implode( "\n", (array) wp_styles()->get_data( self::HANDLE, 'after' ) );
	}

	/**
	 * A page with its own language: the faint rule names that language.
	 */
	public function test_page_language(): void {
		$css = $this->inline_css( $this->create_page( 'pt-PT' ) );
		$this->assertStringContainsString( 'html[lang="pt-PT" i] body:not(.block-editor-page) [lang="pt-PT" i]', $css );
		$this->assertStringContainsString( 'var(--nakedcatplugins-lang-attr-highlight-same-color)', $css );
	}

	/**
	 * A page without a language: the website's language.
	 */
	public function test_website_language(): void {
		$lang = $this->plugin->get_website_language();
		$css  = $this->inline_css( $this->create_page() );
		$this->assertStringContainsString( "html[lang=\"{$lang}\" i] body:not(.block-editor-page) [lang=\"{$lang}\" i]", $css );
	}

	/**
	 * A code that is not a plain language tag never reaches the CSS.
	 */
	public function test_unsafe_code_is_skipped(): void {
		$page_id = $this->create_page();
		// Written straight to the meta, as old values were before codes were tidied on save.
		update_post_meta( $page_id, '_nakedcatplugins_page_lang', 'fr"]{x' );
		$this->assertStringNotContainsString( 'highlight-same-color', $this->inline_css( $page_id ) );
	}

	/**
	 * The faint colour can be changed with a filter.
	 */
	public function test_same_color_filter(): void {
		$this->add_test_filter(
			'nakedcatplugins_lang_attr_highlight_same_color',
			function () {
				return 'transparent';
			}
		);
		$css = $this->inline_css( $this->create_page( 'pt-PT' ) );
		$this->assertStringContainsString( ':root { --nakedcatplugins-lang-attr-highlight-same-color: transparent; }', $css );
	}
}
