// Javascript Document
// var geoCircle = null;          // circle overlay
var GEO_RADIUS = 150;          // meter (ubah sesuai kebutuhan)

var MAX_MAP_ZOOM = 16;
var MIN_ZOOM_LIMIT = 3;
var getLat;
var getLng;
// var json_map = $("#data-map").html();
// var data_map = $.parseJSON(json_map);
var cstMap;
var alamat;
var city, country;

var radiusList = $.parseJSON($("#maps_radius").html());
var serverDate = new Date(parseInt($("#base_time").val()));
var geoCircleList = new Array();


// (Opsional) bersihkan semua geofence
function clearGeofences() {
  for (var i = 0; i < geoCircleList.length; i++) {
    geoCircleList[i].setMap(null);
  }
  geoCircleList.length = 0; // kosongkan array
}

function drawGeofence(lat, lng, radiusMeters) {
    // Hapus circle lama kalau ada
    // if (geoCircle) {
    //     geoCircle.setMap(null);
    //     geoCircle = null;
    // }

    var geoCircle = new google.maps.Circle({
        strokeColor: '#1a73e8',
        strokeOpacity: 0.9,
        strokeWeight: 1.5,
        fillColor: '#1a73e8',
        fillOpacity: 0.12,
        center: { lat: parseFloat(lat), lng: parseFloat(lng) },
        radius: radiusMeters,
        map: cstMap,
        clickable: true
    });

    geoCircleList.push(geoCircle);

    // Opsional: sesuaikan viewport agar circle terlihat utuh
    // cstMap.fitBounds(geoCircle.getBounds());
}

function isInsideGeofence(lat, lng) {
    for (var i=0;i<geoCircleList.length;i++) {
        if (!geoCircle) return false;
        var p = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
        var center = geoCircleList[i].getCenter();
        var dist = google.maps.geometry.spherical.computeDistanceBetween(p, center); // meter
        if (dist <= geoCircle.getRadius())
            return true;
    }
    return false;
}

function initMap()
{    
    var marker = null, myLatLng = null, content = "", stats = "", key="";
    cstMap = new google.maps.Map(document.getElementById("maps"),{
            center: {lat: 4.898782385960493, lng:  87.73736335524936},
            zoom: MIN_ZOOM_LIMIT
        });
    // var json = $.parseJSON($("#data_stats").html());

    // for (var i=0; i<data_map.length; i++) {
    //      stats = "";
    //      key = data_map[i].no_identitas;
         
    //      // if ($("#chk" + data_map[i].jenis).prop("checked") == true) 
    //      // {
    //       stats += "No. Mesin : <strong>" + data_map[i].no_mesin+ "</strong><br/>";
    //       stats += "No. SAM : <strong>" + data_map[i].no_identitas+ "</strong><br/>";
    //       stats += "Manifest : <strong>" + data_map[i].manifest+ "</strong><br/>";
    //       stats += "PC ID : <strong>" + data_map[i].pcid + "</strong><br/>";
    //       stats += "Kode Produsen : <strong>" + data_map[i].kode_produsen+ "</strong><br/>";
    //       stats += "Produsen : <strong>" + data_map[i].produsen+ "</strong><br/>";
    //       stats += "Provinsi : <strong>" + ((data_map[i].provinsi == null) ? "-" : data_map[i].provinsi)+ "</strong><br/>";
    //       stats += "Kota : <strong>" + ( (data_map[i].kota == null) ? "-" : data_map[i].kota)+ "</strong><br/>";
    //       stats += "Kecamatan : <strong>" + ( (data_map[i].kecamatan == null) ? "-" : data_map[i].kecamatan) + "</strong><br/>";
    //       stats += "Kelurahan : <strong>" + ( (data_map[i].kelurahan == null) ? "-" : data_map[i].kelurahan) + "</strong><br/>";
    //       stats += "Kode Wilayah : <strong>" + ( (data_map[i].kode_wilayah == null) ? "-" : data_map[i].kode_wilayah)  + "</strong><br/>";
    //       stats += "Alamat : <strong>" + ((data_map[i].alamat == null) ? "-" : data_map[i].alamat) + "</strong><br/>";


    //        content = "<h4>" + data_map[i].pengguna + " (" + data_map[i].kode_pengguna + ")</h4><br/>" + 
    //                  "<strong>Data Statistik</strong><br/>" +
    //                  stats +
    //                  "<br/><a href='#' onClick=\"setMapLocation('"+data_map[i].latitude + "','" + data_map[i].langitude + "')\"><strong>Lihat Lokasi..</strong></a>";
    //        myLatLng = new google.maps.LatLng(data_map[i].latitude, data_map[i].langitude);
    //        marker = new google.maps.Marker({
    //            position : myLatLng,
    //            title : data_map[i].pengguna,
    //            icon: base_url + '/dist/img/Marker.png',
    //        });
    //        marker.info = new google.maps.InfoWindow({
    //            content : content
    //        })
    //        // Set Event Listener
    //        google.maps.event.addListener(marker, "click", function() {
    //            this.info.open(cstMap, this); 
    //        });

    //        // Add marker to the maps
    //        marker.setMap(cstMap);
    //      // }
    //  }
}

function initMap2()
{    
    var marker = null, myLatLng = null, content = "", stats = "", key="";
    cstMap = new google.maps.Map(document.getElementById("maps"),{
            center: {lat: getLat, lng:  getLng},
            zoom: MAX_MAP_ZOOM
        });
    var myLatLng = new google.maps.LatLng(getLat, getLng);
    var marker = new google.maps.Marker({
       position : myLatLng,
       title : alamat,
       icon: base_url + '/dist/img/Marker.png',
    });
    marker.info = new google.maps.InfoWindow({
       content : "<b>I'm here..</b>"
    })
    marker.setMap(cstMap);

    // alert(getLat + " " + getLng);
    // Bersihkan dulu kalau perlu
    clearGeofences();

    for(var i=0;i<radiusList.length;i++) {
        // alert("geo " + radiusList[i].lat + " " + radiusList[i].lang);
        drawGeofence(radiusList[i].lat, radiusList[i].lang, radiusList[i].radiusWidth);
    }
}

function setMapLocation(latitude, langitude)
{
    cstMap.setCenter(new google.maps.LatLng(latitude, langitude));
    cstMap.setZoom(MAX_MAP_ZOOM);
}

function getLatitudeLangitude(data_map, id)
{
    for (var i=0;i<data_map.length;i++) {
        if (data_map[i].id == id) {
            return data_map[i];
        }
    }
    return null;
}

function updateTime() {
    serverDate.setSeconds(serverDate.getSeconds() + 1);
    const hours = serverDate.getHours().toString().padStart(2, '0');
    const minutes = serverDate.getMinutes().toString().padStart(2, '0');
    const seconds = serverDate.getSeconds().toString().padStart(2, '0');


    document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;

}

function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition);
    } else {
      alert("Geolocation is not supported by this browser.");
    }
}

function showPosition(position) {
$("#hid_latitude").val(position.coords.latitude);
$("#hid_langitude").val(position.coords.longitude);
// alert("Latitude: " + position.coords.latitude +
// "<br>Longitude: " + position.coords.longitude);

const latitude = position.coords.latitude;
const longitude = position.coords.longitude;
getLat = latitude;
getLng = longitude;
$("#linkmap").attr("href", "https://www.google.com/maps?q=" + latitude + "," + longitude);

initMap2();

// Use Google Maps Geocoding API for reverse geocoding
// const geocodingApiUrl = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" + latitude + "," + longitude + "&key=REDACTED_GOOGLE_API_KEY";
const geocodingApiUrl = "https://api.opencagedata.com/geocode/v1/json?q=" + latitude + "," + longitude + "&key=2d654d03838b406591ca33733bdae71f";

fetch(geocodingApiUrl)
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data.status.message === "OK") {
            // console.log(data);
            const address = data.results[0].formatted;
            alamat = address;
            $("#hid_address").val(address);
            $("#span_addr").html(address);
            city = data.results[0].components.city;
            $("#hid_city").val(city);
            country = data.results[0].components.country;
            $("#hid_country").val(country);
            // const addressComponents = data.results[0].components;
            // for (const component of addressComponents) {
            //     if (component.types.includes("locality") || component.types.includes("administrative_area_level_1")) {
            //         city = component.long_name;
            //         $("#hid_city").val(city);
            //         // alert("Your city is: " + city);
            //         // break;
            //     }

            //     if (component.types.includes("country")) {
            //         country = component.long_name;
            //         $("#hid_country").val(country);
            //         // alert("Your country is: " + country);
            //         // break;
            //     }
            // }
            // initMap2();
            // alert("Your address is: " + address);
        } else {
            alert("Unable to retrieve address.");
        }
    })
    .catch(error => {
        console.error("Error fetching geocoding data:", error);
        alert("Error fetching address.");
    });
}

document.getElementById('file-upload').addEventListener('change', function(event) {
    const fileInput = event.target;
    const previewContainer = document.getElementById('file-preview');
    previewContainer.innerHTML = ''; // Clear previous previews

    const allowedTypes = ['image/jpeg', 'image/png']; // Allowed MIME types
    let validFiles = true;

    for (const file of fileInput.files) {
        if (!allowedTypes.includes(file.type)) {
            alert('Only JPG and PNG files are allowed.');
            fileInput.value = ''; // Clear the file input
            previewContainer.html(''); // Clear previews
            validFiles = false;
            break;
        }
        
        if (validFiles) {
            const fileReader = new FileReader();

            fileReader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;

                const previewDiv = document.createElement('div');
                const removeButton = document.createElement('button');
                removeButton.textContent = '×';
                removeButton.className = 'remove-button';

                removeButton.addEventListener('click', function() {
                    previewDiv.remove();
                });

                previewDiv.appendChild(img);
                previewDiv.appendChild(removeButton);
                previewContainer.appendChild(previewDiv);
            };

            fileReader.readAsDataURL(file);
        }
    }
});

// Optional: Implement drag-and-drop functionality
const fileUploadContainer = document.querySelector('.file-upload-container');

fileUploadContainer.addEventListener('dragover', function(event) {
    event.preventDefault();
    fileUploadContainer.classList.add('drag-over');
});

fileUploadContainer.addEventListener('dragleave', function(event) {
    event.preventDefault();
    fileUploadContainer.classList.remove('drag-over');
});

fileUploadContainer.addEventListener('drop', function(event) {
    event.preventDefault();
    fileUploadContainer.classList.remove('drag-over');

    const files = event.dataTransfer.files;
    document.getElementById('file-upload').files = files;

    // Trigger the change event to handle the files
    const changeEvent = new Event('change');
    document.getElementById('file-upload').dispatchEvent(changeEvent);
});


$(document).ready(function(e) {
    setInterval(updateTime, 1000); // Update every second
    updateTime();
    getLocation();
    initMap(); 

    $("body").on("click", "#btSubmitAbsence", function(e) {
        if ($('#file-upload')[0].files.length > 0) { 
            if (isInsideGeofence(getLat, getLng)) {
                var conf = confirm("Apa anda yakin ingin mensubmit kehadiran anda ?");
                if (conf) {

                    var formData = new FormData(); // Create a FormData object
                    var ket = $("#txtKeterangan").val();
                    formData.append("lat", getLat);
                    formData.append("lang", getLng);
                    formData.append("location", alamat);
                    formData.append("city", city);
                    formData.append("country", country);
                    formData.append("ket", ket);
                    // Add the photo file to FormData
                    if ($('#file-upload')[0].files.length > 0) {
                        var file = $('#file-upload')[0].files[0];
                        formData.append('photo', file);
                    }

                    $.ajax({
                        url: base_url + 'absence/submit_absence', // Replace with your server upload endpoint
                        type: 'POST',
                        data: formData,
                        contentType: false, // Important: Prevent jQuery from processing the data
                        processData: false, // Important: Prevent jQuery from processing the data
                        success: function(response) {
                            console.log(response);
                            var json = $.parseJSON(response);
                            if (json.err_code == 200) {
                                alert('Your attendance recorded successfully!');
                                window.location = base_url + "Absence/success?id=" + json.err_msg;
                            } else {
                                showFlashMessage("Sorry, " + json.err_msg, "danger");
                            }
                            
                            // You can also update the UI or take other actions upon successful upload
                        },
                        error: function(xhr, status, error) {
                            alert('Error uploading file(s): ' + error);
                        }
                    });
                } 
            } else {
                showFlashMessage("Sorry, you are outside of absence radius !", "danger");
            }
        } else {
            showFlashMessage("Sorry, you have to upload photo first !", "danger");
        }
            // $.ajax({
            //     url: base_url + "absence/submit_absence",
            //     type: "POST",
            //     dataType: "html",
            //     data: "lat="+getLat + "&lang=" + getLng + "&ket=" + ket + "&location=" + alamat + "&city=" + city + "&country=" + country,
            //     success: function(result) {
            //         console.log(result);
            //         window.location = base_url + "Absence/success?id=" + result;
            //     },
            //     error: function(result) {
            //         console.log(result);
            //         alert("Error when submit attendance !");
            //     }
            // });¥
    	// }
    });
});