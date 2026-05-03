<?php
/**
 * Fallback template.
 *
 * Normal requests are intercepted by App\Providers\SageServiceProvider via
 * the template_include filter, which renders the matching Blade view from
 * resources/views/ and hands WP a stub. This file only runs if nothing
 * matched - keep it as a minimal safety net.
 */

if (function_exists('view') && view()->exists('index')) {
    echo view('index')->render();
    return;
}

get_header();
the_content();
get_footer();
