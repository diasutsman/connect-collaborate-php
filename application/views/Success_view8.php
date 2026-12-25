<?php
$cc_success_title   = 'Success';
$cc_success_message = 'Data aktivitas telah berhasil direcord<br/>Anda dapat melihat data aktivitas anda pada <strong>Timeline !</strong>';
$cc_success_primary = array(
    'href'  => base_url('home/timeline'),
    'label' => 'Lihat Timeline',
);
include APPPATH . 'views/includes/cc_figma_success_card.php';
