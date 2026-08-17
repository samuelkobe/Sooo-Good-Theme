<?php
  $header_tag = get_sub_field( 'header_tag' );
?>

<<?php echo $header_tag; ?> class="font-medium text-3xl lg:text-[40px] lg:leading-tight <?php echo $heading_colour;?>"><?php echo get_sub_field( 'heading' ); ?></<?php echo $header_tag; ?>>