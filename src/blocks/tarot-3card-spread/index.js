import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import save from './save';
import blockData from './block.json';
import './style.css';

registerBlockType(blockData, {
    edit: Edit,
    save: save
});
