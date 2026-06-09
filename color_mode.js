(function() {
    if (!rcmail.env.dark_mode_support) {
        return;
    }

    var mode = (rcmail.env.color_mode || 'auto').toLowerCase(),
        media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : {matches: false},
        cookieBaseOptions = '; path=/; SameSite=Lax' + (rcmail.env.color_mode_cookie_secure ? '; Secure' : ''),
        cookieOptions = cookieBaseOptions + '; max-age=31536000',
        html = document.documentElement,
        dark;

    function applyMode(isDark) {
        html.classList.remove('light-mode', 'dark-mode');
        html.classList.add(isDark ? 'dark-mode' : 'light-mode');
    }

    if (mode == 'auto') {
        document.cookie = 'colorMode=' + cookieBaseOptions + '; max-age=0; expires=Thu, 01 Jan 1970 00:00:00 GMT';
        dark = media.matches;
    }
    else {
        dark = mode == 'dark';
        document.cookie = 'colorMode=' + (dark ? 'dark' : 'light') + cookieOptions;
    }

    applyMode(dark);

    if (mode == 'auto' && media.addEventListener) {
        media.addEventListener('change', function(e) {
            applyMode(e.matches);
        });
    }
}());
