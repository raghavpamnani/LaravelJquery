// Bootstrap 3's jQuery plugins (and the inline scripts in the Blade views) expect a
// global jQuery, so expose it before anything else is imported.
import jQuery from 'jquery';

window.$ = window.jQuery = jQuery;
