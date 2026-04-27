/**
 * Live Search functionality via REST API
 * Advanced Grid Replacement Logic
 */

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('mu-live-search');
    
    // We target #mu-search-results-grid on all pages now (it's the main grid on both Home and Archive)
    const resultsGrid = document.getElementById('mu-search-results-grid');
    const clearBtn = document.getElementById('mu-clear-search');
    
    const featuredWrapper = document.getElementById('mu-featured-wrapper'); // On homepage
    const latestTitle = document.getElementById('mu-latest-title'); // On homepage
    const paginationWrapper = document.getElementById('mu-pagination-wrapper') || document.getElementById('mu-pagination');

    let originalGridHTML = resultsGrid ? resultsGrid.innerHTML : '';
    let originalTitleHTML = latestTitle ? latestTitle.innerHTML : '';
    let timeoutId;

    if (!searchInput || !resultsGrid || typeof muSearchObj === 'undefined') return;

    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        const termId = searchInput.getAttribute('data-term'); // For taxonomy filter

        clearTimeout(timeoutId);

        if (query.length < 2) {
            resetSearch();
            return;
        }

        timeoutId = setTimeout(() => {
            fetchResults(query, termId);
        }, 400);
    });

    if(clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            resetSearch();
        });
    }

    function resetSearch() {
        resultsGrid.innerHTML = originalGridHTML;
        if(latestTitle) latestTitle.innerHTML = originalTitleHTML;
        if(featuredWrapper) featuredWrapper.style.display = 'block';
        if(paginationWrapper) paginationWrapper.style.display = 'block';
        if(clearBtn) clearBtn.classList.add('hidden');
    }

    function fetchResults(query, termId) {
        if(featuredWrapper) featuredWrapper.style.display = 'none'; // Hide featured designs to avoid confusion
        if(paginationWrapper) paginationWrapper.style.display = 'none';
        if(clearBtn) clearBtn.classList.remove('hidden');
        if(latestTitle) latestTitle.innerText = 'Searching for "' + query + '"...';

        resultsGrid.innerHTML = '<div class="search-status-msg">Searching...</div>';

        // WP REST API URL
        let url = `${muSearchObj.rest_url}wp/v2/mehndi-designs?search=${encodeURIComponent(query)}&_embed&per_page=20`;
        
        // Add taxonomy filter if on archive page
        if (termId) {
            url += `&design_category=${termId}`;
        }

        fetch(url, {
            headers: { 'X-WP-Nonce': muSearchObj.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                resultsGrid.innerHTML = '<div class="search-status-msg"><h3>No designs found.</h3><p>Try different keywords.</p></div>';
                if(latestTitle) latestTitle.innerText = 'No Results';
                return;
            }

            if(latestTitle) latestTitle.innerText = 'Found ' + data.length + ' Results';

            let html = '';
            data.forEach(post => {
                const title = post.title.rendered;
                const link = post.link;
                
                // Try to extract ACF data 
                let position = post.acf && post.acf.hand_position ? post.acf.hand_position : '';
                
                // Get taxonomy terms
                let categoryName = '';
                if (post._embedded && post._embedded['wp:term']) {
                    const terms = post._embedded['wp:term'][0]; // index 0 is design_category usually
                    if(terms && terms.length > 0) categoryName = terms[0].name;
                }

                // Get Image
                let imgUrl = 'https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=600&h=800'; // Default
                if (post._embedded && post._embedded['wp:featuredmedia'] && post._embedded['wp:featuredmedia'][0]) {
                    const mediaDetails = post._embedded['wp:featuredmedia'][0].media_details;
                    if (mediaDetails && mediaDetails.sizes && mediaDetails.sizes.mehndi_mobile_port) {
                        imgUrl = mediaDetails.sizes.mehndi_mobile_port.source_url;
                    } else if (mediaDetails && mediaDetails.sizes && mediaDetails.sizes.medium_large) {
                        imgUrl = mediaDetails.sizes.medium_large.source_url;
                    } else {
                        imgUrl = post._embedded['wp:featuredmedia'][0].source_url;
                    }
                }

                // Build Card HTML matching content-card.php exactly
                html += `
                <article class="design-card">
                    <div class="card-image-wrap">
                        <a href="${link}"><img src="${imgUrl}" alt="${title}" loading="lazy"></a>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="card-title">
                            <a href="${link}">${title}</a>
                        </h3>

                        <div class="card-meta">
                            ${categoryName ? `<span class="meta-cat">${categoryName}</span>` : ''}
                            ${position ? `<span class="meta-pos">${position}</span>` : ''}
                        </div>
                        
                        <a href="${link}" class="btn btn-block">VIEW DETAILS</a>
                    </div>
                </article>`;
            });

            resultsGrid.innerHTML = html;
        })
        .catch(error => {
            console.error('Error fetching search results:', error);
            resultsGrid.innerHTML = '<div class="search-status-msg search-status-error">Error loading results. Please try again.</div>';
        });
    }
});
