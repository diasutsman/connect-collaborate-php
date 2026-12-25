<?php
/**
 * Shared Figma Mobile Design System <head> assets.
 * Loaded on all redesigned mobile views to provide exact Montserrat + Inter typography
 * and centralized Figma design tokens (cc-figma-tokens.css).
 */
?>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=contain">
<link rel="icon" type="image/png" href="<?php echo base_url('dist/img/logo_red.png'); ?>">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url('dist/img/logo_red.png'); ?>">
<link rel="apple-touch-icon" href="<?php echo base_url('dist/img/logo_red.png'); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,500;1,700;1,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url('dist/css/cc-figma-tokens.css?v=' . (int) @filemtime(FCPATH . 'dist/css/cc-figma-tokens.css')); ?>">
<link rel="stylesheet" href="<?php echo base_url('dist/css/cc-figma-responsive.css?v=' . (int) @filemtime(FCPATH . 'dist/css/cc-figma-responsive.css')); ?>">
