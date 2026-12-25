// Javascript
var tempID = 0;
var tempNm = "";
$(function () {

	$('#histTable,#apvTable,#pdgTable,#rjcTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [6]
		}],
		"paging": false,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	$("#histTable").footable();
});

function confirmation(d){
	var base = base_url + "Attendance/delete?d="+d;
    //alert(base)
    var r = confirm("Are you sure?");
    if (r == true) {
    	window.location.assign(base);
    }
}

$(document).ready(function(e) {

	// Empty
});