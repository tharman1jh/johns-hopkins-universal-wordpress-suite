<?php wp_footer();?>
<footer>
		<div class="container py-5">
			<div class="row">
				<div class="col-lg-3"><a class="footer-logo" href="/"><img src="<?php
					$siteProfilePage = get_page_by_path( 'site-profile', '', 'page' );
					bloginfo('template_url'); ?>/assets/img/JHU_logo_white.svg" width="227px" height="43px" alt="Johns Hopkins University Logo" /></a></div>
				<?php
					if( get_field('footer_location', $siteProfilePage)): ?>
				<div id="footerLocation" class="col-lg">
					<p id="locationInfo"><?php echo nl2br( esc_html( get_field('footer_location', $siteProfilePage->ID, true) ));?>
					</p>
				</div>
				<?php else :?>
				<?php endif; ?>
				<?php
					if( get_field('contact_number', $siteProfilePage) || get_field('contact_email', $siteProfilePage)): ?>
				<div id="footerContact" class="footer-contact col-lg">
					
					<p>
					<?php the_field('contact_number', $siteProfilePage->ID);?>
					</p>
					
					<p><a href="mailto:<?php the_field('contact_email', $siteProfilePage->ID);?>"><?php the_field('contact_email', $siteProfilePage->ID);?></a></p>
					
				</div>
				<?php else :?>
					
				<?php endif; ?>
				<?php
					if( get_field('twitter_url', $siteProfilePage) || get_field('facebook_url', $siteProfilePage) || get_field('linked_in_url', $siteProfilePage)): ?>
				<div id="footerSocial" class="col-lg">
					<ul class="social-nav">
						<?php
					if( get_field('twitter_url', $siteProfilePage)): ?>
						<li id="twitterLI"><a id="twitterLink" target="_blank" href="<?php the_field('twitter_url', $siteProfilePage->ID);?>"><img src="<?php bloginfo('template_url'); ?>/assets/img/Twitter.svg" width="33px" height="33px" alt="Twitter Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('facebook_url', $siteProfilePage)): ?>
						<li id="facebookLI"><a id="facebookLink" target="_blank" href="<?php the_field('facebook_url', $siteProfilePage->ID);?>"><img src="<?php bloginfo('template_url'); ?>/assets/img/Facebook.svg" width="33px" height="33px" alt="Facebook Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('linked_in_url', $siteProfilePage)): ?>
						<li id="linkedinLI"><a id="linkedinLink" target="_blank" href="<?php the_field('linked_in_url', $siteProfilePage->ID);?>"><img src="<?php bloginfo('template_url'); ?>/assets/img/Linked_in.svg" width="33px" height="33px" alt="LinkedIn Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
					</ul>
				</div>
				<?php else :?>
				<?php endif; ?>
			</div>
			<hr />
			<div class="copyright">Copyright @ <?php echo date("Y"); ?> The Johns Hopkins University. All rights reserved.</div>
		</div>
		
	</footer>
<script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" integrity="sha384-rOA1PnstxnOBLzCLMcre8ybwbTmemjzdNlILg8O7z1lUkLXozs4DHonlDtnE7fpc" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
<script type="text/javascript" language="javascript">
	// Open the full screen search box
function openSearch() {
  document.getElementById("myOverlay").style.display = "block";
	 $('.search-field').focus();
}

// Close the full screen search box
function closeSearch() {
  document.getElementById("myOverlay").style.display = "none";
	if (location.hash == '#myOverlay') {
        location.hash = '';
    }
	
}

// Handle ESC key (key code 27)
document.addEventListener('keyup', function(e) {
    if (e.keyCode == 27) {
        closeSearch();
    }
});

</script>
<!--<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>-->
		<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js" integrity="sha256-DI6NdAhhFRnO2k51mumYeDShet3I8AKCQf/tf7ARNhI=" crossorigin="anonymous"></script>
<!--		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>-->
		<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/assets/js/jquery.maskedinput.min.js"></script>
		<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/assets/js/client.js"></script>
<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/evo-calendar/js/evo-calendar.js?ver=1" id="calendarjs-js"></script>
<script type="text/javascript" language="javascript">
		 $(document).ready(function(ev){
			$('#custom_carousel').on('slide.bs.carousel', function (evt) {
			  $('#custom_carousel .controls li.active').removeClass('active');
			  $('#custom_carousel .controls li:eq('+$(evt.relatedTarget).index()+')').addClass('active');
			})
		});
	</script>
<!-- <script type="text/javascript" src="<!--?php bloginfo('stylesheet_directory'); ?>/change_calendar_api_response.json"></script>-->
<script>
				// initialize your calendar, once the page's DOM is ready
				$(document).ready(function() {
					$('#myCalendar').evoCalendar({
						calendarEvents: myEvents,
						'todayHighlight': true
					})
				})
				myEvents = [
					<?php
						$today = date("F d, Y g:i");
						$sixmonthsago = date("F d, Y g:i a",strtotime("-6 months"));
						
							
						$changecontrol_query_args = array(
							'post_type' => 'event-calendar',
							'posts_per_page' => -1,
//							'meta_query' => array(
//								array(
//									'key'     => 'end_datetime',
//									'value'   => array( $sixmonthsago ),
//									'compare' => '>=',
//								),
//							)
						);

						$changecontrol_query = new WP_Query( $changecontrol_query_args );
						if ( $changecontrol_query->have_posts() ) {
						 
							while ( $changecontrol_query->have_posts() ) {
								$changecontrol_query->the_post(); 
								$title = get_field('event_title');
								$eventLocation = get_field('event_location');
								$locationAddress = get_field('location_address');
								$fullDescription = get_field('event_full_description');
								$myStartDateTime = get_field('start_datetime');	
								$myEndDateTime = get_field('end_datetime');
								$dateStartTime = new DateTime($myStartDateTime);
								$dateEndTime = new DateTime($myEndDateTime);
								$dateStart = $dateStartTime->format('M d, Y');
								$timeStart = get_field('event_start_time_description');
								$timeEnd = get_field('event_end_time_description');
								$compareNewDateStart = new DateTime($myStartDateTime);
								$compareNewDateEnd = new DateTime($myEndDateTime);
								$compareStartDate = $compareNewDateStart->format('M d, Y');	
								$compareEndDate =  $compareNewDateEnd->format('M d, Y');
								if($compareStartDate === $compareEndDate) {
									$dateEnd = $dateEndTime->format('M d, Y');
								} else {
									$dateEnd = $dateEndTime->format('M d, Y');
								}
								$shortDescription = get_field('event_short_description');
								$eventRegistration = get_field('event_registration');
								
								$description = "<span class='control-number'>".  addslashes($title) ."</span><span class='location'><span class='location-mode " . $eventLocation . "'>". addslashes($eventLocation) ."</span><br><span class='location-address'>". addslashes($locationAddress) ."</span></span><span class='date'>". $dateStart . "&nbsp;" . $timeStart ." - ". $dateEnd . "&nbsp;" . $timeEnd ."</span><span class='short-description'>". addslashes($shortDescription) ."</span> <span class='full-description'>". addslashes($fullDescription) ."</span> <span class='event-registration'><a target='_blank' href='". $eventRegistration ."'>". $eventRegistration ."</a></span>";

                                $description = str_replace("\n", "<br>", $description); // remove new lines

                                $description = str_replace("\r", "", $description); // remove carriage returns
									?>
										{
										id:"event_<?php echo get_the_ID(); ?>", //event_id
										name:"<?php echo the_field('event_title'); ?>", //title
//										location:"<!?php echo the_field(addslashes($location)); ?>", //title
										<?php if ($compareStartDate === $compareEndDate) {?>
										date: "<?php echo $dateStart?>",
								   		<?php }else{ ?>	
										date: ["<?php echo $dateStart ?>", "<?php echo $dateEnd ?>"],
											<?php } ?>//start_datetime
										description: "<?php echo $description; ?>", // Event description (optional)
										type:"event", //type
										everyYear:false
			
										},	
										
									<?php 
								 
							}
						 } 
						 ?>
						
						  // more events here
						],
					
					
					// selectMonth
					$('#myCalendar').on('selectMonth', function(event, activeMonth, monthIndex) {
						$('.event-list').empty();
						$('.event-header p').empty();
					});
						// selectEvent
					$('#myCalendar').on('selectEvent', function(event, activeEvent, event_data) {
						var getTitle = document.querySelectorAll('.event-title');
						// getActiveDate
						$('.modal-title').html(activeEvent.name);
						$('.modal-body').html(activeEvent.description, activeEvent.type);
						
					});
					
				</script>
<!-- Modal -->
<div class="modal fade" id="eventDetailModal" tabindex="-1" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="eventDetailModalLabel"></h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>