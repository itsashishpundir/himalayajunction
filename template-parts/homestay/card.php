<?php
/**
 * Homestay Card Template
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hm-homestay-card' ); ?>>
	<div class="hm-card-image">
		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'medium_large' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<div class="hm-card-content">
		<h3 class="hm-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( get_post_meta( get_the_ID(), '_homestay_price_per_night', true ) ) : ?>
			<div class="hm-card-price">
				₹<?php echo esc_html( get_post_meta( get_the_ID(), '_homestay_price_per_night', true ) ); ?> / night
			</div>
		<?php endif; ?>
	</div>
</article>
