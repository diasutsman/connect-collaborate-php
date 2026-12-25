// Javascript
$(function () {

	$('#histTable,#readTable,#unreadTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": false,
		"lengthChange": false,
		"searching": false,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	$("#histTable").footable();
	$("#readTable").footable();
	$("#unreadTable").footable();
});