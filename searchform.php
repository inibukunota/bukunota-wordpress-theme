<?php
/**
 * Accessible search form template.
 *
 * @package bukunota-basic
 */

$bn_search_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $bn_search_id ); ?>">
		<?php esc_html_e( 'Cari artikel:', 'bukunota-basic' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $bn_search_id ); ?>"
		class="search-field"
		placeholder="<?php esc_attr_e( 'Cari tajuk atau topik…', 'bukunota-basic' ); ?>"
		value="<?php echo get_search_query(); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit"><?php esc_html_e( 'Cari', 'bukunota-basic' ); ?></button>
</form>
