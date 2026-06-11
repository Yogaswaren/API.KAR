/**
 * ✨ BISNIS INSTANT PJAX ROUTER (pjax.js)
 * Makes page navigation completely instantaneous with zero delay,
 * modern progress indicator, and smooth content transitions.
 */

$(document).ready(function() {
    // 1. Ensure progress bar exists
    if ($('#pjax-progress-bar').length === 0) {
        $('body').append('<div id="pjax-progress-bar"></div>');
    }

    // 2. Intercept Sidebar & Logo navigation clicks
    const navSelector = '.sidebar-menu a, .logo, .breadcrumb a';
    
    $(document).on('click', navSelector, function(e) {
        const href = $(this).attr('href');
        
        // Exclude toggles, external links, javascript actions, and logout
        if (!href || href === '#' || href.startsWith('javascript:') || $(this).data('toggle') || $(this).attr('target') === '_blank') {
            return;
        }

        // Exclude manual sign out (we will handle it separately below)
        if (href.includes('logout') || $(this).attr('id') === 'logout-btn') {
            return;
        }

        e.preventDefault();
        
        const targetUrl = new URL(href, window.location.href).href;
        
        // Only load if it's a different URL
        if (targetUrl !== window.location.href) {
            loadPageInstant(targetUrl);
        }
    });

    // 3. Global logout handler with absolute URL to prevent path issues
    $(document).on('click', '#logout-btn', function(e) {
        e.preventDefault();
        
        Toast.fire({
            icon: 'info',
            title: 'Signing out...',
            timer: 1000,
            showConfirmButton: false
        });

        $.ajax({
            url: '/api/logout',
            type: 'POST',
            success: function() {
                window.location.href = '/login.html';
            },
            error: function() {
                window.location.href = '/login.html';
            }
        });
    });

    // 4. Handle Browser Back/Forward buttons
    window.addEventListener('popstate', function() {
        loadPageInstant(window.location.href, false);
    });
});

// Toast reference (fallback if page-specific script hasn't loaded it yet)
const globalToast = typeof Swal !== 'undefined' ? Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 1500,
    timerProgressBar: true
}) : null;

// Progress bar control functions
function startProgressBar() {
    const bar = $('#pjax-progress-bar');
    bar.css({ width: '0%', opacity: 1 });
    bar.animate({ width: '80%' }, 400);
}

function finishProgressBar() {
    const bar = $('#pjax-progress-bar');
    bar.stop().animate({ width: '100%' }, 150, function() {
        bar.animate({ opacity: 0 }, 150, function() {
            bar.css('width', '0%');
        });
    });
}

/**
 * Loads page instantly via AJAX
 */
function loadPageInstant(url, pushState = true) {
    startProgressBar();
    
    // Smoothly fade out the current content
    $('.content-wrapper').animate({ opacity: 0.3 }, 100, function() {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            success: function(response) {
                // Parse the response
                const parser = new DOMParser();
                const doc = parser.parseFromString(response, 'text/html');
                
                // 1. Update document title
                const newTitle = doc.querySelector('title') ? doc.querySelector('title').textContent : 'Bisnis';
                document.title = newTitle;
                
                // 2. Extract content wrapper
                const newContentWrapper = doc.querySelector('.content-wrapper');
                if (!newContentWrapper) {
                    console.error('Content wrapper not found in response');
                    window.location.href = url;
                    return;
                }
                
                // 3. Update active sidebar highlight
                updateSidebarHighlight(url);

                // 4. Update history if required
                if (pushState) {
                    history.pushState(null, newTitle, url);
                }

                // 5. Extract script tags from content-wrapper to run them manually
                const tempDiv = $('<div>').html(newContentWrapper.innerHTML);
                const inlineScripts = [];
                
                tempDiv.find('script').each(function() {
                    const scriptText = $(this).text();
                    if (scriptText) {
                        inlineScripts.push(scriptText);
                    }
                    $(this).remove(); // Remove to prevent jQuery auto-running them on insert
                });

                // 6. Replace content-wrapper
                $('.content-wrapper').html(tempDiv.html());
                
                // 7. Execute page-specific inline scripts in order
                inlineScripts.forEach(function(scriptContent) {
                    try {
                        // Create and execute a function wrapper
                        const scriptFn = new Function('$', scriptContent);
                        scriptFn(jQuery);
                    } catch (err) {
                        console.error('Error executing instant page script:', err);
                    }
                });

                // 8. Re-initialize AdminLTE UI hooks (like tooltips, box-widget collapses, etc.)
                if ($.AdminLTE && $.AdminLTE.layout) {
                    $.AdminLTE.layout.fix();
                }

                // Smoothly fade back in
                $('.content-wrapper').animate({ opacity: 1 }, 150);
                finishProgressBar();
            },
            error: function(xhr, status, error) {
                console.error('Instant navigation failed:', error);
                finishProgressBar();
                // Fallback to normal navigation
                window.location.href = url;
            }
        });
    });
}

/**
 * Dynamically highlights active item in sidebar
 */
function updateSidebarHighlight(url) {
    try {
        const path = new URL(url, window.location.origin).pathname;
        $('.sidebar-menu li').removeClass('active');
        
        $('.sidebar-menu a').each(function() {
            const href = $(this).attr('href');
            if (href) {
                const hrefPath = new URL(href, window.location.origin).pathname;
                if (path === hrefPath) {
                    $(this).closest('li').addClass('active');
                    // Ensure parent elements are also styled/expanded if nested
                    $(this).parents('li.treeview').addClass('active');
                }
            }
        });
    } catch (e) {
        console.error('Error highlighting active sidebar:', e);
    }
}
