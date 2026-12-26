import Edit from './edit';
import metadata from './block.json';
import { registerBlockType } from '@wordpress/blocks';

registerBlockType(metadata.name, {
    ...metadata,
    icon: (
        <svg viewBox="0 0 24 24">
            {/* Person silhouette with zodiac circle */}
            <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" strokeWidth="1.5"/>
            <circle cx="12" cy="8" r="3" fill="none" stroke="currentColor" strokeWidth="1.5"/>
            <path d="M6 19c0-3.3 2.7-6 6-6s6 2.7 6 6" fill="none" stroke="currentColor" strokeWidth="1.5"/>
            <circle cx="4" cy="5" r="0.8" fill="currentColor"/>
            <circle cx="20" cy="5" r="0.8" fill="currentColor"/>
            <circle cx="3" cy="14" r="0.6" fill="currentColor"/>
            <circle cx="21" cy="14" r="0.6" fill="currentColor"/>
        </svg>
    ),
    edit: Edit,
    save: () => null,
});