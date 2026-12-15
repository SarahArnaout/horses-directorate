const horseSearch=document.getElementById('horseSearch');
const horseList=document.getElementById('horseList');
const selectedList=document.getElementById('selectedList');
const selectedInputs=document.getElementById('selectedInputs');
const selectedCount=document.getElementById('selectedCount');

const selectedHorses=new Map();

let searchTimer=null;
let activeController=null;

function escHtml(value){
    return String(value??'')
        .replaceAll('&','&amp;')
        .replaceAll('<','&lt;')
        .replaceAll('>','&gt;')
        .replaceAll('"','&quot;')
        .replaceAll("'","&#039;");
}

function genderText(value){
    return value==='M'
        ? 'ذكر'
        : value==='F'
            ? 'أنثى'
            : '—';
}

function renderSearchResults(horses){

    if(!horses.length){
        horseList.innerHTML=`
            <div class="horse-empty">
                لا توجد خيول مطابقة للبحث.
            </div>
        `;
        return;
    }

    horseList.innerHTML=horses.map(horse=>{
        const selected=selectedHorses.has(String(horse.id));

        return `
            <div
                class="horse-card ${selected?'selected':''}"
                data-id="${Number(horse.id)}"
            >
                <input
                    class="horse-check"
                    type="checkbox"
                    ${selected?'checked':''}
                >

                <div class="horse-info">
                    <strong>${escHtml(horse.arabic_name||'—')}</strong>

                    ${horse.english_name?`
                        <span class="english">
                            ${escHtml(horse.english_name)}
                        </span>
                    `:''}

                    <div class="horse-meta">
                        <span>الوشم: ${escHtml(horse.tattoo_number||'—')}</span>
                        <span>${escHtml(genderText(horse.gender))}</span>
                        <span>${escHtml(horse.birth_date||'—')}</span>
                    </div>
                </div>

                <button
                    type="button"
                    class="horse-add"
                >
                    ${selected?'مختار':'اختيار'}
                </button>
            </div>
        `;
    }).join('');

    horseList.querySelectorAll('.horse-card').forEach(card=>{

        const toggle=()=>{

            const id=String(card.dataset.id);

            const horse=horses.find(
                h=>String(h.id)===id
            );

            if(!horse){
                return;
            }

            if(selectedHorses.has(id)){
                selectedHorses.delete(id);
            }else{
                selectedHorses.set(id,horse);
            }

            renderSelected();
            renderSearchResults(horses);
        };

        card
            .querySelector('.horse-add')
            .addEventListener('click',toggle);

        card
            .querySelector('.horse-check')
            .addEventListener('change',toggle);
    });
}

function renderSelected(){

    const horses=Array.from(selectedHorses.values());

    selectedCount.textContent=String(horses.length);

    if(!horses.length){

        selectedList.innerHTML=`
            <div class="selected-empty">
                لم يتم اختيار أي خيل بعد.
            </div>
        `;

        selectedInputs.innerHTML='';

        return;
    }

    selectedList.innerHTML=horses.map(horse=>`
        <div
            class="selected-chip"
            data-id="${Number(horse.id)}"
        >
            <div class="selected-chip-text">
                <strong>
                    ${escHtml(horse.arabic_name||'—')}
                </strong>

                <small>
                    ${escHtml(
                        horse.english_name
                        || ('الوشم: '+(horse.tattoo_number||'—'))
                    )}
                </small>
            </div>

            <button
                type="button"
                class="remove-selected"
                title="إزالة"
            >
                ×
            </button>
        </div>
    `).join('');

    selectedInputs.innerHTML=horses.map(horse=>`
        <input
            type="hidden"
            name="horse_ids[]"
            value="${Number(horse.id)}"
        >
    `).join('');

    selectedList
        .querySelectorAll('.selected-chip')
        .forEach(chip=>{

            chip
                .querySelector('.remove-selected')
                .addEventListener(
                    'click',
                    ()=>{

                        selectedHorses.delete(
                            String(chip.dataset.id)
                        );

                        renderSelected();

                        const q=horseSearch.value.trim();

                        if(q.length>=2){
                            searchHorses(q);
                        }
                    }
                );
        });
}

async function searchHorses(query){

    if(query.length<2){

        if(activeController){
            activeController.abort();
        }

        horseList.innerHTML=`
            <div class="horse-empty">
                اكتب حرفين على الأقل للبحث.
            </div>
        `;

        return;
    }

    if(activeController){
        activeController.abort();
    }

    activeController=new AbortController();

    horseList.innerHTML=`
        <div class="loading-row">
            جاري البحث...
        </div>
    `;

    try{

        const url=new URL(window.location.href);

        url.search='';

        url.searchParams.set(
            'ajax_horses',
            '1'
        );

        url.searchParams.set(
            'q',
            query
        );

        const response=await fetch(
            url.toString(),
            {
                signal:activeController.signal,
                headers:{
                    'X-Requested-With':'XMLHttpRequest'
                }
            }
        );

        if(!response.ok){
            throw new Error('search failed');
        }

        const data=await response.json();

        renderSearchResults(
            Array.isArray(data.horses)
                ? data.horses
                : []
        );

    }catch(error){

        if(error.name==='AbortError'){
            return;
        }

        horseList.innerHTML=`
            <div class="horse-empty">
                حدث خطأ أثناء البحث عن الخيول.
            </div>
        `;
    }
}

horseSearch.addEventListener(
    'input',
    function(){

        const q=this.value.trim();

        clearTimeout(searchTimer);

        searchTimer=setTimeout(
            ()=>searchHorses(q),
            300
        );
    }
);

const startDate=document.getElementById('startDate');
const endDate=document.getElementById('endDate');

startDate.addEventListener('change',()=>{
    endDate.min=startDate.value||'';
});

document.getElementById('eventForm').addEventListener('submit',event=>{

    if(selectedHorses.size===0){
        event.preventDefault();
        alert('يجب اختيار خيل واحد على الأقل.');
        horseSearch.focus();
        return;
    }

    const btn=document.getElementById('saveBtn');
    btn.disabled=true;
    btn.textContent='جاري الحفظ...';
});
