<?php
/**
 * Stock list: hero, filter sidebar, results bar, card grid, pagination.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

global $wp_query;
$f       = TGI_Frontend::filters();
$archive = get_post_type_archive_link( TGI_Post_Type::PT );
$total   = (int) $wp_query->found_posts;
$paged   = max( 1, (int) get_query_var( 'paged' ) );
$from    = $total ? ( $paged - 1 ) * TGI_Frontend::PER_PAGE + 1 : 0;
$to      = min( $total, $paged * TGI_Frontend::PER_PAGE );
$all     = (int) wp_count_posts( TGI_Post_Type::PT )->publish;

$makes  = TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_make', 'parent' => 0, 'hide_empty' => true ) );
$models = array();
if ( $f['make'] ) {
	$mt = get_term_by( 'slug', $f['make'], 'vehicle_make' );
	if ( $mt ) {
		$models = TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_make', 'parent' => $mt->term_id, 'hide_empty' => true ) );
	}
}

/** Prints one collapsible list of term links with counts. */
$facet = function ( $title, $param, $terms, $open = true, $searchable = false ) use ( $f ) {
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	echo '<details class="tgi-facet"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $title ) . '</summary>';
	if ( $searchable ) {
		echo '<input type="search" class="tgi-facet-search" placeholder="Search ' . esc_attr( strtolower( $title ) ) . '">';
	}
	echo '<ul>';
	foreach ( $terms as $t ) {
		$active = ( $f[ $param ] === $t->slug );
		$url    = TGI_Frontend::current_url_with( array( $param => $active ? false : $t->slug ) + ( 'make' === $param ? array( 'model' => false ) : array() ) );
		echo '<li><a class="' . ( $active ? 'is-active' : '' ) . '" href="' . esc_url( $url ) . '"><span class="tgi-check"></span>' . esc_html( $t->name ) . '<em>' . (int) $t->count . '</em></a></li>';
	}
	echo '</ul></details>';
};
?>
<main class="tgi tgi-archive">
	<section class="tgi-hero">
		<div class="tgi-wrap tgi-hero-inner">
			<div>
				<span class="tgi-eyebrow tgi-eyebrow-light">Inventory</span>
				<h1>Browse our range of <span>Cars</span></h1>
				<p>Sourced from Japan, updated daily.</p>
				<div class="tgi-hero-count"><strong><?php echo esc_html( number_format( $all ) ); ?></strong> vehicles live right now</div>
			</div>
		</div>
	</section>

	<div class="tgi-wrap tgi-archive-body">
		<aside class="tgi-sidebar">
			<button type="button" class="tgi-filters-toggle tgi-btn tgi-btn-navy">Filters</button>
			<form class="tgi-filters" method="get" action="<?php echo esc_url( $archive ); ?>">
				<div class="tgi-sidebar-head"><strong>Filters</strong><a href="<?php echo esc_url( $archive ); ?>">Reset</a></div>
				<?php
				$facet( 'Make', 'make', $makes, true, true );
				$facet( 'Model', 'model', $models, true, true );
				$facet( 'Body type', 'body', TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_body', 'hide_empty' => true ) ), false );
				$facet( 'Fuel', 'fuel', TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_fuel', 'hide_empty' => true ) ), false );
				$facet( 'Transmission', 'transmission', TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_transmission', 'hide_empty' => true ) ), false );
				$facet( 'Steering', 'steering', TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_steering', 'hide_empty' => true ) ), false );
				foreach ( array( 'make', 'model', 'body', 'fuel', 'transmission', 'steering', 'sort', 'q' ) as $keep ) {
					if ( $f[ $keep ] && 'newest' !== $f[ $keep ] ) {
						echo '<input type="hidden" name="' . esc_attr( $keep ) . '" value="' . esc_attr( $f[ $keep ] ) . '">';
					}
				}
				?>
				<details class="tgi-facet" <?php echo ( $f['year_min'] || $f['year_max'] ) ? 'open' : ''; ?>>
					<summary>Year</summary>
					<div class="tgi-range">
						<input type="number" name="year_min" placeholder="From" min="1980" max="2035" value="<?php echo $f['year_min'] ? esc_attr( $f['year_min'] ) : ''; ?>">
						<input type="number" name="year_max" placeholder="To" min="1980" max="2035" value="<?php echo $f['year_max'] ? esc_attr( $f['year_max'] ) : ''; ?>">
					</div>
				</details>
				<details class="tgi-facet" <?php echo ( $f['price_min'] || $f['price_max'] ) ? 'open' : ''; ?>>
					<summary>Price (USD)</summary>
					<div class="tgi-range">
						<input type="number" name="price_min" placeholder="Min $" value="<?php echo $f['price_min'] ? esc_attr( $f['price_min'] ) : ''; ?>">
						<input type="number" name="price_max" placeholder="Max $" value="<?php echo $f['price_max'] ? esc_attr( $f['price_max'] ) : ''; ?>">
					</div>
				</details>
				<details class="tgi-facet" <?php echo $f['km_max'] ? 'open' : ''; ?>>
					<summary>Mileage</summary>
					<div class="tgi-range"><input type="number" name="km_max" placeholder="Max km" value="<?php echo $f['km_max'] ? esc_attr( $f['km_max'] ) : ''; ?>"></div>
				</details>
				<button class="tgi-btn tgi-btn-navy tgi-btn-block">Apply filters</button>
			</form>
		</aside>

		<section class="tgi-results">
			<div class="tgi-results-bar">
				<div>Showing <strong><?php echo esc_html( $from . '–' . $to ); ?></strong> of <?php echo esc_html( number_format( $total ) ); ?> results</div>
				<form method="get" action="<?php echo esc_url( $archive ); ?>" class="tgi-results-tools">
					<?php
					foreach ( $f as $k => $v ) {
						if ( $v && ! in_array( $k, array( 'q', 'sort' ), true ) ) {
							echo '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
						}
					}
					?>
					<input type="search" name="q" value="<?php echo esc_attr( $f['q'] ); ?>" placeholder="Search within results">
					<label>Sort
						<select name="sort" onchange="this.form.submit()">
							<option value="newest" <?php selected( $f['sort'], 'newest' ); ?>>Newest listed</option>
							<option value="price_asc" <?php selected( $f['sort'], 'price_asc' ); ?>>Price: low to high</option>
							<option value="price_desc" <?php selected( $f['sort'], 'price_desc' ); ?>>Price: high to low</option>
							<option value="year_desc" <?php selected( $f['sort'], 'year_desc' ); ?>>Year: newest</option>
							<option value="km_asc" <?php selected( $f['sort'], 'km_asc' ); ?>>Mileage: lowest</option>
						</select>
					</label>
				</form>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="tgi-grid">
					<?php
					while ( have_posts() ) {
						the_post();
						TGI_Frontend::card( get_the_ID() );
					}
					?>
				</div>
				<nav class="tgi-pagination">
					<?php
					echo paginate_links(
						array(
							'total'     => $wp_query->max_num_pages,
							'current'   => $paged,
							'mid_size'  => 2,
							'prev_text' => '&lsaquo;',
							'next_text' => '&rsaquo;',
						)
					); // phpcs:ignore
					?>
				</nav>
			<?php else : ?>
				<div class="tgi-empty"><h2>No cars match these filters</h2><p><a href="<?php echo esc_url( $archive ); ?>">Clear all filters</a></p></div>
			<?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();
