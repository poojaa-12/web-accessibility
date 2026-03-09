<?php
/**
 * Archive template.
 *
 * @package Accessible_WP_Theme
 */

get_header();

?>
<section aria-labelledby="archive-title">
	<header>
		<h1 id="archive-title" class="entry-title">
			<?php the_archive_title(); ?>
		</h1>
		<?php the_archive_description( '<p class="archive-description">', '</p>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header>
					<h2 class="entry-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h2>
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
					<?php the_excerpt(); ?>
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
		<p><?php esc_html_e( 'No posts found in this archive.', 'accessible-wp-theme' ); ?></p>
	<?php endif; ?>
</section>

<?php
get_footer();

