"""Local test helper to resolve an active Advisor account from local XAMPP MySQL without hardcoding secrets."""
import json
import subprocess
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
PHP_BIN = r"D:\xampp\php\php.exe"
BASE_URL = "http://127.0.0.1/connect-collaborate"


def resolve_local_advisor(username: str = "operag") -> dict:
    script = f"""
$_SERVER['HTTP_HOST'] = '127.0.0.1';
$_SERVER['DOCUMENT_ROOT'] = 'd:/xampp/htdocs';
$_SERVER['SCRIPT_NAME'] = '/connect-collaborate/index.php';
function log_message($l, $m) {{}}
define('BASEPATH', 'd:/xampp/htdocs/connect-collaborate/system/');
require_once BASEPATH . 'libraries/Encryption.php';
$config = array();
include 'd:/xampp/htdocs/connect-collaborate/application/config/config.php';
$enc = new CI_Encryption(array('key' => $config['encryption_key']));
$m = new mysqli('localhost', 'root', '', 'advisor_portal_db');
$stmt = $m->prepare("SELECT userID, username, employee_name, password FROM user_web WHERE username=? AND Position='Advisor' AND active=1 LIMIT 1");
$u = {json.dumps(username)};
$stmt->bind_param('s', $u);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {{ echo json_encode(array('error' => 'not_found')); exit(1); }}
$pw = $enc->decrypt($row['password']);
echo json_encode(array('userID' => (int)$row['userID'], 'username' => $row['username'], 'name' => $row['employee_name'], 'password' => $pw));
"""
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    data = json.loads(proc.stdout.strip().splitlines()[-1])
    assert data.get("password"), f"Failed to resolve local Advisor credentials for {username}"
    return data


def run_local_sql(sql: str) -> str:
    script = f"""
$m = new mysqli('localhost', 'root', '', 'advisor_portal_db');
if (!$m->query({json.dumps(sql)})) {{ fwrite(STDERR, $m->error); exit(1); }}
echo $m->affected_rows;
"""
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    return proc.stdout.strip()


def query_local_json(sql: str) -> list:
    script = f"""
$m = new mysqli('localhost', 'root', '', 'advisor_portal_db');
$res = $m->query({json.dumps(sql)});
if (!$res) {{ fwrite(STDERR, $m->error); exit(1); }}
$rows = array();
while ($r = $res->fetch_assoc()) {{ $rows[] = $r; }}
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
"""
    proc = subprocess.run([PHP_BIN, "-r", script], capture_output=True, text=True, check=True)
    return json.loads(proc.stdout.strip() or "[]")
