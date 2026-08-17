<?php
  $header_tag = get_sub_field( 'header_tag' );
?>

<div class="pt-10 lg:pt-24 2xl:pt-40 first:!pt-0">
  <?php if ( get_sub_field( 'subheading_toggle' ) == 1 ) : ?>
    <h3 class="font-normal uppercase italic text-lg lg:text-2xl 2xl:text-3xl lg:leading-tight mb-2 lg:mb-4 <?php echo $heading_colour;?>"><?php echo get_sub_field( 'subheading' ); ?></h3>
  <?php endif; ?>

  <?php if ( get_sub_field( 'heading_size' ) == 1 ) : ?>
    <<?php echo $header_tag; ?> class="font-bold text-4xl leading-tight lg:text-5xl lg:leading-tight 2xl:text-7xl 2xl:leading-tight <?php echo $heading_colour;?>"><?php echo get_sub_field( 'heading' ); ?></<?php echo $header_tag; ?>>
  <?php else : ?>
    <<?php echo $header_tag; ?> class="font-bold text-3xl leading-tight lg:text-4xl lg:leading-tight 2xl:text-6xl 2xl:leading-tight <?php echo $heading_colour;?>"><?php echo get_sub_field( 'heading' ); ?></<?php echo $header_tag; ?>>
  <?php endif; ?>

  <div class="font-normal flex flex-col gap-y-4 lg:gap-y-6 text-base lg:text-lg leading-normal lg:leading-relaxed 2xl:text-2xl 2xl:leading-relaxed mt-4 lg:mt-6 2xl:mt-8 <?php echo $content_colour; ?>"><?php echo get_sub_field( 'content' ); ?></div>
  <?php if ( get_sub_field( 'button_toggle' ) == 1 ) : ?>
    <?php $button = get_sub_field( 'button' ); ?>
    <?php if ( $button ) : ?>
      <div class="w-fit self-start">
        <a class="btn mt-6 lg:mt-8 2xl:mt-12 <?php echo $button_style; ?>" href="<?php echo esc_url( $button['url'] ); ?>" target="<?php echo esc_attr( $button['target'] ); ?>">
          <?php echo esc_html( $button['title'] ); ?>
        </a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>