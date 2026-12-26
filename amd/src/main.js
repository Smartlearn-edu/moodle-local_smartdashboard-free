// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Main AMD module for Smart Dashboard.
 *
 * @module      local_smartdashboard/main
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';

/** Mobile breakpoint in pixels. */
const MOBILE_BREAKPOINT = 768;

/** Whether the mobile drawer is currently open. */
let drawerOpen = false;

/** Reference to the backdrop element. */
let $backdrop = null;

/** Static dynamic-import map for lazy-loaded dashboard sections. */
const sectionLoaders = {
    'section-progress': () => import('local_smartdashboard/sections/progress').then((m) => m.init()),
    'section-progress-detailed': () => import('local_smartdashboard/sections/progress').then((m) => m.initDetailed()),
    'section-progress-grades': () => import('local_smartdashboard/sections/grades').then((m) => m.init()),
    'section-grading': () => import('local_smartdashboard/sections/grading').then((m) => m.init()),
    'section-analytics': () => import('local_smartdashboard/sections/analytics').then((m) => m.init()),
    'section-settings': () => import('local_smartdashboard/sections/settings').then((m) => m.init()),
    'section-grade-details': () => import('local_smartdashboard/grade_details').then((m) => m.init()),
};

/**
 * Check if we are in mobile viewport.
 * @return {boolean}
 */
function isMobile() {
    return window.innerWidth < MOBILE_BREAKPOINT;
}

/**
 * Open the mobile sidebar drawer.
 */
function openMobileDrawer() {
    if (drawerOpen) {
        return;
    }
    drawerOpen = true;

    const $sidebar = $('#sidebar-col');

    // Show backdrop.
    if (!$backdrop) {
        $backdrop = $('<div class="smartdashboard-sidebar-backdrop"></div>');
        $('body').append($backdrop);
    }
    // Force reflow before adding active class for CSS transition.
    void $backdrop[0].offsetHeight;
    $backdrop.addClass('active');

    // Open drawer.
    $sidebar.addClass('smartdashboard-drawer-open');

    // Body scroll lock.
    document.body.style.overflow = 'hidden';

    // ARIA updates.
    $sidebar.attr('aria-hidden', 'false');

    // Focus the first nav link (initial focus).
    const $firstLink = $sidebar.find('#dashboard-sidebar-nav .nav-link').first();
    if ($firstLink.length) {
        setTimeout(() => {
            $firstLink[0].focus();
        }, 100);
    }

    // Bind backdrop click.
    $backdrop.off('click.smartdashboard').on('click.smartdashboard', (e) => {
        e.stopPropagation();
        closeMobileDrawer();
    });
}

/**
 * Close the mobile sidebar drawer and restore focus.
 */
function closeMobileDrawer() {
    if (!drawerOpen) {
        return;
    }
    drawerOpen = false;

    const $sidebar = $('#sidebar-col');

    // Close drawer.
    $sidebar.removeClass('smartdashboard-drawer-open');

    // Hide backdrop.
    if ($backdrop) {
        $backdrop.removeClass('active');
    }

    // Restore body scroll.
    document.body.style.overflow = '';

    // ARIA updates.
    $sidebar.attr('aria-hidden', 'true');

    // Return focus to the floating mobile toggle button.
    const $mobileToggle = $('.smartdashboard-mobile-toggle');
    if ($mobileToggle.length) {
        $mobileToggle[0].focus();
    }
}

/**
 * Resolve a valid dashboard section ID from URL hash or query parameter.
 *
 * @return {string|null} Matching section ID or null when none/invalid.
 */
function resolveSectionFromUrl() {
    let raw = window.location.hash ? window.location.hash.replace(/^#/, '') : '';
    if (!raw && window.URLSearchParams) {
        raw = new URLSearchParams(window.location.search).get('section') || '';
    }
    raw = raw.trim();
    if (!raw) {
        return null;
    }
    const candidate = raw.indexOf('section-') === 0 ? raw : 'section-' + raw;
    const navLink = document.querySelector('#dashboard-sidebar-nav .nav-link[data-section="' + candidate + '"]');
    const sectionEl = document.getElementById(candidate);
    if (navLink && sectionEl) {
        return candidate;
    }
    return null;
}

/**
 * Activate a dashboard section, lazy-load its AMD module, and sync URL history.
 *
 * @param {string} targetId Section element ID.
 * @param {string} updateHistory 'push', 'replace', or 'none'.
 */
function activateSection(targetId, updateHistory) {
    const $navLink = $('#dashboard-sidebar-nav .nav-link[data-section="' + targetId + '"]').first();
    const $sectionEl = $('#' + targetId);
    if (!$navLink.length || !$sectionEl.length) {
        return;
    }

    $('#dashboard-sidebar-nav .nav-link').removeClass('active');
    $navLink.addClass('active');
    $('.dashboard-section').addClass('d-none');
    $sectionEl.removeClass('d-none');

    // Expand parent submenu collapse if this link is nested inside one.
    const $submenu = $navLink.closest('.collapse');
    if ($submenu.length && !$submenu.hasClass('show')) {
        $submenu.addClass('show');
        const $toggle = $('[data-bs-target="#' + $submenu.attr('id') + '"], [data-target="#' +
            $submenu.attr('id') + '"]');
        $toggle.removeClass('collapsed').attr('aria-expanded', 'true');
    }

    if (sectionLoaders[targetId] && !$sectionEl.data('loaded')) {
        $sectionEl.data('loaded', true);
        sectionLoaders[targetId]();
    }

    if (updateHistory === 'push' || updateHistory === 'replace') {
        const hash = targetId === 'section-overview' ? '' : '#' + targetId;
        const nextUrl = window.location.pathname + window.location.search + hash;
        try {
            if (updateHistory === 'push') {
                window.history.pushState({section: targetId}, '', nextUrl);
            } else {
                window.history.replaceState({section: targetId}, '', nextUrl);
            }
        } catch (err) {
            // Ignore history state restrictions in sandboxed frames.
        }
    }
}

const MainModule = {
    init: function() {
        // Sidebar Toggle Logic (Vanilla JS with capture to bypass Moodle 5.2 event blocking).
        const $dashboardContainer = $('.dashboard-container');

        // --- Standalone Theme Mode Manager (Auto / Light / Dark) ---
        const THEME_STORAGE_KEY = 'local_smartdashboard_theme_mode';
        const VALID_THEMES = ['auto', 'light', 'dark'];
        const dashboardEl = $dashboardContainer.length ? $dashboardContainer[0] : null;
        let currentThemeMode = dashboardEl ? (dashboardEl.getAttribute('data-theme-mode') || 'auto') : 'auto';
        if (VALID_THEMES.indexOf(currentThemeMode) === -1) {
            currentThemeMode = 'auto';
        }
        const darkMediaQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

        /**
         * Detect effective scheme when user preference is set to 'auto'.
         *
         * @return {string} 'dark' or 'light'
         */
        function detectAutoTheme() {
            const htmlEl = document.documentElement;
            const bodyEl = document.body;
            const bsHtml = htmlEl ? htmlEl.getAttribute('data-bs-theme') : null;
            const bsBody = bodyEl ? bodyEl.getAttribute('data-bs-theme') : null;
            if (bsHtml === 'dark' || bsBody === 'dark') {
                return 'dark';
            }
            if (bsHtml === 'light' || bsBody === 'light') {
                return 'light';
            }
            const hostMode = htmlEl ? htmlEl.getAttribute('data-smartlearn-mode') : null;
            if (hostMode === 'dark' || hostMode === 'light') {
                return hostMode;
            }
            if (darkMediaQuery && darkMediaQuery.matches) {
                return 'dark';
            }
            return 'light';
        }

        /**
         * Apply effective theme classes, attributes, UI toggle states, and notify listeners.
         *
         * @param {string} mode 'auto', 'light', or 'dark'
         */
        function applyTheme(mode) {
            if (VALID_THEMES.indexOf(mode) === -1) {
                mode = 'auto';
            }
            currentThemeMode = mode;
            const effective = (mode === 'dark' || mode === 'light') ? mode : detectAutoTheme();
            if (dashboardEl) {
                if (effective === 'dark') {
                    dashboardEl.classList.add('smartdashboard-dark');
                    dashboardEl.classList.remove('smartdashboard-light');
                } else {
                    dashboardEl.classList.add('smartdashboard-light');
                    dashboardEl.classList.remove('smartdashboard-dark');
                }
                dashboardEl.setAttribute('data-bs-theme', effective);
                dashboardEl.setAttribute('data-theme-mode', mode);
            }

            const switcher = document.getElementById('sd-theme-switcher');
            if (switcher) {
                const btns = switcher.querySelectorAll('[data-sd-theme-set]');
                for (let i = 0; i < btns.length; i++) {
                    const isBtnActive = btns[i].getAttribute('data-sd-theme-set') === mode;
                    btns[i].classList.toggle('active', isBtnActive);
                    btns[i].classList.toggle('fw-bold', isBtnActive);
                    btns[i].setAttribute('aria-pressed', isBtnActive ? 'true' : 'false');
                }
            }

            const radios = document.querySelectorAll('input[name="sd_theme_mode"]');
            for (let j = 0; j < radios.length; j++) {
                radios[j].checked = (radios[j].value === mode);
            }

            try {
                window.dispatchEvent(new CustomEvent('smartdashboard:theme-changed', {
                    detail: {mode: mode, effective: effective}
                }));
            } catch (err) {
                // Ignore in restricted environments lacking CustomEvent constructor.
            }
        }

        /**
         * Update theme mode from user selection and persist via user preference & storage.
         *
         * @param {string} mode 'auto', 'light', or 'dark'
         * @param {boolean} persist Whether to save preference server-side and in localStorage
         */
        function setUserThemeMode(mode, persist) {
            if (VALID_THEMES.indexOf(mode) === -1) {
                return;
            }
            applyTheme(mode);
            if (persist) {
                try {
                    localStorage.setItem(THEME_STORAGE_KEY, mode);
                } catch (e) {
                    // Ignore storage failures when cookies/storage are restricted.
                }
                Ajax.call([{
                    methodname: 'local_smartdashboard_save_theme_mode',
                    args: {theme_mode: mode}
                }])[0].fail(function() {
                    // Keep UI applied cleanly even if background save fails.
                });
            }
        }

        applyTheme(currentThemeMode);

        if (darkMediaQuery) {
            const onSystemSchemeChange = function() {
                if (currentThemeMode === 'auto') {
                    applyTheme('auto');
                }
            };
            if (typeof darkMediaQuery.addEventListener === 'function') {
                darkMediaQuery.addEventListener('change', onSystemSchemeChange);
            } else if (typeof darkMediaQuery.addListener === 'function') {
                darkMediaQuery.addListener(onSystemSchemeChange);
            }
        }

        window.addEventListener('smartlearn:theme-mode-changed', function() {
            if (currentThemeMode === 'auto') {
                applyTheme('auto');
            }
        });

        window.addEventListener('storage', function(ev) {
            if (ev && ev.key === THEME_STORAGE_KEY && ev.newValue && VALID_THEMES.indexOf(ev.newValue) !== -1) {
                applyTheme(ev.newValue);
            }
        });

        if (window.MutationObserver) {
            const themeObserver = new MutationObserver(function(mutations) {
                if (currentThemeMode !== 'auto') {
                    return;
                }
                for (let i = 0; i < mutations.length; i++) {
                    const attr = mutations[i].attributeName;
                    if (attr === 'data-bs-theme' || attr === 'data-smartlearn-mode') {
                        applyTheme('auto');
                        break;
                    }
                }
            });
            themeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme', 'data-smartlearn-mode']
            });
            if (document.body) {
                themeObserver.observe(document.body, {
                    attributes: true,
                    attributeFilter: ['data-bs-theme']
                });
            }
        }

        document.addEventListener('change', function(e) {
            if (e.target && e.target.name === 'sd_theme_mode') {
                setUserThemeMode(e.target.value, true);
            }
        });

        // Restore active section from URL hash or query parameter on initial load.
        const initialSection = resolveSectionFromUrl();
        if (initialSection) {
            activateSection(initialSection, 'replace');
        }

        const onUrlRouteChange = function() {
            activateSection(resolveSectionFromUrl() || 'section-overview', 'none');
        };
        window.addEventListener('hashchange', onUrlRouteChange);
        window.addEventListener('popstate', onUrlRouteChange);

        // Check localStorage (only collapse on desktop, never on mobile).
        if (!isMobile()) {
            const isCollapsed = localStorage.getItem('smartdashboard_sidebar_collapsed') === 'true';
            if (isCollapsed) {
                $dashboardContainer.addClass('sidebar-collapsed');
            }
        }

        // --- Mobile: Set initial ARIA state ---
        if (isMobile()) {
            $('#sidebar-col').attr('aria-hidden', 'true');
        }

        // --- Mobile: Inject floating toggle button ---
        if ($('.smartdashboard-mobile-toggle').length === 0) {
            const $mobileToggle = $('<button class="smartdashboard-mobile-toggle" ' +
                'aria-label="Open Dashboard Navigation" ' +
                'aria-controls="sidebar-col" type="button">' +
                '<i class="fa fa-bars"></i></button>');
            $dashboardContainer.append($mobileToggle);
        }

        // --- Fallback: Ensure close button exists inside sidebar header ---
        if ($('#sidebar-close-btn').length === 0) {
            const $header = $('#sidebar-col .smartdashboard-sidebar .d-flex').first();
            if ($header.length) {
                const $closeBtn = $('<button id="sidebar-close-btn" class="btn p-0 border-0 d-md-none" ' +
                    'type="button" aria-label="Close Navigation">' +
                    '<i class="fa fa-times fa-lg"></i></button>');
                $header.append($closeBtn);
            }
        }

        // --- Sidebar toggle button and theme switcher click ---
        window.addEventListener('click', function(e) {
            const themeBtn = e.target.closest ? e.target.closest('[data-sd-theme-set]') : null;
            if (themeBtn) {
                e.preventDefault();
                e.stopPropagation();
                setUserThemeMode(themeBtn.getAttribute('data-sd-theme-set'), true);
                return;
            }
            // Don't intercept native form controls (selects, options, inputs).
            const tag = e.target.tagName;
            if (tag === 'SELECT' || tag === 'OPTION' || tag === 'INPUT' || tag === 'TEXTAREA') {
                return;
            }
            // Handle header sidebar toggle button.
            if (e.target.closest('#sidebar-toggle-btn')) {
                e.preventDefault();
                e.stopPropagation();

                if (isMobile()) {
                    // Mobile: open/close drawer.
                    if (drawerOpen) {
                        closeMobileDrawer();
                    } else {
                        openMobileDrawer();
                    }
                } else {
                    // Desktop: collapse/expand sidebar.
                    $dashboardContainer.toggleClass('sidebar-collapsed');
                    const collapsed = $dashboardContainer.hasClass('sidebar-collapsed');
                    localStorage.setItem('smartdashboard_sidebar_collapsed', collapsed);

                    // Trigger window resize to adjust charts after transition.
                    setTimeout(function() {
                        window.dispatchEvent(new Event('resize'));
                    }, 300);
                }
            }

            // Handle floating mobile toggle button.
            if (e.target.closest('.smartdashboard-mobile-toggle')) {
                e.preventDefault();
                e.stopPropagation();
                openMobileDrawer();
            }

            // Handle mobile close (X) button inside the drawer.
            if (e.target.closest('#sidebar-close-btn')) {
                e.preventDefault();
                e.stopPropagation();
                closeMobileDrawer();
            }
        }, true);

        // --- Escape key to close drawer ---
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && drawerOpen) {
                closeMobileDrawer();
            }
        });

        // --- Focus trapping inside mobile drawer ---
        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Tab' || !drawerOpen) {
                return;
            }
            const $sidebar = $('#sidebar-col');
            const focusables = $sidebar.find(
                'a, button, input, select, textarea, [tabindex]:not([tabindex="-1"])'
            ).filter(':visible');
            if (focusables.length === 0) {
                return;
            }
            const firstFocusable = focusables[0];
            const lastFocusable = focusables[focusables.length - 1];

            if (e.shiftKey) {
                // Shift+Tab: if focus is on first element, wrap to last.
                if (document.activeElement === firstFocusable) {
                    e.preventDefault();
                    lastFocusable.focus();
                }
            } else {
                // Tab: if focus is on last element, wrap to first.
                if (document.activeElement === lastFocusable) {
                    e.preventDefault();
                    firstFocusable.focus();
                }
            }
        });

        // --- Navigation link handler with mobile auto-close ---
        window.addEventListener('click', function(e) {
            // Don't intercept native form controls (selects, options, inputs).
            const tag = e.target.tagName;
            if (tag === 'SELECT' || tag === 'OPTION' || tag === 'INPUT' || tag === 'TEXTAREA') {
                return;
            }
            const navLink = e.target.closest('#dashboard-sidebar-nav .nav-link');
            if (navLink) {
                const $navLink = $(navLink);
                const targetId = $navLink.data('section');
                const isCollapseToggle = $navLink.attr('data-bs-toggle') || $navLink.attr('data-toggle');
                if (targetId && !isCollapseToggle) {
                    e.preventDefault();
                }

                if (!targetId && !isCollapseToggle) {
                    if (isMobile() && drawerOpen) {
                        closeMobileDrawer();
                    }
                    return;
                }

                if (targetId) {
                    activateSection(targetId, 'push');

                    // Auto-close mobile drawer when a section is selected.
                    if (isMobile() && drawerOpen) {
                        closeMobileDrawer();
                    }
                }
            }

            // Handle stats toggle in overview.
            const statToggle = e.target.closest('.stat-toggle-btn');
            if (statToggle) {
                const val = statToggle.getAttribute('data-value');
                const lbl = statToggle.getAttribute('data-label');
                const displayVal = document.getElementById('stat-display-value');
                const displayLbl = document.getElementById('stat-display-label');
                if (displayVal) {
                    displayVal.innerText = val;
                }
                if (displayLbl) {
                    displayLbl.innerText = lbl;
                }
            }

            // Handle due dates "See more / Show less" toggle inside student course cards.
            const dueToggle = e.target.closest('.sd-toggle-due-dates');
            if (dueToggle) {
                e.preventDefault();
                const $btn = $(dueToggle);
                const $wrap = $btn.closest('.sd-course-duedates');
                const isExpanded = $btn.attr('data-expanded') === '1';
                const moreCount = parseInt($btn.attr('data-more-count') || '0', 10);
                const seeMoreLabel = $btn.attr('data-see-more-label') || 'See more';
                const showLessLabel = $btn.attr('data-show-less-label') || 'Show less';

                if (isExpanded) {
                    $wrap.find('.sd-duedate-extra').addClass('d-none');
                    $btn.attr('data-expanded', '0');
                    $btn.find('.sd-toggle-due-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                    $btn.find('.sd-toggle-due-text').text(seeMoreLabel + ' (' + moreCount + ')');
                } else {
                    $wrap.find('.sd-duedate-extra').removeClass('d-none');
                    $btn.attr('data-expanded', '1');
                    $btn.find('.sd-toggle-due-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                    $btn.find('.sd-toggle-due-text').text(showLessLabel);
                }
            }
        }, true);

        // --- Debounced resize handler (150ms) for Chart.js ---
        let resizeTimer = null;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                // Close mobile drawer if user resizes to desktop.
                if (!isMobile() && drawerOpen) {
                    closeMobileDrawer();
                }
            }, 150);
        });
    }
};

export const init = (...args) => MainModule.init(...args);
export default MainModule;
