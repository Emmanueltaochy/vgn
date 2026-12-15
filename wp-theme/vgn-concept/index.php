<?php
/**
 * Gabarit de repli : pages simples (mentions légales, confidentialité…),
 * articles et résultats de recherche.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx;
$vgn_ctx = array( 'page' => 'interieur' );
get_header();
?>

<main class="mx-auto max-w-[1500px] px-6 lg:px-12 pt-40 lg:pt-48 pb-24 lg:pb-32">
  <div class="max-w-[760px]">
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
    <article class="rv">
      <h1 class="serif text-[38px] lg:text-[58px] leading-[1.02] mb-10"><?php the_title(); ?></h1>
      <div class="vgn-prose text-[15px] leading-relaxed" style="color:var(--ink-2)">
		<?php the_content(); ?>
      </div>
    </article>
	<?php endwhile; ?>
<?php else : ?>
    <h1 class="serif text-[38px] lg:text-[58px] leading-[1.02] mb-10">Page introuvable</h1>
    <p class="text-[15px] leading-relaxed" style="color:var(--ink-2)">
      Cette page n’existe pas ou a été déplacée.
      <a class="ul" style="color:var(--accent)" href="<?php echo esc_url( home_url( '/' ) ); ?>">Revenir à l’accueil</a>.
    </p>
<?php endif; ?>
  </div>
</main>

<?php
get_footer();
