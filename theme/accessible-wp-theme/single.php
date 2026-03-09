<?php
/**
 * Single post template.
 *
 * @package Accessible_WP_Theme
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header>
				<h1 class="entry-title"><?php the_title(); ?></h1>
				<div class="entry-meta">
					<?php
					printf(
						/* translators: %s: post date. */
						esc_html__( 'Published %s', 'accessible-wp-theme' ),
						esc_html( get_the_date() )
					);
					?>
				</div>
			</header>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
endif;

get_footer();

