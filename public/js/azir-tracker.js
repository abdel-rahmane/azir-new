const AzirTracker = {
    endpoint: '/api/track',
    token: document.querySelector('meta[name="csrf-token"]')?.content,

    send(payload) {
        navigator.sendBeacon(
            this.endpoint,
            new Blob([JSON.stringify({...payload, _token: this.token})], {type: 'application/json'})
        );
    },

    trackView(listingId, categorySlug) {
        const start = Date.now();
        window.addEventListener('beforeunload', () => {
            this.send({
                event_type: 'view_listing',
                listing_id: listingId,
                category_slug: categorySlug,
                time_spent: Math.round((Date.now() - start) / 1000),
            });
        });
    },

    trackSearch(query, categorySlug) {
        this.send({
            event_type: 'search',
            search_query: query,
            category_slug: categorySlug,
        });
    },

    trackClick(listingId) {
        this.send({
            event_type: 'click',
            listing_id: listingId,
        });
    }
};
