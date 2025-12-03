import './style.css';
import { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } from '@wordpress/block-editor';
import {
    PanelBody,
    SelectControl,
    ToggleControl,
    TextControl,
    RangeControl,
    Button
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useEffect } from '@wordpress/element';
export default function Edit({ attributes, setAttributes }) {
    const {
        sign = 'aries',
        language = 'en',
        suppressHeading = false,
        suppressPromotionalContent = false,
        heroImageUrl = '',
        heroImageAlt = '',
        heroImageDisplayMode = 'background',
        heroImageAlignment = 'center',
        heroImageTextWrap = 'none',
        heroImageOverlayOpacity = 50,
        heroImageOverlayColor = 'black',
        heroImageMaxWidth = '40%',
    } = attributes;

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
        className: 'ez-horoscope-block',
        style: { border: '1px solid #ddd', padding: '10px', borderRadius: '6px' },
    });

    useEffect(() => {
    if (heroImageDisplayMode !== "background" || !heroImageUrl) return;

    const interval = setInterval(() => {
        const hero = document.querySelector(".ez-hero");
        const placeholder = document.querySelector(".ez-editor-bg-preview");
        if (!hero || !placeholder) return;

        // If already injected, skip
        if (hero.querySelector(".ez-editor-overlay")) return;

        const overlay = document.createElement("div");
        overlay.className = "ez-editor-overlay";
        overlay.style.position = "absolute";
        overlay.style.inset = "0";
        overlay.style.backgroundImage = `url(${heroImageUrl})`;
        overlay.style.backgroundSize = "cover";
        overlay.style.backgroundPosition = placeholder.dataset.overlayAlign;
        overlay.style.opacity = (placeholder.dataset.overlayOpacity ?? 50) / 100;
        overlay.style.pointerEvents = "none";
        overlay.style.zIndex = 1;
        overlay.style.mixBlendMode = "normal";

        hero.style.position = "relative";
        hero.prepend(overlay);

    }, 200);

    return () => clearInterval(interval);

}, [
    heroImageUrl,
    heroImageDisplayMode,
    heroImageAlignment,
    heroImageOverlayOpacity,
    heroImageOverlayColor,
]);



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
                        value={attributes.language || 'en'}
                        onChange={(value) => setAttributes({ language: value })}
                    />
                    <ToggleControl
                        label="Hide Horoscope Heading (H1)"
                        checked={suppressHeading}
                        onChange={(value) => setAttributes({ suppressHeading: !!value })}
                    />
                    <ToggleControl
                        label="Hide Promotional Content"
                        checked={suppressPromotionalContent}
                        onChange={(value) => setAttributes({ suppressPromotionalContent: !!value })}
                        help="Only available for premium subscribers."
                    />
                </PanelBody>

                {/* Hero Image Settings */}
                <PanelBody title="Hero Image Settings" initialOpen={false}>
                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={(media) =>
                                setAttributes({
                                    heroImageUrl: media.url,
                                    heroImageAlt: media.alt || '',
                                })
                            }
                            allowedTypes={['image']}
                            render={({ open }) => (
                                <div style={{ marginBottom: '10px' }}>
                                    {heroImageUrl ? (
                                        <>
                                            <img
                                                src={heroImageUrl}
                                                alt={heroImageAlt}
                                                style={{
                                                    maxWidth: '100%',
                                                    borderRadius: '4px',
                                                    marginBottom: '5px',
                                                }}
                                            />
                                            <Button
                                                isDestructive
                                                variant="secondary"
                                                onClick={() =>
                                                    setAttributes({
                                                        heroImageUrl: '',
                                                        heroImageAlt: '',
                                                    })
                                                }
                                            >
                                                Remove Image
                                            </Button>
                                        </>
                                    ) : (
                                        <Button variant="primary" onClick={open}>
                                            Select Hero Image
                                        </Button>
                                    )}
                                </div>
                            )}
                        />
                    </MediaUploadCheck>

                    <TextControl
                        label="Alt Text"
                        value={heroImageAlt}
                        onChange={(value) => setAttributes({ heroImageAlt: value })}
                    />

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
                        label="Alignment"
                        value={heroImageAlignment}
                        options={[
                            { label: 'Center', value: 'center' },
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
                                { label: 'None', value: 'none' },
                                { label: 'Wrap Left', value: 'left' },
                                { label: 'Wrap Right', value: 'right' },
                            ]}
                            onChange={(value) => setAttributes({ heroImageTextWrap: value })}
                        />
                    )}

                    <RangeControl
                        label="Overlay Opacity (%)"
                        value={heroImageOverlayOpacity ?? 50}
                        onChange={(value) => setAttributes({ heroImageOverlayOpacity: value })}
                        min={0}
                        max={100}
                        step={5}
                        help="Adjust darkness of the overlay. 0% = transparent, 100% = black."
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
            </InspectorControls>

            <div
                {...blockProps}
                style={{ position: "relative" }}
            >

                {heroImageDisplayMode === "background" && heroImageUrl && (
    <div className="ez-editor-bg-preview"
        data-overlay-opacity={heroImageOverlayOpacity}
        data-overlay-color={heroImageOverlayColor}
        data-overlay-align={heroImageAlignment}
        style={{ display: "none" }}
    ></div>
)}


                <div style={{ position: "relative", zIndex: 2 }}>
                    <ServerSideRender
                        block="ezhoroscope/daily-horoscope"
                        attributes={attributes}
                        key={[
                            attributes.sign,
                            attributes.language,
                            attributes.heroImageUrl,
                            attributes.heroImageDisplayMode,
                            attributes.heroImageAlignment,
                            attributes.heroImageTextWrap,
                            attributes.heroImageOverlayOpacity,
                            attributes.heroImageOverlayColor,
                            attributes.heroImageMaxWidth,
                            attributes.suppressPromotionalContent
                        ].join('-')}
                    />
                </div>

            </div>

        </>
    );
}