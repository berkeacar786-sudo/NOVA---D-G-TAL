<?php
// Form verilerini yalnızca POST yöntemiyle kabul et.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Bu sayfaya form üzerinden ulaşmalısınız.");
}

function temizle($deger) {
    return htmlspecialchars(trim($deger ?? ""), ENT_QUOTES, "UTF-8");
}

$adsoyad = temizle($_POST["adsoyad"] ?? "");
$email = filter_var(trim($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);
$mesaj = temizle($_POST["mesaj"] ?? "");

$hatalar = [];

if ($adsoyad === "") {
    $hatalar[] = "Ad soyad alanı boş bırakılamaz.";
}
if ($email === false) {
    $hatalar[] = "Geçerli bir e-posta adresi girilmelidir.";
}
if ($mesaj === "") {
    $hatalar[] = "Mesaj alanı boş bırakılamaz.";
}

function sayfaBaslik($baslik) {
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . htmlspecialchars($baslik, ENT_QUOTES, "UTF-8") . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<style>body{font-family:Arial,sans-serif;background:#f4f6fb;padding:40px}.panel{max-width:650px;margin:8vh auto;background:white;padding:35px;border-radius:16px;box-shadow:0 12px 35px #0001}h1{color:#101827}</style>';
    echo '</head><body><main class="panel">';
}

if (!empty($hatalar)) {
    http_response_code(400);
    sayfaBaslik("Form Hatası");
    echo "<h1>Formda eksik veya hatalı bilgi var</h1><ul>";
    foreach ($hatalar as $hata) {
        echo "<li>" . htmlspecialchars($hata, ENT_QUOTES, "UTF-8") . "</li>";
    }
    echo '</ul><a class="btn btn-primary" href="index.html#iletisim">Forma geri dön</a></main></body></html>';
    exit;
}

$tarih = date("Y-m-d H:i:s");
$kayit = "Tarih: $tarih\nAd Soyad: $adsoyad\nE-posta: $email\nMesaj: $mesaj\n------------------------------\n";
$dosya = __DIR__ . "/kayitlar.txt";

$sonuc = file_put_contents($dosya, $kayit, FILE_APPEND | LOCK_EX);

if ($sonuc === false) {
    http_response_code(500);
    sayfaBaslik("Kayıt Hatası");
    echo "<h1>Kayıt yapılamadı</h1><p>Sunucu yazma iznini kontrol edin.</p>";
    echo '<a class="btn btn-primary" href="index.html#iletisim">Geri dön</a></main></body></html>';
    exit;
}

sayfaBaslik("Mesajınız Alındı");
echo "<h1>Mesajınız başarıyla alındı!</h1>";
echo "<p>Teşekkürler, " . htmlspecialchars($adsoyad, ENT_QUOTES, "UTF-8") . ". Form bilgileriniz kaydedildi.</p>";
echo '<a class="btn btn-primary" href="index.html">Ana sayfaya dön</a>';
echo "</main></body></html>";
?>
