<?php
/**
 * Tests for the Custom Posts block.
 *
 * @package PTAM
 */

/**
 * Custom Posts block tests.
 */
class Test_Custom_Posts_Block extends WP_UnitTestCase {

	/**
	 * Titles use the chosen heading and link setting, with or without the block's styles.
	 *
	 * @dataProvider data_title_settings
	 *
	 * @param bool   $remove_styles Whether the block's styles are turned off.
	 * @param bool   $link          Whether titles are linked.
	 * @param string $expected      The expected start of the title markup.
	 */
	public function test_page_titles_follow_the_block_settings( $remove_styles, $link, $expected ) {
		self::factory()->post->create( array( 'post_type' => 'page' ) );

		$settings   = json_decode( file_get_contents( dirname( __DIR__ ) . '/src/block/custom-post-one/block.json' ), true );
		$attributes = array_merge(
			array_map(
				function ( $attribute ) {
					return isset( $attribute['default'] ) ? $attribute['default'] : null;
				},
				$settings['attributes']
			),
			array(
				'postType'         => 'page',
				'removeStyles'     => $remove_styles,
				'displayTitleLink' => $link,
				'titleHeadingTag'  => 'h4',
			)
		);

		$block = new PTAM\Includes\Blocks\Custom_Post_Types\Custom_Post_Types();
		$this->assertMatchesRegularExpression( $expected, $block->custom_posts( $attributes ) );
	}

	/**
	 * Title settings to try.
	 *
	 * @return array[]
	 */
	public function data_title_settings() {
		$linked = '/<h4 class="ptam-block-post-grid-title"[^>]*><a /';
		$plain  = '/<h4 class="ptam-block-post-grid-title"[^>]*>[^<]/';

		return array(
			'styles, linked'        => array( false, true, $linked ),
			'styles, not linked'    => array( false, false, $plain ),
			'no styles, linked'     => array( true, true, $linked ),
			'no styles, not linked' => array( true, false, $plain ),
		);
	}
}
