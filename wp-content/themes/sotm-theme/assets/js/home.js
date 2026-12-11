// Page-specific JavaScript for home.

// Inline script 1 moved from original HTML
!function(o, c) {
                var n = c.documentElement
                  , t = " w-mod-";
                n.className += t + "js",
                ("ontouchstart"in o || o.DocumentTouch && c instanceof DocumentTouch) && (n.className += t + "touch")
            }(window, document);

// Inline script 2 moved from original HTML
window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('set', 'developer_id.dZGVlNj', true);
            gtag('js', new Date());
            gtag('config', 'G-5SFTWJHZ12');

// Inline script 3 moved from original HTML
history.scrollRestoration = "manual";

// Inline script 4 moved from original HTML
function updateFavicon() {
                const lightModeFavicon = 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/678a524932c4cb434c06d08d_favicon.png';
                // Black icon for light mode
                const darkModeFavicon = 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/678a526784eba13c28e48af3_favicon.png';
                // White icon for dark mode
                const isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;

                // Create or update the favicon link
                const link = document.querySelector("link[rel='icon']") || document.createElement('link');
                link.rel = 'icon';
                link.href = isDarkMode ? darkModeFavicon : lightModeFavicon;

                // Append the link to the document head
                document.head.appendChild(link);
            }

            // Run the function immediately on page load
            updateFavicon();

            // Listen for changes in color scheme and update the favicon dynamically
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', updateFavicon);
