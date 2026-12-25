<!DOCTYPE html>
<html lang="fr-BE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php // CSS : fichiers listés dans styles/styles.css, versionnés par date de modification (le cache navigateur se renouvelle à chaque mise en ligne)
    preg_match_all( "/@import url\('([^']+)'\)/", file_get_contents( get_template_directory() . '/styles/styles.css' ), $ave_css );
    foreach ( $ave_css[1] as $ave_file ) : ?>
    <link rel="stylesheet" href="<?php echo esc_url( ave_asset( 'styles/' . $ave_file ) ); ?>">
    <?php endforeach; ?>
    <style>
      .preloader{position:fixed;top:0;left:0;width:100%;height:100%;background:#000;z-index:99999;display:flex;justify-content:center;align-items:center;transition:opacity .4s ease}
      .preloader.fade-out{opacity:0;pointer-events:none}
      .preloader-spinner{width:40px;height:40px;border:3px solid rgba(255,166,0,.2);border-top-color:orange;border-radius:50%;animation:spin .8s linear infinite}
      @keyframes spin{to{transform:rotate(360deg)}}
    </style>
      <!-- Polices hébergées sur le serveur (styles/base/fonts.css) : préchargées pour un affichage rapide -->
      <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/fonts/cormorant-garamond-latin.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
      <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/fonts/jost-latin.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
      <?php if ( ! is_front_page() && ! is_home() ) : // Image d'en-tête des pages (.hero-page) : élément principal, chargé tout de suite ?>
      <link rel="preload" as="image" href="<?php echo esc_url( get_template_directory_uri() . '/img/hero-mobile.webp' ); ?>" media="not all and (min-width: 768px)" fetchpriority="high">
      <link rel="preload" as="image" href="<?php echo esc_url( get_template_directory_uri() . '/img/hero.webp' ); ?>" media="(min-width: 768px)" fetchpriority="high">
      <?php endif; ?>
      <!-- Icônes : SVG intégrés (ave_icon() dans functions.php), plus de polices d'icônes externes -->
      <?php if ( is_front_page() || is_home() ) : // Diaporama d'accueil seulement ?>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  	  <link rel="stylesheet" href="<?php bloginfo("template_url")?>/plugins/fashion-slider.css">
      <?php endif; ?>
      <!-- animate css -->
      <link rel="stylesheet" href="<?php bloginfo("template_url")?>/plugins/animate.css/animate.css">
      <link rel="stylesheet" href="<?php bloginfo("template_url")?>/plugins/simple-lightbox.min.css">
      <!-- <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    /> -->
    <!-- Fav Icon -->
   	<link rel="apple-touch-icon" sizes="180x180" href="<?php bloginfo("template_url")?>/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php bloginfo("template_url")?>/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php bloginfo("template_url")?>/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?php bloginfo("template_url")?>/img/favicon/site.webmanifest">
    <link rel="mask-icon" href="<?php bloginfo("template_url")?>/img/favicon/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <!-- SEO : titre, description, canonical, partage et données structurées propres à chaque page (functions.php) -->
    <?php ave_seo_head(); ?>
</head>