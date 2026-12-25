<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cekat extends CI_Controller
{
    public function login()
    {
        $url = 'https://server.cekat.ai/agents/login';

        // Sebaiknya ambil dari .env / environment server
        $email = 'william93.jsi@gmail.com';
        $password = 'Wlm9194526';

        // if (empty($password)) {
        //     return $this->output
        //         ->set_content_type('application/json')
        //         ->set_status_header(500)
        //         ->set_output(json_encode([
        //             'status' => false,
        //             'message' => 'CEKAT_PASSWORD belum diset di environment.'
        //         ]));
        // }

        // Fingerprint dibuat tetap/stabil untuk server ini
        $fingerprintFile = APPPATH . 'cache/cekat_fingerprint.txt';

        if (file_exists($fingerprintFile)) {
            $fingerprint = trim(file_get_contents($fingerprintFile));
        } else {
            $fingerprint = md5(
                php_uname() .
                gethostname() .
                FCPATH .
                uniqid('', true)
            );

            @file_put_contents($fingerprintFile, $fingerprint);
        }

        $payload = [
            'email'       => $email,
            'password'    => $password,
            'fingerprint' => $fingerprint
        ];

        $cookieFile = APPPATH . 'cache/cekat_cookie.txt';

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,

            CURLOPT_HTTPHEADER => [
                'Accept: application/json, text/plain, */*',
                'Content-Type: application/json',
                'Origin: https://chat.cekat.ai',
                'Referer: https://chat.cekat.ai/',
                'User-Agent: Mozilla/5.0'
            ],

            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_COOKIEFILE => $cookieFile,

            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);

            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(500)
                ->set_output(json_encode([
                    'status' => false,
                    'message' => 'CURL Error',
                    'error' => $error
                ]));
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json = json_decode($response, true);

        $result = [
            'status' => ($httpCode >= 200 && $httpCode < 300),
            'http_code' => $httpCode,
            'data' => $json !== null ? $json : $response
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header($httpCode)
            ->set_output(json_encode($result));
    }

    public function get_cekat_conversations()
    {
        header('Content-Type: application/json; charset=utf-8');
        set_time_limit(0);

        /*
         * =========================================================
         * CONFIG
         * =========================================================
         */

        $loginUrl        = 'https://server.cekat.ai/agents/login';
        $conversationUrl = 'https://server.cekat.ai/conversations';
        $messageUrl      = 'https://server.cekat.ai/messages/mongo';

        // Sebaiknya dari config / .env
        $email = 'william93.jsi@gmail.com';
        $password = 'Wlm9194526';

        if (empty($email) || empty($password)) {
            echo json_encode([
                'status'  => false,
                'message' => 'CEKAT_EMAIL / CEKAT_PASSWORD belum diset.'
            ]);
            return;
        }


        /*
         * =========================================================
         * FINGERPRINT
         * =========================================================
         */

        $fingerprintFile = APPPATH . 'cache/cekat_fingerprint.txt';

        if (file_exists($fingerprintFile)) {

            $fingerprint = trim(
                file_get_contents($fingerprintFile)
            );

        } else {

            $fingerprint = md5(
                php_uname() .
                gethostname() .
                FCPATH
            );

            @file_put_contents(
                $fingerprintFile,
                $fingerprint
            );
        }


        /*
         * =========================================================
         * COOKIE FILE
         * =========================================================
         */

        $cookieFile = APPPATH . 'cache/cekat_cookie.txt';


        /*
         * =========================================================
         * STEP 1
         * LOGIN
         * =========================================================
         */

        $loginPayload = [
            'email'       => $email,
            'password'    => $password,
            'fingerprint' => $fingerprint
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [

            CURLOPT_URL => $loginUrl,

            CURLOPT_POST => true,

            CURLOPT_POSTFIELDS => json_encode($loginPayload),

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_CONNECTTIMEOUT => 15,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_HTTPHEADER => [
                'Accept: application/json, text/plain, */*',
                'Content-Type: application/json',
                'Origin: https://chat.cekat.ai',
                'Referer: https://chat.cekat.ai/',
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36'
            ],

            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_COOKIEFILE => $cookieFile,

            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2

        ]);

        $loginResponse = curl_exec($ch);

        $loginHttpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        if ($loginResponse === false) {

            $error = curl_error($ch);

            curl_close($ch);

            echo json_encode([
                'status'  => false,
                'message' => 'Login Cekat gagal.',
                'error'   => $error
            ]);

            return;
        }

        curl_close($ch);

        $loginJson = json_decode(
            $loginResponse,
            true
        );

        if (
            $loginHttpCode < 200 ||
            $loginHttpCode >= 300
        ) {

            echo json_encode([
                'status'    => false,
                'message'   => 'Login Cekat gagal.',
                'http_code' => $loginHttpCode,
                'response'  => $loginJson
            ]);

            return;
        }


        /*
         * =========================================================
         * AMBIL ACCESS TOKEN
         * =========================================================
         */

        $accessToken = null;

        if (!empty($loginJson['access_token'])) {

            $accessToken = $loginJson['access_token'];

        } elseif (!empty($loginJson['accessToken'])) {

            $accessToken = $loginJson['accessToken'];

        } elseif (!empty($loginJson['token'])) {

            $accessToken = $loginJson['token'];

        } elseif (!empty($loginJson['data']['session']['access_token'])) {

            $accessToken = $loginJson['data']['session']['access_token'];

        } elseif (!empty($loginJson['data']['access_token'])) {

            $accessToken = $loginJson['data']['access_token'];

        } elseif (!empty($loginJson['data']['accessToken'])) {

            $accessToken = $loginJson['data']['accessToken'];

        } elseif (!empty($loginJson['data']['token'])) {

            $accessToken = $loginJson['data']['token'];

        } elseif (!empty($loginJson['session']['access_token'])) {

            $accessToken = $loginJson['session']['access_token'];
        }


        if (empty($accessToken)) {

            echo json_encode([
                'status'  => false,
                'message' => 'Login berhasil tetapi access token tidak ditemukan.'
            ]);

            return;
        }


        /*
         * =========================================================
         * STEP 2
         * GET MAX 500 CONVERSATION
         * =========================================================
         */

        $allConversations = [];

        $maxConversation = 500;

        $pageSize = 50;

        /*
         * 100 x 5 = 500
         */
        $maxPage = 1;


        for ($page = 1; $page <= $maxPage; $page++) {

            $params = [

                'stage_status' => '',

                'pipeline_status_id' => '',

                'handled_by' => '',

                'label_name' => '',

                'inbox_id' => '',

                'ai_agent_id' => '',

                'status_filter' => 'unassigned',

                'resolved_by' => '',

                'multiple_label' => '[]',

                'unread_filter' => '',

                'start_date' => '',

                'end_date' => '',

                'handled_by_list' => '',

                'inbox_id_list' => '',

                'page' => $page,

                'pagesize' => $pageSize

            ];


            $url =
                $conversationUrl .
                '?' .
                http_build_query($params);


            $ch = curl_init();

            curl_setopt_array($ch, [

                CURLOPT_URL => $url,

                CURLOPT_HTTPGET => true,

                CURLOPT_RETURNTRANSFER => true,

                CURLOPT_FOLLOWLOCATION => true,

                CURLOPT_CONNECTTIMEOUT => 15,

                CURLOPT_TIMEOUT => 60,

                CURLOPT_HTTPHEADER => [

                    'Accept: application/json, text/plain, */*',

                    'Access_token: ' . $accessToken,

                    'Origin: https://chat.cekat.ai',

                    'Referer: https://chat.cekat.ai/',

                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36'

                ],

                CURLOPT_COOKIEJAR => $cookieFile,

                CURLOPT_COOKIEFILE => $cookieFile,

                CURLOPT_SSL_VERIFYPEER => true,

                CURLOPT_SSL_VERIFYHOST => 2

            ]);


            $response = curl_exec($ch);

            $httpCode = curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );


            if ($response === false) {

                $error = curl_error($ch);

                curl_close($ch);

                echo json_encode([
                    'status'  => false,
                    'message' => 'Gagal mengambil conversation.',
                    'page'    => $page,
                    'error'   => $error
                ]);

                return;
            }


            curl_close($ch);


            $json = json_decode(
                $response,
                true
            );


            if (
                $httpCode < 200 ||
                $httpCode >= 300
            ) {

                echo json_encode([
                    'status'    => false,
                    'message'   => 'Cekat mengembalikan HTTP error.',
                    'page'      => $page,
                    'http_code' => $httpCode,
                    'response'  => $json
                ]);

                return;
            }


            /*
             * =========================================================
             * DETEKSI ARRAY CONVERSATION
             * =========================================================
             */

            $rows = [];


            if (
                isset($json['data']) &&
                is_array($json['data'])
            ) {

                if (isset($json['data'][0])) {

                    $rows = $json['data'];

                } elseif (
                    isset($json['data']['conversations']) &&
                    is_array($json['data']['conversations'])
                ) {

                    $rows = $json['data']['conversations'];

                } elseif (
                    isset($json['data']['rows']) &&
                    is_array($json['data']['rows'])
                ) {

                    $rows = $json['data']['rows'];
                }

            } elseif (
                isset($json['conversations']) &&
                is_array($json['conversations'])
            ) {

                $rows = $json['conversations'];

            } elseif (
                isset($json['rows']) &&
                is_array($json['rows'])
            ) {

                $rows = $json['rows'];

            } else {

                echo json_encode([
                    'status'   => false,
                    'message'  => 'Struktur response conversation belum dikenali.',
                    'page'     => $page,
                    'response' => $json
                ]);

                return;
            }


            /*
             * =========================================================
             * STEP 3
             * SETIAP CONVERSATION AMBIL MESSAGES
             * =========================================================
             */

            foreach ($rows as $row) {

                /*
                 * Coba beberapa kemungkinan nama field.
                 *
                 * Dari screenshot endpoint-nya membutuhkan:
                 *
                 * conversation_id=acd0c6fd-...
                 */

                $conversationId = null;


                if (!empty($row['conversation_id'])) {

                    $conversationId = $row['conversation_id'];

                } elseif (!empty($row['id'])) {

                    $conversationId = $row['id'];

                } elseif (!empty($row['_id'])) {

                    $conversationId = $row['_id'];

                } elseif (
                    !empty($row['conversation']['id'])
                ) {

                    $conversationId =
                        $row['conversation']['id'];

                } elseif (
                    !empty($row['conversation']['conversation_id'])
                ) {

                    $conversationId =
                        $row['conversation']['conversation_id'];
                }

                // echo "id : ".$conversationId."\n"


                /*
                 * Default
                 */

                $row['messages'] = [];

                $row['messages_count'] = 0;

                $row['messages_fetch_status'] = false;


                if (!empty($conversationId)) {

                    /*
                     * =================================================
                     * ENDPOINT DETAIL / MESSAGE
                     *
                     * /messages/mongo
                     * ?conversation_id=xxx
                     * &page=1
                     * &limit=500
                     * =================================================
                     */

                    $messageParams = [

                        'conversation_id' => $conversationId,

                        'page' => 1,

                        'limit' => 500

                    ];


                    $detailUrl =
                        $messageUrl .
                        '?' .
                        http_build_query($messageParams);


                    $chDetail = curl_init();


                    curl_setopt_array($chDetail, [

                        CURLOPT_URL => $detailUrl,

                        CURLOPT_HTTPGET => true,

                        CURLOPT_RETURNTRANSFER => true,

                        CURLOPT_FOLLOWLOCATION => true,

                        CURLOPT_CONNECTTIMEOUT => 15,

                        CURLOPT_TIMEOUT => 60,

                        CURLOPT_HTTPHEADER => [

                            'Accept: application/json, text/plain, */*',

                            'Access_token: ' . $accessToken,

                            'Origin: https://chat.cekat.ai',

                            'Referer: https://chat.cekat.ai/',

                            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36'

                        ],

                        CURLOPT_COOKIEJAR => $cookieFile,

                        CURLOPT_COOKIEFILE => $cookieFile,

                        CURLOPT_SSL_VERIFYPEER => true,

                        CURLOPT_SSL_VERIFYHOST => 2

                    ]);


                    $detailResponse =
                        curl_exec($chDetail);


                    $detailHttpCode =
                        curl_getinfo(
                            $chDetail,
                            CURLINFO_HTTP_CODE
                        );


                    if (
                        $detailResponse !== false &&
                        $detailHttpCode >= 200 &&
                        $detailHttpCode < 300
                    ) {

                        $detailJson =
                            json_decode(
                                $detailResponse,
                                true
                            );


                        /*
                         * =============================================
                         * NORMALISASI RESPONSE MESSAGE
                         * =============================================
                         */

                        $messages = [];


                        if (
                            isset($detailJson['data']) &&
                            is_array($detailJson['data'])
                        ) {

                            /*
                             * {
                             *   data: [...]
                             * }
                             */

                            if (
                                isset($detailJson['data'][0])
                            ) {

                                $messages =
                                    $detailJson['data'];

                            }

                            /*
                             * {
                             *   data: {
                             *      messages: [...]
                             *   }
                             * }
                             */

                            elseif (
                                isset(
                                    $detailJson['data']['messages']
                                ) &&
                                is_array(
                                    $detailJson['data']['messages']
                                )
                            ) {

                                $messages =
                                    $detailJson['data']['messages'];

                            }

                            /*
                             * {
                             *   data: {
                             *      rows: [...]
                             *   }
                             * }
                             */

                            elseif (
                                isset(
                                    $detailJson['data']['rows']
                                ) &&
                                is_array(
                                    $detailJson['data']['rows']
                                )
                            ) {

                                $messages =
                                    $detailJson['data']['rows'];
                            }

                        }

                        /*
                         * {
                         *   messages: [...]
                         * }
                         */

                        elseif (
                            isset($detailJson['messages']) &&
                            is_array(
                                $detailJson['messages']
                            )
                        ) {

                            $messages =
                                $detailJson['messages'];

                        }

                        /*
                         * {
                         *   rows: [...]
                         * }
                         */

                        elseif (
                            isset($detailJson['rows']) &&
                            is_array(
                                $detailJson['rows']
                            )
                        ) {

                            $messages =
                                $detailJson['rows'];

                        }

                        /*
                         * Kalau ternyata response langsung array
                         */

                        elseif (
                            is_array($detailJson) &&
                            isset($detailJson[0])
                        ) {

                            $messages =
                                $detailJson;
                        }


                        /*
                         * =============================================
                         * GABUNGKAN KE CONVERSATION
                         * =============================================
                         */

                        $row['messages'] = $messages;

                        $row['messages_count'] =
                            count($messages);

                        $row['messages_fetch_status'] =
                            true;

                    } else {

                        /*
                         * Jangan hentikan seluruh proses kalau
                         * satu conversation gagal.
                         */

                        $row['messages_fetch_error'] = [
                            'http_code' =>
                                $detailHttpCode,

                            'message' =>
                                'Gagal mengambil messages conversation.'
                        ];
                    }


                    curl_close($chDetail);

                } else {

                    $row['messages_fetch_error'] = [
                        'message' =>
                            'conversation_id tidak ditemukan.'
                    ];
                }


                /*
                 * =================================================
                 * MASUKKAN CONVERSATION + DETAIL KE FINAL ARRAY
                 * =================================================
                 */

                $allConversations[] = $row;


                /*
                 * Maksimal 500 conversation
                 */

                if (
                    count($allConversations) >=
                    $maxConversation
                ) {

                    break 2;
                }
            }


            /*
             * Jika result kurang dari pagesize
             * berarti page terakhir.
             */

            if (
                count($rows) <
                $pageSize
            ) {

                break;
            }
        }


        /*
         * =========================================================
         * HITUNG TOTAL MESSAGES
         * =========================================================
         */

        $totalMessages = 0;

        foreach ($allConversations as $conversation) {

            if (
                isset($conversation['messages_count'])
            ) {

                $totalMessages +=
                    (int) $conversation['messages_count'];
            }
        }


        /*
         * =========================================================
         * FINAL RESPONSE
         * =========================================================
         */

        echo json_encode([

            'status' => true,

            'message' =>
                'Conversation beserta detail messages berhasil diambil.',

            'filter' => [
                'status_filter' =>
                    'unassigned'
            ],

            'total_conversations' =>
                count($allConversations),

            'total_messages' =>
                $totalMessages,

            'data' =>
                $allConversations

        ], JSON_UNESCAPED_UNICODE);

    }
}