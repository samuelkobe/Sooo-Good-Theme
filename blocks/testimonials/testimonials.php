<?php
/**
 * Block template file: testimonials.php
 *
 * Testimonials Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'testimonials-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-testimonials';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
// Set variables
	$heading = get_field( 'heading' );
	$colour_scheme = get_field( 'block_settings_block_colour_settings' );
	$background_colour = '';
	$heading_colour = 'text-dark';
	$text_colour = 'text-dark';
	$border_colour = 'border-dark';
	$button_style = '';
	// Set the colour scheme
	switch ($colour_scheme) {
		case 'off-white':
			$background_colour = 'bg-off-white';
			$heading_colour = 'text-dark';
			break;
		case 'main':
			$background_colour = 'bg-main';
			$heading_colour = 'text-dark';
			break;
		case 'secondary':
			$background_colour = 'bg-secondary';
			$heading_colour = 'text-dark';
			break;
		case 'tertiary':
			$background_colour = 'bg-tertiary';
			$heading_colour = 'text-dark';
			break;
		case 'quaternary':
			$background_colour = 'bg-quaternary';
			$heading_colour = 'text-dark';
			break;
		case 'dark':
			$background_colour = 'bg-dark';
			$heading_colour = 'text-white';
			$button_style = 'alt';
			break;
		case 'white':
			$background_colour = 'bg-white';
			$heading_colour = 'text-dark';
			break;
		default:
			$background_colour = 'bg-white';
			break;
	}

	// Get the page colour
	$current_page_id = get_the_ID();
	$page_colour_check = get_field( 'page_colour_block_colour_settings', $current_page_id ); 
	if( $page_colour_check ):
		$page_colour = 'bg-' . $page_colour_check; 
	endif;

	// Set the text colour
	if($page_colour_check === 'dark') {
		$text_colour = 'text-white';
		$border_colour = 'border-white';
	}

	// loop through testimonials
	$args = array(
			'post_type' => 'testimonial',
			'posts_per_page' => 3,
			'meta_query' => array(
					array(
							'key'     => 'featured', 
							'value'   => '1',
							'compare' => '=' 
					)
			)
	);
	// set the query
	$testimonials_query = new WP_Query( $args );

?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> scroll-m-20 <?php echo $background_colour;?>">
		
	<div class="container flex flex-col justify-center items-center px-8 mx-auto relative xl:px-[10%] py-12 lg:py-36 2xl:py-44">

		<h1 class="font-medium text-3xl lg:text-[32px] 2xl:text-[40px] lg:leading-tight max-md:self-start <?php echo $heading_colour;?>"><?php echo $heading; ?></h1>
		<div class="w-full flex justify-center mt-6 lg:mt-16 2xl:mt-24">

			<?php
				if ( $testimonials_query->have_posts() ) : ?>
					<div class="grid grid-cols-1 md:grid-cols-3 max-md:gap-y-8 lg:gap-x-6">
					<?php while ( $testimonials_query->have_posts() ) : $testimonials_query->the_post(); ?>
					
						
						<?php
							// Get the post ID
							$post_data = get_the_ID();
							// Get the associated client
							$associated_client = get_field( 'associated_client', $post_data ); 
						?>
							<?php if ( $associated_client ) : ?>
								<?php foreach ( $associated_client as $post_ids ) : ?>

									<?php $testimonial_author = get_field( 'author', $post_data ); ?>
									<?php $testimonial_text = get_field( 'testimonial', $post_data ); ?>
									<?php $featured_status = get_field( 'featured', $post_data ); ?>
									<?php $testimonial_url = get_field( 'testimonial_url', $post_data ); ?>
									<?php $client_featured_img = get_the_post_thumbnail( $post_ids, 'full', array( 'class' => 'w-full aspect-square object-contain' ) ); ?>
									<?php $testimonials_image = get_field( 'testimonials_image', $post_data ); ?>

									<div class="col-span-1 relative <?php echo $page_colour; ?>">

										<?php if ( $testimonial_url ) : ?>									

											<div class="relative">
												<?php if ( $testimonials_image ) : ?>
													<img class="w-full aspect-square object-cover" src="<?php echo esc_url( $testimonials_image['url'] ); ?>" alt="<?php echo esc_attr( $testimonials_image['alt'] ); ?>" />
												<?php else: ?>
													<div class="w-full h-full fill-dark bg-white border-2 md:border-0 lg:border-2 border-dark">
														<?php require get_template_directory() . "/theme-parts/icons/image-not-found.php"; // Include image not found icon ?>
													</div>
												<?php endif; ?>
											</div>

											<div class="flex flex-col gap-y-2 p-10 lg:p-12">
												<h2 class="font-medium text-lg lg:text-xl 2xl:text-2xl lg:leading-tight <?php echo $text_colour;?>"><?php echo esc_html( $testimonial_author ); ?><h2>
												<a class="testimonials-anchors <?php echo $text_colour;?>" aria-label="Open <?php echo get_the_title( $post_ids ); ?>'s testimonial." href="<?php echo esc_url( $testimonial_url['url'] ); ?>" target="<?php echo esc_attr( $testimonial_url['target'] ); ?>">
													<h3 class="w-fit font-medium text-base lg:text-lg 2xl:text-xl lg:leading-tight relative <?php echo $text_colour;?>">
														<?php echo get_the_title( $post_ids ); ?>
														<div class="flex w-full justify-end items-start fill-dark absolute top-1 -right-8" title="Open <?php echo get_the_title( $post_ids ); ?>'s testimonial." role="presentation"> 
															<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path d="M6 17c2.269-9.881 11-11.667 11-11.667v-3.333l7 6.637-7 6.696v-3.333s-6.17-.171-11 5zm12 .145v2.855h-16v-12h6.598c.768-.787 1.561-1.449 2.339-2h-10.937v16h20v-6.769l-2 1.914z"/></svg>
														</div>
													</h3>
												</a>
												<hr class="min-w-full w-fit lg:min-w-[65%] my-4 lg:my-6 border border-solid <?php echo $border_colour;?>" aria-hidden="true" role="presentation" />
												<p class="font-light leading-relaxed text-base <?php echo $text_colour;?>"><?php echo $testimonial_text; ?></p>
											</div>

										<?php else: ?>

											<div class="relative">
												<?php if ( $testimonials_image ) : ?>
													<img class="w-full aspect-square object-cover" src="<?php echo esc_url( $testimonials_image['url'] ); ?>" alt="<?php echo esc_attr( $testimonials_image['alt'] ); ?>" />
												<?php else: ?>
													<div class="w-full h-full fill-dark bg-white border-2 md:border-0 lg:border-2 border-dark">
														<?php require get_template_directory() . "/theme-parts/icons/image-not-found.php"; // Include image not found icon ?>
													</div>
												<?php endif; ?>
											</div>

											<div class="flex flex-col gap-y-2 p-10 lg:p-12">
												<h2 class="font-medium text-lg lg:text-xl 2xl:text-2xl lg:leading-tight <?php echo $text_colour;?>"><?php echo esc_html( $testimonial_author ); ?><h2>
												<h3 class="w-fit font-medium text-base lg:text-lg 2xl:text-xl lg:leading-tight relative <?php echo $text_colour;?>">
													<?php echo get_the_title( $post_ids ); ?>
													<div class="flex w-full justify-end items-start fill-dark absolute top-1 -right-8" title="Open <?php echo get_the_title( $post_ids ); ?>'s testimonial."> 
														<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path d="M6 17c2.269-9.881 11-11.667 11-11.667v-3.333l7 6.637-7 6.696v-3.333s-6.17-.171-11 5zm12 .145v2.855h-16v-12h6.598c.768-.787 1.561-1.449 2.339-2h-10.937v16h20v-6.769l-2 1.914z"/></svg>
													</div>
												</h3>
												<hr class="min-w-full w-fit lg:min-w-[65%] my-4 lg:my-6 border-2 border-solid <?php echo $border_colour;?>" aria-hidden="true" role="presentation" />
												<p class="font-normal leading-relaxed text-base <?php echo $text_colour;?>"><?php echo $testimonial_text; ?></p>
											</div>

										<?php endif; ?>
										
								</div>

								<?php endforeach; ?>
							<?php endif; ?>

					<?php endwhile; ?>
					</div>
				<?php else :
						echo 'No testimonials found.';
				endif;

				wp_reset_postdata();
			?>

		</div>
		
		<?php $button = get_field( 'button' ); ?>
		<?php if ( $button ) : ?>
			<div class="w-fit max-md:self-start mt-8 lg:mt-16 2xl:mt-24">
				<a class="btn <?php echo $button_style; ?>" href="<?php echo esc_url( $button['url'] ); ?>" target="<?php echo esc_attr( $button['target'] ); ?>">
					<?php echo esc_html( $button['title'] ); ?>
				</a>
			</div>
		<?php endif; ?>

	</div>

</section>