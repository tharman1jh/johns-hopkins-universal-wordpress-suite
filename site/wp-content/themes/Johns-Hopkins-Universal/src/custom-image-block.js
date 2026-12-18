// JavaScript Document
const {registerBlockType} = wp.blocks;

const {
	RichText, 
	InspectorControls, 
	MediaUpload,
	source
} = wp.editor;
const {
	PanelBody, 
	PanelRow,
	IconButton,
	Button, 
	CheckboxControl,
	ToggleControl
} = wp.components;
const {
	useState
} = wp.element;

registerBlockType('customblock/custom-imgage-box', {
	
	//built-in attributes
	title: 'JHU Image Box',
	description: 'Block to generate Custom JHU Image Box',
	icon: 'format-image', 
	category: 'text',
	
	//custom attributes
	attributes: {
		title: {
			type: 'string',
			source: 'html',
			selector: 'h3',
		},
		body: {
			type: 'string', 
			source: 'html',
			selector: 'p'
		},
		imgUrl: {
        	type: 'string',
        	default: 'https://www.wordpress.dev.cc/wp-content/themes/Johns-Hopkins-University/assets/img/upload-image.png'
    	},
		link_txt: {
			selector: 'a',
			source: 'children'
		},
		// URL of the link-button
		link_url: { 
			selector: 'a', // From tag a
			source: 'attribute', // binds an attribute of the tag
			attribute: 'href', // binds href of a: the link url
		}
	},
		
	//built-in functions
	edit({attributes, setAttributes}) {
		const {
			title,
			body,
			imgUrl,
			link_txt,
			link_url
		} = attributes;
		//custom functions
		function onChangeTitle(newTitle){
			setAttributes({ title: newTitle})
		}
		function onChangeBody(newBody){
			setAttributes({ body: newBody})
		}
		function selectImage(newImgUrl){
			setAttributes({ imgUrl: newImgUrl.sizes.full.url})
		}
		function onChangeContentTXT ( linkTxt ) {
            setAttributes({ link_txt: linkTxt })
        } 
		function onChangeContentURL ( linkUrl ) {
            setAttributes({ link_url: linkUrl })
        } 
		return ([
			<div class="custom-image-box-container container stories">
				<div class="note is-dismissible">
					<p><em><strong>NOTE:</strong> Upload an image that is square at least 550px wide and 550px tall to avoid distortion.</em></p>
				</div>
				<div class="row">
					<div class="col-lg img-container">
						<MediaUpload 
						onSelect={selectImage}
						render={ ({open}) => {
						return <img width="200px" height="200px" src={imgUrl} alt={title} onClick={open} />;
						}}
						/>
					</div>
				</div>
					<div class="col-lg txt-container">
						<RichText key="editable"
							tagName="h3"
							placeholder="Image box title"
							value={title}
							onChange={onChangeTitle}
							required="true"/>
						<hr class="short"/>
						<RichText key="editable"
							tagName="p"
							placeholder="Image box body text..."
							value={body}
							onChange={onChangeBody}/>
						<div class="inline">
							<RichText className="btn btn-primary" onChange={onChangeContentTXT} value={link_txt} />
							<RichText
								format="string"             // Default is 'element'. Wouldn't work for a tag attribute
								onChange={onChangeContentURL} // onChange event callback
								placeholder="Enter url or leave blank to hide"
								className="url-input"
								value={link_url}
							/>
						</div>
					</div>
				</div>
			</div>
		])
	},
	save({attributes}) {
		const {
			title,
			body,
			imgUrl,
			link_txt,
			link_url
		} = attributes;
		
		return (
			<div class="custom-image-box-container container stories">
				<div class="row">
					<div class="col-lg img-container">
						<img class="img-fluid" src={imgUrl} alt={title} />
					</div>
					<div class="col-lg txt-container">
						<h3>{title}</h3>
						<hr class="short"/>
						<RichText.Content tagName="p" value={body}/>
						<a href={link_url} className="btn btn-primary">{link_txt}</a>
					</div>
				</div>
			</div>
		);
	},
}),