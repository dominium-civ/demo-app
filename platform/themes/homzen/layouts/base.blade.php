<!DOCTYPE html>
<html {!! Theme::htmlAttributes() !!}>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1" name="viewport"/>

        <link rel="preload" href="{{ Theme::asset()->url('fonts/icomoon.woff2') }}" as="font" type="font/woff2" crossorigin>

        <style>
            [class^='icon-']:before,
            [class*=' icon-']:before {
                visibility: hidden;
            }
            .icomoon-loaded [class^='icon-']:before,
            .icomoon-loaded [class*=' icon-']:before {
                visibility: visible;
            }
        </style>

        <script>
            (function() {
                if (!document.fonts) {
                    document.documentElement.classList.add('icomoon-loaded');
                    return;
                }

                function checkFont() {
                    document.fonts.ready.then(function() {
                        if (document.fonts.check('1em icomoon')) {
                            document.documentElement.classList.add('icomoon-loaded');
                        }
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', checkFont);
                } else {
                    checkFont();
                }
            })();
        </script>

        <style>
            :root {
                --primary-color: {{ theme_option('primary_color', '#db1d23') }};
                --hover-color: {{ theme_option('hover_color', '#cd380f') }};
                --top-header-background-color: {{ theme_option('top_header_background_color', '#f7f7f7') }};
                --top-header-text-color: {{ theme_option('top_header_text_color', '#161e2d') }};
                --main-header-background-color: {{ theme_option('main_header_background_color', '#ffffff') }};
                --main-header-text-color: {{ theme_option('main_header_text_color', '#161e2d') }};
                --main-header-border-color: {{ theme_option('main_header_border_color', '#e4e4e4') }};
                --footer-text-color: {{ theme_option('footer_text_color', '#a3abb0') }};
                --footer-heading-color: {{ theme_option('footer_heading_color', '#ffffff') }};
                --footer-hover-color: {{ theme_option('footer_hover_color', '#cd380f') }};
                --map-marker-icon-image: url({{ theme_option('map_marker_image') ? RvMedia::getImageUrl(theme_option('map_marker_image')) : Theme::asset()->url('images/map-icon.png') }});
            }
        </style>

        {!! Theme::header() !!}
    </head>

    <body {!! Theme::bodyAttributes() !!}>
        {!! apply_filters(THEME_FRONT_BODY, null) !!}

        <div id="wrapper">
            <main class="clearfix">
                @yield('content')
            </main>
        </div>

        {!! Theme::footer() !!}
    </body>
</html>
