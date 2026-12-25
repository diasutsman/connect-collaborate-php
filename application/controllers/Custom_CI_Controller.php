<?php

class Custom_CI_Controller extends CI_Controller
{
	function __construct($login = true)
	{
		parent::__construct();

		if ($login) {
			if ($this->session->userdata("username") == "" || $this->session->userdata("username") == null) {
				if ($_SERVER['HTTP_USER_AGENT'] == "Mozilla/5.0 (Linux; Android 9; LG-H870 Build/PKQ1.190522.001) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/83.0.4103.106 Mobile Safari/537.36")
					redirect(site_url("login/mobile"));
				else	
					redirect(site_url("login"));
			}
		} else {
			if ($this->session->userdata("username") != "" && $this->session->userdata("username") != null) {
				redirect(site_url("home"));
			}
		}
	}

	function isNull($x) {
		return ($x == null || $x == "") ? "-" : $x;
	}

	function formatFileName($x) {
		return str_replace($x, " ","_");
	}

	public function insertHistory($userID, $actions, $dataText = "", $additional = "", $dataOld = "")
	{
		$this->load->model("Log_model");
		$dataHist = array("userID" => $userID,
						  "logDt" => date('Y-m-d H:i:s'),
						  "actions" => $actions,
						  "dataText" => $dataText, 
						  "dataOld" => $dataOld,
						  "additional" => $additional);
		$id = $this->Log_model->add($dataHist);
		return $id;
	}

	public function crawlSMTP($url, $sender, $name, $to, $subject, $content)
    {
        $data = array('sender' => $sender, 'name' => $name, "to" => $to, "subject" => $subject, "message" => $content);

        // use key 'http' even if you send the request to https://...
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data)
            )
        );
        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        if ($result === FALSE) { 
            echo "Error";
            var_dump($result); 
        }
        return $result;
        // return 1;
    }

	public function getWeekDay()
	{
		$w = date('w');
		$days = array('Minggu', 'Senin', 'Selasa', 'Rabu','Kamis','Jumat', 'Sabtu');
		return $days[$w];
	}

	public function getMonth($x)
	{
		$month = array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");

		return $month[$x-1];
	}

	public function send_email($sender, $name, $to, $subject, $message) {

		$data = array('sender' => $sender, 'name' => $name, "to" => $to, "subject" => $subject, "message" => $message);

        // use key 'http' even if you send the request to https://...
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data)
            )
        );
        $context  = stream_context_create($options);
        $result = file_get_contents($this->config->item("smtp_url"), false, $context);
        if ($result === FALSE) { 
            echo "Error";
            var_dump($result); 
        }
        return $result;
	}

	public function send_sms($phone, $message) {

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://websms.co.id/api/smsgateway-vip?token='.$this->config->item("api_token").'&to='.$phone.'&msg='.urlencode(htmlentities($message)),
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		));

		$response = curl_exec($curl);

		curl_close($curl);

        return $response;
	}

	//Generate Random String
	public function generate_random($len,$type="alnum")
	{
		$str="";
		for ($i=0;$i<$len;$i++)
		{
			if ($type=="alnum")
			{
				if ($i%2==0)
					$str.=chr(mt_rand(48,57));
				else
				{
					if (mt_rand(0,2)==0)
						$str.=chr(mt_rand(65,91));
					else
						$str.=chr(mt_rand(97,122));
				}
			}
			else if ($type=="alpha")
			{
				if (mt_rand(0,2)==0)
					$str.=chr(mt_rand(65,91));
				else
					$str.=chr(mt_rand(97,122));
			}
			else if ($type=="numeric")
			{
				$str.=chr(mt_rand(48,57));
			}
		}
		return $str;
	}

	public function formatDate($x)
	{
		return date('d',strtotime($x)).' '.$this->getMonth(date('m',strtotime($x))).' '.date('Y',strtotime($x));
	}

	public function fetchImageFromUrl($imageUrl, $savePath) {
		// Fetch the image data
		$imageData = file_get_contents($imageUrl);

		if ($imageData !== false) {
		    // Save the image to the specified path
		    $saveResult = file_put_contents($savePath, $imageData);

		    if ($saveResult !== false) {
		        echo '';
		    } else {
		        echo 'Error saving image to file.';
		    }
		} else {
		    echo 'Error fetching image data from URL.';
		}
	}

	function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = $this->penyebut($nilai - 10). " belas";
		} else if ($nilai < 100) {
			$temp = $this->penyebut($nilai/10)." puluh". $this->penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " seratus" . $this->penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = $this->penyebut($nilai/100) . " ratus" . $this->penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " seribu" . $this->penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = $this->penyebut($nilai/1000) . " ribu" . $this->penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = $this->penyebut($nilai/1000000) . " juta" . $this->penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = $this->penyebut($nilai/1000000000) . " milyar" . $this->penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = $this->penyebut($nilai/1000000000000) . " trilyun" . $this->penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim($this->penyebut($nilai));
		} else {
			$hasil = trim($this->penyebut($nilai));
		}     		
		return $hasil;
	}
	
	public function insert_notif($title, $desc, $notifLink, $position = "Advisor") {
		$this->load->model("Notif_model");
		$this->load->model("User_model");

		$users = $this->User_model->getUserByPosition($position);
		foreach ($users as $u) {
			$dataNotif = array("notifDt" => date("Y-m-d H:i:s"),
							   "notifTitle" => $title,
							   "notifDesc" => $desc,
							   "notifRead" => 0,
							   "notifLink" => $notifLink,
							   "userID" => $u->userID);
			$this->Notif_model->add($dataNotif);
		}

		$u = $this->User_model->get_one_user_by_id($this->session->userdata("userID"));
		$dataNotif = array("notifDt" => date("Y-m-d H:i:s"),
						   "notifTitle" => $title,
						   "notifDesc" => $desc,
						   "notifRead" => 0,
						   "notifLink" => $notifLink,
						   "userID" => $u->userID);
		$this->Notif_model->add($dataNotif);
		
	}

	public function insert_notif_to_advisor($title, $desc, $notifLink, $advisorID) {
		$this->load->model("Notif_model");
		$this->load->model("User_model");

		$dataNotif = array("notifDt" => date("Y-m-d H:i:s"),
						   "notifTitle" => $title,
						   "notifDesc" => $desc,
						   "notifRead" => 0,
						   "notifLink" => $notifLink,
						   "userID" => $advisorID);
		$this->Notif_model->add($dataNotif);
		
	}
}