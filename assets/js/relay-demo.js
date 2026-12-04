/**
 * AI Relay page: makes the dashboard mockup (template-parts/pages/ai-relay/
 * demo.php) work. The request list switches threads, Pin / Close and the
 * Active-Closed-All filter work, the reply box and the New request form offer
 * the sites after "@" (arrows, Enter or Tab, or a click picks one; Escape
 * closes), and sending adds the message to the thread with a note that it is
 * a demo. Nothing leaves the page.
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-relay-demo]' );
	if ( ! root ) {
		return;
	}

	var cfg = {};
	try { cfg = JSON.parse( root.querySelector( '[data-relay-config]' ).textContent ); } catch ( e ) {}
	var L        = cfg.labels || {};
	var sites    = cfg.sites || [];
	var rowsEl   = root.querySelector( '[data-relay-rows]' );
	var countEl  = root.querySelector( '[data-relay-count]' );
	var panes    = root.querySelector( '[data-relay-panes]' );
	var newPane  = root.querySelector( '[data-pane="new"]' );
	var newBtn   = root.querySelector( '[data-relay-new]' );
	var composer = root.querySelector( '[data-relay-composer]' );
	var input    = root.querySelector( '[data-relay-input]' );
	var form     = root.querySelector( '[data-relay-form]' );
	var fileIn   = root.querySelector( '[data-relay-files]' );
	var fileList = root.querySelector( '[data-relay-filelist]' );
	var icons    = { globe: icon( 'globe' ), file: icon( 'file' ) };
	var threads  = {};
	var order    = [];
	var current  = null;
	var previous = null;
	var filter   = 'active';
	var files    = [];
	var made     = 0;

	function icon( name ) {
		var t = root.querySelector( 'template[data-relay-icon="' + name + '"]' );
		return t ? t.innerHTML.trim() : '';
	}

	function esc( t ) {
		return String( t ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	function mention( text ) {
		return esc( text ).replace( /(^|\s)@([a-z0-9.-]+\.[a-z]{2,})/gi, '$1<span class="relay-demo__mention">@$2</span>' );
	}

	function clock() {
		return new Date().toLocaleTimeString( [], { hour: 'numeric', minute: '2-digit' } );
	}

	root.querySelectorAll( '[data-thread]' ).forEach( function ( row ) {
		var id = row.getAttribute( 'data-thread' );
		threads[ id ] = {
			id: id,
			row: row,
			pane: root.querySelector( '[data-pane="' + id + '"]' ),
			state: row.getAttribute( 'data-state' ),
			pinned: row.getAttribute( 'data-pinned' ) === '1'
		};
		order.push( id );
		if ( row.classList.contains( 'is-active' ) ) {
			current = id;
		}
	} );

	// ---- Threads ----------------------------------------------------------

	function msgs( t ) {
		return t.pane.querySelector( '[data-msgs]' );
	}

	function scrollDown( t ) {
		var m = msgs( t );
		m.scrollTop = m.scrollHeight;
	}

	function addMsg( t, text, names ) {
		var el = document.createElement( 'div' );
		el.className = 'relay-demo__msg relay-demo__msg--customer';
		var chips = ( names || [] ).map( function ( n ) {
			return '<span class="relay-demo__file">' + icons.file + esc( n ) + '</span>';
		} ).join( '' );
		el.innerHTML = '<span class="relay-demo__av" aria-hidden="true">' + esc( L.you.charAt( 0 ) ) + '</span>' +
			'<div class="relay-demo__msgbody"><div class="relay-demo__byline"><strong>' + esc( L.you ) + '</strong>' +
			'<span class="mono">' + esc( clock() ) + '</span></div><p>' + mention( text ) + '</p>' +
			( chips ? '<div class="relay-demo__files">' + chips + '</div>' : '' ) + '</div>';
		msgs( t ).appendChild( el );
	}

	function addEvent( t, text ) {
		var el = document.createElement( 'div' );
		el.className = 'relay-demo__event';
		el.textContent = text;
		msgs( t ).appendChild( el );
	}

	function setState( t, state ) {
		t.state = state;
		[ t.row, t.pane ].forEach( function ( scope ) {
			var chip = scope.querySelector( '[data-chip-state]' );
			chip.className = 'relay-demo__chip relay-demo__chip--' + state;
			chip.textContent = ( cfg.states || {} )[ state ] || state;
		} );
		t.pane.querySelector( '[data-act="close"]' ).textContent = state === 'closed' ? L.reopen : L.close;
	}

	function setPinned( t, on ) {
		t.pinned = on;
		t.row.querySelector( '[data-chip-pin]' ).hidden = ! on;
		var btn = t.pane.querySelector( '[data-act="pin"]' );
		btn.textContent = on ? L.unpin : L.pin;
		btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
	}

	// A new message moves the request to the top of the list.
	function touch( t, text ) {
		t.row.querySelector( '[data-preview]' ).textContent = text;
		t.row.querySelector( '[data-when]' ).textContent = L.now;
		rowsEl.insertBefore( t.row, rowsEl.firstChild );
		order = order.filter( function ( id ) { return id !== t.id; } );
		order.unshift( t.id );
	}

	function isActive( t ) {
		return t.state !== 'closed' || t.pinned;
	}

	function applyFilter() {
		var n = 0;
		order.forEach( function ( id ) {
			var t = threads[ id ];
			if ( isActive( t ) ) { n++; }
			t.row.hidden = ! ( filter === 'all' || ( filter === 'closed' ? t.state === 'closed' : isActive( t ) ) );
		} );
		countEl.textContent = ( L.active || '%d' ).replace( '%d', n );
		root.querySelectorAll( '[data-relay-filter]' ).forEach( function ( b ) {
			var on = b.getAttribute( 'data-relay-filter' ) === filter;
			b.classList.toggle( 'is-on', on );
			b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
		} );
	}

	function select( id ) {
		if ( current !== 'new' ) { previous = current; }
		current = id;
		order.forEach( function ( k ) {
			var t  = threads[ k ];
			var on = k === id;
			t.row.classList.toggle( 'is-active', on );
			t.row.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			t.pane.hidden = ! on;
		} );
		newPane.hidden = id !== 'new';
		newBtn.classList.toggle( 'is-on', id === 'new' );
		composer.hidden = id === 'new';
		reply.close();
		details.close();
		if ( threads[ id ] ) { scrollDown( threads[ id ] ); }
	}

	function makeThread( title, site ) {
		var id  = 'n' + ( ++made );
		var row = document.createElement( 'button' );
		row.type = 'button';
		row.className = 'relay-demo__row';
		row.setAttribute( 'data-thread', id );
		row.setAttribute( 'aria-pressed', 'false' );
		row.innerHTML = '<span class="relay-demo__rowtop"><span class="relay-demo__rowtitle">' + esc( title ) + '</span>' +
			'<span class="relay-demo__when mono" data-when></span></span><span class="relay-demo__preview" data-preview></span>' +
			'<span class="relay-demo__chips"><span class="relay-demo__chip" data-chip-state></span>' +
			'<span class="relay-demo__chip" data-chip-pin hidden>' + esc( L.pinchip ) + '</span>' +
			'<span class="relay-demo__chip">' + esc( site ) + '</span></span>';
		rowsEl.insertBefore( row, rowsEl.firstChild );

		var pane = document.createElement( 'div' );
		pane.className = 'relay-demo__pane';
		pane.setAttribute( 'data-pane', id );
		pane.hidden = true;
		pane.innerHTML = '<div class="relay-demo__head"><div class="relay-demo__headtext"><div class="relay-demo__subject">' +
			'<span class="relay-demo__subjtext">' + esc( title ) + '</span><span class="relay-demo__chip" data-chip-state></span></div>' +
			'<div class="relay-demo__sub">' + esc( site + ' · ' + L.started ) + '</div></div>' +
			'<button type="button" class="relay-demo__btn" data-act="pin" aria-pressed="false">' + esc( L.pin ) + '</button>' +
			'<button type="button" class="relay-demo__btn" data-act="close">' + esc( L.close ) + '</button></div>' +
			'<div class="relay-demo__msgs" data-msgs aria-live="polite"></div>';
		panes.insertBefore( pane, newPane );

		var t = { id: id, row: row, pane: pane, state: 'open', pinned: false };
		threads[ id ] = t;
		order.unshift( id );
		setState( t, 'open' );
		return t;
	}

	// ---- The @site picker -------------------------------------------------

	// "cove" finds cove.run, "run" does not find every .run site.
	function matches( site, q ) {
		if ( ! q || site.indexOf( q ) === 0 ) { return true; }
		return site.split( '.' ).slice( 0, -1 ).join( '.' ).split( /[.-]/ ).some( function ( w ) {
			return w.indexOf( q ) === 0;
		} );
	}

	function mentionPicker( field, box, keys ) {
		var st = null; // { start, end, list, idx } while open

		function close() {
			st = null;
			box.hidden = true;
		}

		function render() {
			box.innerHTML = st.list.map( function ( s, i ) {
				var on = i === st.idx;
				return '<div class="relay-demo__pick' + ( on ? ' is-on' : '' ) + '" role="option" aria-selected="' + on + '" data-site="' + esc( s ) + '">' +
					icons.globe + '<span>' + esc( s ) + '</span><em>' + esc( L.site ) + '</em></div>';
			} ).join( '' );
			box.hidden = false;
		}

		function check() {
			var pos = field.selectionStart;
			if ( pos === null || pos !== field.selectionEnd ) { return close(); }
			var m = field.value.slice( 0, pos ).match( /(^|\s)@([a-z0-9.-]{0,40})$/i );
			if ( ! m ) { return close(); }
			var q    = m[2].toLowerCase();
			var list = sites.filter( function ( s ) { return matches( s, q ); } );
			if ( ! list.length ) { return close(); }
			st = { start: pos - q.length - 1, end: pos, list: list, idx: st ? Math.min( st.idx, list.length - 1 ) : 0 };
			render();
		}

		function pick( site ) {
			if ( ! st ) { return; }
			var before = field.value.slice( 0, st.start ) + '@' + site + ' ';
			field.value = before + field.value.slice( st.end );
			field.focus();
			field.setSelectionRange( before.length, before.length );
			close();
		}

		field.addEventListener( 'input', check );
		field.addEventListener( 'click', check );
		field.addEventListener( 'focus', check );
		field.addEventListener( 'keyup', function ( e ) {
			if ( /^(ArrowLeft|ArrowRight|Home|End)$/.test( e.key ) ) { check(); }
		} );
		field.addEventListener( 'blur', function () {
			setTimeout( function () { if ( document.activeElement !== field ) { close(); } }, 150 );
		} );
		field.addEventListener( 'keydown', function ( e ) {
			if ( e.isComposing ) { return; }
			if ( st && ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) ) {
				e.preventDefault();
				st.idx = ( st.idx + ( e.key === 'ArrowDown' ? 1 : -1 ) + st.list.length ) % st.list.length;
				render();
			} else if ( st && ( e.key === 'Enter' || e.key === 'Tab' ) ) {
				e.preventDefault();
				pick( st.list[ st.idx ] );
			} else if ( st && e.key === 'Escape' ) {
				e.preventDefault();
				close();
			} else if ( e.key === 'Enter' && ( e.metaKey || e.ctrlKey ) && keys.metaEnter ) {
				e.preventDefault();
				keys.metaEnter();
			} else if ( e.key === 'Enter' && ! e.shiftKey && keys.enter ) {
				e.preventDefault();
				keys.enter();
			}
		} );
		// mousedown, not click: keep the focus (and the caret) in the field.
		box.addEventListener( 'mousedown', function ( e ) {
			var row = e.target.closest( '[data-site]' );
			if ( ! row ) { return; }
			e.preventDefault();
			if ( ! st ) {
				field.focus();
				field.setSelectionRange( field.value.length, field.value.length );
				check();
			}
			pick( row.getAttribute( 'data-site' ) );
		} );
		return { close: close };
	}

	// ---- Replying ---------------------------------------------------------

	function sendReply() {
		var text = input.value.trim();
		var t    = threads[ current ];
		if ( ! text || ! t ) { input.focus(); return; }
		reply.close();
		addMsg( t, text );
		addEvent( t, cfg.sent );
		setState( t, 'open' );
		touch( t, text );
		applyFilter();
		scrollDown( t );
		input.value = '';
		input.focus();
	}

	var reply = mentionPicker( input, root.querySelector( '[data-relay-picker]' ), { enter: sendReply, metaEnter: sendReply } );
	root.querySelector( '[data-relay-send]' ).addEventListener( 'click', sendReply );

	// ---- New request ------------------------------------------------------

	var details = mentionPicker( form.elements.details, root.querySelector( '[data-relay-form-picker]' ), {
		metaEnter: function () { form.requestSubmit ? form.requestSubmit() : form.dispatchEvent( new Event( 'submit', { cancelable: true } ) ); }
	} );

	function titleFrom( text ) {
		var words = text.replace( /(^|\s)@\S+/g, ' ' ).replace( /\s+/g, ' ' ).trim().split( ' ' );
		var t     = words.slice( 0, 6 ).join( ' ' ).replace( /[.,;:!?]+$/, '' );
		return ( t.charAt( 0 ).toUpperCase() + t.slice( 1 ) ) + ( words.length > 6 ? '…' : '' );
	}

	function resetForm() {
		form.reset();
		files = [];
		fileList.innerHTML = '';
		form.querySelectorAll( '.is-invalid' ).forEach( function ( el ) { el.classList.remove( 'is-invalid' ); } );
		details.close();
	}

	fileIn.addEventListener( 'change', function () {
		files = Array.prototype.slice.call( fileIn.files || [], 0, 8 ).map( function ( f ) { return f.name; } );
		fileList.innerHTML = files.map( function ( n ) {
			return '<span class="relay-demo__file">' + icons.file + esc( n ) + '</span>';
		} ).join( '' );
	} );

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		var siteEl = form.elements.site;
		var det    = form.elements.details;
		var text   = det.value.trim();
		siteEl.classList.remove( 'is-invalid' );
		det.classList.remove( 'is-invalid' );

		var site = siteEl.value;
		if ( ! site ) {
			var m = text.match( /@([a-z0-9.-]+\.[a-z]{2,})/i );
			if ( m && sites.indexOf( m[1].toLowerCase() ) > -1 ) { site = m[1].toLowerCase(); }
		}
		if ( ! site ) { siteEl.classList.add( 'is-invalid' ); siteEl.focus(); return; }
		if ( ! text ) { det.classList.add( 'is-invalid' ); det.focus(); return; }

		var t = makeThread( form.elements.subject.value.trim() || titleFrom( text ), site );
		addMsg( t, text, files );
		addEvent( t, cfg.sent );
		touch( t, text );
		if ( filter === 'closed' ) { filter = 'active'; }
		applyFilter();
		resetForm();
		select( t.id );
	} );

	// ---- Clicks -----------------------------------------------------------

	root.addEventListener( 'click', function ( e ) {
		var row = e.target.closest( '[data-thread]' );
		if ( row ) { select( row.getAttribute( 'data-thread' ) ); return; }

		var f = e.target.closest( '[data-relay-filter]' );
		if ( f ) { filter = f.getAttribute( 'data-relay-filter' ); applyFilter(); return; }

		if ( e.target.closest( '[data-relay-new]' ) ) {
			select( 'new' );
			form.elements.site.focus();
			return;
		}

		if ( e.target.closest( '[data-relay-cancel]' ) ) {
			resetForm();
			select( threads[ previous ] ? previous : order[0] );
			return;
		}

		var act = e.target.closest( '[data-act]' );
		var t   = threads[ current ];
		if ( ! act || ! t ) { return; }
		if ( act.getAttribute( 'data-act' ) === 'pin' ) {
			setPinned( t, ! t.pinned );
			addEvent( t, ( t.pinned ? L.pinned : L.unpinned ) + ' · ' + clock() );
		} else if ( t.state === 'closed' ) {
			setState( t, 'open' );
			addEvent( t, L.reopened + ' · ' + clock() );
		} else {
			setState( t, 'closed' );
			addEvent( t, L.closed + ' · ' + clock() );
		}
		applyFilter();
		scrollDown( t );
	} );
}() );
