<?php
/**
 * Galerie en mosaïque organique (Annick / Artsenic).
 * Chaque œuvre garde son vrai format (--ratio) ; certaines s'affichent en grand (2 colonnes).
 * scripts/gallery.js : placement en grille, filtres, apparition au défilement, visionneuse.
 * Sans JavaScript : la liste s'affiche en colonnes CSS.
 *
 * $args['post_type'] : 'oeuvre' ou 'oeuvre-artsenic'.
 */

$ave_type   = $args['post_type'];
$ave_plural = array(
	'toile'     => 'Toiles',
	'dessin'    => 'Dessins',
	'sculpture' => 'Sculptures',
	'divers'    => 'Divers',
);
$ave_single = array(
	'toile'     => 'Toile',
	'dessin'    => 'Dessin',
	'sculpture' => 'Sculpture',
	'divers'    => 'Divers',
);
$ave_query  = new WP_Query(
	array(
		'post_type'      => $ave_type,
		'posts_per_page' => -1,
		'order'          => 'ASC',
	)
);
$ave_counts = array_fill_keys( array_keys( $ave_plural ), 0 );
foreach ( $ave_query->posts as $ave_post ) {
	$ave_t = (string) get_field( 'type_doeuvre', $ave_post->ID );
	if ( isset( $ave_counts[ $ave_t ] ) ) {
		++$ave_counts[ $ave_t ];
	}
}
$ave_url = trailingslashit( home_url() );
?>
    <div class="gallery-wall-section">
        <div class="gallery-wall__collections" role="navigation" aria-label="Collections">
            <a class="gallery-wall__collection" href="<?php echo esc_url( $ave_url . 'gallery/' ); ?>"<?php echo 'oeuvre' === $ave_type ? ' aria-current="page"' : ''; ?>>Annick</a>
            <a class="gallery-wall__collection" href="<?php echo esc_url( $ave_url . 'galleryartsenic/' ); ?>"<?php echo 'oeuvre-artsenic' === $ave_type ? ' aria-current="page"' : ''; ?>>Artsenic</a>
        </div>

        <div class="gallery-wall__filters" role="group" aria-label="Filtrer les œuvres">
            <button class="gallery-wall__filter" type="button" aria-pressed="true" data-filter="all">Tout <span class="gallery-wall__count"><?php echo (int) $ave_query->post_count; ?></span></button>
<?php foreach ( $ave_counts as $ave_key => $ave_n ) : ?>
<?php if ( $ave_n > 0 ) : ?>
            <button class="gallery-wall__filter" type="button" aria-pressed="false" data-filter="<?php echo esc_attr( $ave_key ); ?>"><?php echo esc_html( $ave_plural[ $ave_key ] ); ?> <span class="gallery-wall__count"><?php echo (int) $ave_n; ?></span></button>
<?php endif; ?>
<?php endforeach; ?>
        </div>
        <p class="sr-only" role="status" data-wall-status></p>

        <ul class="gallery-wall" data-wall>
<?php
$ave_i         = 0;
$ave_landscape = 0;
while ( $ave_query->have_posts() ) :
	$ave_query->the_post();
	$ave_img = get_post_thumbnail_id();
	if ( ! $ave_img ) {
		continue;
	}
	$ave_meta  = wp_get_attachment_metadata( $ave_img );
	$ave_ratio = ( ! empty( $ave_meta['width'] ) && ! empty( $ave_meta['height'] ) ) ? round( $ave_meta['width'] / $ave_meta['height'], 3 ) : 0.75;

	// Grandes vignettes : un paysage sur deux et un portrait sur neuf, pour un rythme varié.
	if ( $ave_ratio >= 1.25 ) {
		$ave_large = 0 === $ave_landscape % 2;
		++$ave_landscape;
	} else {
		$ave_large = 4 === $ave_i % 9;
	}

	// Légende : « Nomade 60x80 » → titre « Nomade », format « 60×80 ».
	$ave_type_key = (string) get_field( 'type_doeuvre' );
	$ave_raw      = trim( wp_strip_all_tags( get_the_excerpt() ) );
	if ( '' === $ave_raw ) {
		$ave_raw = get_the_title();
	}
	$ave_title = $ave_raw;
	$ave_size  = '';
	if ( preg_match( '/^(.*?)\s*(\d+(?:[.,]\d+)?)\s*[x×X]\s*(\d+(?:[.,]\d+)?)\s*(?:cm)?$/u', $ave_raw, $ave_m ) ) {
		$ave_title = '' !== $ave_m[1] ? $ave_m[1] : get_the_title();
		$ave_size  = $ave_m[2] . '×' . $ave_m[3];
	}
	$ave_label   = $ave_single[ $ave_type_key ] ?? '';
	$ave_details = implode( ' · ', array_filter( array( $ave_label, $ave_size ) ) );
	$ave_alt     = $ave_label ? $ave_title . ', ' . strtolower( $ave_label ) : $ave_title;
	?>
            <li class="gallery-wall__item<?php echo $ave_large ? ' gallery-wall__item--large' : ''; ?>" data-type="<?php echo esc_attr( $ave_type_key ); ?>" style="--ratio: <?php echo esc_attr( $ave_ratio ); ?>">
                <a class="gallery-wall__link" href="<?php echo esc_url( wp_get_attachment_image_url( $ave_img, '1536x1536' ) ); ?>" data-caption="<?php echo esc_attr( '<span class="gallery-wall__lb-title">' . esc_html( $ave_title ) . '</span>' . ( $ave_details ? '<span class="gallery-wall__lb-details">' . esc_html( $ave_details ) . '</span>' : '' ) ); ?>">
                    <?php
					echo wp_get_attachment_image(
						$ave_img,
						'medium_large',
						false,
						array(
							'class'    => 'gallery-wall__img',
							'alt'      => $ave_alt,
							'sizes'    => $ave_large ? '(min-width: 1280px) 45vw, (min-width: 768px) 62vw, 92vw' : '(min-width: 1280px) 22vw, (min-width: 768px) 30vw, 46vw',
							'loading'  => $ave_i < 6 ? 'eager' : 'lazy',
							'fetchpriority' => $ave_i < 2 ? 'high' : 'auto', // premières œuvres visibles
							'decoding' => 'async',
						)
					);
					?>
                    <span class="gallery-wall__caption" aria-hidden="true"><span class="gallery-wall__title"><?php echo esc_html( $ave_title ); ?></span><?php if ( $ave_details ) : ?> <span class="gallery-wall__details"><?php echo esc_html( $ave_details ); ?></span><?php endif; ?></span>
                </a>
            </li>
	<?php
	++$ave_i;
endwhile;
wp_reset_postdata();
?>
        </ul>
    </div>
    <script defer src="<?php echo esc_url( ave_asset( 'scripts/gallery.js' ) ); ?>"></script>
