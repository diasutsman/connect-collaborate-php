// Javascript
var tempID = 0;
var tempNm = "";
$(function () {

	$('#histTable,#apvTable,#pdgTable,#rjcTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [4]
		}],
		"paging": false,
		"lengthChange": false,
		"searching": false,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	$("#histTable").footable();
});

$(document).ready(function(e) {

	$("body").on("click", ".btTukar", function(e) {
		var id = $(this).attr("data-id");
		var img = $(this).attr("data-img");
		var title = $(this).attr("data-title");
		var nama = $(this).attr("data-nama");
        var email = $(this).attr("data-email");
        var phone = $(this).attr("data-phone");
        var addr = $(this).attr("data-address");
		tempID = id;
		tempNm = "";
		$("#imgHadiah").attr("src", base_url + "uploads/profile/" + img);
		$("#titleSpan").html(title);
		$("#descSpan").html(nama);
        $("#descSpan2").html(email);
        $("#descSpan3").html(phone);
        $("#descSpan4").html(addr);
		$("#tukarDialog").modal("show");
	});
});