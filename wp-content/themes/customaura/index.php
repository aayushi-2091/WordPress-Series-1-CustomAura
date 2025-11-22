<?php
get_header();
?>
<h2>Custom theme is working!</h2>

<?php if ( have_posts() ) : while( have_posts() ) : the_post(); ?>
    <h3><?php the_title(); ?></h3>
    <?php the_content(); ?>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
