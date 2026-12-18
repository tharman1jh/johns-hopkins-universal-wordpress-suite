/**
 * JHU Primary Button.
 *
 * Registered as `customblock/custom-button`.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText } from '@wordpress/block-editor';
import { ToggleControl } from '@wordpress/components';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { text, url, checked } = attributes;

	function onChangeButtonText(value) {
		setAttributes({ text: value });
	}

	function onChangeButtonUrl(value) {
		setAttributes({ url: value });
	}

	function onChangeOpenInNewWindow(value) {
		setAttributes({ checked: value, target: value ? '_blank' : '_self' });
	}

	return (
		<div className="inline">
			<RichText
				allowedFormats={[]}
				tagName="a"
				className="btn btn-primary"
				value={text}
				onChange={onChangeButtonText}
				placeholder="Add Button Text Here"
			/>
			<RichText
				allowedFormats={[]}
				tagName="a"
				className="btn-input"
				placeholder="https://Enter url here for your button..."
				value={url}
				onChange={onChangeButtonUrl}
			/>
			<ToggleControl
				label="Open new window"
				className="custom-btn-check"
				checked={checked}
				onChange={onChangeOpenInNewWindow}
			/>
		</div>
	);
}

function save({ attributes }) {
	const { text, url, target } = attributes;

	return (
		<p>
			<a
				href={url}
				target={target}
				className="btn btn-primary"
				rel="noopener"
			>
				{text}
			</a>
		</p>
	);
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
