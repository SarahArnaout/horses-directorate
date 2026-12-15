const modal=document.getElementById('partyModal');
const title=document.getElementById('modalTitle');
const action=document.getElementById('formAction');
const id=document.getElementById('partyId');
const typeInput=document.getElementById('partyType');
const ar=document.getElementById('arabicName');
const en=document.getElementById('englishName');
const phone=document.getElementById('phone');
const address=document.getElementById('address');

function openAdd(){
    action.value='add_party'; id.value=''; typeInput.value=''; ar.value=''; en.value=''; phone.value=''; address.value='';
    title.textContent='إضافة مستورد / مصدر'; modal.classList.add('show'); document.body.style.overflow='hidden';
}
function close(){modal.classList.remove('show');document.body.style.overflow='';}

document.getElementById('openAdd').onclick=openAdd;
document.getElementById('closeModal').onclick=close;
document.getElementById('cancelModal').onclick=close;
modal.addEventListener('click',e=>{if(e.target===modal)close();});

document.querySelectorAll('.edit').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const p=JSON.parse(btn.dataset.party);
        action.value='update_party';
        id.value=p.id;
        typeInput.value=p.party_type;
        ar.value=p.arabic_name||'';
        en.value=p.english_name||'';
        phone.value=p.phone||'';
        address.value=p.address||'';
        title.textContent='تعديل البيانات';
        modal.classList.add('show');
        document.body.style.overflow='hidden';
    });
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')close();});
