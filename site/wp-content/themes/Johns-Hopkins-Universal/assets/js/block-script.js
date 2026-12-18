var $ = jQuery;

$(document).ready(function(){
	$('.block-one[data-name="block_link_one"]').after("<a id='addBlock1' class='btn btn-primary m-2' href='#' onclick='addBlockTwo();'>Add a second block</a>");
	$(".post-tiles-1[data-name=post_tiles_1_url]").append("<a id='customizePostTiles1' class='btn btn-primary my-3' href='#' onclick='customizeSectionTwo();'>Customize Post Tiles 2</a>");
	$(".css-gs29zv").css('display','none');
	if($('.block-two input').val()){
		addBlockTwo();
	}
	if($('.block-three input').val()){
		addBlockThree();
	}
	if($('.block-four input').val()){
		addBlockFour();
	}
	if($('.post-tiles-2 input').val()){
		customizeSectionTwo();
	}
	if($('.post-tiles-3 input').val()){
		customizeSectionThree();
	}
	if($('.post-tiles-4 input').val()){
		customizeSectionFour();
	}
});

function addBlockTwo(){
	$('.block-two').css('display','block');
	$('#addBlock1').hide();
	if($('.block-two[data-name="block_link_two"]').length){
		$('.block-two[data-name="block_link_two"]').after("<a id='addBlock2' class='btn btn-primary m-2' href='#' onclick='addBlockThree();'>Add a third block</a>");
	}
}
function addBlockThree(){
	$('.block-three').css('display','block');
	$('#addBlock2').hide();
	if($('.block-three[data-name="block_link_three"]').length){
		$('.block-three[data-name="block_link_three"]').after("<a id='addBlock3' class='btn btn-primary m-3' href='#' onclick='addBlockFour();'>Add a fourth block</a>");
	}
}
function addBlockFour(){
	$('.block-four').css('display','block');
	$('#addBlock3').hide();
}
function customizeSectionTwo(){
	$('.post-tiles-2').css('display','block');
	$('#customizePostTiles1').hide();
	if($('.post-tiles-2[data-name="post_tiles_2_url"]').length){
		$('.post-tiles-2[data-name="post_tiles_2_url"]').append("<a id='customizePostTiles2' class='btn btn-primary my-3' href='#' onclick='customizeSectionThree();'>Customize Post Tiles 3</a>");
	}
}
function customizeSectionThree(){
	$('.post-tiles-3').css('display','block');
	$('#customizePostTiles2').hide();
	if($('.post-tiles-3[data-name="post_tiles_3_url"]').length){
		$('.post-tiles-3[data-name="post_tiles_3_url"]').append("<a id='customizePostTiles3' class='btn btn-primary my-3' href='#' onclick='customizeSectionFour();'>Customize Post Tiles 4</a>");
	}
}
function customizeSectionFour(){
	$('.post-tiles-4').css('display','block');
	$('#customizePostTiles3').hide();
}

wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'taxonomy-panel-category' ) ; // category
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'taxonomy-panel-TAXONOMY-NAME' ) ; // custom taxonomy
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'taxonomy-panel-post_tag' ); // tags
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'featured-image' ); // featured image
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'post-link' ); // permalink
//wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'page-attributes' ); // page attributes
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'post-excerpt' ); // Excerpt
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'discussion-panel' ); // Discussion
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'template' ); // Template
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'advanced' );
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'typography' );
wp.data.dispatch( 'core/edit-post').removeEditorPanel( 'editor-font-sizes' );

wp.domReady( () => {
	wp.blocks.unregisterBlockStyle(
		'core/image', [ 'rounded' ]
	);
} );
function removeImage(){
	let imgUrl = "";
	$('.feature-image').attr('src', null);
}
