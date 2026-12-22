/**
 * JHU Image Box (legacy).
 *
 * Registered as `customblock/custom-imgage-box`. The block name contains the
 * original "imgage" typo on purpose: the name is the compatibility contract
 * with content already saved against the legacy registration.
 */
import { registerBlockType } from '@wordpress/blocks';
import { RichText, MediaUpload } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import metadata from './block.json';

function edit({ attributes, setAttributes }) {
	const { title, body, imgUrl, link_txt, link_url } = attributes;

	function onChangeTitle(value) {
		setAttributes({ title: value });
	}

	function onChangeBody(value) {
		setAttributes({ body: value });
	}

	function onMediaSelected(media) {
		setAttributes({ imgUrl: media.sizes.full.url });
	}

	function onChangeButtonText(value) {
		setAttributes({ link_txt: value });
	}

	function onChangeButtonUrl(value) {
		setAttributes({ link_url: value });
	}

	return (
		<div className="custom-image-box-container container stories">
			<div className="note is-dismissible">
				<p>
					<em>
						<strong>NOTE:</strong> Upload an image that is square at least 550px
						wide and 550px tall to avoid distortion.
					</em>
				</p>
			</div>
			<div className="row">
				<div className="col-lg img-container">
					<MediaUpload
						onSelect={onMediaSelected}
						allowedTypes={['image']}
						value={imgUrl}
						render={({ open }) => {
							const placeholder = (window.jhuBlockEditor && window.jhuBlockEditor.imagePlaceholder) || '';
							const src = (imgUrl && imgUrl.indexOf('upload-image.png') === -1) ? imgUrl : placeholder;
							return (
								<>
									<img
										width="200"
										height="200"
										src={src}
										alt={title || 'Block Featured Image'}
										onClick={open}
										style={{ cursor: 'pointer' }}
									/>
									<Button className="styled-btn" onClick={open}>
										{imgUrl && imgUrl.indexOf('upload-image.png') === -1 ? 'Replace Image' : 'Select Image'}
									</Button>
								</>
							);
						}}
					/>
				</div>
			</div>
			<div className="col-lg txt-container">
				<RichText
					tagName="h3"
					placeholder="Image box title"
					value={title}
					onChange={onChangeTitle}
				/>
				<hr className="short" />
				<RichText
					tagName="p"
					placeholder="Image box body text..."
					value={body}
					onChange={onChangeBody}
				/>
				<div className="inline">
					<RichText
						className="btn btn-primary"
						value={link_txt}
						onChange={onChangeButtonText}
					/>
					<RichText
						className="url-input"
						placeholder="Enter url or leave blank to hide"
						value={link_url}
						onChange={onChangeButtonUrl}
					/>
				</div>
			</div>
		</div>
	);
}

function save({ attributes }) {
	const { title, body, imgUrl, link_txt, link_url } = attributes;

	return (
		<div className="custom-image-box-container container stories">
			<div className="row">
				<div className="col-lg img-container">
					<img className="img-fluid" src={imgUrl} alt={title} />
				</div>
				<div className="col-lg txt-container">
					<h3>{title}</h3>
					<hr className="short" />
					<RichText.Content tagName="p" value={body} />
					<a href={link_url} className="btn btn-primary">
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
				imgUrl: {
					type: 'string',
				},
				link_txt: {
					selector: 'a',
					source: 'children',
				},
				link_url: {
					selector: 'a',
					source: 'attribute',
					attribute: 'href',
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
