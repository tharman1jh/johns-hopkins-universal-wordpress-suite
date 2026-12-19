// JavaScript Document
// Custom JH ENTERPRISE scripts for sites

/* =========== SIGHTLINE ==========*/
$(document).ready(function () {
	var JHU_THEME_BASE = (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : (function(){var s=document.querySelector('script[src*="custom-scripts"]'); if(s){return s.src.split('/assets/js/')[0] + '/';} return '/wp-content/themes/Johns-Hopkins-Enterprise/';})();

	if ((window.location.host.indexOf('gce.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/vernon-rice-turkey-program') {
		htmlStr = '<form class="my-4" action="https://Simplecheckout.authorize.net/payment/CatalogPayment.aspx" method="post" name="PrePage"><input name="LinkId" type="hidden" value="fd91c6a7-9082-496a-b3f7-72cfeb18ff66"> <input class="btn btn-primary" type="submit" value="Donate!"></form>';
		htmlStr += '';
		$("#donateBtn").html(htmlStr);
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/workdaylearning'){
		$('head').append('<meta http-equiv="refresh" content="0;url=https://livejohnshopkins.sharepoint.com/sites/myWorkdayLearning" />');
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/workday-learning-and-resources') {
		const resourcesHtml = document.getElementById("WorkdayResources")

		resourcesHtml.innerHTML = '<section class="section-content"><div class="container"><div class="workday-learning-wrapper"><div class="row"><div class="col"><div class="workday-learning-title">Workday Learning</div><div class="learning-content"><h5>Workday Demos</h5><p>Preview short videos to get the feel for the Workday experience at Johns Hopkins.</p><h5>Workday Webinars</h5><p>Join live monthly What’s Changing with Workday webinar series to stay ahead of the 2027 transition from SAP to Workday.</p><h5>Self-Paced Learning Modules</h5><p>Explore key features and functionality of Workday through the Introduction to Workday series available 2026.</p><div class="learn-more-button"><a class="btn btn-primary" href="/WorkdayLearning">LEARN MORE</a></div></div></div><div class="col"><img class="img-fluid margin-right-5" src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/myLearning_illustration.png" alt="Research Community" /></div></div></div><div class="data-governance-content-wrapper"><h4>Workday Technology Resources</h4><div class="row"><div class="col"><a href="https://livejohnshopkins.sharepoint.com/sites/myWorkdayDataGovernance/SitePages/Home(1).aspx"target="_blank" class="data-governance-wrapper"><img class="data-governance-image" src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/Data_graphic.png" alt="Data Governance" /><div class="data-governance-content"><div class="data-governance-title">myWorkday: Data Governance</div><p>Learn about the Data Governance and Intelligence Program</p></div></div></a><div class="col"><a href="https://livejohnshopkins.sharepoint.com/sites/myWorkdayIntegrations" target="_blank" class="data-governance-wrapper"><img class="data-governance-image" src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/Workday_Learning_illustration.png" alt="Data Governance" /><div class="data-governance-content"><div class="data-governance-title">myWorkday: Integrations</div><p>View live tracking with the Workday Integrations tracker</p></div></div></div></div></div></a></section > ';
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/workdaylearning') {
		$('head').append('<meta http-equiv="refresh" content="0;url=https://livejohnshopkins.sharepoint.com/sites/myWorkdayLearning" />');
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/register-for-email-updates') {
		SLhtmlStr = '';
		SLhtmlStr += '<div id="mc_embed_shell"><link href="//cdn-images.mailchimp.com/embedcode/classic-061523.css" rel="stylesheet" type="text/css"><style type="text/css">#mc_embed_signup{background:#fff; false;clear:left; font:14px Helvetica,Arial,sans-serif; width: 600px;}/* Add your own Mailchimp form style overrides in your site stylesheet or in this style block.We recommend moving this block and the preceding CSS link to the HEAD of your HTML file. */</style><div id="mc_embed_signup"><form action="https://johnshopkins.us19.list-manage.com/subscribe/post?u=e1340e0546448483d9a9b3540&amp;id=71de333845&amp;f_id=00d4c2e1f0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank"><div id="mc_embed_signup_scroll"><h2>Subscribe to the email list</h2><div class="indicates-required"><span class="asterisk">*</span> indicates required</div><div class="mc-field-group"><label for="mce-EMAIL">Email Address <span class="asterisk">*</span></label><input type="email" name="EMAIL" class="required email" id="mce-EMAIL" required="" value=""></div><div class="mc-field-group"><label for="mce-FNAME">First Name </label><input type="text" name="FNAME" class=" text" id="mce-FNAME" value=""></div><div class="mc-field-group"><label for="mce-LNAME">Last Name </label><input type="text" name="LNAME" class=" text" id="mce-LNAME" value=""></div><div id="mce-responses" class="clear"><div class="response" id="mce-error-response" style="display: none;"></div><div class="response" id="mce-success-response" style="display: none;"></div></div><div aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text" name="b_e1340e0546448483d9a9b3540_71de333845" tabindex="-1" value=""></div><div class="clear"><input type="submit" name="subscribe" id="mc-embedded-subscribe" class="button" value="Subscribe"></div></div></form></div><script type="text/javascript" src="//s3.amazonaws.com/downloads.mailchimp.com/js/mc-validate.js"></script><script type="text/javascript">(function($) {window.fnames = new Array(); window.ftypes = new Array();fnames[0]="EMAIL";ftypes[0]="email";fnames[1]="FNAME";ftypes[1]="text";fnames[2]="LNAME";ftypes[2]="text";fnames[3]="ADDRESS";ftypes[3]="address";fnames[4]="PHONE";ftypes[4]="phone";}(jQuery));var $mcj = jQuery.noConflict(true);</script></div>';
		$("#SLForm").html(SLhtmlStr);
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/sightline-overview') {
		$('#crumbs').find('.current').before('<span class="current"><strong>About</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/guiding-principles') {
		$('#crumbs').find('.current').before('<span class="current"><strong>About</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/how-sightline-impacts-you') {
		$('#crumbs').find('.current').before('<span class="current"><strong>About</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/team') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Teams</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/steering-committee') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Teams</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/faculty-advisors') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Teams</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/news-&-announcements') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Stay Informed</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/register-for-email-updates') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Stay Informed</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/contact-us') {
		$('#crumbs').find('.current').before('<span class="current"><strong>Stay Informed</strong></span><span class="bread-sep">/</span>')
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/team') {
		$('.post-type-archive-team').find('.row').css('display', 'flex');
		$('.post-type-archive-team').find('.row').css('flex-direction', 'column');
		$('.post-type-archive-team').find('.col-lg-3').css('width', '100%');
		$('.bio').each(function (index, value) {
			$(this).find('.bio-img').nextUntil().wrapAll('<div class="bio-text">');
			$(this).css('display', 'flex');
			$(this).css('margin-bottom', '60px');
			$(this).css('flex-direction', 'row');
			$(this).find('.bio-img').css('margin', '0px');
			$(this).find('.bio-text').css('text-align', 'left');
			$(this).find('.bio-text').css('display', 'flex');
			$(this).find('.bio-text').css('margin-left', '4em');
			$(this).find('.bio-text').css('flex-direction', 'column');
			$(this).find('.bio-text').css('justify-content', 'center');
			$(this).find('h5').css('font-family', '"Work Sans", sans-serif;');
			$(this).find('h5').css('font-size', '18px');
			$(this).find('h5').css('color', '#000');
		});
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/workday/whats-coming') {

		cardsRow1htmlStr = '';
		cardsRow1htmlStr += '<div class="row breakout"><div class="col-4"><article id="demo1" class="flip-demo perspective-container"><div class="card dk-blue card1"><section class="front flipFront1 face" aria-hidden="false">FRONT</section><section class="back flipBack1 face" aria-hidden="true">BACK</section><button class="button1"></button></div></article></div><div class="col-4"><article id="demo2" class="flip-demo perspective-container"><div class="card dk-blue card2"><section class="front flipFront2 face" aria-hidden="false">FRONT</section><section class="back flipBack2 face" aria-hidden="true">BACK</section><button class="button2"></button></div></article></div><div class="col-4"><article id="demo3" class="flip-demo perspective-container"><div class="card dk-blue card3"><section class="front flipFront3 face" aria-hidden="false">FRONT</section><section class="back flipBack3 face" aria-hidden="true">BACK</section><button class="button3"></button></div></article></div><div class="col-4"><article id="demo4" class="flip-demo perspective-container"><div class="card dk-blue card4"><section class="front flipFront4 face" aria-hidden="false">FRONT</section><section class="back flipBack4 face" aria-hidden="true">BACK</section><button class="button4"></button></div></article></div></div>';
		$("#cardsRow1").html(cardsRow1htmlStr);
		cardsRow2htmlStr = '';
		cardsRow2htmlStr += '<div class="row breakout"><div class="col-4"><article id="demo5" class="flip-demo perspective-container"><div class="card yellow card5"><section class="front flipFront5 face" aria-hidden="false">FRONT</section><section class="back flipBack5 face" aria-hidden="true">BACK</section><button class="button5"></button></div></article></div></div>';
		//		<div class="col-4"><article id="demo6" class="flip-demo perspective-container"><div class="card yellow card6"><section class="front flipFront6 face" aria-hidden="false">FRONT</section><section class="back flipBack6 face" aria-hidden="true">BACK</section><button class="button6"></button></div></article></div>
		$("#cardsRow2").html(cardsRow2htmlStr);
		cardsRow3htmlStr = '';
		cardsRow3htmlStr += '<div class="row breakout"><div class="col-4"><article id="demo7" class="flip-demo perspective-container"><div class="card lt-blue card7"><section class="front flipFront7 face" aria-hidden="false">FRONT</section><section class="back flipBack7 face" aria-hidden="true">BACK</section><button class="button7"></button></div></article></div><div class="col-4"><article id="demo8" class="flip-demo perspective-container">  <div class="card lt-blue card8"><section class="front flipFront8 face" aria-hidden="false">FRONT</section><section class="back flipBack8 face" aria-hidden="true">BACK</section><button class="button8"></button></div></article></div></div>';
		$("#cardsRow3").html(cardsRow3htmlStr);
	}

	function flipCard(card) {
		card.classList.toggle("facedown")
		const isFacedown = card.classList.contains("facedown")

		card.style.animationName = isFacedown
			? "flip-to-back"
			: "flip-to-front"

		setAccessibility(card)
	}

	function setAccessibility(card) {
		const isFacedown = card.classList.contains("facedown")
		const front = card.querySelector(".front")
		const back = card.querySelector(".back")

		front.setAttribute("aria-hidden", isFacedown.toString())
		back.setAttribute("aria-hidden", (!isFacedown).toString())
	}
	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/workday/whats-coming') {

		/**
		 * Just setup. Not important for the demo.
		 */
		const demo1 = document.querySelector("#demo1")
		const demo2 = document.querySelector("#demo2")
		const demo3 = document.querySelector("#demo3")
		const demo4 = document.querySelector("#demo4")
		const demo5 = document.querySelector("#demo5")
		//const demo6 = document.querySelector("#demo6")
		const demo7 = document.querySelector("#demo7")
		const demo8 = document.querySelector("#demo8")

		function setupButton() {
			const button1 = demo1.querySelector("button.button1")
			const card1 = demo1.querySelector(".card1")
			const button2 = demo2.querySelector("button.button2")
			const card2 = demo2.querySelector(".card2")
			const button3 = demo3.querySelector("button.button3")
			const card3 = demo3.querySelector(".card3")
			const button4 = demo4.querySelector("button.button4")
			const card4 = demo4.querySelector(".card4")
			const button5 = demo5.querySelector("button.button5")
			const card5 = demo5.querySelector(".card5")
			//  const button6 = demo6.querySelector("button.button6")
			//  const card6 = demo6.querySelector(".card6")
			const button7 = demo7.querySelector("button.button7")
			const card7 = demo7.querySelector(".card7")
			const button8 = demo8.querySelector("button.button8")
			const card8 = demo8.querySelector(".card8")

			button1.addEventListener("click", () => flipCard(card1))
			button2.addEventListener("click", () => flipCard(card2))
			button3.addEventListener("click", () => flipCard(card3))
			button4.addEventListener("click", () => flipCard(card4))
			button5.addEventListener("click", () => flipCard(card5))
			//	button6.addEventListener("click", () => flipCard(card6))
			button7.addEventListener("click", () => flipCard(card7))
			button8.addEventListener("click", () => flipCard(card8))
		}

		function setupContent1() {
			const flipFront1 = demo1.querySelector(".flipFront1")
			const flipBack1 = demo1.querySelector(".flipBack1")

			flipFront1.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-training.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text blue">Workday will offer one-stop for self-service &amp; administrative tasks</div><div class="card-learn-more"></div></div></div>';
			flipBack1.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><div class="card-tag">JHU &amp; JHHS</div><p class="blue">Self-service is...</p><ul class="blue"><li>Payslips</li><li>W-2 and personal information</li><li>Goals and reviews</li><li>Expense reimbursements</li></ul><hr><p>Workday will gather self-service and administrative functions on one customized home page with relevant notifications and easy search.</p></div></div>';
		}
		function setupContent2() {

			const flipFront2 = demo2.querySelector(".flipFront2")
			const flipBack2 = demo2.querySelector(".flipBack2")

			flipFront2.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-support tool.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Johns Hopkins will develop a single help and support tool for Workday</div><div class="card-learn-more"></div></div></div>';
			flipBack2.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>A complete knowledge base with robust search will help Workday users find immediate answers to important questions.”</span><hr><p>Help and support for Workday will be a singular experience across the institution, including a knowledge base and case management system staffed by experts.</p></div></div>';

		}
		function setupContent3() {

			const flipFront3 = demo3.querySelector(".flipFront3")
			const flipBack3 = demo3.querySelector(".flipBack3")

			flipFront3.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-expense reimbursment.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Expense reimbursements shifting to Workday</div><div class="card-learn-more"></div></div></div>';
			flipBack3.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>The move to Workday Expense will drive efficiency and reduce errors, enabling greater visibility into expense spend across Hopkins.”</span><hr><div>Workday Expense will replace the current system, providing a more intuitive, and mobile-enabled expense reimbursement experience</div></div></div>';
		}
		function setupContent4() {

			const flipFront4 = demo4.querySelector(".flipFront4")
			const flipBack4 = demo4.querySelector(".flipBack4")

			flipFront4.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-dashboard.png" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Workday will deliver real-time reports for administrative data</div><div class="card-learn-more"><a href="/news-&-announcements/workday-streamlines-business-data-and-reports-to-drive-new-insights/" class="learn-more">Learn More</a></div></div></div>';
			flipBack4.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>Standard Workday reports will become the go-to for insights. This shift means less time spent pulling data manually and more time focusing on what those insights mean for our work.” </span><hr> Workday’s real-time, user-friendly reports and dashboards integrate data across administrative areas and processes for better access and insights</div></div>';
		}
		function setupContent5() {

			const flipFront5 = demo5.querySelector(".flipFront5")
			const flipBack5 = demo5.querySelector(".flipBack5")

			flipFront5.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-benefits.svg" /></div><div class="card-tag">JHHS</div><div class="card-text blue">Benefits will be selected and administered in Workday</div><div class="card-learn-more"></div></div></div>';
			flipBack5.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHHS</div><span class="blue"><span class="begin-quote">“</span>With Workday Benefits, employees will experience streamlined viewing, updating, and managing of their coverage in one convenient location. Meanwhile, HR gains flexibility to make necessary changes with ease.”</span><hr><div>Workday’s benefits administration platform will replace the current system, aligning user experience with other human resources actions.</div></div></div>';
		}
		//function setupContent6() {
		// 
		//   const flipFront6 = demo6.querySelector(".flipFront6")
		//  const flipBack6 = demo6.querySelector(".flipBack6")
		//
		//	flipFront6.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-resident.svg" /></div><div class="card-tag">JHHS</div><div class="card-text blue">Johns Hopkins Resident Physicians HR will be managed in Workday</div><div class="card-learn-more"></div></div></div>';
		//  flipBack6.innerHTML = '<div class="card-back"><div class="article-text blue"><div class="card-tag">JHHS</div><p class="blue">HR processes include:</p><ul class="blue"><li>Compensation</li><li>Recruiting</li><li>Performance Management</li></ul><hr><p>Johns Hopkins Regional Physicians will move HR processes that share data with the organization to Workday.</p></div></div>';
		//}
		function setupContent7() {

			const flipFront7 = demo7.querySelector(".flipFront7")
			const flipBack7 = demo7.querySelector(".flipBack7")

			flipFront7.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-timekeeping.svg" /></div><div class="card-tag">JHU</div><div class="card-text">Workday will become the only timekeeping system</div><div class="card-learn-more"></div></div></div>';
			flipBack7.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU</div><span class="blue"><span class="begin-quote">“</span>Unified time management in Workday for JHU employees (including student employees) will standardize time entry and simplify user experience.”</span><hr><p>All JHU will move from existing systems to managing time on Workday, providing an improved user experience</p></div></div>';
		}
		function setupContent8() {

			const flipFront8 = demo8.querySelector(".flipFront8")
			const flipBack8 = demo8.querySelector(".flipBack8")

			flipFront8.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + (window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-self service.svg" /></div><div class="card-tag">JHU</div><div class="card-text">Effort reporting for grants will move to Workday</div><div class="card-learn-more"></div></div></div>';
			flipBack8.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU</div><span class="blue"><span class="begin-quote">“</span>Moving effort reporting from many systems to Workday will ensure better data, consistency, and enhanced integration with other administrative data to support improved sponsored projects reporting and analytics.”</span><hr><p>JHU will adopt Workday effort to streamline and integrate grants effort reporting.</p></div></div>';
		}

		setupContent1()
		setupContent2()
		setupContent3()
		setupContent4()
		setupContent5()
		//setupContent6()
		setupContent7()
		setupContent8()
		setupButton()
		var cardParent1 = document.getElementById("demo1");
		cardParent1.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button1').click();
		});
		var cardParent2 = document.getElementById("demo2");
		cardParent2.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button2').click();
		});
		var cardParent3 = document.getElementById("demo3");
		cardParent3.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button3').click();
		});
		var cardParent4 = document.getElementById("demo4");
		cardParent4.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button4').click();
		});
		var cardParent5 = document.getElementById("demo5");
		cardParent5.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button5').click();
		});
		//	var cardParent6 = document.getElementById("demo6");
		//	cardParent6.addEventListener("click", function() {
		//    // Trigger a click on the corresponding <a> tag
		////    document.querySelector('button').click();
		//		$(this).find('.button6').click();
		//  });
		var cardParent7 = document.getElementById("demo7");
		cardParent7.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button7').click();
		});
		var cardParent8 = document.getElementById("demo8");
		cardParent8.addEventListener("click", function () {
			// Trigger a click on the corresponding <a> tag
			//    document.querySelector('button').click();
			$(this).find('.button8').click();
		});
	}

	if ((window.location.host.indexOf('sightline.') !== -1) && (window.location.pathname.replace(/\/+$/, '') || '/') === '/sightline-milestones') {
		$('head').append('<link rel="stylesheet" type="text/css" href="/wp-content/themes/Johns-Hopkins-Enterprise/assets/css/timeline-style.css">');
		SLhtmlStr = '';
		SLhtmlStr += '<div class="ag-timeline-block"><section class="ag-section"><div class="ag-format-container"><div class="js-timeline ag-timeline"><div class="js-timeline_line ag-timeline_line"><div class="js-timeline_line-progress ag-timeline_line-progress"></div></div><div class="ag-timeline_list"><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Plan.svg" alt="Plan" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">September 2023-August 2024</div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Planning &amp; Readiness</div><div class="ag-timeline-card_desc"><p><strong>Planning is critical for the success of Sightline.</strong></p><p><strong>Milestones include:</strong></p><ul><li>Assessments and feedback sessions for collection of current-state pain points and opportunities</li><li>Budget preparations and approvals</li><li>Johns Hopkins leadership and Trustee approvals</li><li>Technology vendor evaluation and selection</li><li>Transformation planning and prioritization</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">September 2024-March 2025</div></div><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Prepare.svg" alt="Prepare" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Prepare</div><div class="ag-timeline-card_desc"><p><strong>Includes pre-implementation work to ensure the new technology is built around new ways of working.</strong></p><p><strong>Milestones include:</strong></p><ul><li>Implementation partner selection</li><li>Data cleanup</li><li>End-to-end process transformation and streamlining</li><li>Transformation initiatives across Johns Hopkins administrative functions (HR, Finance, Sponsored Research, and Supply Chain / Procurement) that affect users and staff throughout the enterprise</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Design.svg" alt="Design" class="icon img-fluid"/><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">April 2025-March 2026</div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Design &amp; Build</div><div class="ag-timeline-card_desc"><p><strong>Configure and prototype the technology tool to fit the needs of Johns Hopkins.</strong></p><p><strong>Milestones include:</strong></p><ul><li>Process simplification and redesign for HR, Payroll, Supply Chain / Procurement, Sponsored Research, and Finance </li><li>Technology connectivity planning and architecture with external systems</li><li>New processes (designed in prior phases) verification planning in sprints</li><li>Planning for existing technologies (that will continue in use across Johns Hopkins) and new administrative technology integration</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">April 2026-March 2027</div></div><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Build.svg" alt="Build" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Test &amp; Educate</div><div class="ag-timeline-card_desc"><p><strong>Begin testing and remediation to ensure the system, integrations, and reports are properly configured. </strong></p><p><strong>Milestones include:</strong></p><ul><li>Human-centered training refinement and piloting</li><li>Additional readiness workshops</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Test.svg" alt="Test" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">April 2027-June 2027</div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Train &amp; Deploy</div><div class="ag-timeline-card_desc"><p><strong>Prepare for go-live with necessary adjustments and administer required training for deployment. Dress Rehearsal before going live. </strong></p><p><strong>Milestones include:</strong></p><ul><li>System end-to-end and usability testing</li><li>Go-live readiness assessments </li><li>End user training on how to use, interact with, and leverage the new technology and business processes </li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">July 2027</div></div><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Go-live.svg" alt="Go Live" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Go Live</div><div class="ag-timeline-card_desc"><ul><li>Coordinated rollout of technology</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div><div class="js-timeline_item ag-timeline_item"><div class="ag-timeline-card_box"><div class="js-timeline-card_point-box ag-timeline-card_point-box"><div class="ag-timeline-card_point"><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Support.svg" alt="Go Live" class="icon img-fluid" /><img src="/wp-content/themes/Johns-Hopkins-Enterprise/assets/img/timeline/Complete.svg" alt="Complete" class="icon-active img-fluid" /></div></div><div class="ag-timeline-card_meta-box"><div class="ag-timeline-card_meta">July 2027+</div></div></div><div class="ag-timeline-card_item"><div class="ag-timeline-card_inner"><div class="ag-timeline-card_info"><div class="ag-timeline-card_title">Production Support</div><div class="ag-timeline-card_desc"><p><strong>Hypercare and sustainment continuously following go-live </strong></p><ul><li>Continued training and support resources</li></ul></div></div></div><div class="ag-timeline-card_arrow"></div></div></div></div></div></div></section></div>';
		$("#timeline").html(SLhtmlStr);
		(function ($) {
			$(function () {


				$(window).on('scroll', function () {
					fnOnScroll();
				});

				$(window).on('resize', function () {
					fnOnResize();
				});


				var agTimeline = $('.js-timeline'),
					agTimelineLine = $('.js-timeline_line'),
					agTimelineLineProgress = $('.js-timeline_line-progress'),
					agTimelinePoint = $('.js-timeline-card_point-box'),
					agTimelineItem = $('.js-timeline_item'),
					agOuterHeight = $(window).outerHeight(),
					agHeight = $(window).height(),
					f = -1,
					agFlag = false;

				function fnOnScroll() {
					agPosY = $(window).scrollTop();

					fnUpdateFrame();
				}

				function fnOnResize() {
					agPosY = $(window).scrollTop();
					agHeight = $(window).height();

					fnUpdateFrame();
				}

				function fnUpdateWindow() {
					agFlag = false;

					agTimelineLine.css({
						top: agTimelineItem.first().find(agTimelinePoint).offset().top - agTimelineItem.first().offset().top,
						bottom: agTimeline.offset().top + agTimeline.outerHeight() - agTimelineItem.last().find(agTimelinePoint).offset().top
					});

					f !== agPosY && (f = agPosY, agHeight, fnUpdateProgress());
				}

				function fnUpdateProgress() {
					$('.ag-timeline_line-progress').css('display', 'block');
					var agTop = agTimelineItem.last().find(agTimelinePoint).offset().top;

					i = agTop + agPosY - $(window).scrollTop();
					a = agTimelineLineProgress.offset().top + agPosY - $(window).scrollTop();
					n = agPosY - a + agOuterHeight / 2;
					i <= agPosY + agOuterHeight / 2 && (n = i - a);
					agTimelineLineProgress.css({ height: n + "px" });

					agTimelineItem.each(function () {
						var agTop = $(this).find(agTimelinePoint).offset().top;
						$('.js-ag-active:first-child').find('img.icon').toggle();
						$('.js-ag-active:first-child').find('img.icon-active').toggle();
						$('.js-ag-active:nth-child(2)').find('img.icon').toggle();
						$('.js-ag-active:nth-child(2)').find('img.icon-active').toggle();
						(agTop + agPosY - $(window).scrollTop()) < agPosY + .5 * agOuterHeight ? $(this).addClass('js-ag-active') : $(this).removeClass('js-ag-active');
						$('.js-ag-active:first-child').find('img.icon').toggle();
						$('.js-ag-active:first-child').find('img.icon-active').toggle();
						$('.js-ag-active:nth-child(2)').find('img.icon').toggle();
						$('.js-ag-active:nth-child(2)').find('img.icon-active').toggle();
					})
				}

				function fnUpdateFrame() {
					agFlag || requestAnimationFrame(fnUpdateWindow);
					agFlag = true;
				}


			});
		})(jQuery);
	}
});

