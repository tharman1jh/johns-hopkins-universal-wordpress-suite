/**
 * JHU Full Separator.
 *
 * Registered as `customblock/custom-full-separator`.
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';

function edit() {
	return (
		<div className="wp-block-customblock-custom-full-separator">
			<div className="row">
				<div className="hr">Full Separator</div>
			</div>
		</div>
	);
}

function save() {
	return (
		<div className="wp-block-customblock-custom-full-separator">
			<div className="row">
				<div className="hr">Full Separator</div>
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
