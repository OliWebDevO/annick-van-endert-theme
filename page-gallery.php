<?php get_template_part("partials/header") ?>

<?php get_template_part("partials/navigation") ?> 
  
        <div class="hero-page"></div>
        <div class="title-page">
            <h1>Galerie</h1>
        </div>
    </header>

    <!-- Start of page -->

    <div class="gallery-section">
        <div class="wrapper">
            <div class="gallery-btns button-group filterizr-filter">
                <button class="btn-1 gal active gal-big"><a href="<?php bloginfo("url")?>/gallery">Annick</a></button>
                <button class="btn-1 gal gal-big"><a href="<?php bloginfo("url")?>/galleryartsenic">Artsenic</a></button>
            </div>
            <div class="gallery-btns2 g-btns-2 button-group filterizr-filter">
                <button class="btn-1 gal active" data-filter="*">Tout</button>
                <button class="btn-1 gal" data-filter="toile">Toiles</button>
                <button class="btn-1 gal" data-filter="dessin">Dessins</button>
                <button class="btn-1 gal" data-filter="sculpture">Sculptures</button>
                <button class="btn-1 gal" data-filter="divers">Divers</button>
            </div>
            <div class="gallery">
                <!-- Loop PHP Debut-->
                <?php
                $loop = new WP_Query( array( 
                    'post_type' => 'oeuvre', // Va rechercher le type de contenu “job”
                    'posts_per_page' => -1, // Affiche tout sans limite
                    'order' => 'ASC', // Chronologique ou pas (DESC)
                        ));?>
                <?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
                <!-- Ce qui doit être "bouclé" -->
              	<div class='gal-cont-img filtr-item' data-filter="<?php the_field('type_doeuvre');?>">
                	<a href="<?php the_post_thumbnail_url(); ?>">
                      <?php // Image allégée (WebP/taille adaptée via srcset), différée sauf les 4 premières
                      echo wp_get_attachment_image( get_post_thumbnail_id(), 'medium_large', false, array(
                          'class'       => 'filtr-item',
                          'data-filter' => get_field( 'type_doeuvre' ),
                          'alt'         => get_the_title(),
                          'sizes'       => '(max-width: 500px) 80vw, (max-width: 700px) 40vw, (max-width: 900px) 27vw, (max-width: 1400px) 20vw, 16vw',
                          'loading'     => $loop->current_post < 4 ? 'eager' : 'lazy',
                          'decoding'    => 'async',
                      ) ); ?>
                      <div class='gal-titre'><?php the_excerpt(); ?></div>
                  	</a>
              	</div>
              	<?php endwhile;
                wp_reset_query();
                ?>
                <!-- Loop PHP Fin-->
                
            </div>
        </div>
    </div>

    <!-- End of page -->

<?php get_template_part("partials/footer") ?>
