<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Openclaw_client {
    protected $CI;
    protected $baseUrl;
    protected $token;
    protected $model;
    protected $timeout;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->config->load('openclaw', TRUE);
        $cfg = $this->CI->config->item('openclaw');
        $this->baseUrl = rtrim($cfg['openclaw_base_url'], '/');
        $this->token   = $cfg['openclaw_token'];
        $this->model   = $cfg['openclaw_model'];
        $this->timeout = (int)$cfg['openclaw_timeout'];
    }

    public function chat($messages, $sessionKey) {
        if (!$this->token) {
            return array('ok'=>FALSE, 'error'=>'OPENCLAW_GATEWAY_TOKEN belum diset di server');
        }
        $url = $this->baseUrl . '/v1/chat/completions';
        $payload = array(
            'model' => $this->model,
            'user' => 'leadlife:' . $sessionKey,
            'messages' => $messages,
            'temperature' => 0.2,
            'max_completion_tokens' => 1800
        );

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_POST => TRUE,
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json'
            ),
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)
        ));
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($raw === FALSE || $err) return array('ok'=>FALSE,'error'=>'OpenClaw connection error: '.$err);
        $json = json_decode($raw, TRUE);
        if ($http < 200 || $http >= 300) {
            $msg = isset($json['error']['message']) ? $json['error']['message'] : ('HTTP '.$http);
            return array('ok'=>FALSE,'error'=>$msg,'http'=>$http);
        }
        $content = isset($json['choices'][0]['message']['content']) ? $json['choices'][0]['message']['content'] : NULL;
        if ($content === NULL) return array('ok'=>FALSE,'error'=>'Response OpenClaw tidak memiliki content');
        return array('ok'=>TRUE,'content'=>$content,'raw'=>$json);
    }
}
