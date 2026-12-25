<?php
/**
 * Accueil : 4 cartes de genre (Toiles, Dessins, Sculptures, Divers) vers la galerie filtrée.
 * Desktop : 4 cartes côte à côte, bande titre + pinceau au survol.
 * Mobile/tablette (≤ 1050px) : titre sur fondu noir ; scripts/mainslider.js en fait un cube 3D
 * (4 tranches) avec flèches et points.
 *
 * Image de chaque carte : son image à la une si c'est une œuvre de ce genre (choix d'Annick dans
 * l'admin), sinon la première œuvre de ce genre de la galerie. Rien n'est modifié dans le contenu.
 *
 * Utilisé deux fois sur l'accueil (home.php) : galerie d'Annick (par défaut) et galerie Artsenic,
 * chacune avec ses cartes modifiables dans l'admin (« Accueil Galeries » / « Accueil Galeries Artsenic »).
 */
$ave_args = wp_parse_args( $args ?? array(), array(
	'id'      => 'annick',
	'title'   => 'GALERIE ANNICK',
	'cards'   => 'accueil-galerie', // type de contenu des cartes
	'works'   => 'oeuvre',          // type de contenu des œuvres
	'gallery' => '/gallery/',       // page de la galerie filtrée
	'label'   => 'Voir la galerie d’Annick',
) );
$ave_genres = array(
	'toiles'     => 'toile',
	'dessins'    => 'dessin',
	'sculptures' => 'sculpture',
	'divers'     => 'divers',
);
// Icône du survol (desktop), propre à chaque genre
$ave_icons = array(
	'toile'     => 'paintbrush',
	'dessin'    => 'pencil',
	'sculpture' => 'trowel',
	'divers'    => 'shapes',
);
?>
<section class="two-section" aria-labelledby="two-heading-<?php echo esc_attr( $ave_args['id'] ); ?>">
            <h2 class="h3 two-heading wow animate__fadeInUp" data-wow-delay="0.1s" id="two-heading-<?php echo esc_attr( $ave_args['id'] ); ?>"><?php echo esc_html( $ave_args['title'] ); ?></h2>
            <div class="two" data-genre-cards>
                <?php
                $loop = new WP_Query( array(
                    'post_type'      => $ave_args['cards'],
                    'posts_per_page' => -1,
                    'order'          => 'ASC',
                ) );
                while ( $loop->have_posts() ) :
                    $loop->the_post();
                    $ave_genre = $ave_genres[ sanitize_title( get_the_title() ) ] ?? '';
                    $ave_url   = home_url( $ave_args['gallery'] ) . ( $ave_genre ? '?filtre=' . $ave_genre : '' );
                    $ave_img   = get_post_thumbnail_id();
                    if ( $ave_genre ) {
                        $ave_works = get_posts( array(
                            'post_type'      => $ave_args['works'],
                            'posts_per_page' => -1,
                            'order'          => 'ASC',
                            'fields'         => 'ids',
                            'meta_query'     => array(
                                array( 'key' => 'type_doeuvre', 'value' => $ave_genre ),
                                array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ),
                            ),
                        ) );
                        $ave_thumbs = array_map( 'get_post_thumbnail_id', $ave_works );
                        if ( $ave_thumbs && ! in_array( $ave_img, $ave_thumbs, false ) ) {
                            $ave_img = $ave_thumbs[0];
                        }
                    }
                    ?>
                <a href="<?php echo esc_url( $ave_url ); ?>" aria-label="<?php echo esc_attr( $ave_args['label'] . ' : ' . get_the_title() ); ?>">
                    <div class="two-img-box wow animate__fadeInUp" data-wow-delay="<?php the_field('animation_delay');?>">
                        <?php echo wp_get_attachment_image( $ave_img, 'medium_large', false, array(
                            'class'    => 'two-img',
                            'alt'      => '',
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                            'sizes'    => '(min-width: 1051px) 15vw, 26rem',
                        ) ); ?>
                        <div class="two-text">
                            <div class="two-title">
                                <span><?php the_title(); ?></span>
                            </div>
                            <div class="two-fade">
                                <span><?php ave_icon( $ave_icons[ $ave_genre ] ?? 'paintbrush' ); ?></span>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </section>
