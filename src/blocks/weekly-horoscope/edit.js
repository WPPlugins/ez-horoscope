import './style.css';
import {
    InspectorControls,
    MediaUpload,
    MediaUploadCheck,
    useBlockProps
} from '@wordpress/block-editor';
import {
    PanelBody,
    SelectControl,
    ToggleControl,
    TextControl,
    RangeControl,
    Button,
    ButtonGroup
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

// RTL language codes
const RTL_LANGUAGES = [
    'ar', 'he', 'fa', 'ur', 'ps', 'sd', 'yi', 'ku', 'dv', 'ug',
    'arc', 'azb', 'ckb', 'mzn', 'pnb', 'ks', 'glk', 'bal', 'bqi',
    'luz', 'gbz', 'khw', 'lrc', 'prd', 'sdh', 'skr'
];

// Check if language code is RTL
const isRtlLanguage = (lang) => {
    if (!lang) return false;
    const baseLang = lang.toLowerCase().split('-')[0];
    return RTL_LANGUAGES.includes(baseLang);
};

// Get default images URL from localized script data
const getDefaultImagesUrl = () => {
    if (typeof ezWeeklyHoroscopeData !== 'undefined' && ezWeeklyHoroscopeData.defaultImagesUrl) {
        return ezWeeklyHoroscopeData.defaultImagesUrl;
    }
    return '';
};

// Map of section keys to default image filenames
const DEFAULT_IMAGE_FILES = {
    weekAheadImageUrl: 'stars.jpg',
    sundayImageUrl: 'sun.jpg',
    mondayImageUrl: 'moon.jpg',
    tuesdayImageUrl: 'mars.jpg',
    wednesdayImageUrl: 'mercury.jpg',
    thursdayImageUrl: 'jupiter.jpg',
    fridayImageUrl: 'venus.jpg',
    saturdayImageUrl: 'saturn.jpg',
    summaryImageUrl: 'cosmos.jpg',
};

// Get the default image URL for a given key
const getDefaultImageUrl = (key) => {
    const baseUrl = getDefaultImagesUrl();
    const filename = DEFAULT_IMAGE_FILES[key];
    if (baseUrl && filename) {
        return baseUrl + filename;
    }
    return '';
};

// Reusable component for daily image upload - now shows default images
const DailyImageUpload = ({ label, imageUrl, imageKey, onSelect, onRemove }) => {
    const defaultImageUrl = getDefaultImageUrl(imageKey);
    const isUsingDefault = !imageUrl && defaultImageUrl;
    const displayUrl = imageUrl || defaultImageUrl;

    return (
        <div style={{ marginBottom: '15px', paddingBottom: '15px', borderBottom: '1px solid #e0e0e0' }}>
            <p style={{ fontWeight: '600', marginBottom: '8px' }}>
                {label}
                {isUsingDefault && (
                    <span style={{ 
                        fontWeight: '400', 
                        fontSize: '11px', 
                        color: '#757575',
                        marginLeft: '8px',
                        backgroundColor: '#f0f0f0',
                        padding: '2px 6px',
                        borderRadius: '3px'
                    }}>
                        Default
                    </span>
                )}
            </p>
            <MediaUploadCheck>
                <MediaUpload
                    onSelect={onSelect}
                    allowedTypes={['image']}
                    render={({ open }) => (
                        <div>
                            {displayUrl ? (
                                <>
                                    <img
                                        src={displayUrl}
                                        alt={label}
                                        style={{
                                            maxWidth: '100%',
                                            maxHeight: '80px',
                                            objectFit: 'cover',
                                            borderRadius: '4px',
                                            marginBottom: '5px',
                                            display: 'block',
                                            opacity: isUsingDefault ? 0.8 : 1,
                                            border: isUsingDefault ? '2px dashed #ccc' : 'none',
                                        }}
                                    />
                                    <div style={{ display: 'flex', gap: '5px' }}>
                                        <Button variant="secondary" onClick={open} size="small">
                                            {isUsingDefault ? 'Replace Default' : 'Replace'}
                                        </Button>
                                        {!isUsingDefault && (
                                            <Button isDestructive variant="secondary" onClick={onRemove} size="small">
                                                Use Default
                                            </Button>
                                        )}
                                    </div>
                                </>
                            ) : (
                                <Button variant="secondary" onClick={open} size="small">
                                    Select Image
                                </Button>
                            )}
                        </div>
                    )}
                />
            </MediaUploadCheck>
        </div>
    );
};

export default function Edit({ attributes, setAttributes }) {
    const {
        sign = 'aries',
        language = 'en',
        suppressHeading = false,
        columnLayout = 1,
        heroImageUrl = '',
        heroImageAlt = '',
        heroImageDisplayMode = 'inline',
        heroImageAlignment = 'center',
        heroImageTextWrap = 'none',
        heroImageOverlayOpacity = 50,
        heroImageOverlayColor = 'black',
        heroImageMaxWidth = '40%',
        // Daily background images
        weekAheadImageUrl = '',
        sundayImageUrl = '',
        mondayImageUrl = '',
        tuesdayImageUrl = '',
        wednesdayImageUrl = '',
        thursdayImageUrl = '',
        fridayImageUrl = '',
        saturdayImageUrl = '',
        summaryImageUrl = '',
        // Shared daily image controls - NEW DEFAULTS
        dailyImageDisplayMode = 'inline',
        dailyImageAlignment = 'center',
        dailyImageTextWrap = 'left',
        dailyImageMaxWidth = '40%',
        dailyImageOverlayOpacity = 40,
        dailyImageOverlayColor = 'black',
    } = attributes;

    const isRtl = isRtlLanguage(language);

    const signs = [
        { label: 'Aries', value: 'aries' },
        { label: 'Taurus', value: 'taurus' },
        { label: 'Gemini', value: 'gemini' },
        { label: 'Cancer', value: 'cancer' },
        { label: 'Leo', value: 'leo' },
        { label: 'Virgo', value: 'virgo' },
        { label: 'Libra', value: 'libra' },
        { label: 'Scorpio', value: 'scorpio' },
        { label: 'Sagittarius', value: 'sagittarius' },
        { label: 'Capricorn', value: 'capricorn' },
        { label: 'Aquarius', value: 'aquarius' },
        { label: 'Pisces', value: 'pisces' },
    ];

    const blockProps = useBlockProps({
        className: `ez-horoscope-block${isRtl ? ' ez-horoscope-rtl' : ''}`,
        style: { border: '1px solid #ddd', padding: '10px', borderRadius: '6px' },
        dir: isRtl ? 'rtl' : undefined,
    });

    // Daily image configuration
    const dailyImages = [
        { key: 'weekAheadImageUrl', label: 'Week Ahead', value: weekAheadImageUrl },
        { key: 'sundayImageUrl', label: 'Sunday', value: sundayImageUrl },
        { key: 'mondayImageUrl', label: 'Monday', value: mondayImageUrl },
        { key: 'tuesdayImageUrl', label: 'Tuesday', value: tuesdayImageUrl },
        { key: 'wednesdayImageUrl', label: 'Wednesday', value: wednesdayImageUrl },
        { key: 'thursdayImageUrl', label: 'Thursday', value: thursdayImageUrl },
        { key: 'fridayImageUrl', label: 'Friday', value: fridayImageUrl },
        { key: 'saturdayImageUrl', label: 'Saturday', value: saturdayImageUrl },
        { key: 'summaryImageUrl', label: 'Weekly Summary', value: summaryImageUrl },
    ];

    // Count how many daily images are customized (not using default)
    const dailyImagesCustomized = dailyImages.filter(img => img.value).length;

    return (
        <>
            <InspectorControls>
                {/* Horoscope Settings */}
                <PanelBody title="Horoscope Settings" initialOpen={true}>
                    <SelectControl
                        label="Zodiac Sign"
                        value={sign}
                        options={signs}
                        onChange={(value) => setAttributes({ sign: value })}
                    />
                    <TextControl
                        label="Language"
                        value={language}
                        onChange={(value) => setAttributes({ language: value })}
                        help={`Enter language code (e.g., en, es, fr, de, ar, he)${isRtl ? ' — RTL detected' : ''}`}
                    />
                    <ToggleControl
                        label="Hide Horoscope Heading (H1)"
                        checked={suppressHeading}
                        onChange={(value) => setAttributes({ suppressHeading: !!value })}
                    />
                </PanelBody>

                {/* Layout Settings */}
                <PanelBody title="Layout Settings" initialOpen={true}>
                    <div style={{ marginBottom: '16px' }}>
                        <p style={{ marginBottom: '8px', fontWeight: '500' }}>Column Layout</p>
                        <ButtonGroup>
                            {[1, 2, 3].map((cols) => (
                                <Button
                                    key={cols}
                                    variant={columnLayout === cols ? 'primary' : 'secondary'}
                                    onClick={() => setAttributes({ columnLayout: cols })}
                                >
                                    {cols} {cols === 1 ? 'Column' : 'Columns'}
                                </Button>
                            ))}
                        </ButtonGroup>
                    </div>
                </PanelBody>

                {/* Hero Image Settings */}
                <PanelBody title="Hero Image" initialOpen={false}>
                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={(media) => setAttributes({ 
                                heroImageUrl: media.url,
                                heroImageAlt: media.alt || ''
                            })}
                            allowedTypes={['image']}
                            render={({ open }) => (
                                <div style={{ marginBottom: '15px' }}>
                                    {heroImageUrl ? (
                                        <>
                                            <img
                                                src={heroImageUrl}
                                                alt={heroImageAlt}
                                                style={{
                                                    maxWidth: '100%',
                                                    maxHeight: '150px',
                                                    objectFit: 'cover',
                                                    borderRadius: '4px',
                                                    marginBottom: '10px',
                                                    display: 'block',
                                                }}
                                            />
                                            <div style={{ display: 'flex', gap: '8px' }}>
                                                <Button variant="secondary" onClick={open}>
                                                    Replace Image
                                                </Button>
                                                <Button
                                                    isDestructive
                                                    variant="secondary"
                                                    onClick={() => setAttributes({ 
                                                        heroImageUrl: '',
                                                        heroImageAlt: ''
                                                    })}
                                                >
                                                    Remove
                                                </Button>
                                            </div>
                                        </>
                                    ) : (
                                        <Button variant="secondary" onClick={open}>
                                            Select Hero Image
                                        </Button>
                                    )}
                                </div>
                            )}
                        />
                    </MediaUploadCheck>

                    {heroImageUrl && (
                        <>
                            <SelectControl
                                label="Display Mode"
                                value={heroImageDisplayMode}
                                options={[
                                    { label: 'Background', value: 'background' },
                                    { label: 'Inline', value: 'inline' },
                                ]}
                                onChange={(value) => setAttributes({ heroImageDisplayMode: value })}
                            />

                            <SelectControl
                                label="Image Position"
                                value={heroImageAlignment}
                                options={[
                                    { label: 'Center', value: 'center' },
                                    { label: 'Top', value: 'top' },
                                    { label: 'Bottom', value: 'bottom' },
                                    { label: 'Left', value: 'left' },
                                    { label: 'Right', value: 'right' },
                                ]}
                                onChange={(value) => setAttributes({ heroImageAlignment: value })}
                            />

                            {heroImageDisplayMode === 'inline' && (
                                <SelectControl
                                    label="Text Wrapping"
                                    value={heroImageTextWrap}
                                    options={[
                                        { label: 'None (Centered)', value: 'none' },
                                        { label: 'Wrap Left', value: 'left' },
                                        { label: 'Wrap Right', value: 'right' },
                                    ]}
                                    onChange={(value) => setAttributes({ heroImageTextWrap: value })}
                                />
                            )}
                        </>
                    )}

                    <RangeControl
                        label="Overlay Opacity (%)"
                        value={heroImageOverlayOpacity ?? 50}
                        onChange={(value) => setAttributes({ heroImageOverlayOpacity: value })}
                        min={0}
                        max={100}
                        step={5}
                        help="Adjust overlay transparency (0% transparent — 100% opaque)."
                    />

                    <SelectControl
                        label="Overlay Color"
                        value={heroImageOverlayColor}
                        options={[
                            { label: 'Black (dark)', value: 'black' },
                            { label: 'White (light)', value: 'white' },
                        ]}
                        onChange={(value) => setAttributes({ heroImageOverlayColor: value })}
                        help="Choose dark or light tint depending on your image brightness."
                    />

                    <RangeControl
                        label="Max Image Width (%)"
                        value={parseInt(heroImageMaxWidth.replace('%', '')) || 40}
                        onChange={(value) => setAttributes({ heroImageMaxWidth: value + '%' })}
                        min={10}
                        max={100}
                        step={5}
                    />
                </PanelBody>

                {/* Daily Background Images */}
                <PanelBody 
                    title={`Daily Images${dailyImagesCustomized > 0 ? ` (${dailyImagesCustomized}/9 customized)` : ''}`} 
                    initialOpen={false}
                >
                    <p style={{ marginBottom: '15px', color: '#757575', fontSize: '12px' }}>
                        Each day shows a default planet image. Select a custom image to override.
                    </p>

                    {/* Shared Controls Section */}
                    <div style={{ 
                        marginBottom: '20px', 
                        paddingBottom: '15px', 
                        borderBottom: '2px solid #007cba',
                        backgroundColor: '#f0f6fc',
                        padding: '12px',
                        borderRadius: '4px'
                    }}>
                        <p style={{ fontWeight: '600', marginBottom: '12px', color: '#007cba' }}>
                            Shared Image Settings
                        </p>
                        
                        <SelectControl
                            label="Display Mode"
                            value={dailyImageDisplayMode}
                            options={[
                                { label: 'Background', value: 'background' },
                                { label: 'Inline', value: 'inline' },
                            ]}
                            onChange={(value) => setAttributes({ dailyImageDisplayMode: value })}
                            help={dailyImageDisplayMode === 'background' 
                                ? 'Images replace the section background.' 
                                : 'Images display inline with text wrapping.'}
                        />

                        {dailyImageDisplayMode === 'background' && (
                            <SelectControl
                                label="Background Position"
                                value={dailyImageAlignment}
                                options={[
                                    { label: 'Center', value: 'center' },
                                    { label: 'Top', value: 'top' },
                                    { label: 'Bottom', value: 'bottom' },
                                    { label: 'Left', value: 'left' },
                                    { label: 'Right', value: 'right' },
                                    { label: 'Top Left', value: 'top left' },
                                    { label: 'Top Right', value: 'top right' },
                                    { label: 'Bottom Left', value: 'bottom left' },
                                    { label: 'Bottom Right', value: 'bottom right' },
                                ]}
                                onChange={(value) => setAttributes({ dailyImageAlignment: value })}
                            />
                        )}

                        {dailyImageDisplayMode === 'inline' && (
                            <>
                                <SelectControl
                                    label="Text Wrapping"
                                    value={dailyImageTextWrap}
                                    options={[
                                        { label: 'None (Centered)', value: 'none' },
                                        { label: 'Wrap Left', value: 'left' },
                                        { label: 'Wrap Right', value: 'right' },
                                    ]}
                                    onChange={(value) => setAttributes({ dailyImageTextWrap: value })}
                                    help={isRtl ? 'Note: Left/Right will be mirrored for RTL languages' : ''}
                                />

                                <RangeControl
                                    label="Max Image Width (%)"
                                    value={parseInt(dailyImageMaxWidth.replace('%', '')) || 40}
                                    onChange={(value) => setAttributes({ dailyImageMaxWidth: value + '%' })}
                                    min={10}
                                    max={100}
                                    step={5}
                                />
                            </>
                        )}

                        <RangeControl
                            label="Overlay Opacity (%)"
                            value={dailyImageOverlayOpacity ?? 40}
                            onChange={(value) => setAttributes({ dailyImageOverlayOpacity: value })}
                            min={0}
                            max={100}
                            step={5}
                            help="Darkness/lightness of the overlay (0% = no overlay)."
                        />

                        <SelectControl
                            label="Overlay Color"
                            value={dailyImageOverlayColor}
                            options={[
                                { label: 'Black (dark)', value: 'black' },
                                { label: 'White (light)', value: 'white' },
                            ]}
                            onChange={(value) => setAttributes({ dailyImageOverlayColor: value })}
                            help="Dark overlay for light images, light overlay for dark images."
                        />
                    </div>

                    {/* Individual Image Uploads */}
                    {dailyImages.map(({ key, label, value }) => (
                        <DailyImageUpload
                            key={key}
                            label={label}
                            imageUrl={value}
                            imageKey={key}
                            onSelect={(media) => setAttributes({ [key]: media.url })}
                            onRemove={() => setAttributes({ [key]: '' })}
                        />
                    ))}

                    {dailyImagesCustomized > 0 && (
                        <Button
                            isDestructive
                            variant="secondary"
                            onClick={() => {
                                const resetAttrs = {};
                                dailyImages.forEach(({ key }) => {
                                    resetAttrs[key] = '';
                                });
                                setAttributes(resetAttrs);
                            }}
                            style={{ marginTop: '10px' }}
                        >
                            Reset All to Defaults
                        </Button>
                    )}
                </PanelBody>
            </InspectorControls>

            {/* Live preview area */}
            <div {...blockProps}>
                <ServerSideRender
                    block="ezhoroscope/weekly-horoscope"
                    attributes={attributes}
                    LoadingResponsePlaceholder={() => (
                        <p style={{ textAlign: isRtl ? 'right' : 'center', opacity: 0.7 }}>
                            Loading preview…
                        </p>
                    )}
                />
            </div>
        </>
    );
}