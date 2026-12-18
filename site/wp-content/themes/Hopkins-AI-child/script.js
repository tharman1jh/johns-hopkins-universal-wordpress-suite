// JavaScript Document
$ = jQuery;
$(document).ready(function() {
    $('.wp-block-post-template .wp-block-post').click(function() {
        var href = $(this).find('a').attr('href');
		window.location = href;
    });
	$('.card-container').click(function() {
        var href = $(this).find('a').attr('href');
		window.location = href;
    });
	$('.ai-card-container').click(function() {
        var href = $(this).find('a').attr('href');
		window.open(href);
		
    });
	$('#menu-item-161').click(function(){
		$(this).find('a').attr('target', '_blank');
	})
	
	$('.rss-article img').each(function(){
		var defaultImg = $(this).attr('src');
		if(defaultImg == 'https://genai.jhu.edu/wp-content/plugins/feedzy-rss-feeds/img/feedzy.svg'){
		$(defaultImg).addClass('default-img');
		}
	})
	$(".article-description").attr('data-maxlength', 115);
	$(".article-description").text(function(index, currentText) {
	  var maxLength = $(this).attr('data-maxlength');
	  if(currentText.length >= maxLength) {
		return currentText.substr(0, maxLength) + "...";
	  } else {
		return currentText
	  } 
	});
	$('.btn.btn-primary:not(.submit)').wrap('<div class="wp-block-button"></div>');
	$('.ai-intro-container').wrap('<div class="offset-border"></div>');
	$('.jumbotron-overlay .inner-wrap:not(.secondary-jumbotron .jumbotron-overlay .inner-wrap)').wrap('<div class="ai-overlay-background"></div>');
});