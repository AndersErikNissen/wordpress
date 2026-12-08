<?php 
get_header();

if ( have_posts() ) {
  while ( have_posts() ) {
    the_post();

    if ( is_front_page() ) {
      get_template_part( 'sections/hero' );
      get_template_part( 'sections/icon-w-text' );
      get_template_part( 'sections/expertises' );
      get_template_part( 'sections/quote' );

    } elseif ( is_page() ) {
      get_template_part( 'sections/404' );
    } 
  }
} else {
  get_template_part( 'sections/404' );
}

get_footer();

