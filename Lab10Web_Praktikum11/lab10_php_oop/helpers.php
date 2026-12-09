<?php
/** helpers.php - function pendukung (escaping, URL, flash, CSRF) */

function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// Folder dasar aplikasi, mis. "/lab10_php_oop" (kosong jika di root)
function base_path()
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}

// url('artikel/tambah') => /lab10_php_oop/artikel/tambah
function url($route = 'artikel/index', array $params = [])
{
    $u = base_path() . '/' . ltrim($route, '/');
    return $params ? $u . '?' . http_build_query($params) : $u;
}

function asset($path)
{
    return base_path() . '/assets/' . ltrim($path, '/');
}

function redirect($route, array $params = [])
{
    header('Location: ' . url($route, $params));
    exit;
}

function setFlash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilFlash()
{
    if (empty($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $kelas = $f['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-gagal';
    return '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
}

function csrfToken()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfValid()
{
    $kirim = $_POST['csrf'] ?? '';
    return is_string($kirim) && hash_equals(csrfToken(), $kirim);
}

// Ringkas teks panjang
function ringkas($teks, $batas = 60)
{
    $teks = trim((string)$teks);
    return mb_strlen($teks) <= $batas ? $teks : rtrim(mb_substr($teks, 0, $batas)) . '...';
}
