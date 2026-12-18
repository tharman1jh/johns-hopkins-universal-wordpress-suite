// JavaScript Document
// Custom JH MEDICINE scripts for sites
$(document).ready(function () {
	if (window.location.hostname == "careers.jhu.edu") {
		$('.home section div.wp-block-columns').attr('data-jsscroll', true);
		$('.home section div.wp-block-columns').attr('data-jsscroll-delay', '0');
		$('.home section div.wp-block-columns').attr('data-jsscroll-threshold', '1.05');
		$('.home h2').attr('data-jsscroll', true);
		$('.home h2').attr('data-jsscroll-delay', '0.5');
		$('.home h2').attr('data-jsscroll-threshold', '1.2');
		$('.home h3').attr('data-jsscroll', true);
		$('.home h3').attr('data-jsscroll-delay', '0.5');
		$('.home h3').attr('data-jsscroll-threshold', '1.2');
		$('.home h4').attr('data-jsscroll', true);
		$('.home h4').attr('data-jsscroll-delay', '0.5');
		$('.home h4').attr('data-jsscroll-threshold', '1.2');
		$('.home p').attr('data-jsscroll', true);
		$('.home p').attr('data-jsscroll-delay', '0.5');
		$('.home p').attr('data-jsscroll-threshold', '1.2');
		$('.home section img').attr('data-jsscroll', true);
		$('.home section img').attr('data-jsscroll-delay', '0.5');
		$('.home section img').attr('data-jsscroll-threshold', '1.2');
		$('.home a:not(nav a):not(.secondary-btn-wrap a):not(.search-btn-wrap a)').attr('data-jsscroll', true);
		$('.home a:not(nav a):not(.secondary-btn-wrap a):not(.search-btn-wrap a)').attr('data-jsscroll-delay', '0.5');
		$('.home a:not(nav a):not(.secondary-btn-wrap a):not(.search-btn-wrap a)').attr('data-jsscroll-threshold', '1.2');
		$('.home li:not(nav li)').attr('data-jsscroll', true);
		$('.home li:not(nav li)').attr('data-jsscroll-delay', '0.5');
		$('.home li:not(nav li)').attr('data-jsscroll-threshold', '1.2');
		$('.home section div.wp-block-columns').attr('data-jsscroll-slide-top', true);
		$('.home h2:nth-child(odd)').attr('data-jsscroll-slide-left', true);
		$('.home h2:nth-child(even)').attr('data-jsscroll-slide-right', true);
		$('.home p:nth-child(odd)').attr('data-jsscroll-slide-left', true);
		$('.home p:nth-child(even)').attr('data-jsscroll-slide-right', true);
		$('.home section img:nth-child(odd)').attr('data-jsscroll-slide-left', true);
		$('.home section img:nth-child(even)').attr('data-jsscroll-slide-right', true);
		$('.home a:not(nav a)').attr('data-jsscroll-slide-bottom', true);
	}
	$('.home li:not(nav li)').attr('data-jsscroll-slide-bottom', true);

	$('.meet-hopkins-container .wp-block-image').click(function () {
		var href = $(this).find('a').attr('href');
		window.location = href;
	});
	$('.video-container .wp-block-image').click(function () {
		var href = $(this).find('a').attr('href');
		window.location = href;
	});
	//	if(window.location.href=="https://jobs.testsites.jhu.edu/"){
	//		$('.custom-info-box-container').find('img').attr('src', 'https://jobs.testsites.jhu.edu/wp-content/themes/Johns-Hopkins-Jobs-child/assets/img/cvid19-flu-img.png');
	//	}
	$(".article-description").attr('data-maxlength', 110);
	$(".article-description").text(function (index, currentText) {
		var maxLength = $(this).attr('data-maxlength');
		if (currentText.length >= maxLength) {
			return currentText.substr(0, maxLength) + "...";
		} else {
			return currentText
		}
	});
	const jsScroll = jsScrollAnimations();
	jsScroll.init();
});