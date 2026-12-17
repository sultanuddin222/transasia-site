/* WebP Optimizer admin screen. */
(function () {
	'use strict';
	var C = window.TAWO || {};
	var $ = function (id) {
		return document.getElementById( id ); };
	var running = false; // browser runner active
	var timer = null;
	var last = null;

	function post(action, data) {
		var body = new URLSearchParams();
		body.append( 'action', action );
		body.append( 'nonce', C.nonce );
		Object.keys( data || {} ).forEach(
			function (k) {
				body.append( k, data[k] ); }
		);
		return fetch( C.ajax, { method: 'POST', credentials: 'same-origin', body: body } )
			.then(
				function (r) {
					return r.json(); }
			)
			.then(
				function (j) {
					if ( ! j || ! j.success) {
						throw new Error( (j && j.data && j.data.message) || 'Request failed' ); }
					return j.data;
				}
			);
	}

	function size(b) {
		if ( ! b) {
			return '0 KB'; }
		var u = ['B', 'KB', 'MB', 'GB', 'TB'], i = 0;
		while (b >= 1024 && i < u.length - 1) {
			b /= 1024; i++; }
		return (i > 1 ? b.toFixed( 1 ) : Math.round( b )) + ' ' + u[i];
	}

	function n(x) {
		return Number( x || 0 ).toLocaleString(); }

	function ago(t) {
		if ( ! t) {
			return 'never'; }
		var s = Math.max( 0, Math.round( Date.now() / 1000 - t ) );
		if (s < 60) {
			return s + ' s ago'; }
		if (s < 3600) {
			return Math.round( s / 60 ) + ' min ago'; }
		return Math.round( s / 3600 ) + ' h ago';
	}

	var STATES = {
		idle: 'Not started yet. New images are converted automatically; press Start to convert the existing ones.',
		running: 'Working through existing images…',
		paused: 'Paused. Nothing is converted until you press Resume (new images wait in the queue).',
		done: 'All existing images are done. New images are converted as they arrive.'
	};

	function render(s) {
		last = s;
		var st = STATES[s.state] || s.state;
		if (s.state === 'running' && s.force) {
			st = 'Re-converting every image with the new settings…'; }
		if ( ! C.canWebp) {
			st += ' (WebP is not available on this server.)'; }
		$( 'tawo-state' ).textContent = st;
		$( 'tawo-state' ).className = 'tawo-state is-' + s.state;
		$( 'tawo-bar' ).style.width = (s.state === 'idle' ? 0 : s.percent) + '%';
		$( 'tawo-counts' ).textContent = n( s.total - s.remaining ) + ' of ' + n( s.total ) + ' images checked (' + (s.state === 'idle' ? 0 : s.percent) + '%) · ' +
			n( s.done ) + ' converted · ' + n( s.skipped ) + ' skipped · ' + n( s.errors ) + ' with problems';
		$( 'tawo-saved' ).textContent = size( s.saved );
		$( 'tawo-savedpct' ).textContent = s.saved_pct + '%';
		$( 'tawo-files' ).textContent = n( s.files );
		$( 'tawo-pending' ).textContent = n( s.pending );

		var cron = 'Last batch: ' + ago( s.last_run ) + (s.last_src ? ' (' + s.last_src + ')' : '') + '.';
		if (s.cron_off) {
			cron += ' WP-Cron is switched off in wp-config.php, so make sure a real server cron calls wp-cron.php every minute, or keep this page open.'; }
		$( 'tawo-cron' ).textContent = cron;

		$( 'tawo-start' ).style.display = s.state === 'idle' ? '' : 'none';
		$( 'tawo-pause' ).style.display = (s.state === 'running' || s.state === 'done') ? '' : 'none';
		$( 'tawo-resume' ).style.display = s.state === 'paused' ? '' : 'none';
		$( 'tawo-restart' ).style.display = s.state === 'done' ? '' : 'none';
		$( 'tawo-reconvert' ).style.display = s.state !== 'idle' ? '' : 'none';

		var log = $( 'tawo-log' );
		if (s.log && s.log.length) {
			log.innerHTML = '';
			var ul = document.createElement( 'ul' );
			s.log.forEach(
				function (e) {
					var li = document.createElement( 'li' );
					li.textContent = '#' + e.id + ': ' + e.msg + ' (' + ago( e.t ) + ')';
					ul.appendChild( li );
				}
			);
			log.appendChild( ul );
		}
	}

	function refresh() {
		return post( 'tawo_status' ).then( render ).catch(
			function (e) {
				$( 'tawo-state' ).textContent = e.message; }
		);
	}

	function wantsWork(s) {
		return s && s.state !== 'paused' && (s.state === 'running' || s.pending > 0);
	}

	// Browser runner: one batch, then the next, while the page is open and there is work.
	function loop() {
		clearTimeout( timer );
		if ( ! $( 'tawo-browser' ).checked || ! wantsWork( last )) {
			running = false;
			timer = setTimeout(
				function () {
					refresh().then( loop ); },
				10000
			);
			return;
		}
		running = true;
		post( 'tawo_run' ).then(
			function (d) {
				render( d.status );
				var wait = d.batch && d.batch.reason === 'locked' ? 5000 : 1000;
				timer = setTimeout( loop, wait );
			}
		).catch(
			function (e) {
				$( 'tawo-state' ).textContent = 'Batch error: ' + e.message + ' – retrying in 30 s (the background batches continue).';
				timer = setTimeout( loop, 30000 );
			}
		);
	}

	document.querySelectorAll( '[data-op]' ).forEach(
		function (b) {
			b.addEventListener(
				'click',
				function () {
					var op = b.getAttribute( 'data-op' );
					if (op === 'reconvert' && ! window.confirm( 'Re-create every WebP file with the current quality? This takes as long as the first run.' )) {
						return; }
					b.disabled = true;
					post( 'tawo_control', { op: op } ).then(
						function (s) {
							render( s ); loop(); }
					)
					.catch(
						function (e) {
							window.alert( e.message ); }
					)
					.then(
						function () {
							b.disabled = false; }
					);
				}
			);
		}
	);

	var TOOL_ASK = {
		remove_webp: 'Delete every WebP file made by this plugin? Visitors will get the original JPEG/PNG images again.',
		restore: 'Put back all original JPEG/PNG files from the backups?',
		delete_backups: 'Delete all backup copies? After this, the compressed originals cannot be restored.'
	};
	document.querySelectorAll( '[data-tool]' ).forEach(
		function (b) {
			b.addEventListener(
				'click',
				function () {
					var op = b.getAttribute( 'data-tool' );
					if ( ! window.confirm( TOOL_ASK[op] )) {
						return; }
					var out = $( 'tawo-tool-out' ), total = 0;
					b.disabled = true;
					(function step() {
						post( 'tawo_tool', { op: op } ).then(
							function (d) {
								if (d.left === -1) {
									out.textContent = 'Waiting for the running batch to finish…'; setTimeout( step, 4000 ); return; }
								total += d.done;
								out.textContent = n( total ) + ' images handled, ' + n( d.left ) + ' left…';
								if (d.left > 0 && d.done > 0) {
									setTimeout( step, 300 ); return; }
								out.textContent = 'Finished: ' + n( total ) + ' images handled.';
								b.disabled = false;
								refresh();
							}
						).catch(
							function (e) {
								out.textContent = e.message; b.disabled = false; }
						);
					})();
				}
			);
		}
	);

	$( 'tawo-test' ).addEventListener(
		'click',
		function () {
			var out = $( 'tawo-test-out' );
			out.textContent = 'Testing…';
			if (C.mode === 'html') {
				fetch( C.home + '?tawo_test=' + Date.now(), { credentials: 'omit', cache: 'no-store' } )
				.then(
					function (r) {
						return r.text(); }
				)
					.then(
						function (h) {
							var m = h.match( /\.(?:jpe?g|png)\.webp/gi ) || [];
							out.textContent = m.length
							? '✔ The home page uses ' + m.length + ' WebP image links.'
							: 'No WebP links on the home page yet. Convert some images first; if a page-cache plugin is active, clear its cache.';
						}
					).catch(
						function (e) {
							out.textContent = e.message; }
					);
				return;
			}
			if (C.mode === 'off') {
				out.textContent = 'Serving is switched off in the settings.'; return; }
			post( 'tawo_sample' ).then(
				function (d) {
					return fetch( d.url + '?tawo_test=' + Date.now(), { headers: { Accept: 'image/webp,image/*,*/*;q=0.8' }, cache: 'no-store', credentials: 'omit' } )
					.then(
						function (r) {
							var t = r.headers.get( 'content-type' ) || '';
							if (t.indexOf( 'webp' ) !== -1) {
								out.textContent = '✔ Working. ' + d.url.split( '/' ).pop() + ' is sent as WebP (' + size( d.webp_size ) + ' instead of ' + size( d.orig_size ) + ').';
							} else {
								out.textContent = '✘ The server sent ' + (t || 'unknown type') + ', not WebP. The .htaccess rule is not active (Nginx, or mod_rewrite off). Switch “Serve WebP by” to “Rewrite image links in the page HTML”.';
							}
						}
					);
				}
			).catch(
				function (e) {
					out.textContent = e.message; }
			);
		}
	);

	refresh().then( loop );
})();
