// JavaScript Document

$(document).ready(function(){
	var numChars = $('h1').text().length;  
	if (numChars <= 32 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '100px');
	}
	else if (numChars >= 32 && numChars <= 38 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '82px');
	}
	else if (numChars >= 35 && numChars <= 42 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '72px');
	}
	else if (numChars >= 40 && numChars <= 45 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '67px');
	}
	else if (numChars >= 45 && numChars < 50 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '62px');
	}
	else if (numChars >= 50 && $(window).width() > 480) {
    $('.jumbotron h1').css('font-size', '55px');
	}
})

$(document).ready(function () {
	$('.navbar-nav .sub-menu li.menu-item .dropdown-arrow').remove();
	$('.navbar-nav .sub-menu li.menu-item .screen-reader-text').remove();
	var eventFired = 0;
	if ($(window).width() < 768) {
		$('.navbar-brand .title').each(function(){
     var el= $(this);
       var textLength = el.html().length;
        if (textLength > 30) {
            el.css('font-size', '1em');
        }
	});
	}
	else {
		eventFired = 1;
		$('.navbar-brand .title').each(function(){
		var el= $(this);
		var textLength = el.html().length;
			if (textLength > 30) {
				el.css('font-size', '1.2em');
			}
		});
	}
	
	

$(window).on('resize', function() {
    if (!eventFired) {
        if ($(window).width() < 768) {
			$('.navbar-brand .title').each(function(){
     var el= $(this);
       var textLength = el.html().length;
        if (textLength > 30) {
            el.css('font-size', '1em');
        }
	});
        } else {
			$('.navbar-brand .title').each(function(){
     var el= $(this);
       var textLength = el.html().length;
        if (textLength > 30) {
            el.css('font-size', '1.2em');
        }
	});
        }
    }
});
	
	var ul = document.getElementById("menu-main-nav");
	if ($('#post-tiles-1-menu').length) {
		var li1 = document.createElement("li");
		li1.setAttribute('id','post-tiles-1-menuItem');
		var postTiles1Menu = document.getElementById("post-tiles-1-menu");
		var postTiles1Content = postTiles1Menu.innerHTML;
		li1.insertAdjacentHTML("afterbegin", postTiles1Content);
    ul.append(li1);
  }
	if ($('#post-tiles-2-menu').length) {
		var li2 = document.createElement("li");
		li2.setAttribute('id','post-tiles-2-menuItem');
		var postTiles2Menu = document.getElementById("post-tiles-2-menu");
		var postTiles2Content = postTiles2Menu.innerHTML;
		li2.insertAdjacentHTML("afterbegin", postTiles2Content);
    ul.append(li2);
  }
	if ($('#post-tiles-3-menu').length) {
		var li3 = document.createElement("li");
		li3.setAttribute('id','post-tiles-3-menuItem');
		var postTiles3Menu = document.getElementById("post-tiles-3-menu");
		var postTiles3Content = postTiles3Menu.innerHTML;
		li3.insertAdjacentHTML("afterbegin", postTiles3Content);
    ul.append(li3);
  }
	if ($('#post-tiles-4-menu').length) {
		var li4 = document.createElement("li");
		li4.setAttribute('id','post-tiles-4-menuItem');
		var postTiles4Menu = document.getElementById("post-tiles-4-menu");
		var postTiles4Content = postTiles4Menu.innerHTML;
		li4.insertAdjacentHTML("afterbegin", postTiles4Content);
    ul.append(li4);
  }
	
  if ($('.check-1 article.empty').length) {
    $('.check-1').remove();
  }
	if ($('.check-2 article.empty').length) {
    $('.check-2').remove();
  }
	if ($('.check-3 article.empty').length) {
    $('.check-3').remove();
  }
	if ($('.check-4 article.empty').length) {
    $('.check-4').remove();
  }
	if ($('.block-one img[src=""]').length) {
    $('.block-one').remove();
  }
	if ($('.block-two img[src=""]').length) {
    $('.block-two').remove();
  }
	if ($('.block-three img[src=""]').length) {
    $('.block-three').remove();
  }
	if ($('.block-four img[src=""]').length) {
    $('.block-four').remove();
  }
	$(function() {
//	let customImgEmpty = document.getElementsByClassName('img-fluid[src=""]');
//	var customParentEmpty = customImgEmpty.parentNode;
		$(".img-container").find("img").each(function(){
			if(!$(this).attr("src")){
				$(this).parent().hide();
			}
		});
	});

		function windowSizeCheck() {
            $('.dropdown').off('click.mobile'); // Prevent duplicate bindings
            if($(window).width() < '720') {
                $('.dropdown').on('click.mobile', function(e) {
                    var childMenu = e.currentTarget.children[1];
                    if($(childMenu).hasClass('visible')) {
                        $(childMenu).removeClass('visible');
                    }else{
                        $(childMenu).addClass('visible');
                    }
                });
             }
        }
		jQuery(document).ready(function($) {
				windowSizeCheck();
				$(window).resize(windowSizeCheck);
		});
		$(".article-img:has(img)").each(function(){
		// or you can also add a class
		$(this).closest('.article-text').find("p").addClass("img-visible");
		})
	$('.wp-block-pb-accordion-item').attr('data-auto-close', 'false');
	
});
