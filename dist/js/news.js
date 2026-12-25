// Javascript Document

$(document).ready(function(e) {
	$("#txtSearch").keyup(function(e) {
		var searchText = $("#txtSearch").val();
		$.ajax({
			url: base_url + "news/search",
			type: "POST",
			dataType: "html",
			data: "q=" + searchText,
			success: function(result) {
				console.log(result);
				var json = $.parseJSON(result);
				var html = "";
				if (json.blogs.length > 0) {
					for(var i=0;i<json.blogs.length;i++) {
						html += '<div class="col-xl-4 col-md-4 col-xs-12 wow fadeInUp">' + 
					              '<div class="ati_news_card">' +
					                '<div class="news_card" style="background-image: url(' + base_url + 'images/blog/' + json.blogs[i].image + ');height:140px;width: 100%;background-size: cover;border-radius: 15px">' + 
					                '</div>' + 
					              '</div>' + 
								'</div>';
					}
				} else {
					html = '<div style="width:100%"><center><h2 style="margin: 100px 0px 50px 0px">There is no news !</h2></center></div>';
				}
				$("#search_result").html(html);

				html = "";
				if (json.events.length > 0) {
					for(var i=0;i<json.events.length;i++) {
						html += '<div class="col-xl-4 col-md-4 col-xs-12 wow fadeInUp"><div class="ati_berita_rutin ' + (((i+1) > 3) ? 'more' : '') + '" style="min-height:285px;background: #fff;">' + 
					                '<a href="<?php echo base_url(); ?>news/detail/' + json.events[i].idblog + '">' + 
					                  '<div class="ati_berita_rutin_img">' + 
					                      '<img src="' + base_url + 'images/blog/' + json.events[i].image + '" alt="blog" class="img-fluid w-100" style="max-height: 140px;border-top-left-radius:10px;border-top-right-radius:10px;">' +
					                  '</div>' + 
					                  '<div class="ati_berita_rutin_teks" style="min-height: 100px;">' +
					                      '<a href="' + base_url + 'news/detail/' + json.events[i].idblog + '" style="color:black"><b>' +
					                        json.events[i].title + 
					                    '</b></a>' +
					                    '<p>' + json.events[i].subtitle + '</p>' +
					                  '</div>' + 
					                  '<div class="single_blog_2_text dateby" style="font-size:10px;margin-top: auto !important">' +
					                  	'<div class="col-md-5 pull-left" style="padding-left:0;width:40%;font-size: 12px;opacity: 0.7;">' +
					                      '<span class="badge label-danger" style="font-size: 11px; padding:4px 8px 4px 8px;">' + json.events[i].type + '</span>' +
					                    '</div>';
					                   if (json.events[i].type == "Events" && json.events[i].name == "") { 
					                      html += '<div class="col-md-5 pull-right" style="width:60%;text-align: right; gap: 10px;">' + 
					                        '<a href="' + base_url + 'daftar?id=' + json.events[i].idblog + '"><button type="button" class="icon btRegisterHere" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Join Now</button></a>' + 
					                      '</div>';
					                   } else if (json.events[i].type == "Events") { 
					                      html += '<div class="col-md-5 pull-right" style="width:60%;padding-right:16px;padding-top:6px;text-align: right; gap: 10px;">' + 
					                        '<b>Registered on ' + formatDate(json.events[i].dateReg) + '</b>' + 
					                      '</div>';
					                   }
					                   html += '<div style="clear:both"></div>' +
					                  '</div>' +
					                '</a>' +
					              '</div></div>';
					}
					if (json.events.length > 3) {
						html += '<div style="clear: both"><br/></div><center>' +
               				'<a href="javascript:void(0)" id="btMore"><button type="button" class="icon btRegisterHere" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px"><span class="fa fa-eye"></span> &nbsp;View More...</button></a>' + 
             				'</center>';
             		}
             		
				} else {
					html = '<div style="width:100%"><center><h2 style="margin: 100px 0px 50px 0px">There is no events !</h2></center></div>';
				}
				$("#events_result").html('<div class="newsSlider">' + html + '</div>');
				$(".more").hide();
				// $('.newsSlider').owlCarousel({
				// 	center: false,
				// 	items:4.1,
				// 	loop:false,
				// 	margin:16,
				// 	rewind:false,
				// 	nav:false,
				// 	dots:false,
				// 	mouseDrag: true,
    // 				touchDrag: true,
				// 	responsive : {
				// 		0 : {
				// 			items : 1.1,
				// 		},
				// 		480 : {
				// 			option1 : 1.1,
				// 		},
				// 		768 : {
				// 			option1 : 3.1,
				// 		}
				// 	}
				// });
			},
			error: function(result) {
				console.log(result);
				alert("Error when searching news !");
			}
		})
	});
});

$(".more").hide();
$(document).ready(function(){
	// $('.newsSlider').owlCarousel({
	// 	center: false,
	// 	items:4.1,
	// 	loop:false,
	// 	margin:16,
	// 	rewind:false,
	// 	nav:false,
	// 	dots:false,
	// 	mouseDrag: true,
 //    	touchDrag: true,
	// 	responsive : {
	// 		0 : {
	// 			items : 1.1,
	// 		},
	// 		480 : {
	// 			option1 : 1.1,
	// 		},
	// 		768 : {
	// 			option1 : 3.1,
	// 		}
	// 	}
	// });

	$("body").on("click","#btMore",function(e) {
		$(".more").show();
		$("#btMore").hide();
	})
 });
