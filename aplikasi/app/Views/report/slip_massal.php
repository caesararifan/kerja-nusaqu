<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Download slip gaji</title>
<style>*{box-sizing:border-box}body{font:16px system-ui;color:#193238;background:#f6f8f7;margin:0}main{max-width:1000px;margin:32px auto;padding:24px;background:white}section{display:flex;gap:16px;flex-wrap:wrap;margin:20px 0}select,button{font:inherit;padding:8px;border:1px solid #abbcb9;border-radius:5px}button{background:#18594b;color:white;cursor:pointer}button:disabled{opacity:.55}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:9px;border-bottom:1px solid #ddd}.scroll{overflow:auto}</style>
<main><a href="<?= site_url('Gaji/report') ?>">← Kembali ke report</a><h1>Download slip gaji</h1><section>
<label>Bulan (<?= date('Y') ?>) <select id="bulan"><?php foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$m): ?><option value="<?= $i+1 ?>" <?= $i+1 == date('n')?'selected':'' ?>><?= $m ?></option><?php endforeach ?></select></label>
<?php foreach (['divisi'=>'nm_divisi','jabatan'=>'nama_jenis_ptk'] as $key=>$field): $options=array_unique(array_column($rows,$field)); sort($options); ?>
<label><?= ucfirst($key) ?> <select id="<?= $key ?>"><option value="">Semua</option><?php foreach($options as $opt): ?><option><?= esc($opt) ?></option><?php endforeach ?></select></label><?php endforeach ?></section>
<div class="scroll"><table><thead><tr><th><input type="checkbox" id="all" aria-label="Pilih semua hasil"></th><th>Nama</th><th>NIP</th><th>Divisi</th><th>Jabatan</th></tr></thead><tbody><?php foreach($rows as $p): ?><tr><td><input type="checkbox" value="<?= esc($p['id_ptk'],'attr') ?>" aria-label="Pilih <?= esc($p['nama_ptk'],'attr') ?>"></td><?php foreach(['nama_ptk','nip','nm_divisi','nama_jenis_ptk'] as $f): ?><td><?= esc((string)$p[$f]) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody></table></div>
<p id="count"></p><button id="download" disabled>Download PDF terpilih</button><p>Jika browser meminta izin beberapa unduhan, pilih Izinkan.</p><p role="status" id="status"></p><ul id="errors"></ul></main>
<script>
const el=id=>document.getElementById(id);
const rows=Array.from(document.querySelectorAll('tbody tr'));
const box=row=>row.querySelector('input');
const visible=()=>rows.filter(row=>!row.hidden);
function update(){
 const list=visible(), selected=list.filter(row=>box(row).checked).length;
 el('count').textContent=selected+' dipilih dari '+list.length+' karyawan';
 el('all').checked=selected>0 && selected===list.length;
 el('all').indeterminate=selected>0 && selected<list.length;
 el('download').disabled=!selected;
}
function filter(){
 for(const row of rows){
  row.hidden=(el('divisi').value && row.cells[3].textContent!==el('divisi').value)||(el('jabatan').value && row.cells[4].textContent!==el('jabatan').value);
  if(row.hidden) box(row).checked=false;
 }
 update();
}
for(const id of ['divisi','jabatan']) el(id).onchange=filter;
el('all').onchange=()=>{visible().forEach(row=>box(row).checked=el('all').checked);update()};
rows.forEach(row=>box(row).onchange=update);
el('download').onclick=async()=>{
 const list=visible().filter(row=>box(row).checked);
 const controls=document.querySelectorAll('input,select,button');
 controls.forEach(c=>c.disabled=true);
 el('errors').replaceChildren();
 let sent=0;
 for(const [i,row] of list.entries()){
  const name=row.cells[1].textContent;
  el('status').textContent='Menyiapkan '+(i+1)+'/'+list.length+' · '+name;
  try{
   const url=new URL(<?= json_encode(site_url('Gaji/slip-massal')) ?>);
   url.search=new URLSearchParams({id:box(row).value,bln:el('bulan').value});
   const response=await fetch(url,{cache:'no-store'});
   const blob=await response.blob();
   if(!response.ok || (await blob.slice(0,5).text())!=='%PDF-') throw Error();
   const a=document.createElement('a'); a.href=URL.createObjectURL(blob);
   a.download=['Slip',name.replace(/[^\p{L}\p{N} _-]/gu,'-'),box(row).value,'<?= date('Y') ?>',el('bulan').value.padStart(2,'0')].join('-')+'.pdf';
   document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(a.href),60000);
   box(row).checked=false;sent++;
  }catch{
   const item=document.createElement('li');item.textContent=name+' · gagal membuat PDF, masih terpilih untuk dicoba lagi.';el('errors').append(item);
  }
 }
 controls.forEach(c=>c.disabled=false);update();
 el('status').textContent=sent+' dari '+list.length+' PDF dikirim ke browser. Periksa daftar unduhan.';
};
filter();
</script></html>
