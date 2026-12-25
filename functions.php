<?php

// Activer les images a la une sur tous les types de contenu 

add_theme_support('post-thumbnails');
add_theme_support( 'custom-header' );


// Enlever la hauteur et la largeur des images injectées dans WordPress
add_filter( 'post_thumbnail_html', 'remove_width_attribute', 10 );
add_filter( 'image_send_to_editor', 'remove_width_attribute', 10 );

function remove_width_attribute( $html ) {
   $html = preg_replace( '/(width|height)="\d*"\s/', "", $html );
   return $html;
}

// URL d'un fichier du thème avec sa date de modification en version (?v=…) :
// le navigateur recharge le fichier dès qu'il change, sinon il garde sa copie en cache.
function ave_asset( $path ) {
   return get_template_directory_uri() . '/' . $path . '?v=' . filemtime( get_template_directory() . '/' . $path );
}

// Texte collé avec des retours à la ligne au milieu des phrases : un retour suivi
// d'une minuscule devient une espace (ceux avant une majuscule sont gardés).

/**
 * Icône SVG intégrée (img/icons/NOM.svg), à la place des polices d'icônes externes.
 * Enveloppée dans <i> pour garder les styles existants (couleur, taille, survol).
 */
function ave_icon( $name ) {
	$file = get_template_directory() . '/img/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( is_readable( $file ) ) {
		echo '<i class="ave-icon">' . trim( file_get_contents( $file ) ) . '</i>';
	}
}
function ave_join_lines( $html ) {
   return preg_replace( '/<br\s*\/?>\s*(?=\p{Ll})/u', ' ', $html );
}

// Générer les tailles réduites des images JPEG/PNG en WebP (plus légères). L'original reste intact.
add_filter( 'image_editor_output_format', function ( $formats ) {
   $formats['image/jpeg'] = 'image/webp';
   $formats['image/png']  = 'image/webp';
   return $formats;
} );


/* =============================================
   SEO (sans plugin) — balises du <head>, données structurées, sitemap, llms.txt
   Les balises sont affichées par ave_seo_head(), appelée dans partials/header.php
   ============================================= */

// Coordonnées publiques d'Annick (CPT "info", champs ACF qu'elle modifie elle-même)
function ave_infos() {
   static $infos = null;
   if ( null !== $infos ) {
      return $infos;
   }
   $infos = array( 'adresse' => '', 'mail' => '', 'facebook' => '', 'instagram' => '' );
   $post  = get_posts( array( 'post_type' => 'info', 'posts_per_page' => 1, 'order' => 'ASC' ) );
   if ( $post && function_exists( 'get_field' ) ) {
      foreach ( $infos as $key => $value ) {
         $infos[ $key ] = trim( (string) get_field( $key, $post[0]->ID ) );
      }
   }
   return $infos;
}

// Image de partage par défaut : la première image du slider d'accueil
function ave_default_image_id() {
   $slide = get_posts( array( 'post_type' => 'slider', 'posts_per_page' => 1, 'order' => 'ASC' ) );
   return $slide ? (int) get_post_thumbnail_id( $slide[0]->ID ) : 0;
}

// Texte court pour la meta description (155 caractères max, coupé sur un mot)
function ave_short_text( $text ) {
   $text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
   if ( mb_strlen( $text ) > 155 ) {
      $cut  = mb_substr( $text, 0, 152 );
      $text = rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,;:.' ) . '…';
   }
   return $text;
}

// Titre, description, URL canonique et image de la page affichée
function ave_seo_data() {
   $infos = ave_infos();
   $lieu  = $infos['adresse'] ? ' basée à ' . $infos['adresse'] : '';
   $data  = array(
      'title'       => "Annick Van Endert | Artiste peintre et sculptrice belge",
      'description' => "Site officiel d'Annick Van Endert, artiste peintre et sculptrice belge" . $lieu . " : toiles, dessins, sculptures, fresques et ARTsenic, son art engagé.",
      'url'         => home_url( '/' ),
      'page_type'   => 'WebPage',
      'image_id'    => 0,
      'indexable'   => true,
   );

   // Pages du site (slug => titre, description, type de page schema.org)
   $pages = array(
      'about'           => array( "À propos d'Annick Van Endert et d'ARTsenic", "Qui est Annick Van Endert ? Artiste peintre et sculptrice belge, conteuse d'histoires en couleurs primaires, fondatrice du projet d'art engagé ARTsenic (2020).", 'ProfilePage' ),
      'gallery'         => array( "Galerie : toiles, dessins et sculptures | Annick Van Endert", "Parcourez les œuvres d'Annick Van Endert, artiste peintre et sculptrice belge : toiles, dessins, sculptures, fresques murales et créations diverses.", 'CollectionPage' ),
      'galleryartsenic' => array( "Galerie ARTsenic, art engagé | Annick Van Endert", "ARTsenic, le projet d'art engagé d'Annick Van Endert lancé en 2020 : peintures, dessins et sculptures sans titre qui réagissent à l'absurde de notre époque.", 'CollectionPage' ),
      'news'            => array( "Actualités et expositions | Annick Van Endert", "Expositions, fresques et actualités d'Annick Van Endert, artiste peintre et sculptrice belge, ainsi que des nouvelles du monde de l'art et de la culture.", 'CollectionPage' ),
      'livredor'        => array( "Livre d'or | Annick Van Endert, artiste peintre", "Les messages laissés par les visiteurs, amis et amateurs d'art dans le livre d'or d'Annick Van Endert, artiste peintre et sculptrice belge.", 'WebPage' ),
      'contact'         => array( "Contact | Annick Van Endert, artiste peintre", "Contactez Annick Van Endert, artiste peintre et sculptrice belge" . $lieu . ", pour une question sur ses œuvres, une exposition ou un projet.", 'ContactPage' ),
   );

   if ( is_front_page() || is_home() ) {
      // Valeurs par défaut ci-dessus
   } elseif ( is_page() && isset( $pages[ get_post_field( 'post_name', get_queried_object_id() ) ] ) ) {
      list( $title, $description, $type ) = $pages[ get_post_field( 'post_name', get_queried_object_id() ) ];
      $data = array_merge( $data, array(
         'title'       => $title,
         'description' => $description,
         'url'         => get_permalink( get_queried_object_id() ),
         'page_type'   => $type,
      ) );
   } elseif ( is_singular( 'news' ) ) {
      $id   = get_queried_object_id();
      $text = function_exists( 'get_field' ) ? get_field( 'texte_article', $id ) : '';
      $data = array_merge( $data, array(
         'title'       => get_the_title( $id ) . ' | Annick Van Endert',
         'description' => ave_short_text( $text ? $text : get_the_excerpt( $id ) ),
         'url'         => get_permalink( $id ),
         'image_id'    => (int) get_post_thumbnail_id( $id ),
      ) );
   } else {
      // Catégories, recherche, 404… : pas d'intérêt dans Google
      $data['title']     = wp_get_document_title();
      $data['indexable'] = false;
   }

   if ( ! $data['image_id'] ) {
      $data['image_id'] = ave_default_image_id();
   }
   return $data;
}

function ave_seo_head() {
   $data  = ave_seo_data();
   $infos = ave_infos();
   $home  = home_url( '/' );
   $image = $data['image_id'] ? wp_get_attachment_image_src( $data['image_id'], 'full' ) : false;
   $is_article = is_singular( 'news' );

   echo '<title>' . esc_html( $data['title'] ) . "</title>\n";
   echo '    <meta name="description" content="' . esc_attr( $data['description'] ) . "\">\n";

   if ( ! $data['indexable'] ) {
      echo "    <meta name=\"robots\" content=\"noindex, follow\">\n";
      return;
   }

   echo "    <meta name=\"robots\" content=\"max-image-preview:large\">\n";
   echo '    <link rel="canonical" href="' . esc_url( $data['url'] ) . "\">\n";

   // Aperçus de partage (Facebook, WhatsApp, LinkedIn, X…)
   $og = array(
      'og:locale'      => 'fr_BE',
      'og:type'        => $is_article ? 'article' : 'website',
      'og:site_name'   => 'Annick Van Endert',
      'og:title'       => $data['title'],
      'og:description' => $data['description'],
      'og:url'         => $data['url'],
   );
   if ( $image ) {
      $og['og:image']        = $image[0];
      $og['og:image:width']  = $image[1];
      $og['og:image:height'] = $image[2];
   }
   foreach ( $og as $property => $content ) {
      echo '    <meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . "\">\n";
   }
   echo "    <meta name=\"twitter:card\" content=\"summary_large_image\">\n";

   // Données structurées : Annick (Person) = l'entité officielle, ce site = sa source principale
   $person = array(
      '@type'       => 'Person',
      '@id'         => $home . '#annick',
      'name'        => 'Annick Van Endert',
      'url'         => $home,
      'jobTitle'    => 'Artiste peintre et sculptrice',
      'description' => "Annick Van Endert est une artiste peintre et sculptrice belge" . ( $infos['adresse'] ? ', basée à ' . $infos['adresse'] : '' ) . ". Elle réalise des toiles, dessins, sculptures et fresques murales, et a fondé en 2020 ARTsenic, un projet d'art engagé.",
      'nationality' => array( '@type' => 'Country', 'name' => 'Belgique' ),
      'knowsAbout'  => array( 'Peinture', 'Sculpture', 'Dessin', 'Fresque murale' ),
      'sameAs'      => array_values( array_filter( array( $infos['facebook'], $infos['instagram'] ) ) ),
   );
   if ( $infos['adresse'] ) {
      $person['address'] = array( '@type' => 'PostalAddress', 'addressLocality' => $infos['adresse'], 'addressCountry' => 'BE' );
   }
   if ( $infos['mail'] ) {
      $person['email'] = $infos['mail'];
   }

   $page = array(
      '@type'       => $data['page_type'],
      '@id'         => $data['url'] . '#webpage',
      'url'         => $data['url'],
      'name'        => $data['title'],
      'description' => $data['description'],
      'inLanguage'  => 'fr-BE',
      'isPartOf'    => array( '@id' => $home . '#website' ),
      'about'       => array( '@id' => $home . '#annick' ),
   );
   if ( 'ProfilePage' === $data['page_type'] ) {
      $page['mainEntity'] = array( '@id' => $home . '#annick' );
   }
   if ( $image ) {
      $page['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $image[0], 'width' => $image[1], 'height' => $image[2] );
   }

   $graph = array(
      $person,
      array(
         '@type'      => 'WebSite',
         '@id'        => $home . '#website',
         'url'        => $home,
         'name'       => 'Annick Van Endert',
         'inLanguage' => 'fr-BE',
         'publisher'  => array( '@id' => $home . '#annick' ),
      ),
      $page,
   );
   if ( $is_article ) {
      $id      = get_queried_object_id();
      $article = array(
         '@type'            => 'BlogPosting',
         '@id'              => $data['url'] . '#article',
         'headline'         => get_the_title( $id ),
         'description'      => $data['description'],
         'datePublished'    => get_the_date( 'c', $id ),
         'dateModified'     => get_the_modified_date( 'c', $id ),
         'author'           => array( '@id' => $home . '#annick' ),
         'publisher'        => array( '@id' => $home . '#annick' ),
         'mainEntityOfPage' => array( '@id' => $data['url'] . '#webpage' ),
         'inLanguage'       => 'fr-BE',
      );
      if ( $image ) {
         $article['image'] = $image[0];
      }
      $graph[] = $article;
   }

   echo '    <script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}

// Sitemap (/wp-sitemap.xml) : uniquement les vraies pages et les news.
// Les autres contenus (slider, œuvres, livre d'or, infos…) ne sont que des briques des pages.
add_filter( 'wp_sitemaps_post_types', function ( $post_types ) {
   return array_intersect_key( $post_types, array_flip( array( 'page', 'news' ) ) );
} );
add_filter( 'wp_sitemaps_taxonomies', '__return_empty_array' );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
   return 'users' === $name ? false : $provider; // n'expose pas les identifiants des comptes
}, 10, 2 );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
   $home_page = get_page_by_path( 'home' ); // page "home" vide, doublon de l'accueil
   if ( 'page' === $post_type && $home_page && (int) get_option( 'page_on_front' ) !== $home_page->ID ) {
      $args['post__not_in'] = array( $home_page->ID );
   }
   return $args;
}, 10, 2 );

// Les URL individuelles des briques de contenu affichent une page vide :
// redirection permanente vers la page où ce contenu est réellement affiché.
add_action( 'template_redirect', function () {
   if ( is_preview() ) {
      return;
   }
   $targets = array(
      'oeuvre'          => '/gallery/',
      'oeuvre-artsenic' => '/galleryartsenic/',
      'a-propos'        => '/about/',
      'livre-dor'       => '/livredor/',
      'slider'          => '/',
      'slider-mobile'   => '/',
      'accueil-section' => '/',
      'accueil-galerie' => '/',
      'info'            => '/',
   );
   foreach ( $targets as $post_type => $path ) {
      if ( is_singular( $post_type ) ) {
         wp_safe_redirect( home_url( $path ), 301 );
         exit;
      }
   }
   if ( is_author() || ( is_page( 'home' ) && ! is_front_page() ) ) {
      wp_safe_redirect( home_url( '/' ), 301 );
      exit;
   }
} );

// /llms.txt : résumé factuel du site pour les assistants IA (format facultatif, non officiel)
add_action( 'wp_loaded', function () {
   if ( '/llms.txt' !== wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) ) {
      return;
   }
   $infos = ave_infos();
   $home  = home_url( '/' );
   header( 'Content-Type: text/plain; charset=utf-8' );
   echo "# Annick Van Endert\n\n";
   echo "> Site officiel d'Annick Van Endert, artiste peintre et sculptrice belge" . ( $infos['adresse'] ? ' basée à ' . $infos['adresse'] : '' ) . ". Toiles, dessins, sculptures, fresques murales et ARTsenic, son projet d'art engagé fondé en 2020.\n\n";
   echo "## Pages\n\n";
   echo "- [À propos](" . $home . "about/): démarche artistique d'Annick Van Endert et présentation d'ARTsenic\n";
   echo "- [Galerie](" . $home . "gallery/): toiles, dessins, sculptures et fresques, avec leurs formats\n";
   echo "- [Galerie ARTsenic](" . $home . "galleryartsenic/): œuvres du projet ARTsenic\n";
   echo "- [Actualités](" . $home . "news/): expositions et actualités\n";
   echo "- [Contact](" . $home . "contact/): formulaire de contact\n";
   $liens = array_filter( array( 'Facebook' => $infos['facebook'], 'Instagram' => $infos['instagram'] ) );
   if ( $liens ) {
      echo "\n## Profils officiels\n\n";
      foreach ( $liens as $nom => $url ) {
         echo '- [' . $nom . '](' . esc_url_raw( $url ) . ")\n";
      }
   }
   exit;
} );
