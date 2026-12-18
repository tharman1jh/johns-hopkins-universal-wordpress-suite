/**
 * JHU Short Separator.
 *
 * Registered as `customblock/custom-short-separator`.
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';

function edit() {
	return (
		<div className="wp-block-customblock-custom-short-separator">
			<div className="row">
				<div className="hr-short">Short Separator</div>
			</div>
		</div>
	);
}

function save() {
	return (
		<div className="wp-block-customblock-custom-short-separator">
			<div className="row">
				<div className="hr-short">Short Separator</div>
			</div>
		</div>
	);
}

registerBlockType(metadata.name, {
	edit,
	save,
	deprecated: [
		{
			attributes: {},
			save,
		},
	],
});
