<?php $e = fn($v) => htmlspecialchars((string) $v); $token = $e($_SESSION['token']); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RecuPlay</title>
<style>
:root{--latar:#eef0fb;--panel:#fff;--teks:#1b1f4b;--aksen:#4338ca;--ada:#0f8a6a;--pakai:#c2365a}
*{box-sizing:border-box}
body{margin:0 auto;max-width:860px;padding:24px;font-family:"Trebuchet MS",sans-serif;background:var(--latar);color:var(--teks)}
h1{font-size:2.4rem;margin:0 0 20px}
.units{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px}
.unit{background:var(--teks);color:#fff;padding:16px;border-radius:8px;border-bottom:8px solid var(--ada)}
.unit.disewa{border-color:var(--pakai)}
form.sewa{display:grid;gap:10px;background:var(--panel);padding:16px;border-radius:8px}
input,select,button{font:inherit;padding:9px;border:1px solid #b9bde0;border-radius:6px}
button{background:var(--aksen);color:#fff;border:0;cursor:pointer}
table{width:100%;border-collapse:collapse;background:var(--panel)}
td,th{padding:9px;text-align:left;border-bottom:1px solid #dde0f3}
.scroll{overflow-x:auto}
</style>
</head>
<body>
<h1>RecuPlay</h1>
<?php if ($pesan): ?><p role="status"><strong><?= $e($pesan) ?></strong></p><?php endif ?>

<div class="units">
<?php foreach ($units as $u): ?>
  <div class="unit <?= $u->tersedia() ? '' : 'disewa' ?>">
    <strong><?= $e($u->getKode()) ?></strong><br>
    <?= PlayStation::rupiah($u->getTarif()) ?>/jam<br>
    <?= $u->tersedia() ? 'Tersedia' : 'Disewa' ?>
  </div>
<?php endforeach ?>
</div>

<h2>Sewa unit</h2>
<form class="sewa" method="post">
  <input type="hidden" name="token" value="<?= $token ?>">
  <input type="hidden" name="aksi" value="sewa">
  <select name="unit_id" required aria-label="Unit">
  <?php foreach ($units as $u): if ($u->tersedia()): ?>
    <option value="<?= $u->getId() ?>"><?= $e($u->getKode()) ?></option>
  <?php endif; endforeach ?>
  </select>
  <input name="nama" placeholder="Nama pelanggan" required maxlength="100">
  <input name="no_hp" placeholder="Nomor HP" required pattern="[0-9]{10,15}">
  <input name="jam" type="number" min="1" max="24" placeholder="Lama sewa (jam)" required>
  <button>Sewa sekarang</button>
</form>

<h2>Sedang disewa</h2>
<?php if (!$aktif): ?><p>Belum ada unit yang disewa.</p><?php else: ?>
<div class="scroll"><table>
<tr><th>Unit</th><th>Pelanggan</th><th>Jam</th><th>Total</th><th></th></tr>
<?php foreach ($aktif as $r): ?>
<tr>
  <td><?= $e($r['kode']) ?></td><td><?= $e($r['nama']) ?></td><td><?= $e($r['jam']) ?></td>
  <td><?= PlayStation::rupiah((int) $r['total']) ?></td>
  <td><form method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="hidden" name="aksi" value="kembali">
    <input type="hidden" name="rental_id" value="<?= $e($r['id']) ?>">
    <button>Kembalikan</button>
  </form></td>
</tr>
<?php endforeach ?>
</table></div>
<?php endif ?>
</body>
</html>
