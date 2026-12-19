// Legacy card-flip script (env-agnostic).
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

/**
 * Just setup. Not important for the demo.
 */
const demo1 = document.querySelector("#demo1")
const demo2 = document.querySelector("#demo2")
const demo3 = document.querySelector("#demo3")
const demo4 = document.querySelector("#demo4")
const demo5 = document.querySelector("#demo5")
const demo6 = document.querySelector("#demo6")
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
  const button6 = demo6.querySelector("button.button6")
  const card6 = demo6.querySelector(".card6")
  const button7 = demo7.querySelector("button.button7")
  const card7 = demo7.querySelector(".card7")
  const button8 = demo8.querySelector("button.button8")
  const card8 = demo8.querySelector(".card8")
  
  button1.addEventListener("click", () => flipCard(card1))
	button2.addEventListener("click", () => flipCard(card2))
	button3.addEventListener("click", () => flipCard(card3))
	button4.addEventListener("click", () => flipCard(card4))
	button5.addEventListener("click", () => flipCard(card5))
	button6.addEventListener("click", () => flipCard(card6))
	button7.addEventListener("click", () => flipCard(card7))
	button8.addEventListener("click", () => flipCard(card8))
}

function setupContent1() {
  const flipFront1 = demo1.querySelector(".flipFront1")
  const flipBack1 = demo1.querySelector(".flipBack1")
  
  flipFront1.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-training.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text blue">Workday will offer one-stop for self-service &amp; administrative tasks</div><div class="card-learn-more"></div></div></div>';
  flipBack1.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><div class="card-tag">JHU &amp; JHHS</div><ul class="blue"><li>Payslips</li><li>W-2 and personal information</li><li>Goals and reviews</li><li>Expense reimbursements</li></ul><hr><p>Workday will gather self-service and administrative functions on one, customized home page with relevant notifications and easy search.</p></div></div>';
}
function setupContent2() {
  
  const flipFront2 = demo2.querySelector(".flipFront2")
  const flipBack2 = demo2.querySelector(".flipBack2")

	flipFront2.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-support tool.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Johns Hopkins will develop a single help and support tool for Workday</div><div class="card-learn-more"></div></div></div>';
  flipBack2.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>“A complete knowledge base with robust search will help Workday users find immediate answers to important questions.”</span><hr><p>Help and support for Workday will be a singular experience across the institution, including a knowledge base and ticketing system staffed by experts.</p></div></div>';
	
}
function setupContent3() {
 
   const flipFront3 = demo3.querySelector(".flipFront3")
  const flipBack3 = demo3.querySelector(".flipBack3")

	flipFront3.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-expense reimbursment.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Expense reimbursements shifting to Workday</div><div class="card-learn-more"></div></div></div>';
  flipBack3.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>“The move to Workday Expense will drive efficiency and compliance and enable greater visibility into expense spend across Hopkins.”</span><hr><div>Workday Expense will replace the current system, providing a more intuitive and accessible pathway for reimbursement.</div></div></div>';
}
function setupContent4() {
 
   const flipFront4 = demo4.querySelector(".flipFront4")
  const flipBack4 = demo4.querySelector(".flipBack4")

	flipFront4.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-expense reimbursment.svg" /></div><div class="card-tag">JHU &amp; JHHS</div><div class="card-text">Workday will deliver real-time reports for administrative data</div><div class="card-learn-more"><a href="/news-&-announcements/workday-streamlines-business-data-and-reports-to-drive-new-insights/" class="learn-more">Learn More</a></div></div></div>';
  flipBack4.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU &amp; JHHS</div><span class="blue"><span class="begin-quote">“</span>Standard Workday reports will become the go-to for insights. This shift means less time spent pulling data manually and more time focusing on what those insights mean for our work.” </span><hr> Workday’s real-time, user-friendly reports and dashboards integrate data across administrative areas and processes for better access and insights</div></div>';
}
function setupContent5() {
 
   const flipFront5 = demo5.querySelector(".flipFront5")
  const flipBack5 = demo5.querySelector(".flipBack5")

	flipFront5.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-benefits.svg" /></div><div class="card-tag">JHHS</div><div class="card-text blue">Benefits will be selected and administered in Workday</div><div class="card-learn-more"></div></div></div>';
  flipBack5.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHHS</div><span class="blue"><span class="begin-quote">“</span>“With Workday Benefits, employees will experience streamlined viewing, updating, and managing their coverage in one convenient location. Meanwhile, HR gains flexibility to make necessary changes with ease.”</span><hr><div>Workday’s benefits administration platform will replace the current system, aligning user experience with other human resources actions.</div></div></div>';
}
function setupContent6() {
 
   const flipFront6 = demo6.querySelector(".flipFront6")
  const flipBack6 = demo6.querySelector(".flipBack6")

	flipFront6.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-resident.svg" /></div><div class="card-tag">JHHS</div><div class="card-text blue">Johns Hopkins Resident Physicians HR will be managed in Workday</div><div class="card-learn-more"></div></div></div>';
  flipBack6.innerHTML = '<div class="card-back"><div class="article-text blue"><div class="card-tag">JHHS</div><p class="blue">HR processes include:</p><ul class="blue"><li>Compensation</li><li>Recruiting</li><li>Performance Management</li></ul><hr><p>Johns Hopkins Regional Physicians will move HR processes that share data with the organization to Workday.</p></div></div>';
}
function setupContent7() {
 
   const flipFront7 = demo7.querySelector(".flipFront7")
  const flipBack7 = demo7.querySelector(".flipBack7")

	flipFront7.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-timekeeping.svg" /></div><div class="card-tag">JHU</div><div class="card-text">Workday will become the only timekeeping system</div><div class="card-learn-more"></div></div></div>';
  flipBack7.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU</div><span class="blue"><span class="begin-quote">“</span>“Unified time management for JHU employees and students in Workday will standardize time entry and simplify user experience. This marks a significant step toward a future-ready administrative environment.”</span><hr><p>All JHU will move from existing systems to managing time on Workday, providing an improved user experience</p></div></div>';
}
function setupContent8() {
 
   const flipFront8 = demo8.querySelector(".flipFront8")
  const flipBack8 = demo8.querySelector(".flipBack8")

	flipFront8.innerHTML = '<div class="card-front"><div class="article-text"><div class="card-icon"><img src="' + ((window.JHU_ENV && (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl)) ? (window.JHU_ENV.stylesheetUrl || window.JHU_ENV.themeUrl).replace(/\/$/, '') + '/' : '/wp-content/themes/Johns-Hopkins-Enterprise/') + 'assets/img/card-flip/icon-self service.svg" /></div><div class="card-tag">JHU</div><div class="card-text">Effort reporting for grants will move to Workday</div><div class="card-learn-more"></div></div></div>';
  flipBack8.innerHTML = '<div class="card-back"><div class="article-text"><div class="card-tag">JHU</div><span class="blue"><span class="begin-quote">“</span>“Workday will be an easier reporting system. It consolidates some of the many systems researchers visit for grants information.”</span><hr><p>JHU will adopt Workday effort to streamline and integrate grants effort reporting.</p></div></div>';
}

setupContent1()
setupContent2()
setupContent3()
setupContent4()
setupContent5()
setupContent6()
setupContent7()
setupContent8()
setupButton()
	$('.card1').click(function() {
        $('.button1').trigger('click');
    });
//}