	// Setup the CeDiploma data for the form
	var uri = 'https://secure.cecredentialtrust.com:8086/api/WebAPI/Clientvalidate';
	var clientId = '59C95752-4244-4B72-993F-4D11FD12D8E9';

	$(document).ready(function () {
		// setup data popovers
		$('[data-toggle="popover"]').popover({
			container: 'body'
		});

		// setup mask
		$("#CeDiD").mask("****-****-****");
	});

	function neutralReponse() {
		return '<div class="well"><ul>' +
		'<li>We cannot validate the CeDiD at this time.</li>' +
		'<li>The information provided does not match the information on record, or there was a connection error.</li>' +
		'<li>Please contact <a href="mailto:registrar@sampleuniversity.edu?subject=CeDiploma Information Request" data-rel="external" target="_blank">registrar@sampleuniversity.edu</a> for assistance. When you do, please provide the student name and CeDiD.</li>' +
		'</ul></div>'
	}

	function validate() {
		var now = new Date();
		var dateToPrint = now.toUTCString();
		//var dateToPrint = now.getFullYear() + '-' + ('0' + (now.getMonth() + 1)).slice(-2) + '-' + ('0' + now.getDate()).slice(-2) + ' ' + ('0' + (now.getHours() + 1)).slice(-2) + ':' + ('0' + now.getMinutes()).slice(-2) + ':' + ('0' + now.getSeconds()).slice(-2);
		var id = $('#CeDiD').val();
		var nm = $('#UserFirstTwoLetters').val();
		$.getJSON(uri + '/' + clientId + '/' + id + '/' + nm)
		.done(function (data) {
			var trHTML = '';
			$.each(data, function (i, item) {
				if (item.ValidStatus == 'VALID') {
					trHTML +=
					'<tr><td style="width: 20%;">' + '<strong>CeDiD:</strong>' + '</td><td style="width: 79%;">' + item.CeDiplomaID + '</td></tr>' +
					'<tr><td>' + '<strong>Name:</strong>' + '</td><td>' + item.Name + '</td></tr>' +
					'<tr><td>' + '<strong>Degree:</strong>' + '</td><td>' + item.Degree1 + '</td></tr>' +
					'<tr><td>' + '<strong>Major:</strong>' + '</td><td>' + item.Major1 + '</td></tr>' +
					'<tr><td>' + '<strong>Conferral Date:</strong>' + '</td><td>' + item.ConferralDate + '</td></tr>'
					;
					$('#result_table').empty().append(trHTML);
					$('#successfail_result').empty().append('<br /><strong>This is a Valid CeDiploma</strong><br />Validated: ' + dateToPrint);
				}
				else {
					$('#result_table').html('');
					$('#successfail_result').empty().append(neutralReponse());
				}
			});
		})
		.fail(function (jqXHR, textStatus, err) {
			//$('#result').text('Error: ' + err);
			$('#result_table').html('');
			$('#successfail_result').empty().append(neutralReponse());
		});
	}
