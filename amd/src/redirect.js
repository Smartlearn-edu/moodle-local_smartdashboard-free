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
 * Redirect AMD module for Smart Dashboard.
 *
 * @module      local_smartdashboard/redirect
 * @copyright   2026 SmartLearn
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

let initialized = false;

const RedirectModule = {
    init: (dashboardUrl) => {
        if (initialized || !dashboardUrl) {
            return;
        }
        initialized = true;

        const wwwroot = (window.M && window.M.cfg && window.M.cfg.wwwroot)
            ? window.M.cfg.wwwroot
            : window.location.origin;
        const rootUrl = new URL(wwwroot, window.location.origin);
        const basePath = rootUrl.pathname.replace(/\/+$/, '');

        const isDefaultDashboardUrl = (linkUrl) => {
            if (linkUrl.origin !== rootUrl.origin) {
                return false;
            }
            if (linkUrl.searchParams.get('redirect') === '0' || linkUrl.searchParams.has('myoverview')) {
                return false;
            }
            return linkUrl.pathname === basePath + '/my'
                || linkUrl.pathname === basePath + '/my/'
                || linkUrl.pathname === basePath + '/my/index.php';
        };

        const setup = () => {
            // 1. Rewrite existing links across root and subdirectory installs.
            const dashLinks = document.querySelectorAll("a[href*='/my']");
            dashLinks.forEach((link) => {
                try {
                    const linkUrl = new URL(link.href, window.location.origin);
                    if (isDefaultDashboardUrl(linkUrl)) {
                        link.href = dashboardUrl;
                    }
                } catch (e) {
                    // Ignore malformed URLs.
                }
            });

            // 2. Intercept dynamic links added after initial render.
            document.addEventListener('click', (e) => {
                const link = e.target && e.target.closest ? e.target.closest('a') : null;
                if (link && link.href) {
                    try {
                        const linkUrl = new URL(link.href, window.location.origin);
                        if (isDefaultDashboardUrl(linkUrl)) {
                            e.preventDefault();
                            window.location.href = dashboardUrl;
                        }
                    } catch (err) {
                        // Ignore malformed URLs.
                    }
                }
            });
        };

        if (document.readyState !== 'loading') {
            setup();
        } else {
            document.addEventListener('DOMContentLoaded', setup);
        }
    }
};

export const init = (...args) => RedirectModule.init(...args);
export default RedirectModule;
