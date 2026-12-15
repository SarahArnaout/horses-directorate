const filterForm =
    document.getElementById(
        'filterForm'
    );


if (filterForm) {

    filterForm.addEventListener(
        'submit',
        () => {

            const button =
                filterForm.querySelector(
                    '.filter-button'
                );

            if (button) {

                button.disabled =
                    true;

                button.textContent =
                    'جاري البحث...';
            }
        }
    );
}


/* =========================================================
   MODAL
========================================================= */

const horseModal =
    document.getElementById(
        'horseModal'
    );

const closeHorseModal =
    document.getElementById(
        'closeHorseModal'
    );

const horseDetails =
    document.getElementById(
        'horseDetails'
    );

const modalHorseTitle =
    document.getElementById(
        'modalHorseTitle'
    );


function valueOrDash(value){

    if (
        value === null
        || value === undefined
        || String(value).trim() === ''
    ) {
        return '—';
    }

    return String(value);
}


function detailHtml(
    label,
    value,
    full = false
){

    return `
        <div class="detail ${full ? 'full' : ''}">
            <span>${label}</span>
            <strong>${escapeHtml(valueOrDash(value))}</strong>
        </div>
    `;
}


function sectionTitle(title){

    return `
        <div class="details-section-title">
            ${escapeHtml(title)}
        </div>
    `;
}


function escapeHtml(value){

    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}


function genderTextJs(value){

    if(value === 'M'){
        return 'ذكر';
    }

    if(value === 'F'){
        return 'أنثى';
    }

    return '—';
}


function tattooStatusTextJs(value){

    const status = String(value ?? '')
        .trim()
        .toUpperCase()
        .replaceAll('-', '_');

    const labels = {
        'TATTOOED': 'تم الوشم',
        'NOT_TATTOOED': 'لم يتم الوشم',
        'PENDING_TATTOO': 'قيد الوشم'
    };

    return labels[status] ?? '—';
}


function laboratoryResultTextJs(value){

    const result = String(value ?? '')
        .trim()
        .toUpperCase()
        .replaceAll('-', '_');

    const labels = {
        'BOTH_PARENTS_MATCH': 'مطابق للأبوين',
        'UNDER_TEST': 'قيد الاختبار',
        'MOTHER_EXCLUDED': 'مستبعد الأم',
        'BOTH_PARENTS_EXCLUDED': 'مستبعد الأبوين',
        'MOTHER_EXCLUDED': 'مستبعد الأب'
    };

    return labels[result] ?? '—';
}


function openHorseModal(horse){

    modalHorseTitle.textContent =
        'معلومات الخيل - '
        + valueOrDash(
            horse.arabic_name
        );


    horseDetails.innerHTML =

        sectionTitle(
            'المعلومات الأساسية'
        )

        + detailHtml(
            'الاسم العربي',
            horse.arabic_name
        )

        + detailHtml(
            'الاسم الإنكليزي',
            horse.english_name
        )

        + detailHtml(
            'رقم العينة',
            horse.sample_number
        )

        + detailHtml(
            'رقم الوشم',
            horse.tattoo_number
        )

        + detailHtml(
            'حالة الوشم',
            tattooStatusTextJs(
                horse.tattoo_status
            )
        )

        + detailHtml(
            'رقم الطرد',
            horse.parcel_number
        )

        + detailHtml(
            'UELN',
            horse.ueln
        )

        + detailHtml(
            'الجنس',
            genderTextJs(
                horse.gender
            )
        )

        + detailHtml(
            'تاريخ الميلاد',
            horse.birth_date
        )

        + detailHtml(
            'اللون',
            horse.color
        )

        + detailHtml(
            'النوع',
            horse.horse_type
        )

        + detailHtml(
            'المحافظة',
            horse.governorate_name
        )


        + sectionTitle(
            'المالك والمولد والرسن'
        )

        + detailHtml(
            'المالك',
            horse.owner_name
        )

        + detailHtml(
            'اسم المالك بالإنكليزي',
            horse.owner_name_en
        )

        + detailHtml(
            'هاتف المالك',
            horse.owner_phone
        )

        + detailHtml(
            'عنوان المالك',
            horse.owner_address
        )

        + detailHtml(
            'المولد',
            horse.breeder_name
        )

        + detailHtml(
            'اسم المولد بالإنكليزي',
            horse.breeder_name_en
        )

        + detailHtml(
            'هاتف المولد',
            horse.breeder_phone
        )

        + detailHtml(
            'عنوان المولد',
            horse.breeder_address
        )

        + detailHtml(
            'الرسن',
            horse.halter_name
        )

        + detailHtml(
            'الرسن بالإنكليزي',
            horse.halter_name_en
        )


        + sectionTitle(
            'النسب'
        )

        + detailHtml(
            'اسم الأب',
            horse.father_name
        )

        + detailHtml(
            'اسم الأب بالإنكليزي',
            horse.father_name_en
        )

        + detailHtml(
            'رقم عينة الأب',
            horse.father_sample_number
        )

        + detailHtml(
            'رقم وشم الأب',
            horse.father_tattoo_number
        )

        + detailHtml(
            'اسم الأم',
            horse.mother_name
        )

        + detailHtml(
            'اسم الأم بالإنكليزي',
            horse.mother_name_en
        )

        + detailHtml(
            'رقم عينة الأم',
            horse.mother_sample_number
        )

        + detailHtml(
            'رقم وشم الأم',
            horse.mother_tattoo_number
        )


        + sectionTitle(
            'المختبر'
        )

        + detailHtml(
            'رقم المختبر',
            horse.lab_number
        )

        + detailHtml(
            'نتيجة المختبر',
            laboratoryResultTextJs(
                horse.laboratory_result
            )
        )

        + detailHtml(
            'ملاحظات العينة',
            horse.sample_notes,
            true
        )


        + sectionTitle(
            'ملاحظات وسجل'
        )

        + detailHtml(
            'ملاحظات الخيل',
            horse.horse_notes,
            true
        )

        + detailHtml(
            'تاريخ الإنشاء',
            horse.created_at
        )

        + detailHtml(
            'آخر تحديث',
            horse.updated_at
        );


    horseModal.classList.add(
        'show'
    );

    document.body.style.overflow =
        'hidden';
}


function closeModal(){

    horseModal.classList.remove(
        'show'
    );

    document.body.style.overflow =
        '';
}


document
    .querySelectorAll(
        '.view-btn'
    )
    .forEach(button => {

        button.addEventListener(
            'click',
            function(){

                try {

                    const horse =
                        JSON.parse(
                            this.dataset.horse
                        );

                    openHorseModal(
                        horse
                    );

                } catch(error) {

                    alert(
                        'تعذر عرض معلومات الخيل.'
                    );
                }
            }
        );
    });


closeHorseModal.addEventListener(
    'click',
    closeModal
);


horseModal.addEventListener(
    'click',
    event => {

        if(
            event.target
            === horseModal
        ) {
            closeModal();
        }
    }
);


document.addEventListener(
    'keydown',
    event => {

        if(
            event.key === 'Escape'
            && horseModal.classList.contains(
                'show'
            )
        ) {
            closeModal();
        }
    }
);
