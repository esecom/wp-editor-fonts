/**
 * [ESeCom] Editor Fonts – settings page: add/remove rows, choose font files from the media library.
 */
( function () {
	'use strict';

	const { __ } = wp.i18n;
	const rows = document.getElementById( 'esecom-ef-rows' );
	const template = document.getElementById( 'esecom-ef-row-template' );
	const add = document.getElementById( 'esecom-ef-add' );

	if ( ! rows || ! template || ! add ) {
		return;
	}

	let next = rows.children.length;

	add.addEventListener( 'click', () => {
		const html = template.innerHTML.replace( /__i__/g, String( next++ ) );
		rows.insertAdjacentHTML( 'beforeend', html );
		rows.lastElementChild.querySelector( 'input' ).focus();
	} );

	rows.addEventListener( 'click', ( ev ) => {
		const remove = ev.target.closest( '.esecom-ef-remove' );
		if ( remove ) {
			remove.closest( 'tr' ).remove();
			add.focus();
			return;
		}

		const pick = ev.target.closest( '.esecom-ef-pick' );
		if ( ! pick ) {
			return;
		}

		const input = pick.parentElement.querySelector( 'input[type="url"]' );
		const frame = wp.media( {
			title: __( 'Choose font file', 'esecom-editor-fonts' ),
			button: { text: __( 'Use this file', 'esecom-editor-fonts' ) },
			library: { type: [ 'font/woff2', 'font/woff', 'font/ttf', 'font/otf' ] },
			multiple: false,
		} );

		frame.on( 'select', () => {
			const file = frame.state().get( 'selection' ).first().toJSON();
			input.value = file.url;

			// Take the family name from the file name if the row has none yet ("Barlow-Bold.woff2" → "Barlow").
			const nameInput = pick.closest( 'tr' ).querySelector( 'input[type="text"]' );
			if ( nameInput && ! nameInput.value && file.filename ) {
				nameInput.value = file.filename.replace( /\.[^.]+$/, '' ).split( /[-_]/ )[ 0 ];
			}
		} );

		frame.open();
	} );
}() );
