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
	$("#apvTable").footable();
	$("#pdgTable").footable();
	$("#rjcTable").footable();
});

$(document).ready(function(e) {
	$("body").on("click", ".btViewReason", function(e) {
		var reason = $(this).attr("data-reason");
		$("#reasonBox").val(reason);
		$("#reasonDialog").modal("show");
	});

	$("body").on("click", ".btTukar", function(e) {
		var id = $(this).attr("data-id");
		var img = $(this).attr("data-img");
		var title = $(this).attr("data-title");
		var nama = $(this).attr("data-nama");
        var email = $(this).attr("data-email");
        var phone = $(this).attr("data-phone");
        var addr = $(this).attr("data-address");
        var kode = $(this).attr("data-kode");
        var tglkeluar = $(this).attr("data-tglkeluar");
        var tgljoin = $(this).attr("data-tgljoin");
        var tglaaji = $(this).attr("data-tglaaji");
        var fileaaji = $(this).attr("data-fileaaji");
        var filepruforce = $(this).attr("data-filepruforce");
		tempID = id;
		tempNm = "";
		$("#imgHadiah").attr("src", base_url + "uploads/profile/" + img);
		$("#titleSpan").html(title);
		$("#descSpan").html(nama);
        $("#descSpan2").html(email);
        $("#descSpan3").html(phone);
        $("#descSpan4").html(addr);
        $("#descSpan5").html(kode);
        $("#descSpan7").html(tglkeluar);
        $("#descSpan8").html(tgljoin);
        $("#descSpan9").html(tglaaji);
        $("#descSpan10").html(fileaaji != null && fileaaji != "" ? "<a href='" + base_url + "uploads/partner/" + fileaaji + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>" : "-");
        $("#descSpan11").html(filepruforce != null && filepruforce != "" ? "<a href='" + base_url + "uploads/partner/" + filepruforce + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>" : "-");
		$("#tukarDialog").modal("show");
	});


	$("body").on("click", "#btCommitTukar", function(e) {
		var jml = $("#numQty").val();
		$.ajax({
			url: base_url + "Prize/tukarpoin",
			type: "POST",
			dataType: "html",
			data: "hadiahID=" + tempID + "&jml=" + jml,
			success: function(result) {
				console.log(result);
				if (result != "") {
					showFlashMessage("Error, " + result, "danger");
				} else {
					showFlashMessage("Sukses, request penukaran poin sudah dikirimkan, menunggu approval admin !", "success");
					$("#tukarDialog").modal("hide");
					window.setTimeout(function() { window.location.reload() }, 3000);
				}
			},
			error: function(result) {
				console.log(result);
				showFlashMessage("Error, gagal mengirimkan request penukaran poin !", "danger");
			}
		})
	})
});