// Javascript Document
var table;
var table1;
var table2;
var table3;
var userID;
$(function () {

	$('#histTable,#apvTable,#pdgTable,#rjcTable').DataTable({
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

	table = $('#nasabahTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table1 = $('#prospekTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table2 = $('#clientTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table3 = $('#partnerTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table4 = $('#apiTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table.on('order.dt search.dt', function () {
		updateRowNumbers();
	}).draw();

	table1.on('order.dt search.dt', function () {
		updateRowNumbers1();
	}).draw();

	table2.on('order.dt search.dt', function () {
		updateRowNumbers2();
	}).draw();

	table3.on('order.dt search.dt', function () {
		updateRowNumbers3();
	}).draw();

	table4.on('order.dt search.dt', function () {
		updateRowNumbers3();
	}).draw();

	$("#histTable").footable();
	$("#apvTable").footable();
});

function updateRowNumbers() {
	table.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers1() {
	table1.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers2() {
	table2.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers3() {
	table3.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers4() {
	table4.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}