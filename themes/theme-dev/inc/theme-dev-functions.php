<?php

function add_slug_body_class($classes)
{
    global $post;
    if (isset($post)) {
        $classes[] = $post->post_type . '-' . $post->post_name;
    }
    return $classes;
}
add_filter('body_class', 'add_slug_body_class');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');

show_admin_bar(false);

register_nav_menus(array(
    'primary' => 'Menu Primário',
));

function dd($var)
{
    var_dump($var);
    die();
}

function get_file_uri(string $path)
{
    return get_template_directory_uri() . '/' . $path;
}

function get_theme_file(string $path)
{
    return get_template_directory() . '/' . $path;
}

function register_assets(string $handle, string $src, $in_footer = false)
{
    $id = false;

    if (file_exists(get_theme_file('mix-manifest.json'))) {
        $contents = file_get_contents(get_theme_file('mix-manifest.json'));

        $key = '/' . $src;

        if (str_contains($contents, $src)) {
            $manifest = json_decode($contents);
            if (str_contains($manifest->$key, '?id')) {
                $id = explode('?id=', $manifest->$key)[1];
            }
        }
    }

    if (str_contains($src, '.css')) {
        wp_enqueue_style($handle, get_file_uri($src), array(), $id);
    }

    if (str_contains($src, '.js')) {
        wp_enqueue_script($handle, get_file_uri($src), array(), $id, $in_footer);
    }
}

function get_sanitize_string($str)
{
    $str = trim($str);
    $str = str_replace(array('.', '-', '/', ' '), "", $str);

    return $str;
}

function get_limit_words($string, $word_limit)
{
    $words = explode(' ', $string, ($word_limit + 1));
    if (count($words) > $word_limit) {
        array_pop($words);
        array_push($words, "...");
    }
    return implode(' ', $words);
}

function get_months()
{
    return [
        '01' => [
            'title'  => 'Janeiro',
            'abbr'   => 'jan',
            'number' => '01'
        ],

        '02' => [
            'title'  => 'Fevereiro',
            'abbr'   => 'fev',
            'number' => '02'
        ],

        '03' => [
            'title'  => 'Março',
            'abbr'   => 'mar',
            'number' => '03'
        ],

        '04' => [
            'title'  => 'Abril',
            'abbr'   => 'abr',
            'number' => '04'
        ],

        '05' => [
            'title'  => 'Maio',
            'abbr'   => 'mai',
            'number' => '05'
        ],

        '06' => [
            'title'  => 'Junho',
            'abbr'   => 'jun',
            'number' => '06'
        ],

        '07' => [
            'title'  => 'Julho',
            'abbr'   => 'jul',
            'number' => '07'
        ],

        '08' => [
            'title'  => 'Agosto',
            'abbr'   => 'ago',
            'number' => '08'
        ],

        '09' => [
            'title'  => 'Setembro',
            'abbr'   => 'setembro',
            'number' => '09'
        ],

        '10' => [
            'title'  => 'Outubro',
            'abbr'   => 'out',
            'number' => '10'
        ],

        '11' => [
            'title'  => 'Novembro',
            'abbr'   => 'nov',
            'number' => '11'
        ],

        '12' => [
            'title'  => 'Dezembro',
            'abbr'   => 'dez',
            'number' => '12'
        ],
    ];
}

function get_month_abbr(string $month): string
{
    return get_months()[$month]['abbr'];
}

function get_date_format(string $date_publish): string
{
    $date = list($day, $month, $year) = explode('/', $date_publish);

    return get_month_abbr($month) . ' ' . $year;
}

function get_project_item_setting(string $link, string $thumbnail_url, string $title, array $tags, string $publication_date): array
{
    return [
        'link'             => $link,
        'thumbnail_url'    => $thumbnail_url,
        'title'            => $title,
        'tags'             => $tags,
        'publication_date' => $publication_date
    ];
}

/**
 * Enqueue scripts and styles.
 */
function theme_dev_scripts()
{
    wp_enqueue_style('theme-dev-style', get_stylesheet_uri());

    register_assets('theme-dev-fonts-style', 'public/fonts/stylesheet.css');
    register_assets('theme-dev-app-style', 'public/css/app.css');
    register_assets('theme-dev-app-scripts', 'public/js/app.js', true);

    wp_enqueue_style('theme-dev-custom-style', get_template_directory_uri() . '/custom.css', array(), '1.0.0');
    wp_enqueue_script('theme-dev-custom-scripts', get_template_directory_uri() . '/custom.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'theme_dev_scripts');

require get_template_directory() . '/inc/functions/register-post-types.php';
require get_template_directory() . '/inc/functions/register-rest-fields.php';
require get_template_directory() . '/inc/functions/register-options-page.php';
