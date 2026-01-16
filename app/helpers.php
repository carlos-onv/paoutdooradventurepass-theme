<?php

/**
 * Theme Helpers
 */

namespace App;

use Illuminate\Support\Str;

/**
 * Determine whether to display a zone.
 *
 * See corresponding filters, e.g, 'sidebar' -> sage/display_sidebar
 *
 * @param string $zone corresponding to the display_ filter.
 * @return bool
 */
function display(string $zone): bool
{
    static $display = [];

    if (!isset($display[$zone])) {
        $display[$zone] = apply_filters("sage/display_{$zone}", false);
    }

    return $display[$zone];
}

/**
 * Add an ellipsis (...) at the end of text.
 *
 * @param string $text The raw text to filter.
 * @param string $delimiter Default: &hellip; (...)
 *
 * @return string
 */
function ellipsify(string $text, string $delimiter = '&hellip;'): string
{
    // Attempt to trim after last instance of punctuation:
    $trimmed = preg_replace('/([^.?!;:,]*)$/', '', $text);

    if (!empty($trimmed)) {
        // replace last (non-?/!) punctuation character with delimiter:
        return preg_replace('/[.;:,\s]$/', $delimiter, $trimmed);
    }

    // no punctuation was found, so just add the delimiter:
    return trim($text) . $delimiter;
}

/**
 * Get excerpt by word length.
 *
 * @see trim_words() text helper for formatting control.
 * @link https://wordpress.stackexchange.com/a/141136
 */
function get_excerpt(int $excerpt_length, ?int $id = null): string
{
    global $post;

    $id ??= get_the_id();

    $excerpt = get_the_content('', false, $id);
    $excerpt = strip_shortcodes($excerpt);
    $excerpt = str_replace(']]>', ']]&gt;', $excerpt);
    $excerpt = strip_tags($excerpt, '<b><em><i><strong>');
    $excerpt = force_balance_tags($excerpt);

    $excerpt = ellipsify(trim_words($excerpt, $excerpt_length));

    return $excerpt;
}

/**
 * Get relative path to an uploaded file.
 */
function get_relative_attachment_path(int $attachment_id): ?string
{
    $absolute_path = get_attached_file($attachment_id);

    if (!$absolute_path) {
        return null;
    }

    $upload_dir = wp_get_upload_dir();

    // Convert absolute server path to URL
    $url = str_replace($upload_dir['basedir'], $upload_dir['baseurl'], $absolute_path);

    // Remove site URL to get relative path from web root
    $relative_path = str_replace(home_url(), '', $url);

    return $relative_path;
}

/**
 * Generate a real uniqid.
 *
 * @link https://www.php.net/manual/en/function.uniqid.php#120123
 */
function get_uniqid(int $length = 13): string
{
    if (function_exists('random_bytes')) {
        $bytes = random_bytes(ceil($length / 2));
    } elseif (function_exists('openssl_random_pseudo_bytes')) {
        $bytes = openssl_random_pseudo_bytes(ceil($length / 2));
    } else {
        throw new Exception('no cryptographically secure random function available');
    }

    return substr(bin2hex($bytes), 0, $length);
}

/**
 * Does this post contain a specific block?
 */
function has_block(string $block_name): bool
{
    global $post;

    if (empty($post->post_content)) {
        return false;
    }

    $blocks = parse_blocks($post->post_content);
    foreach ($blocks ?? [] as $block) {
        if ($block['blockName'] === $block_name) {
            return true;
        }
    }

    return false;
}

/**
 * Is the environment development or local?
 */
function is_local_or_dev(): bool
{
    return in_array(wp_get_environment_type(), ['development', 'local']);
}

/**
 * Can the current user be tracked?
 *
 * Useful for avoiding editor/admin activity from being tracked in
 * Google Analytics, et al.
 */
function is_user_trackable(): bool
{
    return (
        !current_user_can('edit_posts') &&
        wp_get_environment_type() == 'production'
    );
}

/**
 * Trim all extraneous whitespace and breaks inside a string.
 */
function trim(string $string): string
{
    return Str::squish($string);
}

/**
 * A smarter "trim by word" helper that respects punctuation.
 *
 * Prevents odd truncation of text by breaking up at points of punctuation
 * (e.g. periods, commas, etc) and adding a delimiter (...) at the end. The
 * delimiter will not be added if the trimmed text ends with a ? or !.
 *
 * @link https://wordpress.stackexchange.com/a/141136
 */
function trim_words(string $text, int $word_limit): string
{
    // Set the excerpt word count and only break after sentence is complete.
    $tokens = [];
    $output = '';
    $count = 0;

    // Divide the string into tokens; HTML tags, or words, followed by any whitespace
    preg_match_all('/(<[^>]+>|[^<>\s]+)\s*/u', $text, $tokens);

    foreach ($tokens[0] as $token) {
        if ($count >= $word_limit && preg_match('/[\,\;\?\.\!]\s*$/uS', $token)) {
            // Limit reached, continue until , ; ? . or ! occur at the end
            $output .= trim($token);

            break;
        }

        // Add words to complete sentence
        $count++;

        // Append what's left of the token
        $output .= $token;
    }

    $text = trim(force_balance_tags($output));

    return $text;
}
