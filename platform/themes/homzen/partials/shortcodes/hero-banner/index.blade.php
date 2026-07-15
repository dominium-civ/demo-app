@php
    $style = in_array($shortcode->style, range(1, 5)) ? $shortcode->style : 1;

    if ($shortcode->background_image && in_array($style, [1, 3])) {
        add_filter(THEME_FRONT_HEADER, function (?string $html) use ($shortcode): string {
            $imageUrl = RvMedia::getImageUrl($shortcode->background_image);

            return $html . '<link rel="preload" href="' . e($imageUrl) . '" as="image" fetchpriority="high">';
        });
    }
@endphp

@include(Theme::getThemeNamespace("partials.shortcodes.hero-banner.styles.style-$style"))
