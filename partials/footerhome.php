    </main>
<div class="parrallax">
        <div class="parrallax-img"></div>
    </div>
    <button class="back-to-top" aria-label="Retour en haut de la page"><?php ave_icon( 'arrow-up' ); ?></button>
    <footer>
        <div class="f-wrapper">
            <div class="f-contact">
              <!-- Loop PHP Debut-->
                <?php
                  $loop = new WP_Query( array( 
                      'post_type' => 'info', // Va rechercher le type de contenu “job”
                      'posts_per_page' => -1, // Affiche tout sans limite 
                      'order' => 'ASC', // Chronologique ou pas (DESC)
                        ));?>
                <?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
                <!-- Ce qui doit être "bouclé" -->
              	<div class="f-c">
                  <img src="<?php bloginfo("template_url")?>/img/LogoAnnickOrange.png" alt="logo" class="logo">
                  <h2 class="footer-h3">Annick Van Endert</h2>
                  <p><?php ave_icon( 'location-dot' ); ?><?php the_field('adresse');?></p>
                  <!-- <p><i class="fa fa-phone-alt me-3"></i><?php the_field('telephone');?></p> -->
                  <p><?php ave_icon( 'envelope' ); ?><?php the_field('mail');?></p>
                </div>
                <div class="f-social">
                    <a href="<?php the_field('facebook');?>" aria-label="Facebook"><?php ave_icon( 'facebook-f' ); ?></a>
                    <a href="<?php the_field('instagram');?>" aria-label="Instagram"><?php ave_icon( 'instagram' ); ?></a>
                </div>
              	<div class="f-c">
                  <p><span class='foo-orange'>Design & Conception</span> : <a class='link' href="https://www.olivervdb.com">Oliver Van Droogenbroeck</a></p>
                </div>
                <?php endwhile;
                wp_reset_query();
                ?>
                <!-- Loop PHP Fin-->
            </div>
            <div class="f-menu">
                <h2 class="footer-h3">Menu</h2>
                <ul>
                    <li><a class="link" href="<?php bloginfo("url")?>">Accueil</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/about">A propos</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/gallery">Galerie</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/news">News</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/livredor">Livre d'or</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/contact">Contact</a></li>
                </ul>
            </div>
            <div class="f-collection">
                <h2 class="footer-h3">Collections d'oeuvres</h2>
                <ul>
                    <li><a class="link" href="<?php bloginfo("url")?>/gallery">Annick</a></li>
                    <li><a class="link" href="<?php bloginfo("url")?>/galleryartsenic">Artsenic</a></li>
                </ul>
            </div>
            <div class="f-gallery">
                <h2 class="footer-h3">Galerie Photo</h2>
                <div class="f-img-box">
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/motard1.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/art1.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/projet1.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/projet2.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/art2.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                    <a href="<?php bloginfo("url")?>/gallery"><img src="<?php bloginfo("template_url")?>/img/footer/gallery4.webp" width="80" height="100" loading="lazy" decoding="async" alt="Œuvre d'Annick Van Endert, voir la galerie"></a>
                </div>
            </div>
        </div>
    </footer>
    <script defer src="<?php echo esc_url( ave_asset( 'scripts/mainslider.js' ) ); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="<?php bloginfo("template_url")?>/plugins/wow.js/dist/wow.min.js"></script>
    <script src="<?php bloginfo("template_url")?>/plugins/lenis.min.js"></script> 
	<script src="<?php bloginfo("template_url")?>/plugins/fashion-slider.js"></script>
    <script type="text/javascript" src="<?php bloginfo("template_url")?>/plugins/simple-lightbox.min.js"></script>


</body>

</html>