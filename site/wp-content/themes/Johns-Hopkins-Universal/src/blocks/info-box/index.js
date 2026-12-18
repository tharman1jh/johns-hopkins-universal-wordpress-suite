/**
 * JHU Info Box.
 *
 * Registered as `customblock/custom-info-box`.
 *
 * The `iconUrl` attribute carries the info-box icon path so each theme can
 * point at its own `bookmark-icon.png` while the saved markup contract stays
 * byte-for-byte compatible with existing content. The default is resolved per
 * theme in each theme's copy of block.json.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText } from '@wordpress/block-editor';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { title, body, iconUrl } = attributes;

	function onChangeTitle(value) {
		setAttributes({ title: value });
	}

	function onChangeBody(value) {
		setAttributes({ body: value });
	}

	return (
		<div className="custom-info-box-container admin container stories">
			<div className="inner-wrap row">
				<figure className="icon-container">
					<img
						width="60"
						height="60"
						className="feature-icon"
						src={iconUrl}
						alt="JHU Info Box Icon"
					/>
				</figure>
				<div className="txt-container">
					<RichText
						tagName="h3"
						placeholder="Info box title"
						value={title}
						onChange={onChangeTitle}
					/>
					<RichText
						tagName="p"
						placeholder="Info box body text..."
						value={body}
						onChange={onChangeBody}
					/>
				</div>
			</div>
		</div>
	);
}

function save({ attributes }) {
	const { title, body, iconUrl } = attributes;

	return (
		<div className="custom-info-box-container container stories">
			<div className="inner-wrap row">
				<figure className="icon-container">
					<img
						className="img-fluid feature-icon"
						src={iconUrl}
						alt="Block Featured Image"
					/>
				</figure>
				<div className="txt-container">
					<h3>{title}</h3>
					<RichText.Content tagName="p" value={body} />
				</div>
			</div>
		</div>
	);
}

const OLD_ICON_URL =
	'/wp-content/themes/Johns-Hopkins-Universal/assets/img/bookmark-icon.png';

function saveV1({ attributes }) {
	const { title, body } = attributes;

	return (
		<div className="custom-info-box-container container stories">
			<div className="inner-wrap row">
				<figure className="icon-container">
					<img
						className="img-fluid feature-icon"
						src={OLD_ICON_URL}
						alt="Block Featured Image"
					/>
				</figure>
				<div className="txt-container">
					<h3>{title}</h3>
					<RichText.Content tagName="p" value={body} />
				</div>
			</div>
		</div>
	);
}

registerBlockType(metadata.name, {
	edit,
	save,
	deprecated: [
		{
			attributes: {
				title: {
					type: 'string',
					source: 'html',
					selector: 'h3',
				},
				body: {
					type: 'string',
					source: 'html',
					selector: 'p',
				},
			},
			save: saveV1,
		},
		{
			attributes: metadata.attributes,
			save,
		},
	],
});
