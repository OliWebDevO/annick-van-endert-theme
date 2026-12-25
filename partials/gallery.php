<section>
            <div class="two">
                <!-- Loop PHP Debut-->
                <?php
                $loop = new WP_Query( array( 
                    'post_type' => 'accueil-galerie', // Va rechercher le type de contenu “job”
                    'posts_per_page' => -1, // Affiche tout sans limite 
                    'order' => 'ASC', // Chronologique ou pas (DESC)
                        ));?>
                <?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
                <!-- Ce qui doit être "bouclé" -->
                <?php // Toute la carte mène à la galerie, filtrée sur le genre de la carte (Toiles → ?filtre=toile)
                $ave_genres = array( 'toiles' => 'toile', 'dessins' => 'dessin', 'sculptures' => 'sculpture', 'divers' => 'divers' );
                $ave_genre  = $ave_genres[ sanitize_title( get_the_title() ) ] ?? '';
                $ave_url    = home_url( '/gallery/' ) . ( $ave_genre ? '?filtre=' . $ave_genre : '' ); ?>
                <a href="<?php echo esc_url( $ave_url ); ?>" aria-label="<?php echo esc_attr( 'Voir la galerie : ' . get_the_title() ); ?>">
                    <div class="two-img-box wow animate__fadeInUp" data-wow-delay="<?php the_field('animation_delay');?>">
                        <?php the_post_thumbnail();?>
                        <div class="two-text">
                            <div class="two-title">
                                <span><?php the_title(); ?></span>
                            </div>
                            <div class="two-fade">
                                <span><?php ave_icon( 'paintbrush' ); ?></span>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endwhile;
                wp_reset_query();
                ?>
            </div>
        </section>