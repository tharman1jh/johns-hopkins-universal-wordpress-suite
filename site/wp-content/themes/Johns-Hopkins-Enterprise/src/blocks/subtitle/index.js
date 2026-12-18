/**
 * JHU Subtitle.
 *
 * Registered as `customblock/custom-subtitle`.
 *
 * The `subtitleClass` attribute carries the class applied to the saved
 * `<h5>` so each theme can keep its own heading styling while the saved
 * markup contract stays byte-for-byte compatible with existing content.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText } from '@wordpress/block-editor';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { title } = attributes;

	function onChangeSubtitle(value) {
		setAttributes({ title: value });
	}

	return (
		<RichText
			tagName="h5"
			allowedFormats={[]}
			placeholder="Enter a subtitle"
			value={title}
			onChange={onChangeSubtitle}
		/>
	);
}

function save({ attributes }) {
	const { title, subtitleClass } = attributes;

	return <h5 className={subtitleClass}>{title}</h5>;
}

registerBlockType(metadata.name, {
	edit,
	save,
	deprecated: [
		{
			attributes: metadata.attributes,
			save,
		},
	],
});
