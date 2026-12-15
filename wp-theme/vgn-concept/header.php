<?php
/**
 * En-tête commun : <head>, grain, barre de navigation.
 *
 * Les gabarits posent $vgn_ctx avant d'appeler get_header() :
 *   $vgn_ctx = array( 'page' => 'home' | 'agriculture' | 'scan3d' | 'audiovisuel' );
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx;
$vgn_page = isset( $vgn_ctx['page'] ) ? $vgn_ctx['page'] : 'home';
$vgn_home = ( 'home' === $vgn_page );

// Sur l'accueil les ancres sont locales ; ailleurs elles repartent vers l'accueil.
$vgn_base  = $vgn_home ? '' : home_url( '/' );
$vgn_devis = $vgn_home ? '#tournage' : '#devis';
$vgn_logo  = $vgn_home ? '#top' : home_url( '/' );

/** Classe et style du lien de service actif. */
$vgn_nav_on = static function ( $slug ) use ( $vgn_page ) {
	return $slug === $vgn_page ? ' ul-on" style="color:var(--accent)' : '';
};
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<?php if ( ! empty( $vgn_ctx['description'] ) ) : ?>
<meta name="description" content="<?php echo esc_attr( $vgn_ctx['description'] ); ?>">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="grain"></div>

<!-- ═══ NAV ═══ -->
<header id="nav">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-5 flex items-center justify-between">
    <a href="<?php echo esc_url( $vgn_logo ); ?>" class="flex items-center gap-3.5">
      <img class="mark" src="<?php echo esc_url( vgn_image_url( 'logo', 'full', 'assets/img/vgn-mark.png' ) ); ?>" alt="">
      <span class="flex flex-col leading-none">
        <span class="serif text-[23px]"><?php vgn_the( 'nom' ); ?></span>
        <span class="label mt-1" style="font-size:9px;letter-spacing:.3em"><?php vgn_the( 'baseline' ); ?></span>
      </span>
    </a>
    <nav class="hidden lg:flex items-center gap-6 xl:gap-9 label">
      <a class="ul<?php echo $vgn_nav_on( 'agriculture' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>" href="<?php echo esc_url( vgn_service_url( 'agriculture' ) ); ?>">Agriculture</a>
      <a class="ul<?php echo $vgn_nav_on( 'scan3d' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>" href="<?php echo esc_url( vgn_service_url( 'scan3d' ) ); ?>">Numérisation 3D</a>
      <a class="ul<?php echo $vgn_nav_on( 'audiovisuel' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>" href="<?php echo esc_url( vgn_service_url( 'audiovisuel' ) ); ?>">Audiovisuel</a>
      <a class="ul" href="<?php echo esc_url( $vgn_base . '#photogrammes' ); ?>">Photogrammes</a>
      <a class="ul" href="<?php echo esc_url( $vgn_base . '#studio' ); ?>">Studio</a>
      <a class="ul" href="<?php echo esc_url( $vgn_devis ); ?>">Contact</a>
    </nav>
    <div class="flex items-center gap-5">
      <a href="tel:<?php echo esc_attr( vgn_raw( 'tel' ) ); ?>" class="hidden xl:inline label ul"><?php vgn_the( 'tel_affiche' ); ?></a>
      <a href="<?php echo esc_url( $vgn_devis ); ?>" class="pill">Devis</a>
    </div>
  </div>
</header>

<div id="navSentinel" style="position:absolute;top:90px;left:0;width:1px;height:1px;pointer-events:none"></div>
