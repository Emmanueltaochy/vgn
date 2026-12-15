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

		$champ.append(
			$('<p>', {
				'class': 'vgn-youtube-live ' + (ok ? 'vgn-youtube-ok' : 'vgn-youtube-ko'),
				text: ok ? 'Vidéo reconnue.' : 'Cette adresse n’est pas reconnue comme une vidéo YouTube.'
			})
		);
	});
})(jQuery);
