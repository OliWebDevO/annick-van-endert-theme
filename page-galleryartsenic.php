<?php get_template_part("partials/header") ?>

<?php get_template_part("partials/navigation") ?> 
  
        <div class="hero-page"></div>
        <div class="title-page">
            <h1>Galerie Artsenic</h1>
        </div>
    </header>
    <main id="main">

    <!-- Start of page -->

    <?php get_template_part( "partials/gallery-wall", null, array( "post_type" => "oeuvre-artsenic" ) ); ?>

    <!-- End of page -->

<?php get_template_part("partials/footer") ?>
