/**
 * Sélecteur d'images du back-office VGN.
 * Branche la médiathèque de WordPress sur les champs de type « image ».
 */
(function ($) {
	'use strict';

	$(document).on('click', '.vgn-media__choisir', function (e) {
		e.preventDefault();

		var $media = $(this).closest('.vgn-media');
		var $input = $media.find('input[type="hidden"]');
		var $apercu = $media.find('.vgn-media__preview');
		var $retirer = $media.find('.vgn-media__retirer');

		// Une instance par champ, conservée pour rouvrir sur la sélection courante.
		var cadre = $media.data('cadre');
		if (!cadre) {
			cadre = wp.media({
				title: (window.vgnAdmin && vgnAdmin.choisir) || 'Choisir une image',
				button: { text: (window.vgnAdmin && vgnAdmin.utiliser) || 'Utiliser cette image' },
				library: { type: 'image' },
				multiple: false
			});

			cadre.on('select', function () {
				var piece = cadre.state().get('selection').first().toJSON();
				var url = (piece.sizes && piece.sizes.medium) ? piece.sizes.medium.url : piece.url;

				$input.val(piece.id).trigger('change');
				$apercu.html($('<img>', { src: url, alt: '' }));
				$retirer.prop('hidden', false);
			});

			$media.data('cadre', cadre);
		}

		// Présélectionne l'image déjà choisie.
		var actuel = parseInt($input.val(), 10);
		if (actuel > 0) {
			cadre.on('open', function () {
				var piece = wp.media.attachment(actuel);
				piece.fetch();
				cadre.state().get('selection').add(piece ? [piece] : []);
			});
		}

		cadre.open();
	});

	$(document).on('click', '.vgn-media__retirer', function (e) {
		e.preventDefault();
		var $media = $(this).closest('.vgn-media');
		$media.find('input[type="hidden"]').val('').trigger('change');
		$media.find('.vgn-media__preview').html(
			$('<span>', { 'class': 'vgn-media__vide', text: 'Aucune image' })
		);
		$(this).prop('hidden', true);
	});

	/** Retour immédiat sur la validité d'une URL YouTube. */
	$(document).on('input', '.vgn-field--youtube input[type="url"]', function () {
		var v = $(this).val().trim();
		var ok = /^[A-Za-z0-9_-]{11}$/.test(v) ||
			/[?&]v=[A-Za-z0-9_-]{11}/.test(v) ||
			/youtu\.be\/[A-Za-z0-9_-]{11}/.test(v) ||
			/\/(embed|shorts|live)\/[A-Za-z0-9_-]{11}/.test(v);

		var $champ = $(this).closest('.vgn-field');
		$champ.find('.vgn-youtube-ok, .vgn-youtube-ko, .vgn-youtube-live').remove();
		if (v === '') { return; }

		var debut = ok ? timecode(v) : 0;
		var message = 'Cette adresse n’est pas reconnue comme une vidéo YouTube.';
		if (ok) {
			message = debut
				? 'Vidéo reconnue — démarre à ' + Math.floor(debut / 60) + ':' + ('0' + (debut % 60)).slice(-2) + '.'
				: 'Vidéo reconnue — démarre au début.';
		}

		$champ.append(
			$('<p>', {
				'class': 'vgn-youtube-live ' + (ok ? 'vgn-youtube-ok' : 'vgn-youtube-ko'),
				text: message
			})
		);
	});

	/** Seconde de départ d'une adresse YouTube — même lecture que vgn_timecode() en PHP. */
	function timecode(url) {
		var m = /[?&#](?:t|start)=([0-9hms]+)/i.exec(url);
		if (!m) { return 0; }
		var v = m[1].toLowerCase();
		if (/^\d+$/.test(v)) { return parseInt(v, 10); }
		var p = /^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s?)?$/.exec(v);
		if (!p) { return 0; }
		return (parseInt(p[1] || 0, 10) * 3600) + (parseInt(p[2] || 0, 10) * 60) + parseInt(p[3] || 0, 10);
	}
})(jQuery);

/* ─────────────────────────── Listes répétables ───────────────────────────
   Ajout, suppression et réordonnancement de lignes. Les noms de champs
   sont renumérotés après chaque manipulation, pour que PHP reçoive un
   tableau continu.
   ──────────────────────────────────────────────────────────────────────── */
jQuery(function ($) {

	function renumeroter($rep) {
		var name = $rep.data('name');
		var max = parseInt($rep.data('max'), 10) || 40;
		var $lignes = $rep.find('.vgn-repeater__lignes > .vgn-row');

		$lignes.each(function (i) {
			$(this).find('[name]').each(function () {
				// name[ancien][clé] → name[i][clé]
				var n = this.name.replace(/\[(?:\d+|__i__)\]\[/, '[' + i + '][');
				this.name = n;
			});
			$(this).find('.vgn-row__num').text(i + 1);
			$(this).find('.vgn-row__haut').prop('disabled', i === 0);
			$(this).find('.vgn-row__bas').prop('disabled', i === $lignes.length - 1);
		});

		$rep.find('.vgn-repeater__compte').text(
			$lignes.length + ' ligne' + ($lignes.length > 1 ? 's' : '') + ' sur ' + max + ' au maximum'
		);
		$rep.find('.vgn-repeater__ajouter').prop('disabled', $lignes.length >= max);
	}

	$('.vgn-repeater').each(function () { renumeroter($(this)); });

	$(document).on('click', '.vgn-repeater__ajouter', function () {
		var $rep = $(this).closest('.vgn-repeater');
		var gabarit = $rep.find('.vgn-repeater__gabarit')[0];
		$rep.find('.vgn-repeater__lignes').append(
			$(document.importNode(gabarit.content, true))
		);
		renumeroter($rep);
		$rep.find('.vgn-row').last().find('input, textarea').first().trigger('focus');
	});

	$(document).on('click', '.vgn-row__supprimer', function () {
		var $rep = $(this).closest('.vgn-repeater');
		if (!window.confirm('Supprimer cette ligne ?')) { return; }
		$(this).closest('.vgn-row').remove();
		renumeroter($rep);
	});

	$(document).on('click', '.vgn-row__haut, .vgn-row__bas', function () {
		var $ligne = $(this).closest('.vgn-row');
		var $rep = $(this).closest('.vgn-repeater');
		if ($(this).hasClass('vgn-row__haut')) {
			$ligne.prev('.vgn-row').before($ligne);
		} else {
			$ligne.next('.vgn-row').after($ligne);
		}
		renumeroter($rep);
	});
});
