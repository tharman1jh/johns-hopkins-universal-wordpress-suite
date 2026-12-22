/**
 * JHU Feature Box.
 *
 * Registered as `customblock/custom-feature-box`.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText, MediaUpload } from '@wordpress/block-editor';
import { Button, ToggleControl } from '@wordpress/components';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { title, body, imgUrl, link_txt, link_url, checked } = attributes;

	function onChangeTitle(value) {
		setAttributes({ title: value });
	}

	function onChangeBody(value) {
		setAttributes({ body: value });
	}

	function onMediaSelected(media) {
		const url =
			(media && media.sizes && media.sizes.full && media.sizes.full.url) ||
			(media && media.url) ||
			'';
		setAttributes({ imgUrl: url });
	}

	function onRemoveImage() {
		setAttributes({ imgUrl: '' });
	}

	function onChangeButtonText(value) {
		setAttributes({ link_txt: value });
	}

	function onChangeButtonUrl(value) {
		setAttributes({ link_url: value });
	}

	function onChangeOpenInNewWindow(value) {
		setAttributes({ checked: value, target: value ? '_blank' : '_self' });
	}

	return (
		<div className="custom-image-box-container admin container stories">
			<div className="note is-dismissible">
				<p>
					<em>
						<strong>NOTE:</strong> Upload an image that is square at least 550px
						wide and 550px tall to avoid distortion.
					</em>
				</p>
			</div>
			<div className="row">
				<figure className="col-lg img-container">
					<MediaUpload
						onSelect={onMediaSelected}
						allowedTypes={['image']}
						value={imgUrl}
						render={({ open }) => (
							<>
								{imgUrl ? (
									<img
										width="200"
										height="200"
										className="feature-image"
										src={imgUrl}
										alt="Block Featured Image"
										onClick={open}
										style={{ cursor: 'pointer' }}
									/>
								) : null}
								<Button className="styled-btn" onClick={open}>
									{imgUrl ? 'Replace Image' : 'Select Image'}
								</Button>
								{imgUrl ? (
									<Button className="styled-btn remove" onClick={onRemoveImage}>
										Remove Image
									</Button>
								) : null}
							</>
						)}
					/>
				</figure>
				<div className="col-lg txt-container">
					<RichText
						tagName="h3"
						placeholder="Feature box title"
						value={title}
						onChange={onChangeTitle}
					/>
					<hr className="short" />
					<RichText
						tagName="p"
						placeholder="Feature box body text..."
						value={body}
						onChange={onChangeBody}
					/>
					<div className="inline">
						<RichText
							className="btn btn-primary"
							placeholder="Add Button Text Here"
							value={link_txt}
							onChange={onChangeButtonText}
						/>
						<RichText
							className="url-input"
							placeholder="Enter url here for your button or leave blank to hide..."
							value={link_url}
							onChange={onChangeButtonUrl}
						/>
					</div>
					<div className="inline my-3">
						<ToggleControl
							label="Open new window"
							className="custom-btn-check"
							checked={checked}
							onChange={onChangeOpenInNewWindow}
						/>
					</div>
				</div>
			</div>
		</div>
	);
}

function save({ attributes }) {
	const { title, body, imgUrl, link_txt, link_url, target } = attributes;

	return (
		<div className="custom-image-box-container container stories">
			<div className="row">
				<figure className="col-lg img-container">
					<img className="img-fluid" src={imgUrl} alt="Block Featured Image" />
				</figure>
				<div className="col-lg txt-container">
					<h3>{title}</h3>
					<div className="hr-short">Short Separator</div>
					<RichText.Content tagName="p" value={body} />
					<a
						href={link_url}
						target={target}
						className="btn btn-primary"
						rel="noopener"
					>
						{link_txt}
					</a>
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
				...metadata.attributes,
				removed: {
					type: 'boolean',
				},
			},
			save,
		},
		{
			attributes: metadata.attributes,
			save,
		},
	],
});
