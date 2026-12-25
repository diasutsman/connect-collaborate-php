// Javascript Document
$(document).ready(function(e) {
	$("#txtLink1").click(function(e) {
		var textToCopy = $("#txtLink1").val(); // Replace this with the text you want to copy

   		 // Create a hidden textarea element
	    var textarea = $('<textarea>')
	      .appendTo('body')
	      .val(textToCopy)
	      .select();

	    // Execute the copy command
	    document.execCommand('copy');

	    // Remove the textarea element
	    textarea.remove();

	    // Provide visual feedback (optional)
	    showToast('Referral link financial checkup has been copied to clipboard !', 3000);
	});

	$("#txtLink2").click(function(e) {
		var textToCopy = $("#txtLink2").val(); // Replace this with the text you want to copy

   		 // Create a hidden textarea element
	    var textarea = $('<textarea>')
	      .appendTo('body')
	      .val(textToCopy)
	      .select();

	    // Execute the copy command
	    document.execCommand('copy');

	    // Remove the textarea element
	    textarea.remove();

	    // Provide visual feedback (optional)
	    showToast('Referral link policy review has been copied to clipboard !', 3000);
	});
});