<?php
$cc_success_title   = 'Success';
$cc_success_message = 'Data absensi telah berhasil direcord<br/>Anda dapat melihat data attendance tersebut pada <strong>Daftar Absensi !</strong>';
$cc_success_primary = array(
    'href'  => base_url('Absence'),
    'label' => 'Back to Attendance Form',
);
include APPPATH . 'views/includes/cc_figma_success_card.php';
