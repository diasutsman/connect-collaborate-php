<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once(dirname(__FILE__) . '/phpqrcode/qrlib.php');
class qrgen
{
  /**
   * Get an instance of CodeIgniter
   *
   * @access  protected
   * @return  void
   */
  protected $CI;
  public function __construct()
  {
     $this->CI =& get_instance();
  }

  public function print($outPath, $logopath, $codeContents, $width="90px", $height="90px")
  {
      if (!function_exists('imagecreate') || !function_exists('imagecreatefrompng')) {
          $matrix = QRcode::text($codeContents, false, QR_ECLEVEL_M);
          if (is_array($matrix) && !empty($matrix)) {
              $rows = count($matrix);
              $cols = strlen((string) $matrix[0]);
              $pad = 2;
              $vbW = $cols + ($pad * 2);
              $vbH = $rows + ($pad * 2);
              $rects = '';
              for ($r = 0; $r < $rows; $r++) {
                  $line = (string) $matrix[$r];
                  for ($c = 0; $c < $cols; $c++) {
                      if ($line[$c] === '1') {
                          $rects .= '<rect x="' . ($c + $pad) . '" y="' . ($r + $pad) . '" width="1" height="1" fill="#111111"/>';
                      }
                  }
              }
              echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $vbW . ' ' . $vbH . '" width="' . htmlspecialchars((string) $width, ENT_QUOTES, 'UTF-8') . '" height="' . htmlspecialchars((string) $height, ENT_QUOTES, 'UTF-8') . '" style="background:#FFFFFF;border-radius:10px;border:1px solid #E5E7EB;display:inline-block;" role="img" aria-label="QR Code">' . $rects . '</svg>';
              return;
          }
      }

      //simpan file qrcode
      QRcode::png($codeContents, $outPath, QR_ECLEVEL_H, 10,4);


      // ambil file qrcode
      $QR = imagecreatefrompng($outPath);

      // memulai menggambar logo dalam file qrcode
      $logo = imagecreatefromstring(file_get_contents($logopath));

      imagecolortransparent($logo , imagecolorallocatealpha($logo , 0, 0, 0, 127));
      imagealphablending($logo , false);
      imagesavealpha($logo , true);

      $QR_width = imagesx($QR);
      $QR_height = imagesy($QR);

      $logo_width = imagesx($logo);
      $logo_height = imagesy($logo);

      // Scale logo to fit in the QR Code
      $logo_qr_width = $QR_width/8;
      $scale = $logo_width/$logo_qr_width;
      $logo_qr_height = $logo_height/$scale;

      imagecopyresampled($QR, $logo, $QR_width/2.3, $QR_height/2.3, 0, 0, $logo_qr_width, $logo_qr_height, $logo_width, $logo_height);

      // Simpan kode QR lagi, dengan logo di atasnya
      imagepng($QR,$outPath);

      //menampilkan file qrcode 
      echo '<img src="'.base_url().$outPath.'" width="'.$width.'" height="'.$height.'" />';
  }
}