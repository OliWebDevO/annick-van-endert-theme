<?php get_template_part("partials/header") ?>

<?php get_template_part("partials/navigation") ?> 

<!-- Titre principal pour Google et les lecteurs d'écran (masqué visuellement, le slider fait office de titre) -->
<h1 class="sr-only">Annick Van Endert, artiste peintre et sculptrice belge</h1>
    
<?php get_template_part("partials/slider") ?>
 
<?php get_template_part("partials/about") ?>
 
<?php get_template_part("partials/gallery") ?>
 
<?php get_template_part("partials/artsenic") ?>

<?php get_template_part( "partials/gallery", null, array(
    'id'      => 'artsenic',
    'title'   => 'GALERIE ARTSENIC',
    'cards'   => 'accueil-artsenic',
    'works'   => 'oeuvre-artsenic',
    'gallery' => '/galleryartsenic/',
    'label'   => 'Voir la galerie Artsenic',
) ) ?>
 
<?php get_template_part("partials/news") ?>
 
<?php get_template_part("partials/footerhome") ?>
