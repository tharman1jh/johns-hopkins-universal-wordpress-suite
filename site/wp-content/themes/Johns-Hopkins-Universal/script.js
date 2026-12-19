// JavaScript Document

$(document).ready(function () {
	$("#menu-main-nav").accessibleMenu();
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

	
	const customAnchor1 = document.querySelector('[href="#Sexual-Misconduct"]');
	const customAnchor2 = document.querySelector('[href="#Retaliation"]');
	const customAnchor3 = document.querySelector('[href="#Formal-Complaint-Definition"]');
	const customAnchor4 = document.querySelector('[href="#Confidential-Resources"]');
	const customAnchor5 = document.querySelector('[href="#Responsible-Employee"]');
	const customAnchor6 = document.querySelector('[href="#Sexual-Assault-Definition"]');
	const customAnchor7 = document.querySelector('[href="#Preponderance-of-the-Evidence-Definition"]');
	const customAnchor8 = document.querySelector('[href="#Relationship-Violence-Definition"]');
	const customAnchor9 = document.querySelector('[href="#Sex-Based-Stalking-Definition"]');
	const customAnchor10 = document.querySelector('[href="#Non-Title-IX-Sexual-Harassment"]');
	const customAnchor11 = document.querySelector('[href="#Appendix-G-Section-F"]');
	const customAnchor12 = document.querySelector('[href="#Appendix-G-Section-H"]');
	const customAnchor13 = document.querySelector('[href="#Appendix-G-Section-I"]');
    
	$(customAnchor1).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Sexual-Misconduct').offset().top }, 1000);
    });
	$(customAnchor2).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Retaliation').offset().top }, 1000);
    });
	$(customAnchor3).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Formal-Complaint-Definition').offset().top }, 1000);
    });
	$(customAnchor4).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Confidential-Resources').offset().top }, 1000);
    });
	$(customAnchor5).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Responsible-Employee').offset().top }, 1000);
    });
	$(customAnchor6).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Sexual-Assault-Definition').offset().top }, 1000);
    });
	$(customAnchor7).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Preponderance-of-the-Evidence-Definition').offset().top }, 1000);
    });
	$(customAnchor8).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Relationship-Violence-Definition').offset().top }, 1000);
    });
	$(customAnchor9).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Sex-Based-Stalking-Definition').offset().top }, 1000);
    });
	$(customAnchor10).on('click', function(){
        $('#Section-III .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Non-Title-IX-Sexual-Harassment').offset().top }, 1000);
    });
	$(customAnchor11).on('click', function(){
        $('#Section-G .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Appendix-G-Section-F').offset().top }, 1000);
    });
	$(customAnchor12).on('click', function(){
        $('#Section-G .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Appendix-G-Section-H').offset().top }, 1000);
    });
	$(customAnchor13).on('click', function(){
        $('#Section-G .c-accordion__title').click();
		  function scrollTo(hash) {
			location.hash = "#" + hash;
		  }
        $("html, body").animate({ scrollTop: $('#Appendix-G-Section-I').offset().top }, 1000);
    });
	// Legacy sample-page embed (env-agnostic host/path guard).
	if (window.location.host.indexOf('hopkinshounds.') !== -1 && ((window.location.pathname.replace(/\/+$/, '') || '/') === '/sample-page')) {
		var loadIframe = document.getElementById("iframe");
		if (loadIframe && !loadIframe.dataset.jhuLoaded) {
			loadIframe.dataset.jhuLoaded = '1';
			var customIframe = document.createElement("iframe");
			customIframe.src = "https://jhu.campusgroups.com/events?group_ids=66567";
			customIframe.width = "1140";
			customIframe.height = "800";
			customIframe.style.border = "none";
			customIframe.style.background = "white";
			customIframe.title = "Events";
			loadIframe.appendChild(customIframe);
		}
	}

});

$(function() {
	

  $(".article-img:has(img)").each(function(){
    // or you can also add a class
    $(this).closest('.article-text').find("p").addClass("img-visible");
  })
});

$(function () {
	$.fn.reverse = [].reverse;
	var target = '.navbar ul li:nth-child(n+9)',
		invert = ':not(' + target + ')',
		wrap = '<div id="overflow"><div id="groupWrapper" class="group-wrapper">',
		breakpoints = $('.navbar ul > *'+invert);
	breakpoints.each(function(){
        $(this).nextUntil(invert).wrapAll( wrap ); // get the matching elements efter this breakpoint and wrap them
    });

    breakpoints.first().prevUntil(invert).reverse().wrapAll( wrap ); // wrap the elements before the first breakpoint
	
	if ($('#overflow').length) {
    $('.more').show();
}
});
function toggleOverflow() {
		  var x = document.getElementById("overflow");
		
		  if (x.style.display === "block") {
			x.style.display = "none";
		  } else {
			x.style.display = "block";
		  }
	return false;
		}
$(document).ready(function(){
	const menuID = document.getElementsByClassName("menu-item");
	const subMenuID = document.getElementsByClassName("sub-menu");
	for (let i = 0; i < subMenuID.length; i++){
		subMenuID[i].setAttribute("id","subMenu"+i);
		}
	const nodeList = document.getElementsByClassName("menu-item-has-children");
	for (let i = 0; i < nodeList.length; i++) {
		nodeList[i].innerHTML += '<a aria-label="Menu item submenu dropdown toggle" data-bs-target="' + subMenuID[i].getAttribute('id') + '" aria-controls="' + subMenuID[i].getAttribute('id') + '" aria-expanded="false" aria-haspopup="true" class="dropdown-arrow" href><i aria-hidden="false" class="fa fa-caret-down"></i></a>';
	}
	$(function() {
    var tabindex = 1;
    $('li.menu-item, i, li.menu-item li').each(function() {
        if (this.type != "hidden") {
            var $input = $(this);
            $input.attr("tabindex", tabindex);
            tabindex++;
        }
    });
		
});
	/*$('.navbar-nav li').focusin($(this).find(".sub-menu").toggleClass("show"));*/
   var menuElem = $(".menu-item-has-children" || ".dropdown-arrow" || ".menu-item-has-children > a" && ".sub-menu > li > a");
	$(".sub-menu > ").focusout(function(){
		$(this).closest(".sub-menu").removeClass("show");
	});

//    $('.dropdown-arrow, .sub-menu li').keydown(function(e) {
//        // down arrow key
//        if(e.keyCode === 13){
//			e.preventDefault();
//			$(this).prev('.sub-menu').addClass("show");
//			$('.show > li:first-child').addClass("first");
//			$('.first').focus();
//        }
//		else if(e.keyCode === 27){
//			e.preventDefault();
//           $('.sub-menu').removeClass("show");
//			
//        }
//        // esc key
//        else if(e.keyCode === 38 && $(this).find(".sub-menu").is(":visible")){
//			e.preventDefault();
//            /*$(this).find(".sub-menu").toggle();*/
//				$(menuElem).eq($(this).find(".sub-menu").toggleClass("show"));
//
//            // ***** problematic code here *****
//            // Need to target the <a> element, or the <li> element, or the <div>, or the <ul> element, not sure which one will work.
//            // Currently: trying to get whichever element represents the selected menu, in the below case the anchor element
//
//            $(menuElem).eq($(this).index()).find("a").addClass("selected");
//        }
//    });
});