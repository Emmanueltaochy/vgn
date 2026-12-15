<?php
/**
 * Renvoi vers les deux autres pages de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug;

$chapitres = array(
	'agriculture' => array( 'Chapitre I', 'Agriculture de précision', 'home_ch1_video' ),
	'scan3d'      => array( 'Chapitre II', 'Numérisation 3D · Scan to BIM', 'home_ch2_video' ),
	'audiovisuel' => array( 'Chapitre III', 'Production audiovisuelle', 'home_ch3_video' ),
);
unset( $chapitres[ $vgn_slug ] );
?>
<!-- ═══ AUTRES SERVICES ═══ -->
<section class="border-t" style="border-color:var(--rule)">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-20">
    <div class="label mb-10 rv">Nos autres chapitres</div>
    <div class="grid md:grid-cols-2 gap-5">
<?php $i = 0; foreach ( $chapitres as $slug => $ch ) : ?>
      <a href="<?php echo esc_url( vgn_service_url( $slug ) ); ?>" class="grp rv<?php echo $i ? ' rv-d1' : ''; ?>">
        <div class="frame aspect-[16/9] relative">
          <img src="<?php echo esc_url( vgn_video_poster( $ch[2] ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( $ch[2], 'hqdefault' ) ); ?>'" alt="" class="absolute inset-0 w-full h-full object-cover">
          <div class="absolute left-6 bottom-6 z-10">
            <div class="label" style="font-size:9.5px"><?php echo esc_html( $ch[0] ); ?></div>
            <div class="serif text-[26px] mt-1"><?php echo esc_html( $ch[1] ); ?></div>
          </div>
        </div>
      </a>
<?php $i++; endforeach; ?>
    </div>
  </div>
</section>
