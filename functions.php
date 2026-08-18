<?php


if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('html5', ['style', 'script']);
});

add_action('wp_enqueue_scripts', static function (): void {
    $directory = get_template_directory();
    wp_enqueue_style(
        'emm-theme',
        get_stylesheet_uri(),
        [],
        (string) filemtime(get_stylesheet_directory() . '/style.css')
    );
    wp_enqueue_script(
        'emm-icons',
        get_template_directory_uri() . '/assets/vendor/lucide-icons.min.js',
        [],
        (string) filemtime($directory . '/assets/vendor/lucide-icons.min.js'),
        true
    );
    wp_enqueue_script(
        'emm-theme',
        get_template_directory_uri() . '/assets/theme.js',
        ['emm-icons'],
        (string) filemtime($directory . '/assets/theme.js'),
        true
    );
});

add_action('wp_head', static function (): void {
    $assets = esc_url(get_template_directory_uri() . '/assets/');
    echo '<link rel="preconnect" href="https://form.jotform.com">';
    echo '<link rel="preconnect" href="https://cdn.jotfor.ms" crossorigin>';
    echo '<link rel="preconnect" href="https://elfsightcdn.com" crossorigin>';
    echo '<link rel="preload" href="' . $assets . 'fonts/InterVariable.woff2" as="font" type="font/woff2" crossorigin>';
    echo '<link rel="preload" href="' . $assets . 'images/hero-kitchen.avif" as="image" type="image/avif" fetchpriority="high">';
}, 1);

function emm_icon(string $name): void
{
    $icons = [
        'phone'    => 'phone',
        'arrow'    => 'arrow-right',
        'shield'   => 'shield-check',
        'file'     => 'file-badge',
        'award'    => 'badge-check',
        'utensils' => 'utensils',
        'bath'     => 'bath',
        'sofa'     => 'armchair',
        'hammer'   => 'hammer',
        'tools'    => 'drill',
        'pen'      => 'pen-tool',
        'key'      => 'key-round',
        'users'    => 'users-round',
        'heart'    => 'heart-handshake',
        'pin'      => 'map-pin',
        'check'    => 'check',
        'mail'     => 'mail',
    ];
    $icon = $icons[$name] ?? 'check';
    printf('<i data-lucide="%s" aria-hidden="true"></i>', esc_attr($icon));
}

/**
 * Render a local image with AVIF, WebP and JPEG sources plus intrinsic dimensions.
 *
 * @param array<string, string> $attributes Image attributes.
 * @param list<int> $srcset_widths Responsive source widths.
 */
function emm_picture(
    string $filename,
    string $alt,
    array $attributes = [],
    string $picture_class = '',
    array $srcset_widths = [],
    bool $deferred = false
): void
{
    $directory = get_template_directory() . '/assets/images/';
    $uri = get_template_directory_uri() . '/assets/images/';
    $base = pathinfo($filename, PATHINFO_FILENAME);
    $source_path = $directory . $filename;
    $dimensions = is_file($source_path) ? getimagesize($source_path) : false;

    $defaults = [
        'src'      => $uri . $filename,
        'alt'      => $alt,
        'width'    => $dimensions ? (string) $dimensions[0] : '',
        'height'   => $dimensions ? (string) $dimensions[1] : '',
        'loading'  => 'lazy',
        'decoding' => 'async',
    ];
    $attributes = array_merge($defaults, $attributes);

    $build_srcset = static function (string $extension) use ($directory, $uri, $base, $srcset_widths): string {
        $candidates = [];
        foreach ($srcset_widths as $width) {
            $width = (int) $width;
            $variant = $base . '-' . $width . '.' . $extension;
            if ($width > 0 && is_file($directory . $variant)) {
                $candidates[] = esc_url($uri . $variant) . ' ' . $width . 'w';
            }
        }
        return implode(', ', $candidates);
    };

    $avif_srcset = $build_srcset('avif');
    $webp_srcset = $build_srcset('webp');
    $jpeg_srcset = $build_srcset('jpg');
    $source_attribute = $deferred ? 'data-srcset' : 'srcset';

    if ($jpeg_srcset !== '') {
        $attributes[$deferred ? 'data-srcset' : 'srcset'] = $jpeg_srcset;
    }
    if ($deferred) {
        $attributes['data-src'] = $attributes['src'];
        $attributes['src'] = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
    }

    $html_attributes = '';
    foreach ($attributes as $key => $value) {
        if ($value !== '') {
            $html_attributes .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
        }
    }

    printf(
        '<picture%s><source %s="%s" type="image/avif"><source %s="%s" type="image/webp"><img%s></picture>',
        $picture_class ? ' class="' . esc_attr($picture_class) . '"' : '',
        $source_attribute,
        esc_attr($avif_srcset ?: $uri . $base . '.avif'),
        $source_attribute,
        esc_attr($webp_srcset ?: $uri . $base . '.webp'),
        $html_attributes // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    );
}
