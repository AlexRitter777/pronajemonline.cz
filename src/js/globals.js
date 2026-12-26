/**
 * Libraries used through global variables ($, jQuery, jBox).
 * Must stay the first import in app.js: the other files expect them on load.
 */
import $ from 'jquery';
import select2 from 'select2';
import jBox from 'jbox';

select2(window, $); // adds $.fn.select2

window.$ = $;
window.jQuery = $;
window.jBox = jBox;
