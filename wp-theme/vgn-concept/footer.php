<?php
/**
 * Pied de page commun, lecteur vidéo, bouton WhatsApp, barre mobile.
 *
 * Deux variantes, reprises telles quelles de la version statique :
 * l'accueil affiche en plus le bandeau d'appel, les mentions de
 * certification, la liste de services longue et le lien Facebook.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx;
$vgn_page = isset( $vgn_ctx['page'] ) ? $vgn_ctx['page'] : 'home';
$vgn_home = ( 'home' === $vgn_page );
$vgn_base = $vgn_home ? '' : home_url( '/' );

$vgn_devis    = $vgn_home ? '#tournage' : '#devis';
$vgn_tel      = vgn_raw( 'tel' );
$vgn_whatsapp = vgn_raw( 'whatsapp' );

/** Barre mobile : libellé et ancre du deuxième onglet. */
$vgn_mobar2 = $vgn_home
	? array( '#chapitres', 'Services' )
	: array( '#prestations', 'Presta' );
?>
<footer class="border-t" style="border-color:var(--rule)">
<?php if ( $vgn_home ) : ?>
  <!-- bandeau d'appel -->
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 pt-20 lg:pt-28 pb-16 lg:pb-20">
    <div class="grid lg:grid-cols-12 gap-10 items-end">
      <div class="lg:col-span-7">
        <span class="bar mb-8"></span>
        <h2 class="serif text-[34px] lg:text-[52px] leading-[1.04]"><?php vgn_the( 'footer_cta_titre' ); ?></h2>
      </div>
      <div class="lg:col-span-5 flex flex-wrap items-center gap-x-8 gap-y-4 lg:justify-end">
        <a href="#tournage" class="pill pill-solid">Demander un devis</a>
        <a href="<?php echo esc_url( $vgn_whatsapp ); ?>" class="label ul">WhatsApp →</a>
      </div>
    </div>
  </div>

  <div class="rule"></div>
<?php endif; ?>

  <!-- colonnes -->
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-16 lg:py-20">
    <div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-8">
      <div class="lg:col-span-4">
        <div class="flex items-center gap-3.5">
          <img class="mark" style="width:46px;height:46px" src="<?php echo esc_url( vgn_image_url( 'logo', 'full', 'assets/img/vgn-mark.png' ) ); ?>" alt="">
          <div>
            <div class="serif text-[25px] leading-none"><?php vgn_the( 'nom' ); ?></div>
            <div class="label mt-2" style="font-size:9px;letter-spacing:.3em"><?php vgn_the( 'baseline' ); ?></div>
          </div>
        </div>
        <p class="mt-7 text-[13.5px] leading-relaxed" style="color:var(--ink-2);max-width:32ch">
          <?php vgn_the( 'footer_desc' ); ?>
        </p>
<?php
if ( $vgn_home ) :
	$vgn_badges = array_filter( array_map( 'trim', preg_split( '/\R/', (string) vgn_raw( 'footer_badges' ) ) ) );
	if ( $vgn_badges ) :
		?>
        <div class="flex flex-wrap gap-x-7 gap-y-3 mt-8 label" style="font-size:9.5px">
          <?php foreach ( $vgn_badges as $vgn_badge ) : ?>
<span><?php echo esc_html( $vgn_badge ); ?></span><?php endforeach; ?>

        </div>
		<?php
	endif;
endif;
?>
      </div>

      <div class="lg:col-span-2 lg:col-start-6">
        <div class="label mb-6" style="color:var(--ink-2)">Services</div>
        <div class="flex flex-col gap-3 text-[14px]" style="color:var(--ink-2)">
<?php if ( $vgn_home ) : ?>
          <a href="<?php echo esc_url( vgn_service_url( 'agriculture' ) ); ?>">Agriculture de précision</a><a href="<?php echo esc_url( vgn_service_url( 'scan3d' ) ); ?>">Numérisation 3D · BIM</a><a href="<?php echo esc_url( vgn_service_url( 'audiovisuel' ) ); ?>">Production audiovisuelle</a><a href="<?php echo esc_url( vgn_service_url( 'audiovisuel' ) ); ?>">Immobilier</a><a href="<?php echo esc_url( vgn_service_url( 'audiovisuel' ) ); ?>">Événementiel</a>
<?php else : ?>
          <a href="<?php echo esc_url( vgn_service_url( 'agriculture' ) ); ?>">Agriculture</a><a href="<?php echo esc_url( vgn_service_url( 'scan3d' ) ); ?>">Numérisation 3D</a><a href="<?php echo esc_url( vgn_service_url( 'audiovisuel' ) ); ?>">Audiovisuel</a>
<?php endif; ?>
        </div>
      </div>

      <div class="lg:col-span-2">
        <div class="label mb-6" style="color:var(--ink-2)">Studio</div>
        <div class="flex flex-col gap-3 text-[14px]" style="color:var(--ink-2)">
          <a href="<?php echo esc_url( $vgn_base . '#studio' ); ?>">À propos</a><a href="<?php echo esc_url( $vgn_base . '#photogrammes' ); ?>">Photogrammes</a><a href="<?php echo esc_url( $vgn_devis ); ?>">Devis</a><a href="<?php echo esc_url( vgn_raw( 'linktree' ) ); ?>">Linktree</a>
        </div>
      </div>

      <div class="lg:col-span-3">
        <div class="label mb-6" style="color:var(--ink-2)">Contact</div>
        <div class="flex flex-col gap-3 text-[14px]" style="color:var(--ink-2)">
          <a href="tel:<?php echo esc_attr( $vgn_tel ); ?>" class="serif text-[22px]" style="color:var(--ink)"><?php vgn_the( 'tel_affiche' ); ?></a>
          <a href="mailto:<?php echo esc_attr( vgn_raw( 'email' ) ); ?>"><?php vgn_the( 'email' ); ?></a>
          <a href="<?php echo esc_url( $vgn_whatsapp ); ?>">WhatsApp</a>
          <a href="<?php echo esc_url( vgn_raw( 'instagram_url' ) ?: '#' ); ?>"><?php vgn_the( 'instagram' ); ?></a>
<?php if ( $vgn_home ) : ?>
          <a href="<?php echo esc_url( vgn_raw( 'facebook_url' ) ?: '#' ); ?>"><?php vgn_the( 'facebook' ); ?></a>
<?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="rule"></div>

  <!-- mentions -->
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-8">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 label" style="font-size:9.5px;color:var(--ink-3)">
      <span><?php vgn_the( 'copyright' ); ?></span>
      <div class="flex flex-wrap gap-x-8 gap-y-2"><?php vgn_legal_links(); ?></div>
    </div>
  </div>

  <!-- signature agence — pleine largeur, tout en bas -->
  <div class="on-navy">
    <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-5 text-center">
      <p class="label" style="font-size:10px;color:#e4e8f7">
        Réalisé par <a href="https://taochy.com" class="ul ul-on" style="color:var(--accent)">Taochy Agency</a> — Agence de communication de l'Océan Indien
      </p>
    </div>
  </div>
</footer>

<!-- ═══ MODAL ═══ -->
<div id="mod" class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-10" hidden role="dialog" aria-modal="true" aria-label="Lecteur">
  <button id="modX" class="absolute top-6 right-6 w-11 h-11 rounded-full flex items-center justify-center" style="border:1px solid var(--rule)" aria-label="Fermer">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6l12 12M18 6L6 18"/></svg>
  </button>
  <div class="w-full max-w-[1200px] aspect-video bg-black">
    <iframe id="modF" class="w-full h-full" src="" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
      referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
  </div>
</div>

<a href="<?php echo esc_url( $vgn_whatsapp ); ?>" id="fab" class="fixed top-1/2 -translate-y-1/2 right-6 z-[55] rounded-full items-center justify-center" style="width:52px;height:52px;background:var(--accent);color:#0a0a0a" aria-label="WhatsApp">
  <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5 0-.1-.7-1.7-1-2.3-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.3 5.2 4.6.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.7-.7 2-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.4zM12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.3c1.4.8 3.1 1.2 4.8 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2z"/></svg>
</a>

<!-- ═══ MOBILE STICKY BAR ═══ -->
<nav id="mobar" aria-label="Navigation rapide">
  <a href="<?php echo esc_url( $vgn_home ? '#top' : home_url( '/' ) ); ?>"><svg viewBox="0 0 24 24"><path d="M3 10.5 12 4l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/></svg>Accueil</a>
  <a href="<?php echo esc_url( $vgn_mobar2[0] ); ?>"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg><?php echo esc_html( $vgn_mobar2[1] ); ?></a>
  <a href="tel:<?php echo esc_attr( $vgn_tel ); ?>"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7A2 2 0 0 1 22 16.9z"/></svg>Appeler</a>
  <a href="<?php echo esc_url( $vgn_devis ); ?>" class="hi"><svg viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h5"/></svg>Devis</a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
