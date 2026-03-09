<?php
/**
 * Main template file.
 *
 * @package Accessible_WP_Theme
 */

get_header();

if ( have_posts() ) :
	if ( is_home() && ! is_front_page() ) :
		?>
		<header>
			<h1 class="entry-title">
				<?php single_post_title(); ?>
			</h1>
		</header>
		<?php
	endif;

	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header>
				<?php if ( is_singular() ) : ?>
					<h1 class="entry-title"><?php the_title(); ?></h1>
				<?php else : ?>
					<h2 class="entry-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h2>
				<?php endif; ?>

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
				<?php
				if ( is_singular() ) {
					the_content();
				} else {
					the_excerpt();
				}
				?>
			</div>
		</article>
		<?php
	endwhile;

	the_posts_pagination(
		array(
			'prev_text' => esc_html__( 'Previous', 'accessible-wp-theme' ),
			'next_text' => esc_html__( 'Next', 'accessible-wp-theme' ),
		)
	);
else :
	?>
	<section>
		<h1><?php esc_html_e( 'Nothing found', 'accessible-wp-theme' ); ?></h1>
		<p><?php esc_html_e( 'It looks like there are no posts yet.', 'accessible-wp-theme' ); ?></p>
	</section>
	<?php
endif;

get_footer();

