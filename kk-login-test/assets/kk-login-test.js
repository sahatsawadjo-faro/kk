( function () {
	'use strict';

	var toggle = document.querySelector( '[data-kklt-toggle]' );
	var pass = document.getElementById( 'kklt-pass' );
	if ( ! toggle || ! pass ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		var show = pass.type === 'password';
		pass.type = show ? 'text' : 'password';
		toggle.textContent = show ? 'ซ่อน' : 'แสดง';
	} );
} )();
