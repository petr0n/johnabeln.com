/*
 *  Main entry point (built by Vite to dist/scripts/app.js + dist/styles/app.css)
 */

import '../src/app.less';
import $ from './jquery-global.js';
import nav from './nav.js';
import animate from './animate.js';

/**
 * Initialize the app on DOM ready
 */
$(function() {
	nav.init();
	animate.init();
});
