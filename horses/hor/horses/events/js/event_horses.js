const modal=document.getElementById('modal');
const details=document.getElementById('details');

function esc(v){
    return String(v??'—')
        .replaceAll('&','&amp;')
        .replaceAll('<','&lt;')
        .replaceAll('>','&gt;')
        .replaceAll('"','&quot;')
        .replaceAll("'","&#039;");
}

function item(l,v){
    const value=(v===null || v===undefined || String(v).trim()==='')?'—':v;

    return `<div class="detail"><span>${esc(l)}</span><strong>${esc(value)}</strong></div>`;
}

function gender(v){
    return v==='M'?'ذكر':v==='F'?'أنثى':'—';
}

document.querySelectorAll('.view').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const r=JSON.parse(btn.dataset.row);

        details.innerHTML=
            item('الخيل',r.horse_name)+
            item('اسم الخيل بالإنكليزي',r.horse_name_en)+
            item('رقم الوشم',r.tattoo_number)+
            item('الجنس',gender(r.gender))+
            item('تاريخ الميلاد',r.birth_date)+
            item('اللون',r.color)+
            item('النوع',r.horse_type)+
            item('UELN',r.ueln)+
            item('المحافظة',r.governorate_name)+
            item('المالك',r.owner_name)+
            item('المولد',r.breeder_name)+
            item('الرسن',r.halter_name)+
            item('الفعالية',r.event_name)+
            item('الفعالية بالإنكليزي',r.event_name_en)+
            item('نوع الفعالية',r.event_type)+
            item('المكان',r.location)+
            item('تاريخ البداية',r.start_date)+
            item('تاريخ النهاية',r.end_date);

        modal.classList.add('show');
        document.body.style.overflow='hidden';
    });
});

function closeM(){
    modal.classList.remove('show');
    document.body.style.overflow='';
}

document.getElementById('closeModal').onclick=closeM;
modal.addEventListener('click',e=>{if(e.target===modal)closeM()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeM()});
