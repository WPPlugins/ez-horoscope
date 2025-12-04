import './style.css';
import { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } from '@wordpress/block-editor';
import {
    PanelBody,
    SelectControl,
    ToggleControl,
    TextControl,
    TextareaControl,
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
        // CTA 1
        cta1Enabled = false,
        cta1Text = '',
        cta1ImageUrl = '',
        cta1ImageAlt = '',
        cta1Url = '',
        cta1LinkType = 'button',
        cta1LinkText = '',
        cta1ImageClickable = false,
        cta1ElementId = '',
        // CTA 2
        cta2Enabled = false,
        cta2Text = '',
        cta2ImageUrl = '',
        cta2ImageAlt = '',
        cta2Url = '',
        cta2LinkType = 'button',
        cta2LinkText = '',
        cta2ImageClickable = false,
        cta2ElementId = '',
        // CTA 3
        cta3Enabled = false,
        cta3Text = '',
        cta3ImageUrl = '',
        cta3ImageAlt = '',
        cta3Url = '',
        cta3LinkType = 'button',
        cta3LinkText = '',
        cta3ImageClickable = false,
        cta3ElementId = '',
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

    const linkTypeOptions = [
        { label: 'Button', value: 'button' },
        { label: 'Text Link', value: 'text' },
        { label: 'Image Only', value: 'image' },
    ];

    const blockProps = useBlockProps({
        className: 'ez-horoscope-block',
        style: { border: '1px solid #ddd', padding: '10px', borderRadius: '6px' },
    });

    const premiumNoticeStyle = {
        padding: '8px 12px',
        backgroundColor: '#e7f3ff',
        borderLeft: '4px solid #0073aa',
        margin: '0 0 12px 0',
        fontSize: '12px'
    };

    useEffect(() => {
        if (heroImageDisplayMode !== "background" || !heroImageUrl) return;

        const interval = setInterval(() => {
            const hero = document.querySelector(".ez-hero");
            const placeholder = document.querySelector(".ez-editor-bg-preview");
            if (!hero || !placeholder) return;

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

                {/* CTA 1 - After Enneagram */}
                <PanelBody title="CTA 1 - After Enneagram (Premium)" initialOpen={false}>
                    <p style={premiumNoticeStyle}>
                        Requires a premium subscription
                    </p>

                    <ToggleControl
                        label="Enable CTA"
                        checked={cta1Enabled}
                        onChange={(value) => setAttributes({ cta1Enabled: value })}
                        help="Replace the placeholder with your custom call to action."
                    />

                    {cta1Enabled && (
                        <>
                            <TextareaControl
                                label="CTA Text"
                                value={cta1Text}
                                onChange={(value) => setAttributes({ cta1Text: value })}
                                help="Introductory text for your offer (not clickable)."
                                placeholder="Discover your deeper cosmic insights today!"
                            />

                            <div style={{ marginBottom: '16px' }}>
                                <p style={{ marginBottom: '5px', fontWeight: '500' }}>CTA Image (optional)</p>
                                <MediaUploadCheck>
                                    <MediaUpload
                                        onSelect={(media) => setAttributes({
                                            cta1ImageUrl: media.url,
                                            cta1ImageAlt: media.alt || ''
                                        })}
                                        allowedTypes={['image']}
                                        render={({ open }) => (
                                            <div>
                                                {cta1ImageUrl ? (
                                                    <>
                                                        <img
                                                            src={cta1ImageUrl}
                                                            alt={cta1ImageAlt}
                                                            style={{
                                                                maxWidth: '100%',
                                                                borderRadius: '4px',
                                                                marginBottom: '8px',
                                                                display: 'block',
                                                            }}
                                                        />
                                                        <Button
                                                            isDestructive
                                                            variant="secondary"
                                                            isSmall
                                                            onClick={() => setAttributes({
                                                                cta1ImageUrl: '',
                                                                cta1ImageAlt: ''
                                                            })}
                                                        >
                                                            Remove Image
                                                        </Button>
                                                    </>
                                                ) : (
                                                    <Button variant="secondary" onClick={open}>
                                                        Select CTA Image
                                                    </Button>
                                                )}
                                            </div>
                                        )}
                                    />
                                </MediaUploadCheck>
                            </div>

                            {cta1ImageUrl && (
                                <TextControl
                                    label="Image Alt Text"
                                    value={cta1ImageAlt}
                                    onChange={(value) => setAttributes({ cta1ImageAlt: value })}
                                />
                            )}

                            <TextControl
                                label="CTA URL"
                                value={cta1Url}
                                onChange={(value) => setAttributes({ cta1Url: value })}
                                placeholder="https://example.com/affiliate-link"
                                type="url"
                            />

                            <SelectControl
                                label="Link Type"
                                value={cta1LinkType}
                                options={linkTypeOptions}
                                onChange={(value) => setAttributes({ cta1LinkType: value })}
                                help={
                                    cta1LinkType === 'button' ? 'Displays a styled button.' :
                                    cta1LinkType === 'text' ? 'Displays a text link.' :
                                    'Makes the image itself clickable (no button/text link).'
                                }
                            />

                            {(cta1LinkType === 'button' || cta1LinkType === 'text') && (
                                <TextControl
                                    label={cta1LinkType === 'button' ? 'Button Text' : 'Link Text'}
                                    value={cta1LinkText}
                                    onChange={(value) => setAttributes({ cta1LinkText: value })}
                                    placeholder={cta1LinkType === 'button' ? 'Get Your Reading Now!' : 'Click here to learn more'}
                                />
                            )}

                            {cta1ImageUrl && cta1LinkType !== 'image' && (
                                <ToggleControl
                                    label="Make Image Clickable"
                                    checked={cta1ImageClickable}
                                    onChange={(value) => setAttributes({ cta1ImageClickable: value })}
                                    help="Also wrap the image in a link."
                                />
                            )}

                            <TextControl
                                label="Element ID (for CSS)"
                                value={cta1ElementId}
                                onChange={(value) => setAttributes({ cta1ElementId: value })}
                                placeholder="cta-1-custom"
                                help="Custom ID for styling with CSS."
                            />
                        </>
                    )}
                </PanelBody>

                {/* CTA 2 - After Guidance */}
                <PanelBody title="CTA 2 - After Guidance (Premium)" initialOpen={false}>
                    <p style={premiumNoticeStyle}>
                        Requires a premium subscription
                    </p>

                    <ToggleControl
                        label="Enable CTA"
                        checked={cta2Enabled}
                        onChange={(value) => setAttributes({ cta2Enabled: value })}
                        help="Replace the placeholder with your custom call to action."
                    />

                    {cta2Enabled && (
                        <>
                            <TextareaControl
                                label="CTA Text"
                                value={cta2Text}
                                onChange={(value) => setAttributes({ cta2Text: value })}
                                help="Introductory text for your offer (not clickable)."
                                placeholder="Discover your deeper cosmic insights today!"
                            />

                            <div style={{ marginBottom: '16px' }}>
                                <p style={{ marginBottom: '5px', fontWeight: '500' }}>CTA Image (optional)</p>
                                <MediaUploadCheck>
                                    <MediaUpload
                                        onSelect={(media) => setAttributes({
                                            cta2ImageUrl: media.url,
                                            cta2ImageAlt: media.alt || ''
                                        })}
                                        allowedTypes={['image']}
                                        render={({ open }) => (
                                            <div>
                                                {cta2ImageUrl ? (
                                                    <>
                                                        <img
                                                            src={cta2ImageUrl}
                                                            alt={cta2ImageAlt}
                                                            style={{
                                                                maxWidth: '100%',
                                                                borderRadius: '4px',
                                                                marginBottom: '8px',
                                                                display: 'block',
                                                            }}
                                                        />
                                                        <Button
                                                            isDestructive
                                                            variant="secondary"
                                                            isSmall
                                                            onClick={() => setAttributes({
                                                                cta2ImageUrl: '',
                                                                cta2ImageAlt: ''
                                                            })}
                                                        >
                                                            Remove Image
                                                        </Button>
                                                    </>
                                                ) : (
                                                    <Button variant="secondary" onClick={open}>
                                                        Select CTA Image
                                                    </Button>
                                                )}
                                            </div>
                                        )}
                                    />
                                </MediaUploadCheck>
                            </div>

                            {cta2ImageUrl && (
                                <TextControl
                                    label="Image Alt Text"
                                    value={cta2ImageAlt}
                                    onChange={(value) => setAttributes({ cta2ImageAlt: value })}
                                />
                            )}

                            <TextControl
                                label="CTA URL"
                                value={cta2Url}
                                onChange={(value) => setAttributes({ cta2Url: value })}
                                placeholder="https://example.com/affiliate-link"
                                type="url"
                            />

                            <SelectControl
                                label="Link Type"
                                value={cta2LinkType}
                                options={linkTypeOptions}
                                onChange={(value) => setAttributes({ cta2LinkType: value })}
                                help={
                                    cta2LinkType === 'button' ? 'Displays a styled button.' :
                                    cta2LinkType === 'text' ? 'Displays a text link.' :
                                    'Makes the image itself clickable (no button/text link).'
                                }
                            />

                            {(cta2LinkType === 'button' || cta2LinkType === 'text') && (
                                <TextControl
                                    label={cta2LinkType === 'button' ? 'Button Text' : 'Link Text'}
                                    value={cta2LinkText}
                                    onChange={(value) => setAttributes({ cta2LinkText: value })}
                                    placeholder={cta2LinkType === 'button' ? 'Get Your Reading Now!' : 'Click here to learn more'}
                                />
                            )}

                            {cta2ImageUrl && cta2LinkType !== 'image' && (
                                <ToggleControl
                                    label="Make Image Clickable"
                                    checked={cta2ImageClickable}
                                    onChange={(value) => setAttributes({ cta2ImageClickable: value })}
                                    help="Also wrap the image in a link."
                                />
                            )}

                            <TextControl
                                label="Element ID (for CSS)"
                                value={cta2ElementId}
                                onChange={(value) => setAttributes({ cta2ElementId: value })}
                                placeholder="cta-2-custom"
                                help="Custom ID for styling with CSS."
                            />
                        </>
                    )}
                </PanelBody>

                {/* CTA 3 - After Advice */}
                <PanelBody title="CTA 3 - After Advice (Premium)" initialOpen={false}>
                    <p style={premiumNoticeStyle}>
                        Requires a premium subscription
                    </p>

                    <ToggleControl
                        label="Enable CTA"
                        checked={cta3Enabled}
                        onChange={(value) => setAttributes({ cta3Enabled: value })}
                        help="Replace the placeholder with your custom call to action."
                    />

                    {cta3Enabled && (
                        <>
                            <TextareaControl
                                label="CTA Text"
                                value={cta3Text}
                                onChange={(value) => setAttributes({ cta3Text: value })}
                                help="Introductory text for your offer (not clickable)."
                                placeholder="Discover your deeper cosmic insights today!"
                            />

                            <div style={{ marginBottom: '16px' }}>
                                <p style={{ marginBottom: '5px', fontWeight: '500' }}>CTA Image (optional)</p>
                                <MediaUploadCheck>
                                    <MediaUpload
                                        onSelect={(media) => setAttributes({
                                            cta3ImageUrl: media.url,
                                            cta3ImageAlt: media.alt || ''
                                        })}
                                        allowedTypes={['image']}
                                        render={({ open }) => (
                                            <div>
                                                {cta3ImageUrl ? (
                                                    <>
                                                        <img
                                                            src={cta3ImageUrl}
                                                            alt={cta3ImageAlt}
                                                            style={{
                                                                maxWidth: '100%',
                                                                borderRadius: '4px',
                                                                marginBottom: '8px',
                                                                display: 'block',
                                                            }}
                                                        />
                                                        <Button
                                                            isDestructive
                                                            variant="secondary"
                                                            isSmall
                                                            onClick={() => setAttributes({
                                                                cta3ImageUrl: '',
                                                                cta3ImageAlt: ''
                                                            })}
                                                        >
                                                            Remove Image
                                                        </Button>
                                                    </>
                                                ) : (
                                                    <Button variant="secondary" onClick={open}>
                                                        Select CTA Image
                                                    </Button>
                                                )}
                                            </div>
                                        )}
                                    />
                                </MediaUploadCheck>
                            </div>

                            {cta3ImageUrl && (
                                <TextControl
                                    label="Image Alt Text"
                                    value={cta3ImageAlt}
                                    onChange={(value) => setAttributes({ cta3ImageAlt: value })}
                                />
                            )}

                            <TextControl
                                label="CTA URL"
                                value={cta3Url}
                                onChange={(value) => setAttributes({ cta3Url: value })}
                                placeholder="https://example.com/affiliate-link"
                                type="url"
                            />

                            <SelectControl
                                label="Link Type"
                                value={cta3LinkType}
                                options={linkTypeOptions}
                                onChange={(value) => setAttributes({ cta3LinkType: value })}
                                help={
                                    cta3LinkType === 'button' ? 'Displays a styled button.' :
                                    cta3LinkType === 'text' ? 'Displays a text link.' :
                                    'Makes the image itself clickable (no button/text link).'
                                }
                            />

                            {(cta3LinkType === 'button' || cta3LinkType === 'text') && (
                                <TextControl
                                    label={cta3LinkType === 'button' ? 'Button Text' : 'Link Text'}
                                    value={cta3LinkText}
                                    onChange={(value) => setAttributes({ cta3LinkText: value })}
                                    placeholder={cta3LinkType === 'button' ? 'Get Your Reading Now!' : 'Click here to learn more'}
                                />
                            )}

                            {cta3ImageUrl && cta3LinkType !== 'image' && (
                                <ToggleControl
                                    label="Make Image Clickable"
                                    checked={cta3ImageClickable}
                                    onChange={(value) => setAttributes({ cta3ImageClickable: value })}
                                    help="Also wrap the image in a link."
                                />
                            )}

                            <TextControl
                                label="Element ID (for CSS)"
                                value={cta3ElementId}
                                onChange={(value) => setAttributes({ cta3ElementId: value })}
                                placeholder="cta-3-custom"
                                help="Custom ID for styling with CSS."
                            />
                        </>
                    )}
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