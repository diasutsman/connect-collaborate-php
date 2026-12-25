<!-- Footer -->
<style>
  /* Modal styles */
  .modal2 {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
  }

  .modal-content2 {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    text-align: center;
    position: relative;
  }

  .modal2 .close-btn {
    position: absolute;
    top: -10px;
    right: -5px;
    background: #ff5c5c;
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    font-size: 18px;
    line-height: 30px;
    text-align: center;
    cursor: pointer;
  }

  #qr-reader {
    width: 100%;
  }

  .floating-wrapper {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 100px;
    text-align: center;
    z-index: 1000;
  }

  .curved-text svg {
    width: 100px;
    height: 60px; /* Lebih rendah */
    overflow: visible;
    margin-bottom: -55px; /* Naikkan ke arah tombol */
  }

  .floating-btn {
    background-color: transparent; /*#C40000;*/
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    /*box-shadow: 0 4px 8px rgba(0,0,0,0.3);*/
    cursor: pointer;
    padding: 0;
    transition: background-color 0.3s;
  }

  .floating-btn:hover {
    background-color: #760000;
  }

  .floating-btn img {
    width: 62px;
    height: 62px;
  }

  @media (max-width: 543px) {
    .floating-wrapper {
      bottom: 96px;
      right : -8px;
    }
  }
</style>
<footer class="main-footer hidden" style="padding-bottom: 0px">

  <!-- <div class="pull-right hidden-xs">
    <b>Version</b> 1.2.0
  </div> -->
  <div class="icon-grid2">
    <a id="" href="<?php echo base_url(); ?>home">
      <div class="icon-item2 <?php echo strpos(strtolower(current_url()), "/home") !== false && strpos(strtolower(current_url()), "/profile") === false && strpos(strtolower(current_url()), "/timeline") === false ? 'active' : '' ?>">
        <i>
          <div class="div-icon3 ati_icon_footer">
            <img width="30px" src="<?php echo base_url() ?>dist/img/icon_beranda.png" />
          </div>
        </i>
        <div class="icon-label2">Home</div>
      </div>
    </a>
    <a id="" href="<?php echo base_url(); ?>home/timeline">
      <div class="icon-item2 <?php echo strpos(strtolower(current_url()), "/timeline") !== false ? 'active' : '' ?>">
        <i>
          <div class="div-icon3 ati_icon_footer">
            <img width="30px" src="<?php echo base_url() ?>dist/img/icon_news.png" />
          </div>
        </i>
        <div class="icon-label2">Training</div>
      </div>
    </a>
    <a id="start-scanner">
      <!-- <button id="start-scanner qr-reader"> -->

      <div class="icon-item2  qr-scan <?php echo strpos(strtolower(current_url()), "/notif") !== false ? 'active' : '' ?>">
        <i style="margin-bottom: 10px !important;">
          <div class="div-icon4" style="width: 70px;height: 70px;background-color:#FFF;border: solid 6px rgba(178, 0, 0, 1);">
            <img style="width: 35px;margin-top: 3px;" src="<?php echo base_url() ?>dist/img/scan_view.png" />
          </div>
        </i>
        <div class="icon-label2">Scan QR</div>
      </div>

      <!-- </button> -->
    </a>
    <!-- <a href="<?php echo base_url(); ?>home/logout?flag=1"> -->
    <a href="<?php echo base_url(); ?>quest/milestone">
      <div class="icon-item2 <?php echo strpos(strtolower(current_url()), "/quest/milestone") !== false ? 'active' : '' ?>">
        <i>
          <div class="div-icon3 ati_icon_footer">
            <img width="30px" src="<?php echo base_url() ?>dist/img/icon_milestone.png" />
          </div>
        </i>
        <div class="icon-label2">Milestone</div>
      </div>
    </a>
    <a href="<?php echo base_url(); ?>home/profile">
      <div class="icon-item2 <?php echo strpos(strtolower(current_url()), "/profile") !== false ? 'active' : '' ?>">
        <i>
          <div class="div-icon3 ati_icon_footer">
            <img width="30px" src="<?php echo base_url() ?>dist/img/icon_invite.png" />
          </div>
          <!-- <div class="div-icon" style="padding: 0">
                    <img src="<?php echo base_url() ?>uploads/profile/<?php echo $this->session->userdata('photo') ?>" onerror="this.src=base_url + 'dist/img/default-photo.png'" style="height:60px;width:60px;border-radius: 100%" class="user-image" alt="User Image">
                    </div> -->
        </i>
        <div class="icon-label2">Profile</div>
      </div>
    </a>

    <div class="value-left">
      <input type="hidden" id="hid_latitude2" name="hid_latitude" />
      <input type="hidden" id="hid_langitude2" name="hid_langitude" />
      <input type="hidden" id="hid_address2" name="hid_address" />
      <input type="hidden" id="hid_city2" name="hid_city" />
      <input type="hidden" id="hid_country2" name="hid_country" />
    </div>
    <!-- <a href="<?php echo base_url(); ?>home/logout?flag=1">
                <div class="icon-item2">
                  <i>
                    <div class="div-icon">
                    <img width="30px" src="<?php echo base_url() ?>dist/img/logout.png" />
                    </div>
                  </i>
                  <div class="icon-label2"><b>Log Out</b></div>
                </div>
              </a> -->
  </div>

  

  <div id="scanner-modal" class="modal2">
    <div class="modal-content2">
      <button class="close-btn" id="close-scanner">&times;</button>
      <div id="qr-reader"></div>
    </div>

  </div>

  <div id="qrResultModal" class="modal2">
    <div class="modal-content2">
      <button class="close-btn" id="close-scanres">&times;</button>
      <div id="qrResultMessage"></div>
    </div>

  </div>

  <div id="warningLocation" class="modal2">
    <div class="modal-content2">
      <!-- <button class="close-btn" id="close-location">&times;</button> -->
      <div id="warninglocationmessage"></div>
    </div>

  </div>



</footer>

<?php
// Unified Figma 5-Tab Mobile Bottom Nav for all secondary AdminLTE pages (<=768px).
// Automatically suppressed on desktop (>=769px) and on bespoke Figma views via CSS/guard.
$cc_sec_seg1 = strtolower((string)$this->uri->segment(1));
$cc_sec_seg2 = strtolower((string)$this->uri->segment(2));
$cc_is_standalone_assessment = in_array($cc_sec_seg1, array('polis', 'checkfin'), true);
if (!$cc_is_standalone_assessment && empty($cc_has_custom_figma_nav)) {
    if ($cc_sec_seg2 === 'profile') {
        $cc_active_nav = 'profile';
    } elseif ($cc_sec_seg2 === 'timeline') {
        $cc_active_nav = 'training';
    } elseif ($cc_sec_seg1 === 'quest' && ($cc_sec_seg2 === 'milestone' || $cc_sec_seg2 === 'detail')) {
        $cc_active_nav = 'milestone';
    } else {
        $cc_active_nav = 'beranda';
    }
    $cc_ai_modal_trigger = false;
    echo '<div class="cc-secondary-bottom-nav">';
    include APPPATH . 'views/includes/cc_bottom_nav.php';
    echo '</div>';
}
?>

<?php
if ($this->session->userdata("position") == POSITION_ADVISOR) {
  $CI = &get_instance(); // Get CodeIgniter instance
  $CI->load->model('Settings_model'); // Load the model
  $ai_config = $CI->Settings_model->get_ai_settings();
?>
<!--   <div class="floating-wrapper">
      <div class="curved-text">
        <svg viewBox="0 0 100 50">
          <defs>
            <path id="curve" d="M10,40 A40,40 0 0,1 90,40" fill="transparent"/>
          </defs>
          <text font-size="13" fill="#C40000" font-weight="bold">
            <textPath xlink:href="#curve" startOffset="50%" text-anchor="middle">
              <?php echo $ai_config->title ?>
            </textPath>
          </text>
        </svg>
      </div>
      <button class="floating-btn" onclick="window.location = '<?php echo base_url() ?>ai/intelligence?userID=<?php echo $this->session->userdata('userID') ?>&name=<?php echo $this->session->userdata('name') ?>'">
        <img src="<?php echo base_url() ?>ai/dist/img/logo/<?php echo $ai_config->favicon ?>" alt="AI">
      </button>
  </div> -->
<?php } ?>



<?php include "qrcode-dialog.php"; ?>
<?php include "reminder-dialog.php"; ?>
<?php include "cc_logout_confirm.php"; ?>
<!-- <?php include "scanresult-dialog.php"; ?> -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->


<script type="text/javascript">
  function getLocationNew() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition, function(error) { // Error callback
            // if (error.code === 1) {
            //     alert("Location access denied. Please enable GPS.");
            // } else if (error.code === 2) {
            //     alert("Location unavailable. GPS may be turned off.");
            // } else if (error.code === 3) {
            //     alert("Location request timed out. Please enable GPS.");
            // } else {
            //     alert("Unknown error: " + error.message);
            // }
            var warningLocation = document.getElementById('warningLocation');
            warningLocation.style.display = 'none'; 
        },
        { timeout: 4000 });
    } else {
      alert("Geolocation is not supported by this browser.");
    }
  }

  function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition, function(error) { // Error callback
            if (error.code === 1) {
                alert("Location access denied. Please enable GPS.");
            } else if (error.code === 2) {
                alert("Location unavailable. GPS may be turned off.");
            } else if (error.code === 3) {
                alert("Location request timed out. Please enable GPS.");
            } else {
                alert("Unknown error: " + error.message);
            }
            var warningLocation = document.getElementById('warningLocation');
            warningLocation.style.display = 'none'; 
        },
        { timeout: 4000 });
    } else {
      alert("Geolocation is not supported by this browser.");
    }
  }

  function getLocation2() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition2, function(error) { // Error callback
            if (error.code === 1) {
                alert("Location access denied. Please enable GPS.");
            } else if (error.code === 2) {
                alert("Location unavailable. GPS may be turned off.");
            } else if (error.code === 3) {
                alert("Location request timed out. Please enable GPS.");
            } else {
                alert("Unknown error: " + error.message);
            }
            var warningLocation = document.getElementById('warningLocation');
            warningLocation.style.display = 'none'; 
        },
        { timeout: 6000 });
    } else {
      alert("Geolocation is not supported by this browser.");
    }
  }

  function showPosition(position) {
    $("#hid_latitude2").val(position.coords.latitude);
    $("#hid_langitude2").val(position.coords.longitude);
    // alert("Latitude: " + position.coords.latitude +
    // "<br>Longitude: " + position.coords.longitude);

    const latitude = position.coords.latitude;
    const longitude = position.coords.longitude;
    getLat = latitude;
    getLng = longitude;
    $("#linkmap").attr("href", "https://www.google.com/maps?q=" + latitude + "," + longitude);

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
          $("#hid_address2").val(address);
          city = data.results[0].components.city;
          $("#hid_city2").val(city);
          country = data.results[0].components.country;
          $("#hid_country2").val(country);

          // var decodedText = "600e2a43bac047aadbc564137f13f6795f385a73";
          // $.ajax({
          //   url: base_url + "home/detectqr",
          //   type: "POST",
          //   dataType: "html",
          //   data:"qr=" + decodedText + "&lat=" + $("#hid_latitude2").val() + "&lang=" + $("#hid_langitude2").val() + "&location=" + $("#hid_address2").val() + "&city=" + $("#hid_city2").val() + "&country=" + $("#hid_country2").val(),
          //   success: function(result) {
          //     console.log(result);
          //     alert(result);
          //     // window.location.reload();
          //     // var json = $.parseJSON(result);
          //     // if (json != null) {
          //     //   if (json.qrType == "absence") {
          //     //     $("#frameQuick").attr("src", base_url + "Absence/presence?qr=" + decodedText);
          //     //     $("#spTitleQuick").html("Scan QR Code");
          //     //     $("#qr-dialog").modal("show");
          //     //   } else if (json.qrType == "quests") {
          //     //     $("#frameQuick").attr("src", base_url + "Absence/presence?qr=" + decodedText);
          //     //     $("#spTitleQuick").html("Quests fulfillment");
          //     //     $("#qr-dialog").modal("show");
          //     //   }
          //     // } else 

          //   },
          //   error: function(result) {
          //     console.log(result);
          //     alert("Error when retrieving QR Code data !");
          //   }
          // })
        } else {
          alert("Unable to retrieve address.");
        }
      })
      .catch(error => {
        console.error("Error fetching geocoding data:", error);
        // alert("Error fetching address.");
      });
  }

  function showPosition2(position) {
      $("#hid_latitude2").val(position.coords.latitude);
      $("#hid_langitude2").val(position.coords.longitude);
      // alert("Latitude: " + position.coords.latitude +
      // "<br>Longitude: " + position.coords.longitude);

      const latitude = position.coords.latitude;
      const longitude = position.coords.longitude;
      getLat = latitude;
      getLng = longitude;
      $("#linkmap").attr("href", "https://www.google.com/maps?q=" + latitude + "," + longitude);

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
            $("#hid_address2").val(address);
            city = data.results[0].components.city;
            $("#hid_city2").val(city);
            country = data.results[0].components.country;
            $("#hid_country2").val(country);

            // alert("Harap menyalakan GPS");
            // Update the modal content
            
            $("#warninglocationmessage").html("Lokasi berhasil diperbaharui !");

            // Show the Bootstrap modal
            var warningLocation = document.getElementById('warningLocation');
            // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
            // qrResultModal.show();
            warningLocation.style.display = 'flex';

            window.setTimeout(function() { 
              var warningLocation = document.getElementById('warningLocation');
              // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
              // qrResultModal.show();
              warningLocation.style.display = 'none'; 
              scanQR();
            }, 1800);
            
          } else {
            alert("Unable to retrieve address.");

            $("#warninglocationmessage").html("Gagal mengambil lokasi, harap menyalakan GPS anda !");

            // Show the Bootstrap modal
            var warningLocation = document.getElementById('warningLocation');
            // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
            // qrResultModal.show();
            warningLocation.style.display = 'flex';
          }
        })
        .catch(error => {
          console.error("Error fetching geocoding data:", error);
          // alert("Error fetching address.");
        });
  }

  var flagScan = true;

  function scanQR() {

    if ($("#hid_latitude2").val().trim() == '' || $("#hid_langitude2").val().trim() == '') {
      getLocation2();

      // alert("Harap menyalakan GPS");
      // Update the modal content
      
      $("#warninglocationmessage").html("Mengambil lokasi terlebih dahulu !");

      // Show the Bootstrap modal
      var warningLocation = document.getElementById('warningLocation');
      // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
      // qrResultModal.show();
      warningLocation.style.display = 'flex';
      
    } else {
      const modal = document.getElementById('scanner-modal');
      let qrReader;

      // $("#frameQuick").attr("src", base_url + "Absence/presence?qr=5678");
      // $("#spTitleQuick").html("Scan QR Code");
      // $("#qr-dialog").modal("show");

      // Show the modal and start the QR scanner
      modal.style.display = 'flex';

      // Initialize and start the QR scanner
      qrReader = new Html5Qrcode("qr-reader");
      const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        // Handle the decoded result
        if (decodedText.startsWith("http://") || decodedText.startsWith("https://")) {
          window.location.href = decodedText;
        } else {
          if (flagScan) {
            flagScan = false;
            $.ajax({
              url: base_url + "home/detectqr",
              type: "POST",
              dataType: "html",
              data: "qr=" + decodedText + "&lat=" + $("#hid_latitude2").val() + "&lang=" + $("#hid_langitude2").val() + "&location=" + $("#hid_address2").val() + "&city=" + $("#hid_city2").val() + "&country=" + $("#hid_country2").val(),
              success: function(result) {
                console.log(result);
                // Update the modal content
                flagScan = true;
                $("#qrResultMessage").html(result);

                // Show the Bootstrap modal
                var qrResultModal = document.getElementById('qrResultModal');
                // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
                // qrResultModal.show();
                qrResultModal.style.display = 'flex';
                // window.location.reload();
                // var json = $.parseJSON(result);
                // if (json != null) {
                //   if (json.qrType == "absence") {
                //     $("#frameQuick").attr("src", base_url + "Absence/presence?qr=" + decodedText);
                //     $("#spTitleQuick").html("Scan QR Code");
                //     $("#qr-dialog").modal("show");
                //   } else if (json.qrType == "quests") {
                //     $("#frameQuick").attr("src", base_url + "Absence/presence?qr=" + decodedText);
                //     $("#spTitleQuick").html("Quests fulfillment");
                //     $("#qr-dialog").modal("show");
                //   }
                // } else 

              },
              error: function(result) {
                console.log(result);
                flagScan = true;
                alert("Error when retrieving QR Code data !");
              }
            });
          }
          // document.getElementById('result').innerText = decodedText;
        }

        // Stop the scanner and close the modal
        qrReader.stop().then(() => {
          modal.style.display = 'none';
        }).catch(err => console.error("Error stopping scanner:", err));
      };

      const config = {
        fps: 10,
        qrbox: 250
      };
      qrReader.start({
          facingMode: "environment"
        }, config, qrCodeSuccessCallback)
        .catch(err => console.error("Error starting QR Reader:", err));
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    const startButton = document.getElementById('start-scanner');
    const closeButton = document.getElementById('close-scanner');
    const closeButtonresult = document.getElementById('close-scanres');
    const closeButtonlocation = document.getElementById('close-location');
    const modal = document.getElementById('scanner-modal');
    let qrReader;

    startButton.addEventListener('click', function() {
      if ($("#hid_latitude2").val().trim() == '' || $("#hid_langitude2").val().trim() == '') {
        getLocation2();

        // alert("Harap menyalakan GPS");
        // Update the modal content
        
        $("#warninglocationmessage").html("Mengambil lokasi terlebih dahulu !");

        // Show the Bootstrap modal
        var warningLocation = document.getElementById('warningLocation');
        // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
        // qrResultModal.show();
        warningLocation.style.display = 'flex';
        
      } else {
        
        modal.style.display = 'flex';

        qrReader = new Html5Qrcode("qr-reader");
        const qrCodeSuccessCallback = (decodedText, decodedResult) => {
          if (decodedText.startsWith("http://") || decodedText.startsWith("https://")) {
            window.location.href = decodedText;
          } else {
              
            if (flagScan) {
              flagScan = false;
              $.ajax({
                url: base_url + "home/detectqr",
                type: "POST",
                dataType: "html",
                data: {
                  qr: decodedText,
                  lat: $("#hid_latitude2").val(),
                  lang: $("#hid_langitude2").val(),
                  location: $("#hid_address2").val(),
                  city: $("#hid_city2").val(),
                  country: $("#hid_country2").val()
                },
                success: function(result) {
                  console.log("Response:", result);
                  flagScan = true;
                  // Update the modal content
                  $("#qrResultMessage").html(result);

                  // Show the Bootstrap modal
                  var qrResultModal = document.getElementById('qrResultModal');
                  // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
                  // qrResultModal.show();
                  qrResultModal.style.display = 'flex';

                  // Stop the scanner
                  qrReader.stop().then(() => {
                    modal.style.display = 'none';
                  }).catch(err => console.error("Error stopping scanner:", err));
                },
                error: function(xhr, status, error) {
                  console.error("Error:", error);
                  flagScan = true;
                  // Show error in modal
                  $("#qrResultMessage").html("Error retrieving QR Code data! Please try again.");
                  var qrResultModal = document.getElementById('qrResultModal');
                  // var qrResultModal = new bootstrap.Modal(document.getElementById("qrResultModal"));
                  // qrResultModal.show();
                  qrResultModal.style.display = 'flex';
                }
              });
            }
          }
        }

        const config = {
          fps: 10,
          qrbox: 250
        };
        qrReader.start({
            facingMode: "environment"
          }, config, qrCodeSuccessCallback)
          .catch(err => console.error("Error starting QR Reader:", err));
      }
    });

    // Close the modal
    closeButton.addEventListener('click', function() {
      modal.style.display = 'none';
      if (qrReader) {
        qrReader.stop().catch(err => console.error("Error stopping scanner:", err));
      }
    });

    try {
      closeButtonresult.addEventListener('click', function() {
        qrResultModal.style.display = 'none';
        if (qrReader) {
          qrReader.stop().catch(err => console.error("Error stopping scanner:", err));
        }
      });
    } catch (e) { }
    try {
      closeButtonlocation.addEventListener('click', function() {
        warningLocation.style.display = 'none';
      });
    } catch (e) { }
  });


  $(document).ready(function(e) {
    getLocationNew();
    try {
      var sp = new URLSearchParams(window.location.search);
      if (sp.get('open_scan') === '1' && typeof scanQR === 'function') {
        sp.delete('open_scan');
        var cleanUrl = window.location.pathname + (sp.toString() ? '?' + sp.toString() : '') + window.location.hash;
        if (window.history && window.history.replaceState) {
          window.history.replaceState({}, document.title, cleanUrl);
        }
        setTimeout(function() { scanQR(); }, 350);
      }
    } catch (err) {}
  });
</script>