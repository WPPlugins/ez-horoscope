/**
 * Birth chart result, shared by the public page and the block editor.
 *
 * API text is only ever inserted as text, never as HTML.
 */

const EZHP_DEFAULT_LEGEND_COLOR = '#333333';
let ezhp_resultCount = 0;

// "1990-06-15T14:30", "1990-06-15 14:30" or with seconds (native picker, flatpickr or typed).
// Returns "YYYY-MM-DDTHH:mm:ss", or '' if it is not a real date and time.
export function ezhp_normalizeDateTime(ezhp_value) {
    const ezhp_m = /^\s*(\d{4})-(\d{2})-(\d{2})[T ]+(\d{2}):(\d{2})(?::(\d{2}))?/.exec(ezhp_value || '');
    if (!ezhp_m) {
        return '';
    }
    const ezhp_text = `${ezhp_m[1]}-${ezhp_m[2]}-${ezhp_m[3]}T${ezhp_m[4]}:${ezhp_m[5]}:${ezhp_m[6] || '00'}`;
    const ezhp_date = new Date(ezhp_text + 'Z');
    return !isNaN(ezhp_date) && ezhp_date.toISOString().slice(0, 19) === ezhp_text ? ezhp_text : '';
}

// Transit time only: the visitor's local time to UTC. Never use this for the birth time.
export function ezhp_localToUtc(ezhp_value) {
    const ezhp_text = ezhp_normalizeDateTime(ezhp_value);
    return ezhp_text ? new Date(ezhp_text).toISOString().slice(0, 19) : '';
}

// The wall-clock time is formatted as UTC so the visitor's time zone cannot shift it.
export function ezhp_formatBirthDate(ezhp_local, ezhp_lang) {
    const ezhp_date = new Date(ezhp_local + 'Z');
    if (isNaN(ezhp_date)) {
        return ezhp_local;
    }
    const ezhp_options = { dateStyle: 'long', timeStyle: 'short', timeZone: 'UTC', calendar: 'gregory' };
    try {
        return new Intl.DateTimeFormat(ezhp_lang, ezhp_options).format(ezhp_date);
    } catch (e) {
        return new Intl.DateTimeFormat('en', ezhp_options).format(ezhp_date);
    }
}

function ezhp_el(ezhp_parent, ezhp_tag, ezhp_class, ezhp_text) {
    const ezhp_node = ezhp_parent.ownerDocument.createElement(ezhp_tag);
    if (ezhp_class) {
        ezhp_node.className = ezhp_class;
    }
    if (ezhp_text) {
        ezhp_node.textContent = ezhp_text;
    }
    ezhp_parent.appendChild(ezhp_node);
    return ezhp_node;
}

// Text gets its own element, so borders can follow the theme color while text does not (or the reverse).
function ezhp_cell(ezhp_row, ezhp_tag, ezhp_glyph, ezhp_text, ezhp_ltr) {
    const ezhp_node = ezhp_el(ezhp_row, ezhp_tag);
    if (ezhp_tag === 'th') {
        ezhp_node.scope = 'row';
    }
    const ezhp_inner = ezhp_el(ezhp_node, 'span', 'ezhp-chart-text');
    // The API sends letters (AC, MC) as the glyph for angles; the name already says that
    if (ezhp_glyph && !/^[A-Za-z]+$/.test(ezhp_glyph)) {
        // U+FE0E keeps phones from showing these symbols as emoji.
        const ezhp_symbol = ezhp_glyph.replace(/([\u2648-\u2653])[\uFE0E\uFE0F]?/g, '$1\uFE0E');
        ezhp_el(ezhp_inner, 'span', 'ezhp-chart-glyph', ezhp_symbol).setAttribute('aria-hidden', 'true');
        // The no-break space keeps the symbol beside the first word; the wbr lets narrow screens break there
        ezhp_inner.appendChild(ezhp_inner.ownerDocument.createTextNode('\u00A0'));
        ezhp_el(ezhp_inner, 'wbr');
    }
    const ezhp_value = ezhp_el(ezhp_inner, 'bdi', '', ezhp_text);
    if (ezhp_ltr) {
        ezhp_value.dir = 'ltr';
    }
    return ezhp_inner;
}

function ezhp_table(ezhp_parent, ezhp_class, ezhp_title) {
    const ezhp_node = ezhp_el(ezhp_parent, 'table', 'ezhp-chart-table ' + ezhp_class);
    ezhp_el(ezhp_el(ezhp_node, 'caption'), 'span', 'ezhp-chart-text', ezhp_title);
    return ezhp_el(ezhp_node, 'tbody');
}

function ezhp_renderTables(ezhp_panel, ezhp_tables) {
    const ezhp_section = ezhp_el(ezhp_panel, 'section', 'ezhp-chart-tables');
    const ezhp_title = ezhp_el(ezhp_section, 'div', 'ezhp-chart-title ezhp-chart-text', ezhp_tables.title);
    ezhp_title.id = 'ezhp-chart-title-' + (++ezhp_resultCount);
    ezhp_section.setAttribute('aria-labelledby', ezhp_title.id);

    const ezhp_columns = ezhp_el(ezhp_section, 'div', 'ezhp-chart-columns');

    const ezhp_planets = ezhp_table(ezhp_columns, 'ezhp-chart-planets', ezhp_tables.planets.title);
    ezhp_tables.planets.rows.forEach((ezhp_item) => {
        const ezhp_row = ezhp_el(ezhp_planets, 'tr');
        ezhp_cell(ezhp_row, 'th', ezhp_item.glyph, ezhp_item.name);
        ezhp_cell(ezhp_row, 'td', ezhp_item.signGlyph, ezhp_item.sign);
        const ezhp_degree = ezhp_cell(ezhp_row, 'td', '', ezhp_item.degree, true);
        if (ezhp_item.retrograde) {
            ezhp_el(ezhp_degree, 'span', 'ezhp-chart-retrograde', ' \u211E').setAttribute('aria-hidden', 'true');
            ezhp_el(ezhp_degree, 'span', 'ezhp-chart-sr', ' (R)');
        }
    });

    const ezhp_system = ezhp_tables.houses.system ? ` (${ezhp_tables.houses.system})` : '';
    const ezhp_houses = ezhp_table(ezhp_columns, 'ezhp-chart-houses', ezhp_tables.houses.title + ezhp_system);
    ezhp_tables.houses.rows.forEach((ezhp_item) => {
        const ezhp_row = ezhp_el(ezhp_houses, 'tr', ezhp_item.isAngle ? 'ezhp-chart-angle' : '');
        ezhp_cell(ezhp_row, 'th', '', ezhp_item.label);
        ezhp_cell(ezhp_row, 'td', ezhp_item.signGlyph, ezhp_item.sign);
        ezhp_cell(ezhp_row, 'td', '', ezhp_item.degree, true);
    });

    const ezhp_aspects = ezhp_table(ezhp_section, 'ezhp-chart-aspects', ezhp_tables.aspects.title);
    ezhp_tables.aspects.rows.forEach((ezhp_item) => {
        const ezhp_row = ezhp_el(ezhp_aspects, 'tr');
        ezhp_cell(ezhp_row, 'th', ezhp_item.p1Glyph, ezhp_item.p1);
        ezhp_cell(ezhp_row, 'td', ezhp_item.glyph, ezhp_item.aspect);
        ezhp_cell(ezhp_row, 'td', ezhp_item.p2Glyph, ezhp_item.p2);
        ezhp_cell(ezhp_row, 'td', '', ezhp_item.orb, true);
    });
    if (!ezhp_tables.aspects.rows.length) {
        ezhp_cell(ezhp_el(ezhp_aspects, 'tr'), 'td', '', ezhp_tables.aspects.none);
    }
}

export function ezhp_showMessage(ezhp_container, ezhp_class, ezhp_text) {
    ezhp_container.textContent = '';
    ezhp_el(ezhp_container, 'div', ezhp_class, ezhp_text)
        .setAttribute('role', ezhp_class === 'ezhp-error' ? 'alert' : 'status');
}

/**
 * Draw the chart, then announce it so add-on scripts can extend the result.
 *
 * @param {HTMLElement} ezhp_container Element to fill.
 * @param {Object}      ezhp_data      Sanitized response from the birth-chart endpoint.
 * @param {Object}      ezhp_context   payload (the exact request), showTables, attributes (editor only).
 */
export function ezhp_renderResult(ezhp_container, ezhp_data, ezhp_context) {
    const ezhp_style = ezhp_context.payload.styleSettings;
    const ezhp_transparent = ezhp_style.transparentBackground;
    // On a transparent background an unchanged default color would be unreadable
    // on dark themes, so the theme's text color is used instead.
    const ezhp_followTheme = (ezhp_color) =>
        !ezhp_color || (ezhp_transparent && ezhp_color.toLowerCase() === EZHP_DEFAULT_LEGEND_COLOR);

    ezhp_container.textContent = '';
    const ezhp_result = ezhp_el(ezhp_container, 'div', 'ezhp-chart-result');
    ezhp_result.dir = ezhp_data.direction;
    ezhp_result.lang = ezhp_data.language;

    const ezhp_panel = ezhp_el(ezhp_result, 'div', 'ezhp-chart-panel');
    if (!ezhp_transparent && ezhp_style.backgroundColor) {
        ezhp_panel.style.setProperty('--ezhp-chart-background', ezhp_style.backgroundColor);
    }
    if (!ezhp_followTheme(ezhp_style.legendFontColor)) {
        ezhp_panel.style.setProperty('--ezhp-chart-text', ezhp_style.legendFontColor);
    }
    if (!ezhp_followTheme(ezhp_style.legendBorderColor)) {
        ezhp_panel.style.setProperty('--ezhp-chart-border', ezhp_style.legendBorderColor);
    }

    const ezhp_image = ezhp_el(ezhp_panel, 'img', 'ezhp-chart-image');
    ezhp_image.width = ezhp_data.imageWidth;
    ezhp_image.height = ezhp_data.imageHeight;
    ezhp_image.alt = [ezhp_data.tables.title, ezhp_data.place.name].filter(Boolean).join(' – ');
    ezhp_image.src = ezhp_data.image;

    const ezhp_place = ezhp_el(ezhp_panel, 'p', 'ezhp-chart-place ezhp-chart-text');
    [
        ezhp_data.place.name,
        ezhp_data.birth.local && ezhp_formatBirthDate(ezhp_data.birth.local, ezhp_data.language),
        ezhp_data.birth.utcOffset && 'UTC' + ezhp_data.birth.utcOffset
    ].filter(Boolean).forEach((ezhp_text, ezhp_index) => {
        if (ezhp_index) {
            ezhp_place.appendChild(ezhp_place.ownerDocument.createTextNode(' · '));
        }
        ezhp_el(ezhp_place, 'bdi', '', ezhp_text);
    });

    if (ezhp_context.showTables) {
        ezhp_renderTables(ezhp_panel, ezhp_data.tables);
    }

    document.dispatchEvent(new CustomEvent('ezhp:birth-chart-rendered', {
        detail: { ...ezhp_context, container: ezhp_result }
    }));
}
