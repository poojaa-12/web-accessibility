<?php
/**
 * The footer template.
 *
 * @package Accessible_WP_Theme
 */
?>
</main>

<footer role="contentinfo">
	<p>
		<?php
		/* translators: %s: current year. */
		printf( esc_html__( '© %s Accessible WP Theme.', 'accessible-wp-theme' ), esc_html( gmdate( 'Y' ) ) );
		?>
	</p>
	<p>
		<?php esc_html_e( 'Built with a focus on semantic HTML, keyboard navigation, and Lighthouse accessibility.', 'accessible-wp-theme' ); ?>
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>

