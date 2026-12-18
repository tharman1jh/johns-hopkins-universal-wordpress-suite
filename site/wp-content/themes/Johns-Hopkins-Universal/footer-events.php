<?php wp_footer();?>
<footer class="footer bg-white">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-sm-12 mr-auto navbar-brand"></div>
        <!--div class="col-lg-5 col-sm-12 ml-auto navbar-sub-brand"><a href="http://tic.jh.edu" target="blank">Designed &amp; Developed by The Johns Hopkins Technology Innovation Center</a></div-->
      </div>
    </div>
</footer>
<script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" integrity="sha384-rOA1PnstxnOBLzCLMcre8ybwbTmemjzdNlILg8O7z1lUkLXozs4DHonlDtnE7fpc" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
<script type="text/javascript" language="javascript">
		 jQuery(function($) {
			$('#custom_carousel').on('slide.bs.carousel', function (evt) {
			  $('#custom_carousel .controls li.active').removeClass('active');
			  $('#custom_carousel .controls li:eq('+$(evt.relatedTarget).index()+')').addClass('active');
			})
		});
	</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-S9PKJVCGPV"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-S9PKJVCGPV');
</script>

<!-- <script type="text/javascript" src="<!--?php bloginfo('stylesheet_directory'); ?>/change_calendar_api_response.json"></script>-->
<script>
				// initialize your calendar, once the page's DOM is ready
				jQuery(function($) {
					$('#myCalendar').evoCalendar({
						calendarEvents: myEvents,
						'todayHighlight': true
					})
					setTimeout(function() {
						var sidebarTitle = $('#sidebarToggler').attr('title');
						$('#sidebarToggler').attr('aria-label', sidebarTitle);
						$('#sidebarToggler button.icon-button').attr('aria-label', sidebarTitle);
					}, 100);
				})
				myEvents = [
					<?php
						$today = date("F d, Y g:i");
						$sixmonthsago = date("F d, Y g:i a",strtotime("-6 months"));
						
							
						$changecontrol_query_args = array(
							'post_type' => 'event-calendar',
							'posts_per_page' => 100,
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