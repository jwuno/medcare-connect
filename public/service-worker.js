const CACHE = 'pswdo-applicant-v3';

const APP_SHELL = [
    '/manifest.webmanifest',
    '/images/pswdo-logo.jpg',
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE).then(cache => {
            return cache.addAll(APP_SHELL);
        })
    );

    self.skipWaiting();
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames
                    .filter(cacheName => cacheName !== CACHE)
                    .map(cacheName => caches.delete(cacheName))
            );
        })
    );

    self.clients.claim();
});

self.addEventListener('fetch', event => {
    const request = event.request;

    // Only handle normal GET requests.
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Only handle requests belonging to this application.
    if (url.origin !== self.location.origin) {
        return;
    }

    /*
     * NEVER cache authenticated applicant pages.
     *
     * These pages contain user-specific information such as:
     * - Current application
     * - Application history
     * - Application status
     * - Funded date
     * - Reapplication eligibility
     * - Notifications
     */
    const privateApplicantPaths = [
        '/applicant/portal',
        '/applicant/notifications',
        '/applicant/reapplication-eligibility',
        '/applicant/application/reapply',
        '/applicant/status',
        '/applicant/application/create',
    ];

    if (privateApplicantPaths.includes(url.pathname) || url.pathname.startsWith('/applicant/application/') && url.pathname.endsWith('/compliance')) {
        event.respondWith(
            fetch(request, {
                cache: 'no-store',
            })
        );

        return;
    }

    /*
     * Applicant login should also always come from the server.
     *
     * This prevents an old login page or session-related response
     * from being reused from the service-worker cache.
     */
    if (
        url.pathname === '/applicant/login' ||
        url.pathname === '/applicant/logout'
    ) {
        event.respondWith(
            fetch(request, {
                cache: 'no-store',
            })
        );

        return;
    }

    /*
     * Public applicant pages can use the normal network-first
     * strategy.
     *
     * If the network is available, use the newest server response.
     * If the network is unavailable, fall back to the cache.
     */
    event.respondWith(
        fetch(request)
            .then(response => {
                if (
                    response &&
                    response.ok &&
                    response.type === 'basic'
                ) {
                    const copy = response.clone();

                    caches.open(CACHE).then(cache => {
                        cache.put(request, copy);
                    });
                }

                return response;
            })
            .catch(() => {
                return caches.match(request);
            })
    );
});