<?php
/**
 * Helper functions
 */

if ( ! function_exists( 'himalayanmart_reading_time' ) ) {
	function himalayanmart_reading_time() {
		$content = get_post_field( 'post_content', get_the_ID() );
		$word_count = str_word_count( strip_tags( $content ) );
		$readingtime = ceil( $word_count / 200 );
		if ( $readingtime == 1 ) {
			$timer = " min read";
		} else {
			$timer = " mins read";
		}
		echo $readingtime . $timer;
	}
}
