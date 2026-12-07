<?php
/**
 * Custom search form – tylko dla postów
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="hidden" name="post_type" value="post">

	<label class="search-form__label">
		<span class="screen-reader-text"><?php _e( 'Szukaj:', 'demoshop' ); ?></span>
		<input type="search"
			   class="search-form__input"
			   placeholder="<?php esc_attr_e( 'Wyszukaj', 'demoshop' ); ?>"
			   value="<?php echo get_search_query(); ?>"
			   name="s"
			   required>
	</label>

	<button type="submit" class="search-form__button" aria-label="<?php esc_attr_e( 'Szukaj', 'demoshop' ); ?>">
		<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
			<path d="M14.7778 24.5556C20.1779 24.5556 24.5556 20.1779 24.5556 14.7778C24.5556 9.37766 20.1779 5 14.7778 5C9.37766 5 5 9.37766 5 14.7778C5 20.1779 9.37766 24.5556 14.7778 24.5556Z" stroke="#191919" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M27.0003 27L21.6836 21.6833" stroke="#191919" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</button>
</form>

