const modal=document.getElementById('detailsModal');
const details=document.getElementById('details');
function esc(v){return String(v??'—').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'","&#039;");}
function item(l,v,full=false){return `<div class="detail ${full?'full':''}"><span>${esc(l)}</span><strong>${esc(v||'—')}</strong></div>`;}
document.querySelectorAll('.view').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const r=JSON.parse(btn.dataset.row);
        details.innerHTML=
            item('رقم العملية',r.id)+
            item('النوع',r.operation_type)+
            item('المستورد / المصدر',r.party_name)+
            item('الاسم بالإنكليزي',r.party_name_en)+
            item('الطرف الخارجي',r.counterparty_name)+
            item('البلد',r.country)+
            item('تاريخ العملية',r.operation_date)+
            item('عدد الخيول',r.horses_count)+
            item('الخيول',r.horse_names,true)+
            item('أرقام الوشم',r.tattoo_numbers,true)+
            item('ملاحظات',r.notes,true)+
            item('تم بواسطة',r.created_by_name)+
            item('تاريخ الإنشاء',r.created_at);
        modal.classList.add('show');document.body.style.overflow='hidden';
    });
});
function close(){modal.classList.remove('show');document.body.style.overflow='';}
document.getElementById('closeModal').onclick=close;
modal.addEventListener('click',e=>{if(e.target===modal)close();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')close();});
