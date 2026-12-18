<?php
/**
 * The template for displaying Credential Validation
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Google Custom Search Results Template
 * @package Johns Hopkins University
 */
get_header();
?>
	<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Share+Tech+Mono" type="text/css">

	<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/assets/css/client.css" type="text/css">
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading">
						<?php if ( has_excerpt() ) {
							the_excerpt;
							} else { 
							the_title();
					} ?>
					</h1>
				</div>
			</div>
		</div>
	</div>
<div class="container">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</div>
<main role="main" id="main" tabindex="-1">
	
	<section id="mainContent" class="container pt-2">

<div class="container">
		
			<div class="row padbot20">
				<div class='col-md-12'>
					<div>
						<h1>CeDiploma Validation</h1>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">

					<div class="form-horizontal">
						<div class="row">

							<div class="col-md-6">

								<div class="form-group">
									<div class="col-md-6 labelgray">
										<label>Please enter CeDiD <a style="display: inline-block; text-decoration: none; border: none; color: #23527c;" id="myCeDiDPopup" href="#myCeDiDModal" role="button" data-toggle="modal" title="Additional information"><i class="fas fa-question-circle"></i></a><br />(not case sensitive)</label>
									</div>
									<div class="col-md-5">
										<input class="CeDiDNumber text-box single-line" data-masked-input="wwww-wwww-wwww" data-val="true" data-val-regex="____-____-____ format required." data-val-regex-pattern="(([a-zA-Z0-9]{4})[-]([a-zA-Z0-9]{4})[-]([a-zA-Z0-9]{4}))" data-val-required="The CeDiD field is required." id="CeDiD" maxlength="14" name="CeDiD" placeholder="____-____-____" type="text" value="" style="width:246px; min-width:246px;" />
										<div class="AlphaNumericKey">
											<img id="SUCeDiDNumbers" src=https://cedimages.blob.core.windows.net/publicimages/Content/Images/CeDiplomaImages/AlphaNumericKey_221x22.png alt="Alphanumeric Key" />
										</div>
									</div>
								</div>

								<div class="form-group">
									<div class="col-md-6 labelgray">
										<label>Enter the first two letters of the name as it appears on the diploma</label>
									</div>
									<div class="col-md-5">
										<input class="CeDiDNumber text-box single-line" data-masked-input="99" data-val="true" data-val-length="Must be 2 characters." data-val-length-max="2" data-val-length-min="2" data-val-required="The UserName field is required." id="UserFirstTwoLetters" maxlength="2" name="UserFirstTwoLetters" placeholder="__" style="width:3em;" type="text" value="" />
									</div>
								</div>								

								<div class="form-group">
									<div class="col-md-6">
										<input type="button" id="Validate" value="Validate" onclick="validate();" class="btn btn-success" title="Validate CeDiploma" style="font-size: 1em; padding: 0.5em 1em; margin: 20px 0 0;"/>
										
									</div>
								</div>

								<div class="form-group padtop0">
									<div class="col-md-12">
										<img id="SULogoimg1" style="margin: 20px 0;" src=https://cedimages.blob.core.windows.net/publicimages/Content/Images/CeDiplomaImages/poweredbyCeCredentialTrustLogo_206x50.png alt="Powered by CeCredential TRUST" />
									</div>
								</div>

							</div>

						</div>
					</div>

				</div>

				<a href="http://www.onlinewebfonts.com" style="display:none; font-size:0;">oNline Web Fonts</a>

				<div class="container">
					<div class="row">
						<div class="col-md-6 py-3">
							<hr class="hr-gray" />
							<h4>Apostille:</h4>
							<p class="text-justify">
								Contact the intended Recipient; however, an Apostille is neither required nor necessary. The CeDiploma has legal standing, is non-repudiating, and can be validated through the University&rsquo;s website to provide absolute confidence in the credential&rsquo;s authenticity. Questions pertaining to credential validation may be directed to the <a href="https://seam.jhu.edu/contact/" target="_blank">Office of Student Enrollment and Account Management</a>.
							</p>
						</div>
					</div>

					<div class="row padtop0">
						<div class="col-md-6">
							<p id='successfail_result' style="font-size:1.2em;"></p>
							<!-- old style style="border:1px solid blue;" -->
							<table id="result_table" class="table table-bordered table-striped"></table>
						</div>
					</div>

				</div>
			</div>

			<!-- Modal HTML -->
			<div id="myCeDiDModal" class="modal fade">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Certified Electronic Document ID</h4>
						</div>
						<div class="modal-body">
							
							<div class="outercenter">
								<img id="img01" src=https://cedimages.blob.core.windows.net/publicimages/Content/Images/CeDiplomaImages/SUCeDiplomaValidationCeDiDClip200x163.png alt="Sample University CeDiD" class="modal-content">
							</div>
							<p class="text-warning text-center">The CeDiD&#8482 is located in the<br />upper corner of the CeDiploma<span style='font-size: smaller;'><sup>&#174</sup></span>.</p>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
							
						</div>
					</div>
				</div>
			</div>

		</div>
	</section>
</main>
		
<?php
get_footer();
