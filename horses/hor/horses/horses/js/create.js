const horseAppConfig = document.getElementById("horseAppConfig").dataset;
window.HORSE_APP = {baseUrl: horseAppConfig.baseUrl};
const existingHorseNames = JSON.parse(horseAppConfig.existingHorseNames);
    const arabicMap = {
        'ا':'a','أ':'a','إ':'i','آ':'a','ء':'','ؤ':'o','ئ':'e','ب':'b','ت':'t','ث':'th','ج':'j',
        'ح':'h','خ':'kh','د':'d','ذ':'dh','ر':'r','ز':'z','س':'s','ش':'sh','ص':'s','ض':'d',
        'ط':'t','ظ':'z','ع':'a','غ':'gh','ف':'f','ق':'q','ك':'k','ل':'l','م':'m','ن':'n',
        'ه':'h','ة':'a','و':'w','ي':'y','ى':'a','َ':'','ً':'','ُ':'','ٌ':'','ِ':'','ٍ':'','ْ':'','ّ':'','ـ':''
    };

    function transliterate(value) {
        let result = '';
        for (const char of value) result += char === ' ' ? ' ' : (arabicMap[char] ?? char);
        result = result.replace(/[^A-Za-z0-9 ]+/g,'').replace(/\s+/g,' ').trim();
        if (!result) return '';
        return result.split(' ').filter(Boolean)
            .map(part => part[0].toUpperCase()+part.slice(1).toLowerCase()).join(' ');
    }

    function normalizeArabicName(value) {
        return value.trim()
            .replace(/[أإآٱ]/g,'ا').replace(/[ىئ]/g,'ي').replace(/ة/g,'ه').replace(/ؤ/g,'و')
            .replace(/[\u064B-\u065F\u0670\u0640]/g,'').replace(/[^\u0621-\u064A0-9]+/g,'');
    }

    const arabicNameInput=document.getElementById('arabic_name');
    const englishNameInput=document.getElementById('english_name_preview');
    const englishNameCounter=document.getElementById('englishNameCounter');
    const englishNameWarning=document.getElementById('englishNameWarning');
    const arabicNameWarning=document.getElementById('arabicNameWarning');
    let englishEditedManually=englishNameInput.value.trim()!=='';

    function updateEnglishCounter(){
        const len=englishNameInput.value.length;
        englishNameCounter.textContent=`${len}/17`;
        englishNameCounter.classList.toggle('danger',len>17);
        if (englishNameWarning) {
            englishNameWarning.classList.toggle('show',len>17);
        }
    }

    function checkArabicDuplicate(){
        const normalized=normalizeArabicName(arabicNameInput.value);
        if(!normalized){
            if (arabicNameWarning) {
                arabicNameWarning.classList.remove('show');
                arabicNameWarning.textContent='';
            }
            return;
        }
        const match=existingHorseNames.find(n=>normalizeArabicName(String(n))===normalized);
        if (arabicNameWarning) {
            if(match){
                arabicNameWarning.textContent=`تنبيه: يوجد اسم مشابه مسجل (${match}). لا يسمح بتكرار الأسماء.`;
                arabicNameWarning.classList.add('show');
            }else{
                arabicNameWarning.classList.remove('show');
                arabicNameWarning.textContent='';
            }
        }
    }

    function syncName(){
        if(!englishEditedManually) englishNameInput.value=transliterate(arabicNameInput.value);
        updateEnglishCounter(); checkArabicDuplicate();
    }
    arabicNameInput.addEventListener('input',syncName);
    englishNameInput.addEventListener('input',()=>{englishEditedManually=true;updateEnglishCounter();});
    updateEnglishCounter(); checkArabicDuplicate();
    if(!englishEditedManually) syncName();


    function resetParentDetails(parent) {
        document.getElementById(
            `${parent}_horse_id`
        ).value = '';

        const fields = [
            'ArabicName',
            'EnglishName',
            'Tattoo',
            'SampleNumber',
            'LabNumber',
            'BirthDate',
            'Owner',
            'Color',
            'Governorate'
        ];

        fields.forEach((field) => {
            document.getElementById(
                `${parent}${field}`
            ).textContent = '—';
        });
    }


    function resetMotherInheritance() {
        document.getElementById(
            'inheritedBreeder'
        ).value = '—';

        document.getElementById(
            'inheritedHalter'
        ).value = '—';
    }


    function modeChanged(parent) {
        const checked = document.querySelector(
            `input[name="${parent}_reference_type"]:checked`
        );
        const selectedMode = checked ? checked.value : 'TATTOO';

        const tattooField = document.querySelector(
            `.tattoo-field[data-parent="${parent}"]`
        );
        const sampleField = document.querySelector(
            `.sample-field[data-parent="${parent}"]`
        );
        const tattooInput = document.getElementById(`${parent}_tattoo_number`);
        const sampleInput = document.getElementById(`${parent}_sample_number`);
        const hiddenId = document.getElementById(`${parent}_horse_id`);

        if (tattooField) {
            tattooField.style.setProperty(
                'display',
                selectedMode === 'TATTOO' ? 'block' : 'none',
                'important'
            );
        }

        if (sampleField) {
            sampleField.style.setProperty(
                'display',
                selectedMode === 'SAMPLE' ? 'block' : 'none',
                'important'
            );
        }

        if (hiddenId) hiddenId.value = '';
        resetParentDetails(parent);

        if (selectedMode === 'TATTOO') {
            if (sampleInput) sampleInput.value = '';
        } else {
            if (tattooInput) tattooInput.value = '';
        }

        if (parent === 'mother') {
            resetMotherInheritance();
        }
    }


    ['father', 'mother'].forEach((parent) => {
        const radios =
            document.querySelectorAll(
                `input[name="${parent}_reference_type"]`
            );

        radios.forEach((radio) => {
            radio.addEventListener(
                'change',
                () => modeChanged(parent)
            );
        });

        modeChanged(parent);
    });


    async function fetchJson(url) {
        const response = await fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {'Accept': 'application/json'}
        });

        const raw = await response.text();
        let data;

        try {
            data = JSON.parse(raw);
        } catch (e) {
            const shortRaw = raw.replace(/\s+/g, ' ').trim().slice(0, 180);
            throw new Error(
                `خطأ API (${response.status}): ` +
                (shortRaw || 'الخادم لم يرجع JSON صحيحاً.')
            );
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.message || 'تعذر الجلب');
        }

        return data;
    }

    function fillParentDetails(parent, horse) {
        document.getElementById(`${parent}_horse_id`).value = horse.id || '';
        document.getElementById(`${parent}ArabicName`).textContent = horse.arabic_name || '—';
        document.getElementById(`${parent}EnglishName`).textContent = horse.english_name || '—';
        document.getElementById(`${parent}Tattoo`).textContent = horse.tattoo_number || 'غير موشوم';
        document.getElementById(`${parent}SampleNumber`).textContent = horse.sample_number || '—';
        document.getElementById(`${parent}LabNumber`).textContent = horse.lab_number || '—';
        document.getElementById(`${parent}BirthDate`).textContent = horse.birth_date || '—';
        document.getElementById(`${parent}Owner`).textContent = horse.owner_name_ar || '—';
        document.getElementById(`${parent}Color`).textContent = horse.color || '—';
        document.getElementById(`${parent}Governorate`).textContent = horse.governorate_name_ar || '—';

        if (parent === 'mother') {
            document.getElementById('inheritedBreeder').value = horse.breeder_name_ar || '—';
            document.getElementById('inheritedHalter').value = horse.halter_name_ar || '—';
        }
    }


    async function lookup(parent) {
        const input = document.getElementById(`${parent}_tattoo_number`);
        const message = document.getElementById(`${parent}LookupMessage`);
        const tattooNumber = input.value.trim();

        if (!tattooNumber) {
            message.className = 'lookup-message error';
            message.textContent = 'أدخل رقم الوشم.';
            return;
        }

        message.className = 'lookup-message loading';
        message.textContent = 'جاري البحث...';

        try {
            const data = await fetchJson(
                `${window.HORSE_APP.baseUrl}/api/horse_by_tattoo` +
                `?tattoo_number=${encodeURIComponent(tattooNumber)}` +
                `&parent_type=${encodeURIComponent(parent)}`
            );

            fillParentDetails(parent, data.horse);
            message.className = 'lookup-message success';
            message.textContent = 'تم جلب البيانات بنجاح.';
        } catch (error) {
            resetParentDetails(parent);
            if (parent === 'mother') resetMotherInheritance();
            message.className = 'lookup-message error';
            message.textContent = error.message || 'تعذر الجلب.';
        }
    }

    document
        .querySelectorAll('.tattoo-lookup')
        .forEach((button) => {
            button.addEventListener(
                'click',
                () => lookup(button.dataset.parent)
            );
        });


    async function lookupSample(parent) {
        const input = document.getElementById(`${parent}_sample_number`);
        const message = document.getElementById(`${parent}SampleLookupMessage`);
        const sampleNumber = input.value.trim();

        if (!sampleNumber) {
            message.className = 'lookup-message error';
            message.textContent = 'أدخل رقم العينة.';
            return;
        }

        message.className = 'lookup-message loading';
        message.textContent = 'جاري البحث...';

        try {
            const data = await fetchJson(
                `${window.HORSE_APP.baseUrl}/api/horse_by_sample` +
                `?sample_number=${encodeURIComponent(sampleNumber)}` +
                `&parent_type=${encodeURIComponent(parent)}`
            );

            fillParentDetails(parent, data.horse);
            message.className = 'lookup-message success';
            message.textContent = 'تم جلب البيانات بنجاح.';
        } catch (error) {
            resetParentDetails(parent);
            if (parent === 'mother') resetMotherInheritance();
            message.className = 'lookup-message error';
            message.textContent = error.message || 'تعذر الجلب.';
        }
    }

    document
        .querySelectorAll('.sample-lookup')
        .forEach((button) => {
            button.addEventListener(
                'click',
                () => lookupSample(button.dataset.parent)
            );
        });


    const birthInput =
        document.getElementById('birth_date');

    birthInput.max =
        new Date()
            .toISOString()
            .slice(0, 10);


    function previewSingle(input, box) {
        input.addEventListener(
            'change',
            () => {
                box.innerHTML = '';

                const file =
                    input.files?.[0];

                if (!file) {
                    return;
                }

                const image =
                    document.createElement('img');

                image.src =
                    URL.createObjectURL(file);

                image.classList.add("horse-single-preview-image");

                box.appendChild(image);
            }
        );
    }


    previewSingle(
        document.getElementById(
            'horse_image_status_0'
        ),
        document.getElementById(
            'status0Preview'
        )
    );


    const multiInput =
        document.getElementById(
            'horse_images_status_1'
        );

    const multiPreview =
        document.getElementById(
            'status1Preview'
        );

    const multiCounter =
        document.getElementById(
            'status1Counter'
        );


    multiInput.addEventListener(
        'change',
        () => {
            multiPreview.innerHTML = '';

            const files =
                [...multiInput.files]
                    .slice(0, 5);

            multiCounter.textContent =
                `${files.length} / 5 صور`;

            multiCounter.classList.toggle(
                'invalid',
                files.length < 1
            );

            files.forEach((file) => {
                const image =
                    document.createElement('img');

                image.src =
                    URL.createObjectURL(file);

                image.classList.add("horse-multi-preview-image");

                multiPreview.appendChild(image);
            });

            if (multiInput.files.length > 5) {
                alert(
                    'يمكن رفع 5 صور إضافية كحد أقصى.'
                );
            }
        }
    );


    document
        .getElementById('horseCreateForm')
        .addEventListener(
            'submit',
            (event) => {
                const parents = [
                    'father',
                    'mother'
                ];

                for (const parent of parents) {
                    const mode =
                        document.querySelector(
                            `input[name="${parent}_reference_type"]:checked`
                        )?.value;

                    const horseId =
                        document.getElementById(
                            `${parent}_horse_id`
                        ).value;

                    if (!horseId) {
                        event.preventDefault();

                        const parentName =
                            parent === 'father'
                                ? 'الأب'
                                : 'الأم';

                        alert(
                            mode === 'SAMPLE'
                                ? `يرجى إدخال رقم عينة ${parentName} والضغط على جلب قبل الحفظ.`
                                : `يرجى إدخال رقم وشم ${parentName} والضغط على جلب قبل الحفظ.`
                        );

                        return;
                    }
                }
            }
        );
;
(() => {
    const owner = document.getElementById('owner_id');
    const stable = document.getElementById('stable_id');
    const help = document.getElementById('stableHelp');
    if (!owner || !stable) return;

    const oldStableId = horseAppConfig.oldStableId;

    async function loadOwnerStables(selectOld = false) {
        const ownerId = owner.value;
        stable.innerHTML = '<option value="">جاري تحميل الإسطبلات...</option>';
        stable.disabled = true;

        if (!ownerId) {
            stable.innerHTML = '<option value="">اختر المالك أولاً</option>';
            help.textContent = 'تظهر هنا الإسطبلات التابعة للمالك المحدد.';
            return;
        }

        try {
            const r = await fetch(
                horseAppConfig.ownerStablesUrl + encodeURIComponent(ownerId),
                {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}}
            );
            const data = await r.json();
            if (!r.ok || !data.ok) throw new Error(data.message || 'تعذر جلب الإسطبلات.');

            stable.innerHTML = '<option value="">اختر المربط / الإسطبل</option>';
            (data.stables || []).forEach(item => {
                const op = document.createElement('option');
                op.value = item.id;
                op.textContent = item.trade_name + (item.location ? ' - ' + item.location : '');
                stable.appendChild(op);
            });

            if (!data.stables || !data.stables.length) {
                stable.innerHTML = '<option value="">لا يوجد إسطبل مسجل لهذا المالك</option>';
                help.textContent = 'أضف إسطبلاً لهذا المالك من صفحة المالكين أولاً.';
                return;
            }

            stable.disabled = false;
            help.textContent = 'اختر الإسطبل الذي سيسجل فيه الخيل.';
            if (selectOld && oldStableId) stable.value = oldStableId;
        } catch (e) {
            stable.innerHTML = '<option value="">تعذر تحميل الإسطبلات</option>';
            help.textContent = e.message;
        }
    }

    owner.addEventListener('change', () => loadOwnerStables(false));
    if (owner.value) loadOwnerStables(true);
})();
