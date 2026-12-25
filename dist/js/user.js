// Javascript
$(function () {
	// $('#userTable').DataTable({
	// 	"columnDefs": [{
	// 		"defaultContent": "-",
	// 		"targets": "_all",
	// 		"orderable": false, "targets": [1,9]
	// 	}],
	// 	"paging": true,
	// 	"lengthChange": false,
	// 	"searching": true,
	// 	"ordering": true,
	// 	"info": true,
	// 	"autoWidth": false
	// });

	// $('#assessorTable').DataTable({
	// 	"columnDefs": [{
	// 		"defaultContent": "-",
	// 		"targets": "_all",
	// 		"orderable": false, "targets": [1,6]
	// 	}],
	// 	"paging": true,
	// 	"lengthChange": false,
	// 	"searching": true,
	// 	"ordering": true,
	// 	"info": true,
	// 	"autoWidth": false
	// });

	// $('#adminTable').DataTable({
	// 	"columnDefs": [{
	// 		"defaultContent": "-",
	// 		"targets": "_all",
	// 		"orderable": false, "targets": [1,6]
	// 	}],
	// 	"paging": true,
	// 	"lengthChange": false,
	// 	"searching": true,
	// 	"ordering": true,
	// 	"info": true,
	// 	"autoWidth": false
	// });

	$("#btnImport").click(function (e) {
		$("#uploadDialog").modal("show");
	});
});

function doit() {
	$("#productView").submit();
}

function confirmation(d) {
	var base = base_url + "User/Delete?d=" + d;
	//alert(base)
	var r = confirm("Are you sure?");
	if (r == true) {
		window.location.assign(base);
	}
}

var tempUserID, tempClassID;
var listUser = new Array();
$(document).ready(function (e) {
	$("body").on("click", "#btEdit1", function (e) {
		$(".value1").hide();
		$(".field1").fadeIn("slow");
		$(".vfield1").css("visibility", "visible");
		$("#btEdit1").hide();
		$("#btSave1").fadeIn("slow");
		$("#btCancel1").fadeIn("slow");
		setTimeout(function() { $(".chosen").chosen("destroy"); $(".chosen").chosen(); }, 200);
	});

	$("body").on("click", "#btSave1", function (e) {
		var formData = new FormData(); // Select the form by its ID and pass it to FormData

		// Add the photo file to FormData
		if ($('#fnPhoto')[0].files.length > 0) {
			var file = $('#fnPhoto')[0].files[0];
			formData.append('fnPhoto', file);
		}

		// Add the description parameter to FormData
		var name = $('#txtName').val();
		formData.append('name', name);

		$.ajax({
			url: base_url + 'Home/save_name', // Change this to your server-side script handling the upload
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
			success: function (result) {
				console.log(result);
				$("#valName").html(name);
				if (result != "") {
					$("#photoUrl").val(result);
					$('#imgPhoto').attr('src', base_url + "uploads/profile/" + result);
				}
				$("#fnPhoto").val("");
				$(".value1").fadeIn("slow");
				$(".field1").fadeOut("fast");
				$(".vfield1").css("visibility", "hidden");
				$("#btCancel1").hide();
				$("#btSave1").hide();
				$("#btEdit1").fadeIn("slow");
				showFlashMessage("Success, profile saved successfully !", "success");
			},
			error: function (result) {
				console.error(result);
				showFlashMessage("Error, error when saving photo data !", "danger");
			}
		});
	});

	$("body").on("click", "#btCancel1", function (e) {
		$(".value1").fadeIn("slow");
		$(".field1").fadeOut("fast");
		$(".vfield1").css("visibility", "hidden");
		$("#fnPhoto").val("");
		$("#btCancel1").hide();
		$("#btSave1").hide();
		$("#btEdit1").fadeIn("slow");
		$('#imgPhoto').attr('src', base_url + "uploads/profile/" + $("#photoUrl").val());
	});

	$("body").on("click", "#btEdit2", function (e) {
		$(".value2").fadeOut("fast");
		$(".field2").fadeIn("slow");
		$("#btEdit2").hide();
		$("#btSave2").fadeIn("slow");
		$("#btCancel2").fadeIn("slow");
		setTimeout(function() { $(".chosen").chosen("destroy"); $(".chosen").chosen(); }, 200);
	});

	$("body").on("click", "#btSave2", function (e) {
		if (window.innerWidth <= 786) {
			var name = $("#txtFullName2").val();
			var spouseNm = $("#txtSpouseName2").val();
			var gender = $("#cbGender2").val();
			var email = $("#txtEmail2").val();
			var phone = $("#txtPhone2").val();
			var agent_code = $("#txtAgentCode2").val();
			var spouse_code = $("#cbSpouseCode2").val();
			var unit_code = $("#txtUnitCode2").val();
		} else {
			var name = $("#txtFullName").val();
			var spouseNm = $("#txtSpouseName").val();
			var gender = $("#cbGender").val();
			var email = $("#txtEmail").val();
			var phone = $("#txtPhone").val();
			var agent_code = $("#txtAgentCode").val();
			var spouse_code = $("#cbSpouseCode").val();
			var unit_code = $("#txtUnitCode").val();
		}


		$.ajax({
			url: base_url + "Home/save_profile",
			type: "POST",
			dataType: "html",
			data: "name=" + name + "&spouseNm=" + spouseNm + "&spouse_code=" + spouse_code + "&unit_code=" + unit_code + "&gender=" + gender + "&email=" + email + "&phone=" + phone + "&agent_code=" + agent_code,
			success: function (result) {
				console.log(result);
				$("#valFullName").html(name);
				$("#valSpouseName").html(spouseNm);
				$("#valName").html(name);
				$("#valGender").html((gender == "M") ? "Male" : "Female");
				$("#valEmail").html(email);
				$("#valPhone").html(phone);
				$("#valAgentCode").html(agent_code);
				$("#valUnitCode").html(unit_code);
				$("#valSpouseCode").html(spouse_code);

				$("#valFullName2").html(name);
				$("#valSpouseName2").html(spouseNm);
				$("#valName2").html(name);
				$("#valGender2").html((gender == "M") ? "Male" : "Female");
				$("#valEmail2").html(email);
				$("#valPhone2").html(phone);
				$("#valAgentCode2").html(agent_code);
				$("#valUnitCode2").html(unit_code);
				$("#valSpouseCode2").html(spouse_code);

				$(".value2").fadeIn("slow");
				$(".field2").fadeOut("fast");
				$("#btCancel2").hide();
				$("#btSave2").hide();
				$("#btEdit2").fadeIn("slow");
				showFlashMessage("Success, profile saved successfully !", "success");

			},
			error: function (result) {
				console.log(result);
				showFlashMessage("Error, error when saving profile data !", "danger");
			}
		})
	});

	$("body").on("click", "#btCancel2", function (e) {
		$(".value2").fadeIn("slow");
		$(".field2").fadeOut("fast");
		$("#btCancel2").hide();
		$("#btSave2").hide();
		$("#btEdit2").fadeIn("slow");
	});

	$("body").on("click", "#btUploadPhoto", function (e) {
		$("#fnPhoto").trigger("click");
	});

	$("body").on("change", "#fnPhoto", function (e) {
		var file = e.target.files[0]; // Get the selected file
		if (file) {
			var reader = new FileReader(); // Create a new FileReader object

			// Event listener for when FileReader has loaded the file
			reader.onload = function (e) {
				$('#imgPhoto').attr('src', e.target.result); // Set the src attribute of the <img> element to the data URL
			}

			// Read the selected file as a data URL
			reader.readAsDataURL(file);
		}
	});

	$("#txtLink").click(function (e) {
		var textToCopy = document.getElementById("txtLink").value;

	    // Buat textarea tersembunyi
	    var textarea = document.getElementById("txtLink");

	    // Pilih isi textarea
	    textarea.focus();
	    textarea.select();
	    textarea.setSelectionRange(0, 99999); // iOS

	    try {
	        var successful = document.execCommand('copy');
	        if (successful) {
	            showToast('Share link has been copied to clipboard!', 3000);
	        } else {
	            showToast('Failed to copy the link.', 3000);
	        }
	    } catch (err) {
	        console.error('Copy failed:', err);
	        showToast('Error copying text to clipboard.', 3000);
	    }

	    window.getSelection().removeAllRanges();
	});
});