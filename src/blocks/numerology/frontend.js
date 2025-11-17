window.addEventListener('load', ezhp_bindNumerologyBlocks);

function ezhp_bindNumerologyBlocks() {

    const blocks = document.querySelectorAll('.numerology-block');

    blocks.forEach(block => {

        const nameInput = block.querySelector('.ezhp-name-input');
        const dateInput = block.querySelector('.ezhp-date-input');
        const button = block.querySelector('.ezhp-fetch-button');
        const resultContainer = block.querySelector('.numerology-result');

        if (!nameInput || !dateInput || !button || !resultContainer) return;

        button.addEventListener('click', async () => {

            const fullName = nameInput.value.trim();
            const birthDate = dateInput.value;
            const lang = block.dataset.ezhpLang || 'en';

            if (!fullName || !birthDate) {
                resultContainer.innerHTML = '<div>Please enter your full name and birthdate.</div>';
                return;
            }

            resultContainer.innerHTML = '<div>Loading…</div>';

            try {
                const url = `/wp-json/ezhp/v1/numerology?fullName=${encodeURIComponent(fullName)}&birthDate=${encodeURIComponent(birthDate)}&language=${encodeURIComponent(lang)}`;
                console.log("Numerology API URL:", url);
                const res = await fetch(url);
                console.log("Response:", res);
                const data = await res.json();
                console.log("JSON Returned:", data);

                if (!data.html) {
                    resultContainer.innerHTML = '<div>No numerology report found.</div>';
                    return;
                }

                let html = data.html;
                console.log("HTML received:", html);

                // Parse returned HTML
                if (!html) console.error("HTML IS EMPTY — this is the cause!");
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                let section =
    doc.querySelector('section.numerology-report') ||
    doc.querySelector('.numerology-report') ||
    doc.querySelector('section');

// API returned raw HTML without wrapper — create one
if (!section) {
    section = document.createElement('section');
    section.className = 'numerology-report';
    section.innerHTML = html;
}

                const bodyHtml = section.innerHTML;

                // HERO TITLE — OPTION D
                const heroTitle = `
                    <h2 class="numerology-title">
                        Numerology Report for ${fullName} (${birthDate})
                    </h2>
                `;

                const hideHeading = block.dataset.hideHeading === "1";

                let heroPieces = [];
                if (!hideHeading) heroPieces.push(heroTitle);

                /* -----------------------------------------------
                   BUILD HERO WRAPPER (same logic as horoscope)
                ------------------------------------------------- */
                const mode = 'inline';
                const heroUrl = block.dataset.heroUrl || '';
                const heroAlt = block.dataset.heroAlt || '';

                let heroHTML = `
                    <section class="ez-hero">
                        <div class="ez-hero-content">
                            <div class="ez-hero-text">
                                ${heroPieces.join("")}
                            </div>
                        </div>
                    </section>
                `;

                /* INLINE MODE */
                if (mode === 'inline' && heroUrl) {

                    const wrap = block.dataset.heroWrap || 'none';
                    const maxWidth = block.dataset.heroMaxWidth || '40%';

                    const floatCSS =
                        wrap === 'left' ? 'float:left;margin:0 1rem 1rem 0;' :
                            wrap === 'right' ? 'float:right;margin:0 0 1rem 1rem;' :
                                'display:block;margin:0 auto 1rem auto;';

                    const inlineImg = `
                        <div class="ez-daily-inline-image" style="max-width:${maxWidth};position:relative;">
                            <img src="${heroUrl}" alt="${heroAlt}" style="${floatCSS}border-radius:8px;max-width:100%;">
                        </div>
                    `;

                    heroHTML = heroHTML.replace(
                        '<div class="ez-hero-text">',
                        `<div class="ez-hero-text">${inlineImg}`
                    );
                }

                /* BACKGROUND MODE */
                if (mode === 'background' && heroUrl) {

                    const align = block.dataset.heroAlign || 'center';

                    heroHTML = heroHTML.replace(
                        '<section class="ez-hero">',
                        `<section class="ez-hero" style="background-image:url('${heroUrl}');background-size:cover;background-repeat:no-repeat;background-position:${align};min-height:300px;position:relative;display:flex;flex-direction:column;">`
                    );

                    const opacity = parseFloat(block.dataset.heroOpacity || 50) / 100;
                    const color = (block.dataset.heroColor === 'white') ? '255,255,255' : '0,0,0';

                    const overlay = `
                        <div class="ez-hero-overlay" style="position:absolute;inset:0;background-color:rgba(${color},${opacity});pointer-events:none;border-radius:0;"></div>
                    `;

                    heroHTML = heroHTML.replace(
                        '<div class="ez-hero-content">',
                        overlay + '<div class="ez-hero-content">'
                    );
                }

                /* FINAL OUTPUT */
                resultContainer.innerHTML = `
                    ${heroHTML}
                    ${bodyHtml}
                `;

            } catch (err) {
                resultContainer.innerHTML = '<div>Error loading numerology report.</div>';
            }

        });
    });
}
