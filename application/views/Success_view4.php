<?php
$cc_success_title     = 'Success';
$cc_success_message   = 'Polis data saved successfully<br/>Thank you for filling the <strong>polis review</strong> form !';
$cc_success_primary   = array(
    'href'  => base_url('Polis/result?id=' . (isset($id) ? $id : '')),
    'label' => 'View Review Polis Result',
    'id'    => 'btnNext2',
);
$cc_success_secondary = array(
    'href'  => base_url('Polis'),
    'label' => 'Back to Polis Review',
);
include APPPATH . 'views/includes/cc_figma_success_card.php';
