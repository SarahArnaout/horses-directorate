

    const BASE = document.getElementById("registration-content").dataset.baseUrl;


    /*
    |--------------------------------------------------------------------------
    | Escaping
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        const div =
            document.createElement('div');

        div.textContent =
            value ?? '';

        return div.innerHTML;
    }


    /*
    |--------------------------------------------------------------------------
    | فتح وإغلاق Modal
    |--------------------------------------------------------------------------
    */

    function openModal(id) {

        const modal =
            document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.add('show');
    }


    function closeModal(id) {

        const modal =
            document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.remove('show');
    }


    document
        .querySelectorAll('[data-close-modal]')
        .forEach((button) => {

            button.addEventListener(
                'click',
                () => {

                    closeModal(
                        button.dataset.closeModal
                    );

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | إضافة صف إسطبل
    |--------------------------------------------------------------------------
    */

    function addStableRow(containerId) {

        const container =
            document.getElementById(containerId);

        if (!container) {
            return;
        }


        const row =
            document.createElement('div');

        row.className =
            'stable-row';


        row.innerHTML = `

            <div>

                <small>
                    الاسم التجاري
                </small>

                <input
                    type="text"
                    name="stable_trade_name[]"
                    maxlength="200"
                >

            </div>


            <div>

                <small>
                    الموقع
                </small>

                <input
                    type="text"
                    name="stable_location[]"
                    maxlength="500"
                >

            </div>


            <div>

                <small>
                    صورة الختم
                </small>

                <input
                    type="file"
                    name="stable_seal_image[]"
                    accept="image/jpeg,image/png,image/webp"
                >

            </div>


            <button
                type="button"
                class="btn secondary removeStable"
            >
                حذف
            </button>

        `;


        row
            .querySelector('.removeStable')
            .addEventListener(
                'click',
                () => row.remove()
            );


        container.appendChild(row);
    }


    document
        .querySelectorAll('.addStableButton')
        .forEach((button) => {

            button.addEventListener(
                'click',
                () => {

                    addStableRow(
                        button.dataset.target
                    );

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | فتح نافذة إضافة مالك
    |--------------------------------------------------------------------------
    */

    const openAddButton =
        document.getElementById(
            'openAddButton'
        );


    openAddButton.addEventListener(
        'click',
        () => {

            openModal(
                'addModal'
            );


            if (
                !document.querySelector(
                    '#addStables .stable-row'
                )
            ) {

                addStableRow(
                    'addStables'
                );
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | أجنبي / محلي
    |--------------------------------------------------------------------------
    */

    function foreignToggle(
        checkbox,
        input
    ) {

        input.disabled =
            checkbox.checked;

        input.required =
            !checkbox.checked;


        if (checkbox.checked) {
            input.value = '';
        }
    }


    const addForeign =
        document.getElementById(
            'addForeign'
        );

    const addIdentity =
        document.getElementById(
            'addIdentity'
        );


    addForeign.addEventListener(
        'change',
        () => {

            foreignToggle(
                addForeign,
                addIdentity
            );

        }
    );


    foreignToggle(
        addForeign,
        addIdentity
    );


    const editForeign =
        document.getElementById(
            'editForeign'
        );

    const editIdentity =
        document.getElementById(
            'editIdentity'
        );


    editForeign.addEventListener(
        'change',
        () => {

            foreignToggle(
                editForeign,
                editIdentity
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | تعبئة نموذج التعديل
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.editBtn')
        .forEach((button) => {

            button.addEventListener(
                'click',
                () => {

                    const owner =
                        JSON.parse(
                            button.dataset.owner
                        );

                    const stables =
                        JSON.parse(
                            button.dataset.stables
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | بيانات المالك
                    |--------------------------------------------------------------------------
                    */

                    document
                        .getElementById('editId')
                        .value =
                            owner.id ?? '';

                    document
                        .getElementById('editArabic')
                        .value =
                            owner.arabic_name ?? '';

                    document
                        .getElementById('editEnglish')
                        .value =
                            owner.english_name ?? '';

                    editIdentity.value =
                        owner.identity_number
                        ?? '';

                    editForeign.checked =
                        String(owner.is_foreign)
                        === '1';


                    foreignToggle(
                        editForeign,
                        editIdentity
                    );


                    document
                        .getElementById('editPhone')
                        .value =
                            owner.phone ?? '';

                    document
                        .getElementById('editAddress')
                        .value =
                            owner.address ?? '';


                    /*
                    |--------------------------------------------------------------------------
                    | صور الهوية الحالية
                    |--------------------------------------------------------------------------
                    */

                    const currentIdentity =
                        document.getElementById(
                            'currentIdentity'
                        );


                    currentIdentity.innerHTML =
                        '';


                    const frontImage =
                        owner.identity_image_front
                        || owner.identity_image;


                    const identityImages = [

                        [
                            'الهوية - أمام',
                            frontImage,
                        ],

                        [
                            'الهوية - خلف',
                            owner.identity_image_back,
                        ],

                    ];


                    identityImages.forEach(
                        ([title, image]) => {

                            if (!image) {
                                return;
                            }


                            currentIdentity.insertAdjacentHTML(
                                'beforeend',

                                `

                                <div class="stable-card">

                                    <strong>
                                        ${escapeHtml(title)}
                                    </strong>

                                    <span></span>

                                    <img
                                        class="thumb zoom"
                                        src="${BASE}/document?path=${encodeURIComponent(image)}"
                                        alt="${escapeHtml(title)}"
                                    >

                                </div>

                                `
                            );

                        }
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | الإسطبلات الحالية
                    |--------------------------------------------------------------------------
                    */

                    const existingStables =
                        document.getElementById(
                            'existingStables'
                        );


                    existingStables.innerHTML =
                        '';


                    if (!stables.length) {

                        existingStables.textContent =
                            'لا توجد إسطبلات مسجلة.';

                    } else {

                        stables.forEach(
                            (stable) => {

                                const sealHtml =
                                    stable.seal_image

                                        ? `

                                            <img
                                                class="thumb zoom"
                                                src="${BASE}/document?path=${encodeURIComponent(stable.seal_image)}"
                                                alt="ختم الإسطبل"
                                            >

                                        `

                                        : 'بدون ختم';


                                existingStables.insertAdjacentHTML(
                                    'beforeend',

                                    `

                                    <div class="stable-card">

                                        <div>

                                            <strong>
                                                ${escapeHtml(stable.trade_name)}
                                            </strong>

                                            <br>

                                            <small>
                                                ${escapeHtml(stable.location || '—')}
                                            </small>

                                        </div>

                                        <span></span>

                                        ${sealHtml}

                                    </div>

                                    `
                                );

                            }
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | صف إضافة إسطبل جديد
                    |--------------------------------------------------------------------------
                    */

                    const editStables =
                        document.getElementById(
                            'editStables'
                        );


                    editStables.innerHTML =
                        '';


                    addStableRow(
                        'editStables'
                    );


                    bindZoom();


                    openModal(
                        'editModal'
                    );

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | تكبير الصور
    |--------------------------------------------------------------------------
    */

    const lightbox =
        document.getElementById(
            'lightbox'
        );

    const lightImage =
        document.getElementById(
            'lightImg'
        );


    function bindZoom() {

        document
            .querySelectorAll('.zoom')
            .forEach((image) => {

                image.onclick =
                    () => {

                        lightImage.src =
                            image.src;

                        lightbox
                            .classList
                            .add('show');

                    };

            });

    }


    lightbox.addEventListener(
        'click',
        () => {

            lightbox
                .classList
                .remove('show');

            lightImage.src =
                '';

        }
    );


    bindZoom();

