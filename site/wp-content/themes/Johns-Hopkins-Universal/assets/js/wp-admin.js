// JavaScript Document
var $ = jQuery;
$(document).ready(function () {

	var thirdLevel = document.querySelectorAll('.menu-item-depth-2');
	var fourthLevel = document.querySelectorAll('.menu-item-depth-3');
	var fifthLevel = document.querySelectorAll('.menu-item-depth-4');
	var sixthLevel = document.querySelectorAll('.menu-item-depth-5');
	
		$(thirdLevel || fourthLevel || fifthLevel || sixthLevel).parent().prepend('<strong>WARNING</strong>: There are issues with your menu below.').css('color', 'red');
		
	
	$(thirdLevel).find('.ui-sortable-handle').css('border', 'solid 1px red');
	$(thirdLevel).append('Only two levels (parent > child) allowed. This menu item WILL NOT be displayed. <br>Please move this item to the left and click "Save Menu" to clear this message.').css('color', 'red');
	$(fourthLevel).find('.ui-sortable-handle').css('border', 'solid 1px red');
	$(fourthLevel).append('Only two levels (parent > child) allowed. This menu item WILL NOT be displayed. <br>Please move this item to the left and click "Save Menu" to clear this message.').css('color', 'red');
	$(fifthLevel).find('.ui-sortable-handle').css('border', 'solid 1px red');
	$(fifthLevel).append('Only two levels (parent > child) allowed. This menu item WILL NOT be displayed. <br>Please move this item to the left and click "Save Menu" to clear this message.').css('color', 'red');
	$(sixthLevel).find('.ui-sortable-handle').css('border', 'solid 1px red');
	$(sixthLevel).append('Only two levels (parent > child) allowed. This menu item WILL NOT be displayed. <br>Please move this item to the left and click "Save Menu" to clear this message.').css('color', 'red');
	$.fn.mirror = function (selector) {
    return this.each(function () {
        var $this = $(this);
        var $selector = $(selector);
        	$this.bind('keyup', function () {
            	$selector.val(($this.val().replace(/\s+/g, '-').toLowerCase()));
        	});
    	});
	};
	if($('#postTiles1Title input').length){
	   $('#postTiles1Title input').mirror('#postTiles1Url input'); 
	$('#postTiles2Title input').mirror('#postTiles2Url input'); 
	$('#postTiles3Title input').mirror('#postTiles3Url input'); 
	$('#postTiles4Title input').mirror('#postTiles4Url input'); 
	var str1 = $('#postTiles1Url input').val();
	str1 = str1.replace(/\s+/g, '-').toLowerCase();
	var str2 = $('#postTiles2Url input').val();
	str2 = str2.replace(/\s+/g, '-').toLowerCase();
	var str3 = $('#postTiles3Url input').val();
	str3 = str3.replace(/\s+/g, '-').toLowerCase();
	var str4 = $('#postTiles4Url input').val();
	str4 = str4.replace(/\s+/g, '-').toLowerCase();
	   }
	$( '#postTilesMenuOrder1 input, #postTilesMenuOrder2 input, #postTilesMenuOrder3 input, #postTilesMenuOrder4 input' ).on( 'keypress', function(e){
            var regex = new RegExp( "0" );
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
             
			if (e.keyCode == 48) {
                alert ( "Menu order should start from 1." ); // Put any message here
                e.preventDefault();
                return false;
            }
        });
	wp.domReady(function () {
  if (typeof wp === 'undefined' || typeof wp.blocks === 'undefined') { return; }
  const allowedEmbedBlocks = [
    /*'vimeo',
    'youtube',*/
  ];
  var variations = wp.blocks.getBlockVariations('core/embed');
  if (!variations) { return; }
  variations.forEach(function (blockVariation) {
    if (-1 === allowedEmbedBlocks.indexOf(blockVariation.name)) {
      wp.blocks.unregisterBlockVariation('core/embed', blockVariation.name);
    }
  });
});
	
});
