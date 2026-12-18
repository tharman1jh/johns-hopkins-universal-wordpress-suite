/**
 * JHU Headline Title.
 *
 * Registered as `customblock/custom-headline-title`.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText } from '@wordpress/block-editor';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { title } = attributes;

	function onChangeHeadlineTitle(value) {
		setAttributes({ title: value });
	}

	return (
		<RichText
			tagName="h4"
			allowedFormats={[]}
			placeholder="Enter a headline title"
			value={title}
			onChange={onChangeHeadlineTitle}
		/>
	);
}

function save({ attributes }) {
	const { title } = attributes;

	return <h4>{title}</h4>;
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
