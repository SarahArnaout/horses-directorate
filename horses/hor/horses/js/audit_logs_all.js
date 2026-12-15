
const modal=document.getElementById('auditModal');
const details=document.getElementById('auditDetails');
const oldValues=document.getElementById('oldValues');
const newValues=document.getElementById('newValues');

function esc(v){
    return String(v??'—')
        .replaceAll('&','&amp;')
        .replaceAll('<','&lt;')
        .replaceAll('>','&gt;')
        .replaceAll('"','&quot;')
        .replaceAll("'","&#039;");
}

function detail(label,value){
    const v=(value===null||value===undefined||String(value).trim()==='')?'—':value;
    return `<div class="detail"><span>${esc(label)}</span><strong>${esc(v)}</strong></div>`;
}

const fieldLabels={
    parcel_number:'رقم الطرد',
    arabic_name:'الاسم العربي',
    english_name:'الاسم الإنكليزي',
    gender:'الجنس',
    birth_date:'تاريخ الميلاد',
    color:'اللون',
    governorate_id:'المحافظة',
    halter_id:'الرسن',
    current_owner_id:'المالك',
    breeder_id:'المولد',
    father_horse_id:'الأب',
    mother_horse_id:'الأم',
    father_sample_number:'رقم عينة الأب',
    mother_sample_number:'رقم عينة الأم',
    horse_type:'النوع',
    origin_type:'التصنيف',
    tattoo_number:'رقم الوشم',
    tattoo_status:'حالة الوشم',
    ueln:'UELN',
    notes:'الملاحظات',
    laboratory_result:'نتيجة المختبر',
    sample_number:'رقم العينة',
    lab_number:'رقم المختبر',
    owner_id:'المالك',
    ownership_date:'تاريخ الملكية'
};

function translateValue(key,value){

    if(value===null||value===undefined||value===''){
        return '—';
    }

    if(key==='gender'){
        if(value==='M')return 'ذكر';
        if(value==='F')return 'أنثى';
    }

    if(key==='origin_type'){
        if(value==='ARABIC')return 'عربي';
        if(value==='FOREIGN')return 'أجنبي';
    }

    if(key==='tattoo_status'){
        if(value==='TATTOOED')return 'تم الوشم';
        if(value==='NOT_TATTOOED')return 'لم يتم الوشم';
        if(value==='PENDING_TATTOO')return 'قيد الوشم';
    }

    if(key==='laboratory_result'){
        if(value==='BOTH_PARENTS_MATCH')return 'مطابق للأبوين';
        if(value==='UNDER_TEST')return 'قيد الاختبار';
        if(value==='MOTHER_EXCLUDED')return 'مستبعد الأم';
        if(value==='FATHER_EXCLUDED')return 'مستبعد الأب';
        if(value==='BOTH_PARENTS_EXCLUDED')return 'مستبعد الأبوين';
    }

    if(typeof value==='object'){
        return JSON.stringify(value);
    }

    return String(value);
}

function parseJson(value){
    if(value===null||value===undefined||String(value).trim()===''){
        return null;
    }

    try{
        return JSON.parse(value);
    }catch(error){
        return {value:String(value)};
    }
}

function jsonHtml(raw){

    const data=parseJson(raw);

    if(!data){
        return `<div class="empty-json">لا توجد بيانات.</div>`;
    }

    if(typeof data!=='object'||Array.isArray(data)){
        return `<div class="json-row"><div class="json-key">القيمة</div><div class="json-value">${esc(data)}</div></div>`;
    }

    const entries=Object.entries(data);

    if(entries.length===0){
        return `<div class="empty-json">لا توجد بيانات.</div>`;
    }

    return entries.map(([key,value])=>{
        const label=fieldLabels[key]||key;

        return `
            <div class="json-row">
                <div class="json-key">${esc(label)}</div>
                <div class="json-value">${esc(translateValue(key,value))}</div>
            </div>
        `;
    }).join('');
}

document.querySelectorAll('.view-btn').forEach(button=>{

    button.addEventListener('click',()=>{

        const row=JSON.parse(button.dataset.audit);

        details.innerHTML=
            detail('رقم العملية',row.id)+
            detail('المستخدم',row.user_name)+
            detail('اسم المستخدم',row.username)+
            detail('العملية',row.action)+
            detail('القسم',row.entity_type)+
            detail('رقم السجل',row.entity_id)+
            detail('رقم الخيل',row.horse_id)+
            detail('IP',row.ip_address)+
            detail('التاريخ والوقت',row.created_at);
            // detail('المتصفح / الجهاز',row.user_agent);

        oldValues.innerHTML=jsonHtml(row.old_values);
        newValues.innerHTML=jsonHtml(row.new_values);

        modal.classList.add('show');
        document.body.style.overflow='hidden';
    });
});

function closeModal(){
    modal.classList.remove('show');
    document.body.style.overflow='';
}

document.getElementById('closeAuditModal').addEventListener('click',closeModal);
modal.addEventListener('click',e=>{if(e.target===modal)closeModal();});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('show'))closeModal();});
