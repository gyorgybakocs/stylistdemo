function handleProductRecommendations(productsData) {
    console.log('Handling product recommendations:', productsData);
    const recommendationsList = document.getElementById('recommendations-list');

    if (!recommendationsList) {
        console.error('Recommendations list container (#recommendations-list) not found!');
        return;
    }

    recommendationsList.innerHTML = '';
    let productCount = 0;
    const MAX_RELEVANCE_SCORE = 5.0;

    if (productsData && typeof productsData === 'object') {
        for (const itemType in productsData) {
            if (Array.isArray(productsData[itemType]) && productsData[itemType].length > 0) {
                productsData[itemType].forEach(product => {
                    const score = parseFloat(product.match_score || 0);

                    if (score > 0) {
                        productCount++;

                        const card = document.createElement('div');
                        card.className = 'card mb-2';
                        card.style.fontSize = '0.8rem';

                        const img = document.createElement('img');
                        img.src = product.image_url || '';
                        img.className = 'card-img-top';
                        img.alt = product.name || 'Termék kép';
                        img.style.maxHeight = '150px';
                        img.style.objectFit = 'contain';
                        img.onerror = () => { img.alt = 'Kép nem elérhető'; img.src=''; };

                        const cardBody = document.createElement('div');
                        cardBody.className = 'card-body p-2';

                        const title = document.createElement('h6');
                        title.className = 'card-title';
                        title.style.fontSize = '0.85rem';
                        title.style.marginBottom = '0.25rem';
                        const productName = product.name || 'Nincs név';
                        title.textContent = productName.length > 50 ? productName.substring(0, 47) + '...' : productName;

                        const pricePara = document.createElement('p');
                        pricePara.className = 'card-text mb-1';

                        const formatPrice = (num) => {
                            const number = parseFloat(num);
                            if (isNaN(number)) return '';
                            return new Intl.NumberFormat('hu-HU').format(number);
                        };
                        const price = parseFloat(product.price);
                        const salePrice = parseFloat(product.sale_price);
                        const currency = product.currency || 'HUF';

                        if (!isNaN(salePrice) && !isNaN(price) && salePrice < price) {
                            pricePara.innerHTML = `
                                <span class="text-danger fw-bold">${formatPrice(salePrice)} ${currency}</span>
                                <s class="text-muted ms-1">${formatPrice(price)} ${currency}</s>
                                <span class="badge bg-danger ms-1">Akció!</span>`;
                        } else if (!isNaN(price)) {
                            pricePara.innerHTML = `<span class="fw-bold">${formatPrice(price)} ${currency}</span>`;
                        } else {
                            pricePara.innerHTML = `<span class="text-muted">Ár nem elérhető</span>`;
                        }

                        const relevanceSection = document.createElement('div');
                        relevanceSection.className = 'relevance-section mt-1 mb-2';

                        const scoreSpan = document.createElement('span');
                        scoreSpan.className = 'text-muted small relevance-score';
                        const displayScore = Math.min(MAX_RELEVANCE_SCORE, score).toFixed(1);
                        scoreSpan.textContent = `Relevancia: ${displayScore} / 5`;

                        const progressBarContainer = document.createElement('div');
                        progressBarContainer.className = 'progress mt-1';
                        progressBarContainer.style.height = '5px';

                        const progressBar = document.createElement('div');
                        let barClass = 'bg-success';
                        if (score < MAX_RELEVANCE_SCORE * 0.66) barClass = 'bg-warning';
                        if (score < MAX_RELEVANCE_SCORE * 0.33) barClass = 'bg-danger';
                        progressBar.className = `progress-bar ${barClass}`;
                        progressBar.setAttribute('role', 'progressbar');
                        const relevancePercent = Math.min(100, Math.max(0, (score / MAX_RELEVANCE_SCORE) * 100));
                        progressBar.style.width = `${relevancePercent}%`;
                        progressBar.setAttribute('aria-valuenow', relevancePercent);
                        progressBar.setAttribute('aria-valuemin', '0');
                        progressBar.setAttribute('aria-valuemax', '100');

                        progressBarContainer.appendChild(progressBar);
                        relevanceSection.appendChild(scoreSpan);
                        relevanceSection.appendChild(progressBarContainer);

                        const linkButton = document.createElement('a');
                        linkButton.href = product.product_url || '#';
                        linkButton.target = '_blank';
                        linkButton.rel = 'noopener noreferrer';
                        linkButton.className = 'btn btn-primary btn-sm w-100';
                        linkButton.textContent = 'Megnézem';

                        cardBody.appendChild(title);
                        cardBody.appendChild(pricePara);
                        cardBody.appendChild(relevanceSection);
                        cardBody.appendChild(linkButton);
                        if (product.image_url) {
                            card.appendChild(img);
                        }
                        card.appendChild(cardBody);

                        recommendationsList.appendChild(card);
                    }
                });
            }
        }

        if (productCount === 0) {
            recommendationsList.innerHTML = '<p class="text-muted small p-2">Nem található releváns termék (>0 pont).</p>';
        }

    } else {
        recommendationsList.innerHTML = '<p class="text-muted small p-2">Nincsenek releváns ajánlatok ehhez a válaszhoz.</p>';
    }
}
