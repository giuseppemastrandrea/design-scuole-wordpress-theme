<?php
/**
 * Overlay con immagine di auguri, mostrato all'apertura della homepage.
 *
 * Appare una volta per sessione del browser, solo tra $inizio e $fine.
 * Le date sono verificate anche in JavaScript, perché la pagina può essere servita dalla cache.
 */

$inizio = strtotime( '2026-12-24T00:00:00+01:00' );
$fine   = strtotime( '2027-01-07T00:00:00+01:00' ); // ultimo giorno visibile: 6 gennaio

if ( time() >= $fine ) {
	return;
}

$img = get_template_directory_uri() . '/assets/img/auguri-natale-2026';
$alt = "Buon Natale. La comunità scolastica del Panetti Pitagora augura buone feste a chi studia e lavora e per questo rende il mondo un posto migliore. Vi auguriamo giorni di riposo, buona compagnia e un felice 2027. La dirigente, prof.ssa Laura Castellana.";
?>
<style>
	#overlay-auguri { position: fixed; inset: 0; margin: auto; padding: 0; border: 0; background: #f7c6ce; width: fit-content; height: fit-content; max-width: none; max-height: none; overflow: visible; border-radius: 8px; }
	#overlay-auguri::backdrop { background: rgba(0, 0, 0, .75); }
	#overlay-auguri img { display: block; width: auto; height: auto; max-width: calc(100vw - 120px); max-height: 90vh; border-radius: 8px; }
	#overlay-auguri button { position: absolute; top: 0; right: -52px; width: 44px; height: 44px; padding: 0; border: 0; border-radius: 50%; background: #0b3d2e; color: #fff; font-size: 28px; line-height: 44px; text-align: center; cursor: pointer; }
	#overlay-auguri button:focus-visible { outline: 3px solid #fff; outline-offset: -6px; }
	/* telefono in verticale: immagine dedicata, con lo spazio per il pulsante in alto */
	@media (max-width: 767px) and (orientation: portrait) {
		#overlay-auguri img { max-width: 92vw; }
		#overlay-auguri button { top: 6px; right: 6px; }
	}
	html.overlay-auguri-aperto { overflow: hidden; }
</style>
<dialog id="overlay-auguri" aria-label="Auguri di Natale" data-inizio="<?php echo esc_attr( $inizio ); ?>" data-fine="<?php echo esc_attr( $fine ); ?>">
	<picture>
		<source media="(max-width: 767px) and (orientation: portrait)" srcset="<?php echo esc_url( $img . '-mobile.webp' ); ?>">
		<img src="<?php echo esc_url( $img . '.webp' ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
	</picture>
	<button type="button" aria-label="Chiudi">&times;</button>
</dialog>
<script>
(function () {
	var overlay = document.getElementById('overlay-auguri');
	var chiave = 'overlay-auguri-2026';
	var adesso = Date.now() / 1000;

	if (!overlay.showModal || adesso < +overlay.dataset.inizio || adesso >= +overlay.dataset.fine) return;
	try {
		if (sessionStorage.getItem(chiave)) return;
	} catch (e) {}

	overlay.querySelector('button').addEventListener('click', function () { overlay.close(); });
	// clic sullo sfondo scuro
	overlay.addEventListener('click', function (e) { if (e.target === overlay) overlay.close(); });
	overlay.addEventListener('close', function () {
		document.documentElement.classList.remove('overlay-auguri-aperto');
		try { sessionStorage.setItem(chiave, '1'); } catch (e) {}
	});

	document.documentElement.classList.add('overlay-auguri-aperto');
	overlay.showModal();
})();
</script>
