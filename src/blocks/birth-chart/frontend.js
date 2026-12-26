import { ezhp_t, ezhp_getHouseSystemName } from './i18n.js';
import { ezhp_localToUtc, ezhp_normalizeDateTime, ezhp_renderResult, ezhp_showMessage } from './result.js';

// Flatpickr locale mapping
const ezhp_flatpickrLocales = {
    en: 'default',
    fr: 'fr',
    it: 'it',
    de: 'de',
    es: 'es',
    pt: 'pt',
    ru: 'ru',
    ja: 'ja',
    zh: 'zh',
    ko: 'ko',
    ar: 'ar',
    hi: 'hi',
    tr: 'tr',
    pl: 'pl',
    nl: 'nl',
    sv: 'sv',
    uk: 'uk',
    cs: 'cs',
    el: 'gr',
    bg: 'bg',
    ro: 'ro',
    hu: 'hu',
    fi: 'fi',
    da: 'da',
    nb: 'no',
    th: 'th',
    id: 'id',
    ms: 'ms',
    bn: 'bn',
    fa: 'fa',
    he: 'he',
    et: 'et',
    lt: 'lt',
    lv: 'lv',
    sk: 'sk',
    sl: 'sl',
    ca: 'cat',
    sq: 'sq',
    az: 'az',
    ga: 'ga',
    eo: 'eo',
    tl: 'default'
};

// Track if flatpickr assets are loading/loaded
let ezhp_flatpickrLoading = false;
let ezhp_flatpickrLoaded = false;
let ezhp_flatpickrCallbacks = [];

// Load flatpickr CSS
function ezhp_loadFlatpickrCSS() {
    if (!document.querySelector('link[href*="flatpickr"]')) {
        const ezhp_link = document.createElement('link');
        ezhp_link.rel = 'stylesheet';
        ezhp_link.href = 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css';
        document.head.appendChild(ezhp_link);
    }
}

// Load flatpickr JS and locale (with callback queue)
function ezhp_loadFlatpickr(ezhp_locale, ezhp_callback) {
    // Already loaded
    if (ezhp_flatpickrLoaded && window.flatpickr) {
        ezhp_loadFlatpickrLocale(ezhp_locale, ezhp_callback);
        return;
    }

    // Add to callback queue
    ezhp_flatpickrCallbacks.push({ locale: ezhp_locale, callback: ezhp_callback });

    // Already loading, just wait
    if (ezhp_flatpickrLoading) {
        return;
    }

    ezhp_flatpickrLoading = true;

    const ezhp_script = document.createElement('script');
    ezhp_script.src = 'https://cdn.jsdelivr.net/npm/flatpickr';
    ezhp_script.onload = () => {
        ezhp_flatpickrLoaded = true;
        // Process all queued callbacks
        ezhp_flatpickrCallbacks.forEach(item => {
            ezhp_loadFlatpickrLocale(item.locale, item.callback);
        });
        ezhp_flatpickrCallbacks = [];
    };
    ezhp_script.onerror = () => {
        // Flatpickr failed to load - callbacks won't be called, native input remains
        ezhp_flatpickrLoading = false;
        ezhp_flatpickrCallbacks = [];
    };
    document.head.appendChild(ezhp_script);
}

// Load locale file separately
function ezhp_loadFlatpickrLocale(ezhp_locale, ezhp_callback) {
    if (!ezhp_locale || ezhp_locale === 'default') {
        ezhp_callback();
        return;
    }

    // Check if locale already loaded
    if (window.flatpickr.l10ns && window.flatpickr.l10ns[ezhp_locale]) {
        ezhp_callback();
        return;
    }

    const ezhp_localeScript = document.createElement('script');
    ezhp_localeScript.src = `https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/${ezhp_locale}.js`;
    ezhp_localeScript.onload = ezhp_callback;
    ezhp_localeScript.onerror = ezhp_callback; // Still init even if locale fails
    document.head.appendChild(ezhp_localeScript);
}

window.addEventListener('load', ezhp_bindBirthChartBlocks);

function ezhp_bindBirthChartBlocks() {

    const ezhp_blocks = document.querySelectorAll('.birth-chart-block');

    if (ezhp_blocks.length === 0) {
        return;
    }

    // Load flatpickr CSS (non-blocking)
    ezhp_loadFlatpickrCSS();

    ezhp_blocks.forEach(ezhp_block => {

        // Never set up the same block twice, or one click would send two requests
        if (ezhp_block.dataset.ezhpReady) {
            return;
        }
        ezhp_block.dataset.ezhpReady = 'true';

        const ezhp_lang = ezhp_block.dataset.ezhpLang || 'en';
        const ezhp_flatpickrLocale = ezhp_flatpickrLocales[ezhp_lang] || 'default';

        // Translate static UI
        const ezhp_labels = ezhp_block.querySelectorAll('.ezhp-label');
        if (ezhp_labels[0]) {
            ezhp_labels[0].textContent = ezhp_t(ezhp_lang, 'enterLocation');
        }
        if (ezhp_labels[1]) {
            ezhp_labels[1].textContent = ezhp_t(ezhp_lang, 'enterBirthDateTime');
        }

        const ezhp_btn = ezhp_block.querySelector('.ezhp-fetch-button');
        if (ezhp_btn) {
            ezhp_btn.textContent = ezhp_t(ezhp_lang, 'generateChart');
        }

        // Translate house system label and dropdown options
        const ezhp_houseSystemLabel = ezhp_block.querySelector('.ezhp-house-system-label');
        if (ezhp_houseSystemLabel) {
            ezhp_houseSystemLabel.textContent = ezhp_t(ezhp_lang, 'selectHouseSystem');
        }

        // Translate transit controls
        const ezhp_transitLabel = ezhp_block.querySelector('.ezhp-transit-label');
        if (ezhp_transitLabel) {
            const ezhp_transitCheckbox = ezhp_transitLabel.querySelector('.ezhp-transit-checkbox');
            if (ezhp_transitCheckbox) {
                ezhp_transitLabel.innerHTML = '';
                ezhp_transitLabel.appendChild(ezhp_transitCheckbox);
                ezhp_transitLabel.appendChild(document.createTextNode(' ' + ezhp_t(ezhp_lang, 'showTransits')));
            }
        }

        const ezhp_transitDatetimeLabel = ezhp_block.querySelector('.ezhp-transit-datetime-row .ezhp-label');
        if (ezhp_transitDatetimeLabel) {
            ezhp_transitDatetimeLabel.textContent = ezhp_t(ezhp_lang, 'transitDateTime');
        }

        // Initialize transit checkbox from data attribute
        const ezhp_transitCheckbox = ezhp_block.querySelector('.ezhp-transit-checkbox');
        if (ezhp_transitCheckbox) {
            const ezhp_includeTransits = ezhp_block.dataset.includeTransits !== 'false';
            ezhp_transitCheckbox.checked = ezhp_includeTransits;
        }

        // Initialize transit datetime input
        // Initialize transit datetime input (default to current local datetime)
        const ezhp_transitDatetimeInput = ezhp_block.querySelector('.ezhp-transit-datetime-input');
        if (ezhp_transitDatetimeInput) {
            const ezhp_transitDateTime = ezhp_block.dataset.transitDateTime || '';
            if (ezhp_transitDateTime) {
                ezhp_transitDatetimeInput.value = ezhp_transitDateTime;
            } else {
                // Set to current local datetime
                const ezhp_now = new Date();
                const ezhp_localIso = new Date(ezhp_now.getTime() - ezhp_now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                ezhp_transitDatetimeInput.value = ezhp_localIso;
            }
        }

        const ezhp_houseSystemSelect = ezhp_block.querySelector('.ezhp-house-system-select');
        if (ezhp_houseSystemSelect) {
            // Translate each option
            const ezhp_options = ezhp_houseSystemSelect.querySelectorAll('option');
            ezhp_options.forEach((ezhp_option) => {
                const ezhp_value = ezhp_option.value;
                ezhp_option.textContent = ezhp_getHouseSystemName(ezhp_lang, ezhp_value);
            });

            // Set initial value from data attribute
            const ezhp_initialHouseSystem = ezhp_block.dataset.houseSystem || 'placidus';
            ezhp_houseSystemSelect.value = ezhp_initialHouseSystem;
        }

        const ezhp_locationInput = ezhp_block.querySelector('.ezhp-location-input');
        const ezhp_datetimeInput = ezhp_block.querySelector('.ezhp-datetime-input');
        const ezhp_button = ezhp_block.querySelector('.ezhp-fetch-button');
        const ezhp_resultContainer = ezhp_block.querySelector('.birth-chart-result');

        if (!ezhp_locationInput || !ezhp_datetimeInput || !ezhp_button || !ezhp_resultContainer) {
            return;
        }

        // Try to enhance with flatpickr (non-blocking, native input works as fallback)
        if (ezhp_lang !== 'en') {
            ezhp_loadFlatpickr(ezhp_flatpickrLocale, () => {
                if (window.flatpickr && ezhp_datetimeInput) {
                    try {
                        const ezhp_fpConfig = {
                            enableTime: true,
                            dateFormat: 'Y-m-d\\TH:i',
                            time_24hr: true,
                            allowInput: true
                        };

                        // Set locale if available
                        if (ezhp_flatpickrLocale !== 'default' && window.flatpickr.l10ns && window.flatpickr.l10ns[ezhp_flatpickrLocale]) {
                            ezhp_fpConfig.locale = ezhp_flatpickrLocale;
                        }

                        window.flatpickr(ezhp_datetimeInput, ezhp_fpConfig);
                    } catch (e) {
                        // Flatpickr init failed, native input still works
                    }
                }
            });
        }

        ezhp_button.addEventListener('click', async () => {

            const ezhp_location = ezhp_locationInput.value.trim();
            const ezhp_datetime = ezhp_normalizeDateTime(ezhp_datetimeInput.value);

            if (!ezhp_location || !ezhp_datetime) {
                ezhp_showMessage(ezhp_resultContainer, 'ezhp-error', ezhp_t(ezhp_lang, 'pleaseEnterDetails'));
                return;
            }

            ezhp_button.disabled = true;
            ezhp_showMessage(ezhp_resultContainer, 'ezhp-loading', ezhp_t(ezhp_lang, 'loading'));

            // Build style settings from data attributes
            const ezhp_isTransparent = ezhp_block.dataset.transparentBackground === 'true';
            const ezhp_styleSettings = {
                backgroundColor: ezhp_isTransparent ? 'transparent' : ezhp_block.dataset.backgroundColor,
                transparentBackground: ezhp_isTransparent,
                circleColor: ezhp_block.dataset.circleColor,
                pointsColor: ezhp_block.dataset.pointsColor,
                signsColor: ezhp_block.dataset.signsColor,
                cuspsColor: ezhp_block.dataset.cuspsColor,
                lineColor: ezhp_block.dataset.lineColor,
                axisFontColor: ezhp_block.dataset.axisFontColor,
                legendFontColor: ezhp_block.dataset.legendFontColor,
                legendBorderColor: ezhp_block.dataset.legendBorderColor,
                colorAries: ezhp_block.dataset.colorAries,
                colorTaurus: ezhp_block.dataset.colorTaurus,
                colorGemini: ezhp_block.dataset.colorGemini,
                colorCancer: ezhp_block.dataset.colorCancer,
                colorLeo: ezhp_block.dataset.colorLeo,
                colorVirgo: ezhp_block.dataset.colorVirgo,
                colorLibra: ezhp_block.dataset.colorLibra,
                colorScorpio: ezhp_block.dataset.colorScorpio,
                colorSagittarius: ezhp_block.dataset.colorSagittarius,
                colorCapricorn: ezhp_block.dataset.colorCapricorn,
                colorAquarius: ezhp_block.dataset.colorAquarius,
                colorPisces: ezhp_block.dataset.colorPisces,
                aspectColors: {
                    Conjunction: ezhp_block.dataset.aspectColorConjunction,
                    Opposition: ezhp_block.dataset.aspectColorOpposition,
                    Trine: ezhp_block.dataset.aspectColorTrine,
                    Square: ezhp_block.dataset.aspectColorSquare,
                    Sextile: ezhp_block.dataset.aspectColorSextile,
                    Quincunx: ezhp_block.dataset.aspectColorQuincunx
                },
                aspectConfigs: {
                    Conjunction: {
                        color: ezhp_block.dataset.aspectColorConjunction,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitConjunction)
                    },
                    Opposition: {
                        color: ezhp_block.dataset.aspectColorOpposition,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitOpposition)
                    },
                    Trine: {
                        color: ezhp_block.dataset.aspectColorTrine,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitTrine)
                    },
                    Square: {
                        color: ezhp_block.dataset.aspectColorSquare,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitSquare)
                    },
                    Sextile: {
                        color: ezhp_block.dataset.aspectColorSextile,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitSextile)
                    },
                    Quincunx: {
                        color: ezhp_block.dataset.aspectColorQuincunx,
                        orbit: parseFloat(ezhp_block.dataset.aspectOrbitQuincunx)
                    }
                },
                symbolScale: parseFloat(ezhp_block.dataset.symbolScale),
                pointsTextSize: parseInt(ezhp_block.dataset.pointsTextSize, 10),
                pointsStroke: parseFloat(ezhp_block.dataset.pointsStroke),
                signsStroke: parseFloat(ezhp_block.dataset.signsStroke),
                circleStrong: parseFloat(ezhp_block.dataset.circleStroke),
                cuspsStroke: parseFloat(ezhp_block.dataset.cuspsStroke),
                axisStroke: parseFloat(ezhp_block.dataset.axisStroke),
                margin: parseInt(ezhp_block.dataset.margin, 10),
                padding: parseInt(ezhp_block.dataset.padding, 10),
                collisionRadius: parseInt(ezhp_block.dataset.collisionRadius, 10),
                indoorCircleRadiusRatio: parseFloat(ezhp_block.dataset.indoorCircleRadiusRatio),
                innerCircleRadiusRatio: parseFloat(ezhp_block.dataset.innerCircleRadiusRatio),
                rulerRadius: parseFloat(ezhp_block.dataset.rulerRadius),
                shiftInDegrees: parseInt(ezhp_block.dataset.shiftInDegrees, 10),
                strokeOnly: ezhp_block.dataset.strokeOnly === 'true',
                addClickArea: ezhp_block.dataset.addClickArea === 'true',
                showDignitiesText: ezhp_block.dataset.showDignitiesText === 'true',
                debug: ezhp_block.dataset.debug === 'true'
            };

            try {
                const ezhp_houseSystemValue = ezhp_block.querySelector('.ezhp-house-system-select')?.value || ezhp_block.dataset.houseSystem || 'placidus';
                
                // Get transit values
                const ezhp_transitCheckboxEl = ezhp_block.querySelector('.ezhp-transit-checkbox');
                const ezhp_transitDatetimeEl = ezhp_block.querySelector('.ezhp-transit-datetime-input');
                const ezhp_includeTransits = ezhp_transitCheckboxEl ? ezhp_transitCheckboxEl.checked : true;
                // The form shows the visitor's local time, but the API reads UTC
                const ezhp_transitDateTime = ezhp_localToUtc(ezhp_transitDatetimeEl ? ezhp_transitDatetimeEl.value : '');

                const ezhp_payload = {
                    location: ezhp_location,
                    birthDateTimeLocal: ezhp_datetime,
                    language: ezhp_lang,
                    houseSystem: ezhp_houseSystemValue,
                    includeTransits: ezhp_includeTransits,
                    styleSettings: ezhp_styleSettings
                };
                
                // Only include transitDateTime if provided
                if (ezhp_transitDateTime) {
                    ezhp_payload.transitDateTime = ezhp_transitDateTime;
                }

                const ezhp_url = new URL(ezhp_block.dataset.restUrl || '/wp-json/ezhp/v1/birth-chart', window.location.href);
                ezhp_url.searchParams.set('_', Date.now());

                const ezhp_response = await fetch(ezhp_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Cache-Control': 'no-cache'
                    },
                    body: JSON.stringify(ezhp_payload)
                });

                const ezhp_data = await ezhp_response.json();

                if (ezhp_data.image) {
                    ezhp_renderResult(ezhp_resultContainer, ezhp_data, {
                        payload: ezhp_payload,
                        showTables: ezhp_block.dataset.showTables !== 'false'
                    });
                } else {
                    ezhp_showMessage(ezhp_resultContainer, 'ezhp-error', ezhp_data.error || ezhp_t(ezhp_lang, 'errorLoading'));
                }

            } catch (ezhp_err) {
                ezhp_showMessage(ezhp_resultContainer, 'ezhp-error', ezhp_t(ezhp_lang, 'errorLoading'));
            }

            ezhp_button.disabled = false;
        });
    });
}