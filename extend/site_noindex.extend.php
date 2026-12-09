<?php
// Keep application pages out of public search indexes without changing access rights.
if (!defined('_GNUBOARD_')) exit;

if (!headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow', true);
}
