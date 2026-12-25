<?php
$tools = [
 'pecahan'=>['Kalkulator Pecahan','Tambah, kurang, kali, bagi pecahan dengan langkah penyederhanaan.'],
 'fpb-kpk'=>['Kalkulator FPB dan KPK','Faktor persekutuan terbesar dan kelipatan persekutuan terkecil dua atau tiga bilangan.'],
 'persamaan-kuadrat'=>['Kalkulator Persamaan Kuadrat','Akar-akar ax²+bx+c=0 dengan rumus kuadrat dan diskriminan.'],
 'bunga-majemuk'=>['Kalkulator Bunga Majemuk','Nilai akhir tabungan/investasi dengan bunga majemuk.'],
 'statistik'=>['Kalkulator Statistik','Rata-rata, median, modus, kuartil, dan simpangan baku dari daftar data.'],
 'konversi-satuan'=>['Kalkulator Konversi Satuan','Panjang, massa, dan suhu antar satuan umum.'],
];
$slug = $_GET['alat'] ?? '';
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title><?= $slug && isset($tools[$slug]) ? htmlspecialchars($tools[$slug][0]) : 'Kalkulator Matematika Online' ?> | MATHDOSMAN</title>
<meta name="description" content="<?= $slug && isset($tools[$slug]) ? htmlspecialchars($tools[$slug][1]) : 'Kumpulan kalkulator matematika online MathDosman: pecahan, FPB KPK, persamaan kuadrat, bunga majemuk, statistik, konversi satuan, lengkap dengan penjelasan rumus.' ?>">
<link rel="canonical" href="https://mathdosman.my.id/kalkulator.php<?= $slug ? '?alat='.htmlspecialchars($slug) : '' ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body style="background:#fff"><div class="container py-5" style="max-width:820px">
<a href="/" class="text-decoration-none">&larr; Beranda MathDosman</a>
<?php if (!$slug || !isset($tools[$slug])): ?>
<h1 class="fw-bold mt-3">🧮 Kalkulator Matematika</h1>
<p class="lead">Alat hitung online gratis, masing-masing dilengkapi penjelasan rumus dan contoh, supaya kamu paham caranya, bukan hanya hasilnya.</p>
<div class="row g-3 mt-2">
<?php foreach ($tools as $k=>$t): ?>
<div class="col-md-6"><div class="card h-100 shadow-sm" style="border-radius:1rem"><div class="card-body">
<h2 class="h5 fw-bold"><?= htmlspecialchars($t[0]) ?></h2><p><?= htmlspecialchars($t[1]) ?></p>
<a class="btn btn-warning fw-bold rounded-pill" href="kalkulator.php?alat=<?= $k ?>">Buka Kalkulator</a>
</div></div></div>
<?php endforeach; ?></div>
<?php else: ?>
<h1 class="fw-bold mt-3"><?= htmlspecialchars($tools[$slug][0]) ?></h1>
<p><?= htmlspecialchars($tools[$slug][1]) ?></p>
<div class="card shadow-sm" style="border-radius:1rem"><div class="card-body" id="area"></div></div>
<div class="mt-4" id="penjelasan"></div>
<p class="mt-4"><a href="kalkulator.php">&larr; Semua kalkulator</a></p>
<script>
const alat=<?= json_encode($slug) ?>;
const A=document.getElementById('area'),P=document.getElementById('penjelasan');
function inp(id,label,val=''){return `<label class="form-label fw-semibold">${label}</label><input id="${id}" type="number" step="any" class="form-control mb-2" value="${val}">`}
function hasil(html){document.getElementById('hasil').innerHTML=html}
const btn='<button class="btn btn-warning fw-bold rounded-pill mt-2" onclick="hitung()">Hitung</button><div id="hasil" class="mt-3 fs-5"></div>';
const v=id=>parseFloat(document.getElementById(id).value);
function fpb(a,b){a=Math.abs(a);b=Math.abs(b);while(b){[a,b]=[b,a%b]}return a}
if(alat==='pecahan'){
 A.innerHTML=inp('a','Pembilang 1',1)+inp('b','Penyebut 1',2)+`<label class="form-label fw-semibold">Operasi</label><select id="op" class="form-select mb-2"><option value="+">+</option><option value="-">−</option><option value="*">×</option><option value="/">÷</option></select>`+inp('c','Pembilang 2',1)+inp('d','Penyebut 2',3)+btn;
 P.innerHTML='<h2 class="h5 fw-bold">Cara menghitung pecahan</h2><p>Penjumlahan dan pengurangan menyamakan penyebut dengan KPK, perkalian mengalikan pembilang dengan pembilang dan penyebut dengan penyebut, pembagian membalik pecahan kedua lalu mengalikan. Hasil selalu disederhanakan dengan membagi pembilang dan penyebut oleh FPB-nya.</p>';
 window.hitung=()=>{let a=v('a'),b=v('b'),c=v('c'),d=v('d'),op=document.getElementById('op').value,n,m;
  if(!b||!d)return hasil('Penyebut tidak boleh nol.');
  if(op==='+'){n=a*d+c*b;m=b*d}else if(op==='-'){n=a*d-c*b;m=b*d}else if(op==='*'){n=a*c;m=b*d}else{n=a*d;m=b*c}
  if(m<0){n=-n;m=-m} const g=fpb(n,m)||1;
  hasil(`Hasil: <strong>${n/g}/${m/g}</strong> = ${(n/m).toString().replace('.',',')}`)};
}
if(alat==='fpb-kpk'){
 A.innerHTML=inp('a','Bilangan 1',24)+inp('b','Bilangan 2',36)+inp('c','Bilangan 3 (boleh kosong)')+btn;
 P.innerHTML='<h2 class="h5 fw-bold">FPB dan KPK</h2><p>FPB adalah faktor bersama terbesar, KPK kelipatan bersama terkecil. Untuk dua bilangan berlaku FPB × KPK = hasil kali kedua bilangan. Keduanya sering muncul di soal TKA dan TIU CPNS.</p>';
 window.hitung=()=>{let ns=[v('a'),v('b'),v('c')].filter(x=>x>0).map(Math.round);
  if(ns.length<2)return hasil('Isi minimal dua bilangan.');
  let f=ns.reduce(fpb),k=ns.reduce((x,y)=>x/fpb(x,y)*y);
  hasil(`FPB = <strong>${f}</strong><br>KPK = <strong>${k}</strong>`)};
}
if(alat==='persamaan-kuadrat'){
 A.innerHTML=inp('a','a',1)+inp('b','b',-5)+inp('c','c',6)+btn;
 P.innerHTML='<h2 class="h5 fw-bold">Rumus kuadrat</h2><p>Untuk ax²+bx+c=0, diskriminan D=b²−4ac menentukan jenis akar: D&gt;0 dua akar real berbeda, D=0 akar kembar, D&lt;0 tidak ada akar real. Akar-akarnya x=(−b±√D)/(2a).</p>';
 window.hitung=()=>{let a=v('a'),b=v('b'),c=v('c');if(!a)return hasil('a tidak boleh nol.');
  let D=b*b-4*a*c;
  if(D<0)return hasil(`D = ${D} &lt; 0, tidak ada akar real.`);
  let x1=(-b+Math.sqrt(D))/(2*a),x2=(-b-Math.sqrt(D))/(2*a);
  hasil(`D = <strong>${D}</strong><br>x₁ = <strong>${x1}</strong><br>x₂ = <strong>${x2}</strong>`)};
}
if(alat==='bunga-majemuk'){
 A.innerHTML=inp('p','Modal awal (Rp)',1000000)+inp('r','Bunga per tahun (%)',6)+inp('t','Lama (tahun)',5)+btn;
 P.innerHTML='<h2 class="h5 fw-bold">Rumus bunga majemuk</h2><p>Nilai akhir = modal × (1 + bunga)<sup>lama</sup>. Bunga majemuk berarti bunga tahun ini ikut berbunga tahun berikutnya, sehingga pertumbuhan bersifat eksponensial — sama seperti barisan geometri.</p>';
 window.hitung=()=>{let p=v('p'),r=v('r')/100,t=v('t');let akhir=p*Math.pow(1+r,t);
  hasil(`Nilai akhir: <strong>Rp${Math.round(akhir).toLocaleString('id-ID')}</strong><br>Bunga diperoleh: Rp${Math.round(akhir-p).toLocaleString('id-ID')}`)};
}
if(alat==='statistik'){
 A.innerHTML='<label class="form-label fw-semibold">Data (pisahkan dengan koma atau spasi)</label><textarea id="data" class="form-control mb-2" rows="3">70, 80, 75, 90, 85, 80, 95</textarea>'+btn;
 P.innerHTML='<h2 class="h5 fw-bold">Ukuran pemusatan dan penyebaran</h2><p>Rata-rata adalah jumlah data dibagi banyak data. Median nilai tengah setelah data diurutkan. Modus nilai tersering. Simpangan baku mengukur seberapa menyebar data dari rata-ratanya.</p>';
 window.hitung=()=>{let d=document.getElementById('data').value.split(/[\s,;]+/).map(Number).filter(x=>!isNaN(x)).sort((a,b)=>a-b);
  if(!d.length)return hasil('Data kosong.');
  let n=d.length,mean=d.reduce((a,b)=>a+b,0)/n;
  let med=n%2?d[(n-1)/2]:(d[n/2-1]+d[n/2])/2;
  let freq={};d.forEach(x=>freq[x]=(freq[x]||0)+1);let maks=Math.max(...Object.values(freq));
  let modus=Object.keys(freq).filter(k=>freq[k]==maks).join(', ');
  let sd=Math.sqrt(d.reduce((a,b)=>a+(b-mean)**2,0)/n);
  hasil(`n = ${n}<br>Rata-rata = <strong>${mean.toFixed(2).replace('.',',')}</strong><br>Median = <strong>${med}</strong><br>Modus = <strong>${modus}</strong><br>Simpangan baku = <strong>${sd.toFixed(2).replace('.',',')}</strong>`)};
}
if(alat==='konversi-satuan'){
 A.innerHTML=inp('x','Nilai',1)+`<label class="form-label fw-semibold">Konversi</label><select id="jenis" class="form-select mb-2">
 <option value="km-m">km → m</option><option value="m-km">m → km</option><option value="m-cm">m → cm</option><option value="cm-m">cm → m</option>
 <option value="kg-g">kg → gram</option><option value="g-kg">gram → kg</option><option value="c-f">°C → °F</option><option value="f-c">°F → °C</option></select>`+btn;
 P.innerHTML='<h2 class="h5 fw-bold">Tangga satuan</h2><p>Satuan panjang dan massa berubah dengan faktor 10 setiap tingkat tangga. Suhu Celsius ke Fahrenheit: °F = °C × 9/5 + 32.</p>';
 window.hitung=()=>{let x=v('x'),j=document.getElementById('jenis').value,r;
  const f={'km-m':x*1000,'m-km':x/1000,'m-cm':x*100,'cm-m':x/100,'kg-g':x*1000,'g-kg':x/1000,'c-f':x*9/5+32,'f-c':(x-32)*5/9};
  hasil(`Hasil: <strong>${f[j]}</strong>`)};
}
</script>
<?php endif; ?>
</div></body></html>
