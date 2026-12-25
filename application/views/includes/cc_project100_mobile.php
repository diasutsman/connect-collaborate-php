<?php
/**
 * Shared Project 100 Mobile View (Exact Figma Frame 10A).
 * Reused in both Productivity_mobile_view.php and Productivity_view.php (mobile breakpoint <=768px).
 * 100% wired to live MySQL user_web records and legacy Productivity CRUD endpoints.
 */
$allRows = array();
$roleCounts = array(
    'All' => 0,
    'Prospect' => 0,
    'Client' => 0,
    'Partner' => 0,
    'Nasabah' => 0,
);

$mergeList = function ($list, $defaultPos) use (&$allRows, &$roleCounts) {
    if (!is_array($list)) {
        return;
    }
    foreach ($list as $r) {
        if (!is_object($r)) {
            continue;
        }
        $statusRaw = trim((string) (isset($r->status) ? $r->status : ''));
        if ($statusRaw === '' || strtolower($statusRaw) === 'null') {
            $statusNorm = '';
        } elseif (strcasecmp($statusRaw, 'Appointment') === 0) {
            $statusNorm = 'Appointment';
        } elseif (strcasecmp($statusRaw, 'Meeting') === 0) {
            $statusNorm = 'Meeting';
        } elseif (strcasecmp($statusRaw, 'Closing') === 0) {
            $statusNorm = 'Closing';
        } else {
            $statusNorm = $statusRaw;
        }

        $posRaw = trim((string) (isset($r->Position) && $r->Position !== '' ? $r->Position : $defaultPos));
        $pos = $defaultPos;
        if (strcasecmp($posRaw, 'Prospect') === 0) $pos = 'Prospect';
        elseif (strcasecmp($posRaw, 'Client') === 0) $pos = 'Client';
        elseif (strcasecmp($posRaw, 'Partner') === 0) $pos = 'Partner';
        elseif (strcasecmp($posRaw, 'Nasabah') === 0) $pos = 'Nasabah';

        $statsRaw = strtoupper(trim((string) (isset($r->stats) ? $r->stats : '')));
        $lastUpd = trim((string) (isset($r->last_update) ? $r->last_update : ''));
        if ($lastUpd === '0000-00-00 00:00:00' || strtolower($lastUpd) === 'null') {
            $lastUpd = '';
        }

        $allRows[] = array(
            'id'            => isset($r->userID) ? (int) $r->userID : 0,
            'name'          => trim((string) (isset($r->employee_name) && trim((string) $r->employee_name) !== '' ? $r->employee_name : 'Tanpa Nama')),
            'phone'         => trim((string) (isset($r->Phone) && trim((string) $r->Phone) !== '' ? $r->Phone : (isset($r->Email) && trim((string) $r->Email) !== '' ? $r->Email : '-'))),
            'phone_raw'     => trim((string) (isset($r->Phone) ? $r->Phone : '')),
            'email'         => trim((string) (isset($r->Email) ? $r->Email : '')),
            'address'       => trim((string) (isset($r->Address) ? $r->Address : '')),
            'gender'        => trim((string) (isset($r->Sex) ? $r->Sex : '')),
            'position'      => $pos,
            'status'        => $statusNorm,
            'stats'         => $statsRaw,
            'reason'        => trim((string) (isset($r->reason) ? $r->reason : '')),
            'notes'         => trim((string) (isset($r->notes) ? $r->notes : '')),
            'last_update'   => $lastUpd,
            'photo'         => trim((string) (isset($r->Photo) ? $r->Photo : '')),
            'region'        => trim((string) (isset($r->region) ? $r->region : '')),
            'jobs'          => trim((string) (isset($r->jobs) ? $r->jobs : '')),
            'budget'        => trim((string) (isset($r->budget) ? $r->budget : '')),
            'estimate'      => trim((string) (isset($r->estimate) ? $r->estimate : '')),
            'datefrom'      => trim((string) (isset($r->datefrom) ? $r->datefrom : '')),
            'dateto'        => trim((string) (isset($r->dateto) ? $r->dateto : '')),
            'nik'           => trim((string) (isset($r->nik) ? $r->nik : '')),
            'nopolis'       => trim((string) (isset($r->nopolis) ? $r->nopolis : '')),
            'nospkj'        => trim((string) (isset($r->nospkj) ? $r->nospkj : '')),
            'premi_bulanan' => trim((string) (isset($r->premi_bulanan) ? $r->premi_bulanan : '')),
            'produk'        => trim((string) (isset($r->produk) ? $r->produk : '')),
            'termin'        => trim((string) (isset($r->termin) ? $r->termin : '')),
            'api'           => trim((string) (isset($r->api) ? $r->api : '')),
            'ilustrasi'     => trim((string) (isset($r->ilustrasi) ? $r->ilustrasi : '')),
            'ktp'           => trim((string) (isset($r->ktp) ? $r->ktp : '')),
            'bukti'         => trim((string) (isset($r->bukti) ? $r->bukti : '')),
        );
        $roleCounts['All']++;
        if (isset($roleCounts[$pos])) {
            $roleCounts[$pos]++;
        }
    }
};

$mergeList(isset($prospek) ? $prospek : array(), 'Prospect');
$mergeList(isset($clients) ? $clients : array(), 'Client');
$mergeList(isset($partners) ? $partners : array(), 'Partner');
$mergeList(isset($nasabah) ? $nasabah : array(), 'Nasabah');

$totalCount = count($allRows);
$onProgressCount = 0;
$closingCount = 0;
foreach ($allRows as $row) {
    if ($row['status'] === 'Appointment' || $row['status'] === 'Meeting') {
        $onProgressCount++;
    } elseif ($row['status'] === 'Closing') {
        $closingCount++;
    }
}
?>
<style>
    .cc-p100-wrap,
    .cc-p100-wrap *,
    .cc-p100-wrap *::before,
    .cc-p100-wrap *::after,
    .cc-p100-modal,
    .cc-p100-modal * {
        box-sizing: border-box;
    }
    .cc-p100-wrap {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        margin: 0 auto;
        background: #F4F4F4;
        padding-bottom: 104px;
        position: relative;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #000000;
        line-height: 1.3;
        overflow-x: hidden;
    }
    .cc-p100-wrap a,
    .cc-p100-wrap a:hover,
    .cc-p100-wrap a:focus {
        text-decoration: none;
    }
    .cc-p100-hero {
        position: relative;
        width: 100%;
        height: 204px;
        background: #9E0205 url('<?php echo base_url("dist/img/figma/hero_red_wave.png"); ?>') center / cover no-repeat;
        border-bottom-left-radius: 50% 34px;
        border-bottom-right-radius: 50% 34px;
        padding: 40px 24px 26px;
        color: #FFFFFF;
        overflow: hidden;
    }
    .cc-p100-hero-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        width: 100%;
    }
    .cc-p100-title-row {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 22px;
    }
    .cc-p100-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 30px;
        font-weight: 700;
        font-style: italic;
        line-height: 1;
        color: #FFFFFF;
        margin: 0;
    }
    .cc-p100-100 {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 14px;
        border-radius: 5px;
        background: linear-gradient(125.5deg, #FF4043 10.2%, #BD0306 39.1%, #680002 74.8%);
        transform: skewX(-10deg);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
    }
    .cc-p100-100 > span {
        display: inline-block;
        transform: skewX(10deg);
        font-family: 'Montserrat', sans-serif;
        font-size: 30px;
        font-weight: 700;
        font-style: italic;
        line-height: 1;
        color: #FFFFFF;
    }
    .cc-p100-menu-btn {
        border: 0;
        background: transparent;
        color: #FFFFFF;
        padding: 4px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .cc-p100-sub {
        font-size: 10.5px;
        font-weight: 500;
        line-height: 1.42;
        color: #FFFFFF;
        max-width: 286px;
        margin: 0;
    }
    .cc-p100-body { padding: 16px 16px 18px; }
    .cc-p100-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 32px 32px;
        gap: 7px;
        margin-bottom: 14px;
    }
    .cc-p100-search {
        position: relative;
        display: flex;
        align-items: center;
        height: 32px;
        background: #FFFFFF;
        border-radius: 5px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.16);
        padding: 0 10px 0 32px;
        margin: 0;
        font-weight: 500;
    }
    .cc-p100-search svg { position: absolute; left: 9px; width: 16px; height: 16px; color: #222222; }
    .cc-p100-search input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        font-family: 'Montserrat', sans-serif;
        font-size: 10.5px;
        font-weight: 500;
        color: #000000;
        padding: 0;
    }
    .cc-p100-tool-btn {
        width: 32px;
        height: 32px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: #FFFFFF;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #000000;
        padding: 0;
    }
    .cc-p100-tool-btn.active {
        border-color: #BD0306;
        background: #FFF1F1;
        color: #BD0306;
    }
    .cc-p100-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 7px;
        margin-bottom: 14px;
    }
    .cc-p100-bulk-bar {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        flex-wrap: wrap;
        background: #FFF2F2;
        border: 1px solid #F2B8B8;
        border-radius: 10px;
        padding: 8px 10px;
        margin-bottom: 10px;
        font-size: 11px;
        font-weight: 700;
        color: #8C0002;
    }
    .cc-p100-bulk-bar.is-open { display: flex; }
    .cc-p100-bulk-btns { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
    .cc-p100-bulk-btn {
        border: 0;
        border-radius: 14px;
        padding: 4px 9px;
        font-family: 'Montserrat', sans-serif;
        font-size: 10px;
        font-weight: 700;
        background: linear-gradient(276deg, #E22528 3%, #BD0306 62%);
        color: #FFFFFF;
        cursor: pointer;
    }
    .cc-p100-bulk-btn.alt {
        background: #FFFFFF;
        color: #444444;
        border: 1px solid #CCCCCC;
    }
    .cc-p100-kpi {
        border-radius: 10px;
        padding: 10px 8px;
        box-shadow: 0 3px 13px -5px rgba(0, 0, 0, 0.25);
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }
    .cc-p100-kpi.k1 { background: #FBECEC; }
    .cc-p100-kpi.k2 { background: #FDF6DF; }
    .cc-p100-kpi.k3 { background: #EBF6EB; }
    .cc-p100-kpi-num { font-size: 25px; font-weight: 700; line-height: 1.05; color: #000000; }
    .cc-p100-kpi-lbl { font-size: 9.5px; font-weight: 500; color: #111111; margin-top: 2px; white-space: nowrap; }

    .cc-p100-role-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding: 2px 0 10px;
    }
    .cc-p100-role-bar::-webkit-scrollbar { display: none; }
    .cc-p100-role-pill {
        flex: 0 0 auto;
        height: 25px;
        padding: 0 7px;
        border: 1px solid #DFDFDF;
        border-radius: 14px;
        background: #FFFFFF;
        color: #333333;
        font-family: 'Montserrat', sans-serif;
        font-size: 9px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
    }
    .cc-p100-role-pill.active {
        background: var(--cc-grad-pill);
        border-color: transparent;
        color: #FFFFFF;
    }

    .cc-p100-list-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .cc-p100-list-title { font-size: 15px; font-weight: 700; color: #000000; }
    .cc-p100-list-title span { color: #BD0306; }
    .cc-p100-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 26px;
        padding: 0 10px;
        border-radius: 5px;
        background: var(--cc-grad-pill);
        color: #FFFFFF !important;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .cc-p100-table-card {
        background: #FFFFFF;
        border-radius: 15px;
        padding: 12px 10px 10px;
        box-shadow: none;
        margin-bottom: 14px;
    }
    .cc-p100-thead {
        display: grid;
        grid-template-columns: 18px minmax(0, 1.35fr) 86px minmax(0, 1fr) 18px;
        gap: 6px;
        align-items: center;
        padding: 0 2px 8px;
        border-bottom: 1px solid #EFEFEF;
        font-size: 9.5px;
        font-weight: 700;
        color: #111111;
    }
    .cc-p100-th-sort {
        cursor: pointer;
        user-select: none;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .cc-p100-row {
        display: grid;
        grid-template-columns: 18px minmax(0, 1.35fr) 86px minmax(0, 1fr) 18px;
        gap: 6px;
        align-items: center;
        padding: 9px 2px;
        border-bottom: 1px solid #F3F3F3;
    }
    .cc-p100-row:last-child { border-bottom: 0; }
    .cc-p100-person { display: flex; align-items: center; gap: 7px; min-width: 0; }
    .cc-p100-init {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 9.5px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .cc-p100-pname { font-size: 10.5px; font-weight: 700; color: #000000; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .cc-p100-pphone { font-size: 8.5px; font-weight: 500; color: #666666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .cc-p100-status-col { display: flex; flex-direction: column; align-items: flex-start; gap: 3px; min-width: 0; }
    .cc-p100-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 7px;
        border-radius: 14px;
        font-size: 8px;
        font-weight: 700;
        white-space: nowrap;
        max-width: 100%;
    }
    .cc-p100-pill.st-closing { background: #E6F4EA; color: #137333; }
    .cc-p100-pill.st-progress { background: #FEF7E0; color: #B06000; }
    .cc-p100-pill.st-belum { background: #F1F3F4; color: #3C4043; }

    .cc-p100-apv {
        display: inline-flex;
        align-items: center;
        padding: 1.5px 6px;
        border-radius: 10px;
        font-size: 7.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .cc-p100-apv.apv-a { background: #D9F7E4; color: #0E7A38; }
    .cc-p100-apv.apv-p { background: #FFF0CC; color: #9C6500; }
    .cc-p100-apv.apv-n { background: #ECEFF1; color: #455A64; }
    .cc-p100-apv.apv-r { background: #FDE2E2; color: #BD0306; cursor: pointer; border: 0; }

    .cc-p100-next { display: flex; align-items: flex-start; gap: 4px; min-width: 0; }
    .cc-p100-next-t { font-size: 9.5px; font-weight: 700; color: #000000; line-height: 1.2; word-break: break-word; }
    .cc-p100-next-d { font-size: 8px; font-weight: 500; color: #777777; margin-top: 1px; }
    .cc-p100-more { border: 0; background: transparent; padding: 0; cursor: pointer; font-size: 15px; font-weight: 800; color: #222222; width: 18px; height: 24px; display: inline-flex; align-items: center; justify-content: center; }

    .cc-p100-pager {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        margin-top: 4px;
        border-top: 1px solid #F0F0F0;
        font-size: 9.5px;
        font-weight: 600;
        color: #222222;
    }
    .cc-p100-pager select {
        border: 1px solid #D5D5D5;
        border-radius: 5px;
        padding: 2px 5px;
        font-size: 9.5px;
        font-weight: 700;
        background: #FFFFFF;
        color: #000000;
    }
    .cc-p100-pg-btns { display: inline-flex; align-items: center; gap: 5px; }
    .cc-p100-pg-btn {
        width: 24px;
        height: 24px;
        border: 1px solid #E2E2E2;
        border-radius: 5px;
        background: #F9F9F9;
        color: #BD0306;
        font-weight: 800;
        cursor: pointer;
    }
    .cc-p100-pg-btn:disabled { opacity: 0.4; cursor: default; }

    .cc-p100-about {
        background: #FFFFFF;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: none;
    }
    .cc-p100-about-h { font-size: 15px; font-weight: 700; color: #000000; margin: 0 0 3px; line-height: 1.2; }
    .cc-p100-about-p { font-size: 8px; font-weight: 500; line-height: 1.42; color: #222222; margin: 0; }

    .cc-p100-empty {
        padding: 24px 14px;
        text-align: center;
        color: #555555;
        font-size: 12px;
        line-height: 1.45;
    }
    .cc-p100-drawer-list { display: flex; flex-direction: column; gap: 8px; }
    .cc-p100-drawer-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 12px;
        background: #F7F7F7;
        color: #111111 !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }
    .cc-p100-drawer-link.active {
        background: #FEE9EE;
        color: #BD0306 !important;
    }
    .cc-p100-det-grid {
        display: grid;
        grid-template-columns: 112px 1fr;
        gap: 6px 10px;
        font-size: 12px;
        line-height: 1.4;
        margin-top: 8px;
    }
    .cc-p100-det-k { font-weight: 700; color: #555555; }
    .cc-p100-det-v { color: #000000; word-break: break-word; }
    .cc-p100-act-links {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #EFEFEF;
    }
    .cc-p100-btn-outline {
        height: 40px;
        border-radius: 14px;
        border: 1.5px solid #D5D5D5;
        background: #FFFFFF;
        color: #111111;
        font-family: 'Montserrat', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .cc-p100-btn-danger {
        height: 40px;
        border-radius: 14px;
        border: 1.5px solid #F5B7B1;
        background: #FFF5F5;
        color: #BD0306;
        font-family: 'Montserrat', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }
    @media (prefers-reduced-motion: reduce) {
        .cc-p100-wrap *,
        .cc-p100-modal * { transition: none !important; animation: none !important; }
    }
</style>

<div class="cc-p100-wrap">
    <header class="cc-p100-hero">
        <div class="cc-p100-hero-top">
            <div class="cc-p100-title-row" style="gap:10px;">
                <a href="<?php echo base_url('home'); ?>" class="cc-back-btn is-light" aria-label="Kembali ke Beranda">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                </a>
                <h1 class="cc-p100-title">Project</h1>
                <span class="cc-p100-100"><span>100</span></span>
            </div>
            <button type="button" class="cc-p100-menu-btn" id="p100OpenMenuBtn" aria-label="Menu Productivity">
                <svg width="28" height="24" viewBox="0 0 28 24" fill="none" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round">
                    <line x1="14" y1="4.5" x2="25" y2="4.5"/>
                    <line x1="8" y1="12" x2="25" y2="12"/>
                    <line x1="3" y1="19.5" x2="25" y2="19.5"/>
                </svg>
            </button>
        </div>
        <p class="cc-p100-sub">Bangun 100 nama potensial, isi pipeline dan wujudkan 100 leader berikutnya.</p>
    </header>

    <div class="cc-p100-body">
        <div class="cc-p100-toolbar">
            <label class="cc-p100-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input type="text" id="p100SearchInput" placeholder="Cari nama, nomor atau catatan">
            </label>
            <button type="button" class="cc-p100-tool-btn" id="p100SortBtn" title="Urutkan A-Z / Z-A" aria-label="Urutkan">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4v16m0 0l-3-3m3 3l3-3M17 20V4m0 0l-3 3m3-3l3 3"/></svg>
            </button>
            <button type="button" class="cc-p100-tool-btn" id="p100FilterBtn" title="Filter Status: Semua" aria-label="Filter Status">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"><path d="M3 5h18l-7 8v6l-4 2v-8L3 5z"/></svg>
            </button>
        </div>

        <div class="cc-p100-kpi-grid">
            <div class="cc-p100-kpi k1">
                <svg width="26" height="24" viewBox="0 0 28 24" fill="#BD0306" style="flex-shrink:0" aria-hidden="true">
                    <circle cx="9.5" cy="7.5" r="3.6"/>
                    <path d="M2.2 19.5c0-3.2 3.1-5.2 7.3-5.2s7.3 2 7.3 5.2v1.2H2.2v-1.2z"/>
                    <circle cx="19" cy="8.5" r="2.9"/>
                    <path d="M17.2 13.8c1-.2 1.8-.3 2.5-.3 3.4 0 6.1 1.7 6.1 4.6v1.4h-7.2v-.9c0-1.9-.6-3.5-1.4-4.8z"/>
                </svg>
                <div style="min-width:0;">
                    <div class="cc-p100-kpi-num" id="p100KpiTotal"><?php echo (int) $totalCount; ?></div>
                    <div class="cc-p100-kpi-lbl">Total nama</div>
                </div>
            </div>
            <div class="cc-p100-kpi k2">
                <svg width="25" height="25" viewBox="0 0 26 26" fill="none" style="flex-shrink:0" aria-hidden="true">
                    <circle cx="11.5" cy="14.5" r="8.8" stroke="#A07D00" stroke-width="2.2"/>
                    <circle cx="11.5" cy="14.5" r="5.1" stroke="#A07D00" stroke-width="2"/>
                    <circle cx="11.5" cy="14.5" r="2" fill="#A07D00"/>
                    <path d="M12.5 13.5L22.5 3.5" stroke="#A07D00" stroke-width="2.1" stroke-linecap="round"/>
                    <path d="M18 3.5h4.5V8M20.2 1.8L22.5 3.5l1.7 2.3" stroke="#A07D00" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div style="min-width:0;">
                    <div class="cc-p100-kpi-num" id="p100KpiProg"><?php echo (int) $onProgressCount; ?></div>
                    <div class="cc-p100-kpi-lbl">on progress</div>
                </div>
            </div>
            <div class="cc-p100-kpi k3">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1E8E3E" stroke-width="2.1" style="flex-shrink:0" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8.4 12.2l2.4 2.4 4.8-4.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div style="min-width:0;">
                    <div class="cc-p100-kpi-num" id="p100KpiFollow"><?php echo (int) $closingCount; ?></div>
                    <div class="cc-p100-kpi-lbl">Closing</div>
                </div>
            </div>
        </div>

        <div class="cc-p100-role-bar" role="tablist" aria-label="Filter Kategori Kontak">
            <?php foreach (array('All', 'Prospect', 'Client', 'Partner', 'Nasabah') as $roleKey): ?>
            <button type="button" class="cc-p100-role-pill js-p100-role <?php echo $roleKey === 'All' ? 'active' : ''; ?>" data-role="<?php echo $roleKey; ?>">
                <?php echo $roleKey; ?> (<span class="js-role-cnt" data-role-cnt="<?php echo $roleKey; ?>"><?php echo (int) $roleCounts[$roleKey]; ?></span>)
            </button>
            <?php endforeach; ?>
        </div>

        <div class="cc-p100-list-head">
            <div class="cc-p100-list-title">Daftar nama (<span id="p100FilteredCount"><?php echo (int) $totalCount; ?></span>)</div>
            <a href="<?php echo base_url('productivity/add_prospect'); ?>" class="cc-p100-add-btn">+ Add New</a>
        </div>

        <div class="cc-p100-bulk-bar" id="p100BulkBar" aria-live="polite">
            <span id="p100BulkCount">0 dipilih</span>
            <div class="cc-p100-bulk-btns">
                <button type="button" class="cc-p100-bulk-btn js-p100-bulk" data-status="Appointment">Appointment</button>
                <button type="button" class="cc-p100-bulk-btn js-p100-bulk" data-status="Meeting">Meeting</button>
                <button type="button" class="cc-p100-bulk-btn js-p100-bulk" data-status="Closing">Closing</button>
                <button type="button" class="cc-p100-bulk-btn alt" id="p100BulkClear">Batal</button>
            </div>
        </div>

        <div class="cc-p100-table-card">
            <div class="cc-p100-thead">
                <span><input type="checkbox" id="p100SelectAll" aria-label="Pilih semua"></span>
                <span class="cc-p100-th-sort" data-sort="name">Nama &#8645;</span>
                <span class="cc-p100-th-sort" data-sort="status">Status &#8645;</span>
                <span class="cc-p100-th-sort" data-sort="next">Next Action &#8645;</span>
                <span></span>
            </div>
            <div id="p100TableBody"></div>
            <div class="cc-p100-pager">
                <div>
                    Show
                    <select id="p100PerPage" aria-label="Baris per halaman">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                    </select>
                    per halaman
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span id="p100RangeText">0-0 dari 0</span>
                    <div class="cc-p100-pg-btns">
                        <button type="button" class="cc-p100-pg-btn" id="p100PrevBtn" aria-label="Halaman sebelumnya">&lsaquo;</button>
                        <button type="button" class="cc-p100-pg-btn" id="p100NextBtn" aria-label="Halaman berikutnya">&rsaquo;</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="cc-p100-about">
            <svg width="32" height="32" viewBox="0 0 26 26" fill="none" style="flex-shrink:0" aria-hidden="true">
                <circle cx="11.5" cy="14.5" r="8.8" stroke="#BD0306" stroke-width="2.2"/>
                <circle cx="11.5" cy="14.5" r="5.1" stroke="#BD0306" stroke-width="2"/>
                <circle cx="11.5" cy="14.5" r="2" fill="#BD0306"/>
                <path d="M12.5 13.5L22.5 3.5" stroke="#BD0306" stroke-width="2.1" stroke-linecap="round"/>
                <path d="M18 3.5h4.5V8M20.2 1.8L22.5 3.5l1.7 2.3" stroke="#BD0306" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div>
                <div class="cc-p100-about-h">Tentang Project 100</div>
                <p class="cc-p100-about-p">Daftar seluruh nama potensial (calon prospek &amp; prospek) kelola status dan lakukan tindak lanjut hingga menjadi bagian dari tim Anda</p>
            </div>
        </div>
    </div>

    <?php $cc_active_nav = 'beranda'; include "cc_bottom_nav.php"; ?>
</div>

<!-- Quick Productivity Menu Drawer -->
<div class="cc-modal-backdrop cc-p100-modal" id="p100MenuDrawer">
    <div class="cc-modal-sheet">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <strong style="font-size:16px;font-family:'Montserrat',sans-serif;">Menu Productivity</strong>
            <button type="button" id="p100MenuClose" style="border:0;background:#F2F2F2;width:32px;height:32px;border-radius:10px;font-size:18px;cursor:pointer;">&times;</button>
        </div>
        <div class="cc-p100-drawer-list">
            <a href="<?php echo base_url('productivity?tab=p10000'); ?>" class="cc-p100-drawer-link active"><span>Project 100</span><span>&rsaquo;</span></a>
            <a href="<?php echo base_url('productivity?tab=bingo'); ?>" class="cc-p100-drawer-link"><span>Form Bingo</span><span>&rsaquo;</span></a>
            <a href="<?php echo base_url('productivity?tab=apiu'); ?>" class="cc-p100-drawer-link"><span>Alteration</span><span>&rsaquo;</span></a>
            <a href="<?php echo base_url('productivity?tab=leaderboard'); ?>" class="cc-p100-drawer-link"><span>Leaderboard</span><span>&rsaquo;</span></a>
            <a href="<?php echo base_url('Productivity/market_research'); ?>" class="cc-p100-drawer-link"><span>Market Research</span><span>&rsaquo;</span></a>
            <a href="<?php echo base_url('home'); ?>" class="cc-p100-drawer-link"><span>Beranda</span><span>&rsaquo;</span></a>
        </div>
    </div>
</div>

<!-- Row Action Modal -->
<div class="cc-modal-backdrop cc-p100-modal" id="p100ActionModal">
    <div class="cc-modal-sheet">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <div>
                <strong id="p100ModalName" style="font-size:16px;font-family:'Montserrat',sans-serif;">Aksi Prospek</strong>
                <div id="p100ModalRole" style="font-size:11px;color:#666666;margin-top:2px;"></div>
            </div>
            <button type="button" id="p100ModalClose" style="border:0;background:#F2F2F2;width:32px;height:32px;border-radius:10px;font-size:18px;cursor:pointer;">&times;</button>
        </div>
        <div class="cc-field-group">
            <label class="cc-field-label" for="p100ModalStatus" style="font-size:13px;">Update Status</label>
            <div class="cc-select-wrap">
                <select id="p100ModalStatus" class="cc-select-pill" style="height:46px;font-size:13px;">
                    <option value="">Belum Kontak</option>
                    <option value="Appointment">Appointment</option>
                    <option value="Meeting">Meeting</option>
                    <option value="Closing">Closing</option>
                </select>
            </div>
        </div>
        <div class="cc-field-group">
            <label class="cc-field-label" for="p100ModalNotes" style="font-size:13px;">Catatan Follow-up</label>
            <input type="text" id="p100ModalNotes" class="cc-input-pill" style="height:46px;font-size:13px;" placeholder="Tambahkan catatan next action...">
        </div>
        <div class="cc-btn-row">
            <button type="button" class="cc-btn-silver" id="p100SaveNoteBtn">Simpan Catatan</button>
            <button type="button" class="cc-btn-red" id="p100SaveStatusBtn">Simpan Status</button>
        </div>
        <div class="cc-p100-act-links">
            <button type="button" class="cc-p100-btn-outline" id="p100ViewDetailBtn">View Detail</button>
            <button type="button" class="cc-p100-btn-danger" id="p100DeleteBtn">Delete</button>
        </div>
    </div>
</div>

<!-- View Detail Modal -->
<div class="cc-modal-backdrop cc-p100-modal" id="p100DetailModal">
    <div class="cc-modal-sheet">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <strong id="p100DetTitle" style="font-size:16px;font-family:'Montserrat',sans-serif;">Detail Kontak</strong>
            <button type="button" id="p100DetClose" style="border:0;background:#F2F2F2;width:32px;height:32px;border-radius:10px;font-size:18px;cursor:pointer;">&times;</button>
        </div>
        <div id="p100DetBody"></div>
    </div>
</div>

<script>
(function() {
    const BASE = <?php echo json_encode(base_url()); ?>;
    let rows = <?php echo json_encode($allRows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    if (!Array.isArray(rows)) rows = [];

    const palette = [
        ['#FADBD8', '#C0392B'],
        ['#FCF3CF', '#9C7A00'],
        ['#D6EAF8', '#1F618D'],
        ['#E8DAEF', '#6C3483'],
        ['#FDEDEC', '#A93226']
    ];
    let searchQ = '';
    let roleFilter = 'All';
    let sortKey = 'name';
    let sortAsc = true;
    const statusFilters = ['', 'Appointment', 'Meeting', 'Closing', '__EMPTY__'];
    const statusFilterLabels = ['Semua', 'Appointment', 'Meeting', 'Closing', 'Belum Kontak'];
    let filterIdx = 0;
    let page = 1;
    let perPage = 10;
    let activeRow = null;
    const selectedIds = new Set();

    const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[m]));
    function initials(name) {
        const parts = String(name || 'NN').trim().split(/\s+/);
        return ((parts[0] ? parts[0][0] : '') + (parts[1] ? parts[1][0] : (parts[0] ? parts[0][1] || '' : ''))).toUpperCase();
    }
    function statusLabel(st) {
        return st ? st : 'Belum Kontak';
    }
    function statusClass(st) {
        if (st === 'Closing') return 'st-closing';
        if (st === 'Appointment' || st === 'Meeting') return 'st-progress';
        return 'st-belum';
    }
    function nextActionLabel(r) {
        if (r.notes) return r.notes.slice(0, 26);
        if (r.status === 'Closing') return 'Follow up polis';
        if (r.status === 'Meeting') return 'Presentasi';
        if (r.status === 'Appointment') return 'Konfirmasi jadwal';
        return 'Kontak awal';
    }
    function formatNum(val) {
        const n = parseInt(String(val || '').replace(/[^0-9]/g, ''), 10);
        if (isNaN(n) || n <= 0) return '-';
        return 'Rp ' + n.toLocaleString('id-ID');
    }
    function approvalBadgeHtml(r) {
        if (r.position !== 'Nasabah' || !r.stats) return '';
        if (r.stats === 'A') return '<span class="cc-p100-apv apv-a">Complete</span>';
        if (r.stats === 'P') return '<span class="cc-p100-apv apv-p">Pending</span>';
        if (r.stats === 'N') return '<span class="cc-p100-apv apv-n">New</span>';
        if (r.stats === 'R') {
            return '<button type="button" class="cc-p100-apv apv-r js-p100-reason" data-reason="' + esc(r.reason || 'Tidak ada alasan tercatat') + '">Rejected</button>';
        }
        return '';
    }

    function recalcKpis() {
        const total = rows.length;
        let prog = 0;
        let closing = 0;
        const rc = { All: total, Prospect: 0, Client: 0, Partner: 0, Nasabah: 0 };
        rows.forEach(r => {
            if (r.status === 'Appointment' || r.status === 'Meeting') prog++;
            else if (r.status === 'Closing') closing++;
            if (rc[r.position] !== undefined) rc[r.position]++;
        });
        document.getElementById('p100KpiTotal').textContent = total;
        document.getElementById('p100KpiProg').textContent = prog;
        document.getElementById('p100KpiFollow').textContent = closing;
        document.querySelectorAll('.js-role-cnt').forEach(el => {
            const k = el.getAttribute('data-role-cnt');
            if (rc[k] !== undefined) el.textContent = rc[k];
        });
    }

    function syncBulkBar() {
        const bar = document.getElementById('p100BulkBar');
        const cnt = document.getElementById('p100BulkCount');
        if (!bar || !cnt) return;
        const n = selectedIds.size;
        cnt.textContent = n + ' dipilih';
        bar.classList.toggle('is-open', n > 0);
    }

    function syncSelectAllState(slice) {
        syncBulkBar();
        const selectAll = document.getElementById('p100SelectAll');
        if (!selectAll) return;
        if (!slice.length) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
            return;
        }
        let checkedCount = 0;
        slice.forEach(r => {
            if (selectedIds.has(String(r.id))) checkedCount++;
        });
        selectAll.checked = checkedCount === slice.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < slice.length;
    }

    function openDetailModal(r) {
        document.getElementById('p100DetTitle').textContent = 'Detail ' + (r.position || 'Kontak');
        const rowsHtml = [];
        const addRow = (k, v, rawHtml) => {
            if (!v && v !== 0) return;
            rowsHtml.push('<div class="cc-p100-det-k">' + esc(k) + '</div><div class="cc-p100-det-v">' + (rawHtml ? v : esc(v)) + '</div>');
        };
        addRow('Nama', r.name);
        addRow('Kategori', r.position);
        addRow('Status', statusLabel(r.status));
        if (r.position === 'Nasabah' && r.stats) {
            const mapSt = { A: 'Complete', P: 'Pending', N: 'New', R: 'Rejected' };
            addRow('Approval', mapSt[r.stats] || r.stats);
            if (r.stats === 'R' && r.reason) addRow('Alasan Tolak', r.reason);
        }
        addRow('Telepon', r.phone_raw || r.phone || '-');
        addRow('Email', r.email || '-');
        addRow('Alamat', r.address || '-');
        addRow('Catatan', r.notes || '-');
        if (r.position === 'Prospect') {
            if (r.region) addRow('Region', r.region);
            if (r.jobs) addRow('Pekerjaan', r.jobs);
            if (r.budget) addRow('Budget Est.', formatNum(r.budget));
            if (r.estimate) addRow('Income Est.', formatNum(r.estimate));
            if (r.datefrom || r.dateto) addRow('Waktu Kontak', (r.datefrom || '-') + ' s/d ' + (r.dateto || '-'));
        }
        if (r.position === 'Nasabah') {
            if (r.nik) addRow('NIK', r.nik);
            if (r.nopolis) addRow('No. Polis', r.nopolis);
            if (r.nospkj) addRow('No. SPAJ', r.nospkj);
            if (r.premi_bulanan) addRow('Premi Bulanan', formatNum(r.premi_bulanan));
            if (r.produk) addRow('Jenis Produk', r.produk);
            if (r.termin) addRow('Termin', r.termin + ' bulan');
            if (r.api) addRow('API', formatNum(r.api));
        }
        const addAttach = (label, fname) => {
            if (!fname) return;
            const url = BASE + 'uploads/attachment/' + encodeURIComponent(fname);
            addRow(label, '<a href="' + esc(url) + '" target="_blank" rel="noopener" style="color:#BD0306;font-weight:700;text-decoration:underline;">Download</a>', true);
        };
        addAttach('Ilustrasi', r.ilustrasi);
        addAttach('KTP', r.ktp);
        addAttach('Bukti Bayar', r.bukti);

        document.getElementById('p100DetBody').innerHTML = '<div class="cc-p100-det-grid">' + rowsHtml.join('') + '</div>';
        document.getElementById('p100DetailModal').classList.add('open');
    }

    function render() {
        const fStatus = statusFilters[filterIdx];
        const filterBtn = document.getElementById('p100FilterBtn');
        filterBtn.classList.toggle('active', filterIdx !== 0);
        filterBtn.title = 'Filter Status: ' + statusFilterLabels[filterIdx];

        let list = rows.filter(r => {
            if (roleFilter !== 'All' && r.position !== roleFilter) return false;
            if (fStatus === '__EMPTY__' && r.status !== '') return false;
            if (fStatus && fStatus !== '__EMPTY__' && r.status !== fStatus) return false;
            if (!searchQ) return true;
            const hay = (r.name + ' ' + r.phone + ' ' + r.email + ' ' + r.notes + ' ' + statusLabel(r.status) + ' ' + r.position).toLowerCase();
            return hay.includes(searchQ);
        });

        list.sort((a, b) => {
            let va = a.name, vb = b.name;
            if (sortKey === 'status') { va = statusLabel(a.status); vb = statusLabel(b.status); }
            else if (sortKey === 'next') { va = nextActionLabel(a); vb = nextActionLabel(b); }
            return sortAsc ? va.localeCompare(vb) : vb.localeCompare(va);
        });

        const total = list.length;
        const maxPage = Math.max(1, Math.ceil(total / perPage));
        if (page > maxPage) page = maxPage;
        const start = (page - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        document.getElementById('p100FilteredCount').textContent = total;
        document.getElementById('p100RangeText').textContent = total ? ((start + 1) + '–' + Math.min(start + perPage, total) + ' dari ' + total) : '0-0 dari 0';
        document.getElementById('p100PrevBtn').disabled = page <= 1;
        document.getElementById('p100NextBtn').disabled = page >= maxPage;

        const body = document.getElementById('p100TableBody');
        if (!rows.length) {
            body.innerHTML = '<div class="cc-p100-empty"><div style="margin-bottom:10px;font-weight:600;">Belum ada data kontak. Tambahkan prospek pertama Anda</div><a href="' + esc(BASE + 'productivity/add_prospect') + '" class="cc-p100-add-btn" style="height:32px;padding:0 14px;">+ Add New</a></div>';
            syncSelectAllState([]);
            return;
        }
        if (!slice.length) {
            body.innerHTML = '<div class="cc-p100-empty">Belum ada data yang sesuai filter.</div>';
            syncSelectAllState([]);
            return;
        }

        body.innerHTML = slice.map((r, i) => {
            const col = palette[(start + i) % palette.length];
            const dateLbl = r.last_update ? r.last_update.slice(0, 10) : '-';
            const checked = selectedIds.has(String(r.id)) ? 'checked' : '';
            const apvHtml = approvalBadgeHtml(r);
            return `<div class="cc-p100-row">
                <input type="checkbox" class="js-p100-row-check" data-rid="${esc(r.id)}" ${checked} aria-label="Pilih ${esc(r.name)}">
                <div class="cc-p100-person">
                    <span class="cc-p100-init" style="background:${col[0]};color:${col[1]};">${esc(initials(r.name))}</span>
                    <div style="min-width:0;">
                        <div class="cc-p100-pname">${esc(r.name)}</div>
                        <div class="cc-p100-pphone">${esc(r.phone)}</div>
                    </div>
                </div>
                <div class="cc-p100-status-col">
                    <span class="cc-p100-pill ${statusClass(r.status)}">&bull; ${esc(statusLabel(r.status))}</span>
                    ${apvHtml}
                </div>
                <div class="cc-p100-next">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#BD0306" stroke-width="2.2" style="flex-shrink:0;margin-top:1px;"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
                    <div style="min-width:0;">
                        <div class="cc-p100-next-t">${esc(nextActionLabel(r))}</div>
                        <div class="cc-p100-next-d">${esc(dateLbl)}</div>
                    </div>
                </div>
                <button type="button" class="cc-p100-more js-open-p100-act" data-idx="${start + i}" aria-label="Aksi ${esc(r.name)}">&#8942;</button>
            </div>`;
        }).join('');

        syncSelectAllState(slice);

        body.querySelectorAll('.js-p100-row-check').forEach(cb => {
            cb.addEventListener('change', () => {
                const rid = cb.getAttribute('data-rid');
                if (cb.checked) selectedIds.add(rid);
                else selectedIds.delete(rid);
                syncSelectAllState(slice);
            });
        });

        body.querySelectorAll('.js-p100-reason').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('Alasan Penolakan: ' + btn.getAttribute('data-reason'));
            });
        });

        body.querySelectorAll('.js-open-p100-act').forEach(btn => {
            btn.addEventListener('click', () => {
                activeRow = list[Number(btn.getAttribute('data-idx'))];
                if (!activeRow) return;
                document.getElementById('p100ModalName').textContent = activeRow.name;
                document.getElementById('p100ModalRole').textContent = activeRow.position + (activeRow.phone ? ' · ' + activeRow.phone : '');
                const stSel = document.getElementById('p100ModalStatus');
                stSel.value = (activeRow.status === 'Appointment' || activeRow.status === 'Meeting' || activeRow.status === 'Closing') ? activeRow.status : '';
                document.getElementById('p100ModalNotes').value = activeRow.notes || '';
                document.getElementById('p100ActionModal').classList.add('open');
            });
        });
    }

    document.getElementById('p100SelectAll').addEventListener('change', e => {
        const checked = e.target.checked;
        document.querySelectorAll('#p100TableBody .js-p100-row-check').forEach(cb => {
            cb.checked = checked;
            const rid = cb.getAttribute('data-rid');
            if (checked) selectedIds.add(rid);
            else selectedIds.delete(rid);
        });
        syncBulkBar();
    });

    document.getElementById('p100BulkClear').addEventListener('click', () => {
        selectedIds.clear();
        render();
    });

    document.querySelectorAll('.js-p100-bulk').forEach(btn => {
        btn.addEventListener('click', async () => {
            const st = btn.getAttribute('data-status');
            if (!st || selectedIds.size === 0) return;
            const targets = rows.filter(r => selectedIds.has(String(r.id)));
            btn.disabled = true;
            try {
                for (const r of targets) {
                    if (r.id > 0) {
                        await fetch(BASE + 'productivity/updatestatus?id=' + encodeURIComponent(r.id) + '&status=' + encodeURIComponent(st) + '&position=' + encodeURIComponent(r.position || 'Prospect'), { credentials: 'same-origin' });
                    }
                    r.status = st;
                }
                selectedIds.clear();
                recalcKpis();
                render();
            } finally {
                btn.disabled = false;
            }
        });
    });

    document.querySelectorAll('.js-p100-role').forEach(btn => {
        btn.addEventListener('click', () => {
            roleFilter = btn.getAttribute('data-role') || 'All';
            document.querySelectorAll('.js-p100-role').forEach(b => b.classList.toggle('active', b === btn));
            page = 1;
            render();
        });
    });

    document.querySelectorAll('.cc-p100-th-sort').forEach(th => {
        th.addEventListener('click', () => {
            const k = th.getAttribute('data-sort');
            if (sortKey === k) sortAsc = !sortAsc;
            else { sortKey = k; sortAsc = true; }
            render();
        });
    });

    document.getElementById('p100SearchInput').addEventListener('input', e => { searchQ = e.target.value.trim().toLowerCase(); page = 1; render(); });
    document.getElementById('p100SortBtn').addEventListener('click', () => { sortAsc = !sortAsc; render(); });
    document.getElementById('p100FilterBtn').addEventListener('click', () => { filterIdx = (filterIdx + 1) % statusFilters.length; page = 1; render(); });
    document.getElementById('p100PerPage').addEventListener('change', e => { perPage = Number(e.target.value); page = 1; render(); });
    document.getElementById('p100PrevBtn').addEventListener('click', () => { if (page > 1) { page--; render(); } });
    document.getElementById('p100NextBtn').addEventListener('click', () => { page++; render(); });

    const menuDrawer = document.getElementById('p100MenuDrawer');
    document.getElementById('p100OpenMenuBtn').addEventListener('click', () => menuDrawer.classList.add('open'));
    document.getElementById('p100MenuClose').addEventListener('click', () => menuDrawer.classList.remove('open'));
    menuDrawer.addEventListener('click', e => { if (e.target === menuDrawer) menuDrawer.classList.remove('open'); });

    const actModal = document.getElementById('p100ActionModal');
    document.getElementById('p100ModalClose').onclick = () => actModal.classList.remove('open');
    actModal.addEventListener('click', e => { if (e.target === actModal) actModal.classList.remove('open'); });

    const detModal = document.getElementById('p100DetailModal');
    document.getElementById('p100DetClose').onclick = () => detModal.classList.remove('open');
    detModal.addEventListener('click', e => { if (e.target === detModal) detModal.classList.remove('open'); });

    document.getElementById('p100ViewDetailBtn').addEventListener('click', () => {
        if (!activeRow) return;
        actModal.classList.remove('open');
        openDetailModal(activeRow);
    });

    document.getElementById('p100SaveStatusBtn').addEventListener('click', async () => {
        if (!activeRow) return;
        const st = document.getElementById('p100ModalStatus').value;
        activeRow.status = st;
        if (activeRow.id > 0) {
            await fetch(BASE + 'productivity/updatestatus?id=' + encodeURIComponent(activeRow.id) + '&status=' + encodeURIComponent(st) + '&position=' + encodeURIComponent(activeRow.position || 'Prospect'), { credentials: 'same-origin' });
        }
        actModal.classList.remove('open');
        recalcKpis();
        render();
    });

    document.getElementById('p100SaveNoteBtn').addEventListener('click', async () => {
        if (!activeRow) return;
        const notes = document.getElementById('p100ModalNotes').value;
        activeRow.notes = notes;
        if (activeRow.id > 0) {
            const fd = new FormData();
            fd.append('id', activeRow.id);
            fd.append('notes', notes);
            await fetch(BASE + 'productivity/insertnotes', { method: 'POST', body: fd, credentials: 'same-origin' });
        }
        actModal.classList.remove('open');
        render();
    });

    document.getElementById('p100DeleteBtn').addEventListener('click', async () => {
        if (!activeRow) return;
        if (!window.confirm('Apa anda yakin ingin menghapus data ' + activeRow.name + '?')) return;
        const targetId = activeRow.id;
        if (targetId > 0) {
            await fetch(BASE + 'Productivity/Delete?d=' + encodeURIComponent(targetId), { credentials: 'same-origin' });
        }
        rows = rows.filter(r => r.id !== targetId);
        selectedIds.delete(String(targetId));
        activeRow = null;
        actModal.classList.remove('open');
        recalcKpis();
        render();
    });

    recalcKpis();
    render();
})();
</script>
