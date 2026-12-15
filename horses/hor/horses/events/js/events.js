const modal=document.getElementById('eventModal');
const details=document.getElementById('details');
function esc(v){return String(v??'—').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'","&#039;")}
function item(l,v,full=false){return `<div class="detail ${full?'full':''}"><span>${esc(l)}</span><strong>${esc(v||'—')}</strong></div>`}
document.querySelectorAll('.view').forEach(btn=>{
 btn.addEventListener('click',()=>{
   const r=JSON.parse(btn.dataset.row);
   details.innerHTML=
     item('رقم الفعالية',r.id)+
     item('الاسم العربي',r.arabic_name)+
     item('الاسم الإنكليزي',r.english_name)+
     item('النوع',r.event_type)+
     item('المكان',r.location)+
     item('تاريخ البداية',r.start_date)+
     item('تاريخ النهاية',r.end_date)+
     item('عدد الخيول',r.horses_count)+
     item('أنشأها',r.created_by_name)+
     item('الملاحظات',r.notes,true)+
     item('تاريخ الإنشاء',r.created_at)+
     item('آخر تعديل',r.updated_at);
   modal.classList.add('show');document.body.style.overflow='hidden';
 });
});
function closeM(){modal.classList.remove('show');document.body.style.overflow=''}
document.getElementById('closeModal').onclick=closeM;
modal.addEventListener('click',e=>{if(e.target===modal)closeM()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeM()});
