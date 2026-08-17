<?php // PAGE DESCRIPTION ?>
<?php if ( get_field( 'open_graph_description_per_page' ) ) : ?>
    <meta name="description" content="<?php echo get_field( 'open_graph_description_per_page' ); ?>" />
  <?php elseif ( get_field( 'open_graph_description', 'option' ) ) : ?>
    <meta name="description" content="<?php echo get_field( 'open_graph_description', 'option' ); ?>" />
  <?php else : ?>
    <meta name="description" content="<?php bloginfo('description'); ?>">
<?php endif; ?>

<?php // OG TITLE ?>
<?php if ( get_field( 'open_graph_title_per_page' ) ) : ?>
  <meta property="og:title" content="<?php echo get_field( 'open_graph_title_per_page' ); ?>" />
<?php elseif ( get_field( 'open_graph_title', 'option' ) ) : ?>
  <meta property="og:title" content="<?php echo get_field( 'open_graph_title', 'option' ); ?>" />
<?php else : ?>
  <meta property="og:title" content="<?php bloginfo('title'); ?>" />
<?php endif; ?>

<?php // OG DESCRIPTION ?>
<?php if ( get_field( 'open_graph_description_per_page' ) ) : ?>
    <meta property="og:description" content="<?php echo get_field( 'open_graph_description_per_page' ); ?>" />
  <?php elseif ( get_field( 'open_graph_description', 'option' ) ) : ?>
    <meta property="og:description" content="<?php echo get_field( 'open_graph_description', 'option' ); ?>" />
  <?php else : ?>
    <meta property="og:description" content="<?php bloginfo('description'); ?>" />
<?php endif; ?>

<?php // OG URL ?>
<meta property="og:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>" />

<?php // OG IMAGE ?>
<?php if ( get_field( 'open_graph_image_per_page' ) ) : ?>
  <meta property="og:image" content="<?php echo get_field( 'open_graph_image_per_page' ); ?>" />
<?php elseif ( get_field( 'open_graph_image', 'option' ) ) : ?>
  <meta property="og:image" content="<?php echo get_field( 'open_graph_image', 'option' ); ?>" />
<?php endif; ?>

<?php // TWITTER TITLE ?>
<?php if ( get_field( 'open_graph_title_per_page' ) ) : ?>
  <meta name="twitter:title" content="<?php echo get_field( 'open_graph_title_per_page' ); ?>" />
<?php elseif ( get_field( 'open_graph_title', 'option' ) ) : ?>
  <meta name="twitter:title" content="<?php echo get_field( 'open_graph_title', 'option' ); ?>" />
<?php else : ?>
  <meta property="twitter:title" content="<?php bloginfo('title'); ?>" />
<?php endif; ?>

<?php // TWITTER DESCRIPTION ?>
<?php if ( get_field( 'open_graph_description_per_page' ) ) : ?>
  <meta name="twitter:description" content="<?php echo get_field( 'open_graph_description_per_page' ); ?>" />
<?php elseif ( get_field( 'open_graph_description', 'option' ) ) : ?>
  <meta name="twitter:description" content="<?php echo get_field( 'open_graph_description', 'option' ); ?>" />
<?php else : ?>
  <meta property="twitter:description" content="<?php bloginfo('description'); ?>" />
<?php endif; ?>

<?php // TWITTER URL ?>
<meta name="twitter:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>" />

<?php // TWITTER IMAGE ?>
<?php if ( get_field( 'open_graph_image_per_page' ) ) : ?>
  <meta name="twitter:image" content="<?php echo get_field( 'open_graph_image_per_page' ); ?>" />
  <?php else : ?>
  <meta name="twitter:image" content="<?php echo get_field( 'open_graph_image', 'option' ); ?>" />
<?php endif; ?>

<!-- TWITTER CARD -->
<?php if ( get_field( 'open_graph_title_per_page' ) ) : ?>
  <meta name="twitter:card" content="<?php echo get_field( 'open_graph_title_per_page' ); ?>" />
<?php elseif ( get_field( 'open_graph_title', 'option' ) ) : ?>
  <meta name="twitter:card" content="<?php echo get_field( 'open_graph_title', 'option' ); ?>" />
<?php else : ?>
  <meta property="twitter:card" content="<?php bloginfo('title'); ?>" />
<?php endif; ?>