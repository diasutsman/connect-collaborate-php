// Javascript Document
function resize() {
	var levels = $(".levels2");
	for(var i=0;i<levels.length;i++) {
		tops = 0;
		left = 0;
		width = parseFloat($("#piramida").css("width"));
		height = parseFloat($("#piramida").css("height"));
		// fontSize = parseFloat($("#piramida").css("fontSize"));
		// alert(fontsize);
		if (i == 0) {
			left = 130 * (width / widthX);
			tops = 45 * height / heightX;
		} else if (i == 1) {
			left = 170 * (width / widthX);
			tops = 125 * height / heightX;
		} else if (i == 2) {
			left = 210 * (width / widthX);
			tops = 205 * height / heightX;
		} else if (i == 3) {
			left = 275 * (width / widthX);
			tops = 285 * height / heightX;
		} else if (i == 4) {
			left = 320 * (width / widthX);
			tops = 365 * height / heightX;
		}
		fontSize = 20 * height / heightX; 
		$(levels[i]).css("top", tops);
		$(levels[i]).css("right", left);
		$(levels[i]).css("fontSize", fontSize);
	}

	var levels = $(".levels");
	for(var i=0;i<levels.length;i++) {
		tops = 0;
		left = 0;
		width = parseFloat($("#piramida").css("width"));
		height = parseFloat($("#piramida").css("height"));
		// fontSize = parseFloat($("#piramida").css("fontSize"));
		// alert(fontsize);
		if (i == 0) {
			left = 140 * (width / widthX);
			tops = 45 * height / heightX;
		} else if (i == 1) {
			left = 180 * (width / widthX);
			tops = 125 * height / heightX;
		} else if (i == 2) {
			left = 220 * (width / widthX);
			tops = 205 * height / heightX;
		} else if (i == 3) {
			left = 275 * (width / widthX);
			tops = 285 * height / heightX;
		} else if (i == 4) {
			left = 320 * (width / widthX);
			tops = 365 * height / heightX;
		}
		fontSize = 20 * height / heightX; 
		$(levels[i]).css("top", tops);
		$(levels[i]).css("left", left);
		$(levels[i]).css("fontSize", fontSize);
	}
}

$(window).resize(function(e) {
	window.setTimeout(function() {
		resize();
	}, 400);
});

var widthX = 777;
var heightX = 405;
var tops = 0;
var left = 0;
var width = parseFloat($("#piramida").css("width"));
var height = parseFloat($("#piramida").css("height"));
$(document).ready(function(e) {
	window.setTimeout(function() {
		resize();
	}, 200);

	$("body").on("click", ".btReason", function(e) {
		var reason = $(this).attr("data-reason");
		$("#reasonBox").val(reason);
		$("#reasonDialog").modal("show");
	});
});