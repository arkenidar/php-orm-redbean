<?php
require_once 'rb-sqlite.php';
R::setup('sqlite:../../data/dbfile.db');

/**
 * Escape a value for safe output in an HTML context.
 *
 * Use this for any value that may originate from user input before it is
 * echoed into HTML, to prevent stored/reflected Cross-Site Scripting (XSS).
 */
function esc($value) {
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
