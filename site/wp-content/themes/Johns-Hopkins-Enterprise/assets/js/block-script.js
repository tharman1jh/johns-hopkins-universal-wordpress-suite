// JavaScript Document

var $ = jQuery;
var blockParent = document.getElementsByClassName('.acf-fields');
var blockAddLink = document.createElement("a");
	
$(document).ready(function(){
	if($('.block-two[data-name="block_title_two"] input').val() === ''){
		$('.block-two').css('display', 'none');
		$( ".block-one:nth-child(9)" ).after( "<a id='addBlock1' class='btn btn-primary m-2' href='#' onclick='addBlockTwo();'>Add a second block</a>" );
	}
	if($('.block-three[data-name="block_title_three"] input').val() === ''){
		$('.block-three').css('display', 'none');
		if($('#addBlock1')){
			$('#addBlock2').hide();
		}
	}
	if($('.block-four[data-name="block_title_four"] input').val() === ''){
		$('.block-four').css('display', 'none');
		if($('#addBlock2')){
			$('#addBlock3').hide();
		}
	}
	
	$( ".post-tiles-1[data-name=post_tiles_1_url]" ).append( "<a id='customizePostTiles1' class='btn btn-primary my-3' href='#' onclick='customizeSectionTwo();'>Customize Post Tiles 2</a>" );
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
});

function addBlockTwo(){
	$('.block-two').css('display','block');
	$('#addBlock1').hide();
	var blockTwo = document.getElementsByClassName(".block-two");
	$( ".block-two:nth-child(17)" ).after( "<a id='addBlock2' class='btn btn-primary m-2' href='#' onclick='addBlockThree();'>Add a third block</a>" );
		
	
}
function addBlockThree(){
	$('.block-three').css('display','block');
	$('#addBlock2').hide();
	var blockThree = document.getElementsByClassName(".block-three");

	$( ".block-three:nth-child(25)" ).after( "<a id='addBlock3' class='btn btn-primary m-3' href='#' onclick='addBlockFour();'>Add a fourth block</a>" );
		
}
function addBlockFour(){
	$('.block-four').css('display','block');
	$('#addBlock3').hide();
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