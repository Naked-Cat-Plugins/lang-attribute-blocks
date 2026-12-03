=== Language Attribute for Container Blocks and Pages/Posts ===
Contributors: nakedcatplugins, webdados
Tags: language, accessibility, block editor, Gutenberg, classic editor
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.5
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add `lang` and `dir` attributes to Group, Columns, Cover, and other specific WordPress Blocks, Templates, or to specific Posts/pages.

== Description ==

This plugin aims to ensure that any language change in a page’s content is indicated to assistive technologies at the container block level, helping a website comply with WCAG guidelines.

This feature is available on the core block editor only at a text formatting level after code from [Jb Audras plugin “Lang Attribute for the Block Editor”](https://wordpress.org/plugins/lang-attribute/) was merged into core. The objective of this plugin is to provide the same functionality at a container block level (Group - including all its variants, Columns, Cover, and other specific block types) so that the language applies to all child elements, no matter the kind of content inside.

The plugin also supports setting the language at the page or post level, both on the blocks and the classic editor. When an entire page is written in a different language than the website’s default, you can override the HTML `lang` and `dir` attributes for that specific page directly from the Document Settings sidebar, without needing to wrap everything in a container block.

For even broader coverage, the plugin supports setting the language at the template level in the Site Editor (Appearance → Editor → Templates). A language set on a template is automatically applied to all pages and posts using that template, unless a specific language is set at the individual post or page level, in which case the post-level setting takes precedence.

This plugin is heavily inspired by the Jb Audras plugin (including this readme file). The development started at WordCamp Europe 2025 Contributor Day, by Marco Almeida from [Naked Cat Plugins](https://profiles.wordpress.org/nakedcatplugins/) / [Webdados](https://profiles.wordpress.org/webdados/), with help from [Ryan Welcher](https://profiles.wordpress.org/welcher/) on the code side and [Amber Hinds](https://profiles.wordpress.org/alh0319/) on the accessibility compliance side.

For more context: this plugin helps you to make your website compliant with the Web Content Accessibility Guidelines (WCAG) success criteria:

* **3.1.1 Language of Page**: The default human language of each web page can be programmatically determined. Use the template-level setting when all posts or pages sharing a template are in the same language, or the page-level setting when an entire page or post is written in a language other than the website or template default.
* **3.1.2 Language of Parts**: The human language of each passage or phrase in the content can be programmatically determined. Use the block-level setting when only specific sections within a page are in a different language.

The purpose of these success criteria is to ensure that user agents can correctly present content written in multiple languages.

Keep in mind that you should set the `lang` and `dir` attributes only on a container block or page if the content is written in a language different from the one set globally on your website.

**As per Web Content Accessibility Guidelines:**

This enables user agents and assistive technologies to present content according to the presentation and pronunciation rules of that language. This applies to graphical browsers, screen readers, braille displays, and other voice browsers.

Both assistive technologies and conventional user agents can render text more accurately if the language of each passage of text is identified. Screen readers can use the language’s pronunciation rules. Visual browsers can display characters and scripts appropriately.

This is especially important when switching between languages that read from left to right and languages that read from right to left, or when text is rendered in a language that uses a different alphabet. Users with disabilities who know all the languages used in the Web page will be better able to understand the content when each passage is rendered appropriately.

That’s not just good for accessibility. It’s also great for SEO. Search engines like Google can better understand your content when languages are clearly defined. That means improved indexing and potentially better rankings.

Banner photo by [Hannah Wright](https://unsplash.com/@hannahwrightdesigner?utm_content=creditCopyText&utm_medium=referral&utm_source=unsplash).

== Supported block types ==

* **Group** (`core/group`): Group contents together and set a language for them
* **Columns** (`core/columns` and `core/column`): Organize content into a set of columns and set a language for all the columns or a specific column
* **Cover** (`core/cover`): Set the language to all the contents inside a cover block
* **Navigation** (`core/navigation`): Create full navigation menus in different languages
* **Submenu** (`core/navigation-submenu`): Set a different language on a sub-section of your menu (for example, if you have the default language pages on the first level and a sub-menu with pages in another language)
* **Page List** (`core/page-list`): List all the pages on your website that are written in a different language and created as a child of the main page of that language
* **Content** (`core/post-content`): Set the post content on a custom template to a different language

== Features ==

* Set the language and text direction at the **template level** in the Site Editor: a “Template Language” panel lets you define the default language for all pages and posts using that template, which is automatically applied unless overridden at the individual post or page level
* Set the language and text direction for an **individual page or post**, both on the blocks and classic editor: a language panel in the Document Settings sidebar, named after what is being edited (“Page Language”, “Post Language”, “Product Language”), overrides the HTML `lang` and `dir` attributes for that specific page, taking precedence over any template-level setting
* See the language set on each page or post in a **Language column** on the Pages, Posts and other content lists, and change it with **Quick Edit**, or for many items at once with **Bulk Edit**
* Add `lang` and `dir` attributes to Group, Columns, Cover, and other specific WordPress Blocks, mentioned above
* See each block’s language next to its name in the **List View** (Document overview), as in “Group (pt-PT)”
* Language codes are checked as you type: WordPress-style codes like pt_PT become pt-PT, and codes that are not valid show an error
* Posts with their own language keep it when listed elsewhere: on the blog page, archives and search results, their title and excerpt are marked in their language
* **Yoast SEO** compatibility: a page or post with its own language declares it in Yoast’s structured data and social sharing tags
* Show a visual outline around blocks that have a language attribute set, for easy identification of the sections you have already set to a different language, only for Administrators and Editors, and if enabled in Settings → Writing. On the front end, a page with its own language is outlined as a whole, and elements in the page’s own language get a faint outline, so real language changes stand out
* Experimental, off by default: show WordPress’, the theme’s and the plugins’ texts on pages and posts with their own language in that language too, and install that language automatically when it is missing (see the FAQ on how to turn it on)

== Screenshots ==

1. Using the block editor to add a language attribute to a Group block
2. The `lang` and `dir` attributes rendered on the frontend
3. Using the highlighting option during the editing process
4. The Language column on the Pages list, and setting a page’s language with Quick Edit
5. Setting the language of several pages at once with Bulk Edit

== Installation ==

1. Install the plugin and activate it. Its settings open on Settings → Writing, where you can turn on the outline around blocks with a language.
2. To set the language for all pages and posts using a given template: go to Appearance → Editor → Templates, open the desired template, and use the “Template Language” panel in the template settings sidebar.
3. To set the language for an individual page or post (overriding any template-level setting): open the Document Settings sidebar (the panel icon at the top right of the editor) and use the “Page Language” panel (“Post Language” on posts, and so on).
4. To set the language for a specific section within a page: insert a Group, Columns, Cover (or other specific) block, and open the “Block Language” panel in the block’s sidebar to set the language for all the content inside that container.

== Frequently Asked Questions ==

= When should I use the template-level, page-level, or block-level language setting? =

Use the **Template Language** setting (in the Site Editor, under Appearance → Editor → Templates) when you have a group of pages or posts that all share the same language and use the same template, for example a dedicated template for all your French-language posts. The language set on the template is automatically applied to every page or post using it, so you don't need to configure each one individually. It can always be overridden at the individual post or page level.

Use the **Page Language** setting (“Post Language” on posts, and so on, in the Document Settings sidebar) when a specific page or post is written in a different language, either overriding the template-level setting or setting it independently when no template language is defined. This overrides the `lang` attribute on the HTML element itself, which corresponds to WCAG 3.1.1 (Language of Page).

Use the **Block Language** setting (in the block’s sidebar panel) when only a specific section within a page is in a different language, while the rest of the page remains in the site’s default language. This corresponds to WCAG 3.1.2 (Language of Parts).

= Can pages and posts with their own language also show WordPress’, the theme’s and the plugins’ texts in that language? =

Yes, with an experimental feature that is off by default and may still change. When it is on, a page or post with its own language (set on the page itself or on its template) also shows texts such as dates, comment forms, post navigation and buttons in that language, as long as WordPress has the language installed.

To turn it on, add this line to your theme’s `functions.php` file or to a small must-use plugin in `wp-content/mu-plugins/`:

    add_filter( 'nakedcatplugins_lang_attribute_blocks_switch_locale', '__return_true' );

The filter also receives the page or post ID and its language code, so you can turn it on for only some of them.

How it works:

* It applies to single pages and posts only, not to the blog page, archives or search results.
* When a page or post is saved with a language WordPress does not have yet, that language is downloaded from WordPress.org in the background, along with the theme’s and plugins’ translations for it. While a language is missing, Administrators also get a “Download translations” link next to this plugin on the Plugins page.
* The download runs on WP-Cron. If your website has WP-Cron disabled, make sure a real cron job runs it.
* Until the language is installed, the page shows these texts in the website’s language, so it never ends up half translated.
* Texts the theme or a plugin prepares before WordPress knows which page is being shown stay in the website’s language.

To use another installed locale for a language, use the `nakedcatplugins_lang_attribute_blocks_page_locale` filter. For example, to show Angolan Portuguese (pt-AO) pages with the European Portuguese (pt_PT) translations, when your theme has no pt_AO translation:

    add_filter( 'nakedcatplugins_lang_attribute_blocks_page_locale', function ( $locale, $lang ) {
        return 'pt-AO' === $lang ? 'pt_PT' : $locale;
    }, 10, 2 );

= Why not have the option to set the language attribute on all block types? =

The idea is to keep it simple and help content and website editors set different language sections, with as many child-blocks as they want, instead of setting it block by block.

= Is it possible to change the highlight color? The default red is not suitable for my website background color. =

Yes. Use the `nakedcatplugins_lang_attr_highlight_color` PHP filter and return the color you want.
Here’s a [Gist example](https://gist.github.com/webdados/61197dd2e98f399ba2cfeefbac518851).

If you are working on a WordCamp website, or you don’t want to mess around with PHP, you can also add custom CSS to change the color, overriding our `--nakedcatplugins-lang-attr-highlight-color` variable.
Here’s a [Gist example](https://gist.github.com/webdados/7179f5be4e224ba84867cf77e9bc9174).

The faint outline on elements in the page’s own language has its own color: use the `nakedcatplugins_lang_attr_highlight_same_color` filter or the `--nakedcatplugins-lang-attr-highlight-same-color` variable the same way. Set it to `transparent` to hide that outline.

= How can I contribute to this plugin? =

[On GitHub](https://github.com/Naked-Cat-Plugins/lang-attribute-blocks)

= How can I report security bugs? =

You can report security bugs through the Patchstack Vulnerability Disclosure Program. The Patchstack team helps validate, triage, and handle any security vulnerabilities. [Report a security vulnerability.]( https://patchstack.com/database/vdp/ce04f590-44d9-45f3-9411-9028e87d4725 )

== Changelog ==

= 3.5 - 2026-12-03 =
* [NEW] Blocks with their own language show it next to their name in the List View (Document overview), as in “Group (pt-PT)”
* [TWEAK] With block highlighting on, elements in the page’s own language get a faint outline on the front end, so real language changes stand out
* [TWEAK] The language panel is named after what is being edited: “Post Language” on posts, “Product Language” on products, and so on
* [TWEAK] The Block Language panel starts closed, like the Advanced panel
* [TWEAK] After activating the plugin, its settings on Settings › Writing open
* [TWEAK] Requires PHP 7.4 or newer, the same as WordPress itself
* [FIX] With the experimental locale switch on, pages in English made the plugin offer, and install in the background, translations for another English variant, such as South African English, which no page needed
* [DEV] New `nakedcatplugins_lang_attr_highlight_same_color` filter and `--nakedcatplugins-lang-attr-highlight-same-color` CSS variable for the faint highlight color
* [DEV] Tested up to WordPress 7.2-RC3-65782

= 3.4 - 2026-10-20 =
* [NEW] Posts with their own language keep it when listed elsewhere: on the blog page, archives and search results, their title and excerpt are marked in their language, so screen readers and search engines read them correctly
* [NEW] Yoast SEO compatibility: a page or post with its own language now declares it in Yoast’s structured data and social sharing tags, not only on the page itself
* [DEV] Experimental, off by default: return true from the `nakedcatplugins_lang_attribute_blocks_switch_locale` filter and pages and posts with their own language show WordPress’, the theme’s and the plugins’ texts in that language too; a language not yet installed is downloaded from WordPress.org in the background when a page or post is saved with it, or with a link on the Plugins page; the `nakedcatplugins_lang_attribute_blocks_page_locale` filter chooses another installed locale for a language, for example pt_PT for pt-AO pages
* [DEV] Tested up to WordPress 7.2-alpha-64319

= 3.3 - 2026-10-02 =
* [NEW] See each page’s and post’s language in a new Language column, and set or remove it from Quick Edit or for many items at once with Bulk Edit
* [NEW] Language codes are checked as you type: WordPress-style codes like pt_PT become pt-PT, and codes that are not valid show an error
* [TWEAK] Requires WordPress 6.6 or newer, as the page and template language panel does not work on older versions
* [FIX] On themes that add their own classes to the page’s main HTML element, such as Flatsome, pages with their own language lost those classes, which could break the theme’s layout
* [FIX] The block language was applied to an inner element, or not at all, on Navigation blocks and on Cover and Content blocks set to an HTML element other than the default, instead of the whole block
* [FIX] On right-to-left websites, pages and templates set to a left-to-right language kept the right-to-left text direction
* [FIX] The language settings in the block editor were always shown in English, even when a translation was available
* [FIX] The language field placeholder showed the editor’s own profile language instead of the website’s language when the two were different
* [DEV] No more WordPress notice in the block widgets editor and Customizer when debugging is on
* [DEV] Tested up to WordPress 7.1

= 3.2 - 2026-08-02 =
* [FIX] Fatal error on WordPress 5.9-6.1 since the plugin relies on `WP_HTML_Tag_Processor`, only available from WordPress 6.2, bumped the declared minimum version to match

= 3.1 - 2026-06-04 =
* [NEW] Add a template language option in the Site Editor templates, used as the default page/post language when no page/post language is set
* [FIX] Load editor styles with `enqueue_block_assets` to avoid iframe style warnings
* [DEV] Tested up to 7.1-alpha-62456

= 3.0 - 2026-03-09 =
* [NEW] Plugin renamed from “Language Attribute for Container Blocks” to “Language Attribute for Container Blocks and Pages/Posts”
* [NEW] Set the page/post language at the document level: a new “Page Language” panel in the Document Settings sidebar allows overriding the HTML `lang` and `dir` attributes for a specific page or post, independently of the website’s default language
* [TWEAK] Rename “Language Settings” sidebar block panel to “Block Language”
* [FIX] Gist URL for changing the highlight color using plain CSS
* [DEV] Tested up to 7.0-beta3-61865

= 2.2 - 2025-10-20 =
* [DEV] Implement deployment actions on GitHub
* [DEV] Update phpcs rules file

= 2.1 - 2025-08-09 =
* [NEW] Support for the Content block type
* [FIX] Apply the attribute to the correct Group block tag when it’s not a DIV

= 2.0 - 2025-08-01 =
* [NEW] Support for new block types: Navigation, Submenu, and Page List
* [DEV] Code refactoring: everything now happens inside a class instead of the main plugin file
* [DEV] Allow changing the highlight color using the `nakedcatplugins_lang_attr_highlight_color` filter
* [TWEAK] Better information and screenshot about the highlighting feature for website Administrators and Editors, in the readme.txt file
* [TWEAK] Make evident that the language shown as a placeholder is the default website language when a custom language is not set for a block

= 1.2 - 2025-07-25 =
* [NEW] Show visual outline around blocks that have a language attribute set - For easy identification, only for Administrators and Editors, and if enabled in Settings > Writing

= 1.1 =
* [NEW] Add support for the Cover block
* [DEV] Patchstack mVDP disclaimer on the readme file

= 1.0 =
* First release