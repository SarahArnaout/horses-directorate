const pageData = Array.from({length:26}, (_, i) => JSON.parse(document.getElementById("dashboard-data").getAttribute("data-v"+i)));


/* =========================================
   COMMON
========================================= */

const monthLabels =
pageData[0];

const governorateStats =
pageData[1];

Chart.defaults.font.family =
    '"Cairo", Tahoma, Arial, sans-serif';

Chart.defaults.color =
    '#725E57';


function makeChart(
    id,
    config
){
    const canvas =
        document.getElementById(id);

    if (!canvas) {
        return null;
    }

    return new Chart(
        canvas,
        config
    );
}


const commonOptions = {
    responsive:true,
    maintainAspectRatio:false,

    interaction:{
        intersect:false,
        mode:'index'
    },

    plugins:{
        legend:{
            position:'bottom',

            labels:{
                usePointStyle:true,
                boxWidth:8,
                padding:16
            }
        },

        tooltip:{
            backgroundColor:'#4E271E',
            titleFont:{
                family:'Cairo'
            },
            bodyFont:{
                family:'Cairo'
            },
            padding:10
        }
    },

    scales:{
        y:{
            beginAtZero:true,

            ticks:{
                precision:0
            },

            grid:{
                color:
                    'rgba(78,39,30,.07)'
            }
        },

        x:{
            grid:{
                display:false
            }
        }
    }
};


/* =========================================
   GENDER
========================================= */

makeChart(
    'genderChart',
    {
        type:'doughnut',

        data:{
            labels:[
                'حصان',
                'فرس'
            ],

            datasets:[
                {
                    data:[
                        pageData[2],
                        pageData[3]
                    ],

                    backgroundColor:[
                        '#4E271E',
                        '#C28B5D'
                    ],

                    borderColor:'#fff',
                    borderWidth:2,

                    hoverOffset:6
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            cutout:'62%',

            plugins:{
                legend:{
                    position:'bottom',

                    labels:{
                        usePointStyle:true,
                        boxWidth:8,
                        padding:18
                    }
                },

                tooltip:{
                    backgroundColor:'#4E271E',

                    callbacks:{
                        label:function(context){
                            return (
                                context.label
                                + ': '
                                + context.raw
                                + ' خيل'
                            );
                        }
                    }
                }
            }
        }
    }
);


/* =========================================
   AGE GROUPS
========================================= */

makeChart(
    'ageChart',
    {
        type:'bar',

        data:{
            labels:[
                [
                    'من شهر إلى سنة',
                    'مهر رضيع'
                ],
                [
                    'من سنة إلى سنتين',
                    'حولي'
                ],
                [
                    'من سنتين إلى 4 سنوات',
                    'خيل يافع'
                ],
                [
                    '4 سنوات فأعلى',
                    'خيل بالغ'
                ]
            ],

            datasets:[
                {
                    label:'عدد الخيول',

                    data:[
                        pageData[4],
                        pageData[5],
                        pageData[6],
                        pageData[7]
                    ],

                    backgroundColor:[
                        '#E2CDB7',
                        '#CDA47E',
                        '#9D694B',
                        '#4E271E'
                    ],

                    borderRadius:6,

                    borderSkipped:false
                }
            ]
        },

        options:{
            ...commonOptions,

            plugins:{
                ...commonOptions.plugins,

                legend:{
                    display:false
                }
            }
        }
    }
);


/* =========================================
   HORSES END OF MONTH
========================================= */

makeChart(
    'horsesMonthlyChart',
    {
        type:'line',

        data:{
            labels:monthLabels,

            datasets:[
                {
                    label:
                        'إجمالي الخيول',

                    data:
                        pageData[8],

                    borderColor:
                        '#4E271E',

                    backgroundColor:
                        'rgba(177,132,104,.14)',

                    fill:true,

                    tension:.35,

                    pointRadius:3,

                    pointHoverRadius:6,

                    pointBackgroundColor:
                        '#4E271E'
                }
            ]
        },

        options:commonOptions
    }
);


/* =========================================
   SYRIA MAP
========================================= */

/*
 * لا نعتمد على تقسيم المحافظات كمساحات.
 * الخريطة كاملة، ولكل محافظة نقطة صغيرة فقط.
 */

const governorateCenters = {
    "حلب":{
        x:234.64,
        y:162.06,
        labelX:234.64,
        labelY:144.06
    },
    "إدلب":{
        x:177.65,
        y:192.98,
        labelX:175.65,
        labelY:174.98
    },
    "اللاذقية":{
        x:105.55,
        y:238.41,
        labelX:95.55,
        labelY:223.41
    },
    "طرطوس":{
        x:100.55,
        y:310.82,
        labelX:104.55,
        labelY:333.82
    },
    "حماة":{
        x:191.76,
        y:283.95,
        labelX:191.76,
        labelY:265.95
    },
    "حمص":{
        x:186.74,
        y:329.44,
        labelX:186.74,
        labelY:351.44
    },
    "الرقة":{
        x:448.03,
        y:190.45,
        labelX:448.03,
        labelY:172.45
    },
    "الحسكة":{
        x:646.18,
        y:127.85,
        labelX:646.18,
        labelY:109.85
    },
    "دير الزور":{
        x:577.06,
        y:260.71,
        labelX:577.06,
        labelY:282.71
    },
    "ريف دمشق":{
        x:190.87,
        y:452.72,
        labelX:238.87,
        labelY:450.72
    },
    "دمشق":{
        x:136.95,
        y:468.23,
        labelX:102.95,
        labelY:486.23
    },
    "القنيطرة":{
        x:85.48,
        y:512.41,
        labelX:58.48,
        labelY:504.41
    },
    "درعا":{
        x:117.08,
        y:570.15,
        labelX:113.08,
        labelY:595.15
    },
    "السويداء":{
        x:170.32,
        y:559.9,
        labelX:200.32,
        labelY:579.9
    },
};

const governorateAliases = {

    'دمشق':[
        'دمشق',
        'damascus'
    ],

    'ريف دمشق':[
        'ريف دمشق',
        'ريفدمشق',
        'rural damascus',
        'rif dimashq',
        'rif damascus'
    ],

    'حلب':[
        'حلب',
        'aleppo'
    ],

    'حمص':[
        'حمص',
        'homs',
        'hims'
    ],

    'حماة':[
        'حماة',
        'حماه',
        'hama',
        'hamah'
    ],

    'إدلب':[
        'إدلب',
        'ادلب',
        'idlib'
    ],

    'اللاذقية':[
        'اللاذقية',
        'اللاذقيه',
        'latakia',
        'lattakia'
    ],

    'طرطوس':[
        'طرطوس',
        'tartus'
    ],

    'الرقة':[
        'الرقة',
        'الرقه',
        'raqqa',
        'raqqah'
    ],

    'الحسكة':[
        'الحسكة',
        'الحسكه',
        'hasaka',
        'hasakah'
    ],

    'دير الزور':[
        'دير الزور',
        'ديرالزور',
        'deir ez zor',
        'deir ezzor',
        'dayr az zawr'
    ],

    'القنيطرة':[
        'القنيطرة',
        'القنيطره',
        'quneitra'
    ],

    'درعا':[
        'درعا',
        'daraa',
        'dara'
    ],

    'السويداء':[
        'السويداء',
        'sweida',
        'suwayda'
    ]
};


function normalizeGovernorateName(
    value
){
    return String(
        value || ''
    )
        .toLowerCase()

        .replace(
            /[أإآ]/g,
            'ا'
        )

        .replace(
            /ة/g,
            'ه'
        )

        .replace(
            /[\s\-_'"`’().]/g,
            ''
        );
}


function governorateData(
    governorateName
){

    const aliases =
        governorateAliases[
            governorateName
        ]
        || [
            governorateName
        ];

    const normalizedAliases =
        aliases.map(
            normalizeGovernorateName
        );

    const found =
        governorateStats.find(
            function(row){

                return (
                    normalizedAliases.includes(
                        normalizeGovernorateName(
                            row.name_ar
                        )
                    )
                    ||
                    normalizedAliases.includes(
                        normalizeGovernorateName(
                            row.name_en
                        )
                    )
                );
            }
        );

    return (
        found
        || {
            name_ar:
                governorateName,

            total:0,
            males:0,
            females:0
        }
    );
}


function createSvgElement(
    name
){
    return document.createElementNS(
        'http://www.w3.org/2000/svg',
        name
    );
}


function renderGovernoratePoints(){

    const pointsContainer =
        document.getElementById(
            'governoratePoints'
        );

    const mapStage =
        document.getElementById(
            'syriaMapStage'
        );

    const tooltip =
        document.getElementById(
            'syriaMapTooltip'
        );

    if (
        !pointsContainer
        || !mapStage
        || !tooltip
    ) {
        return;
    }


    Object
        .entries(
            governorateCenters
        )
        .forEach(
            function(
                [
                    name,
                    center
                ]
            ){

                const stats =
                    governorateData(
                        name
                    );


                const group =
                    createSvgElement(
                        'g'
                    );

                group.setAttribute(
                    'class',
                    'gov-point'
                );


                const circle =
                    createSvgElement(
                        'circle'
                    );

                circle.setAttribute(
                    'cx',
                    center.x
                );

                circle.setAttribute(
                    'cy',
                    center.y
                );

                circle.setAttribute(
                    'r',
                    '5.5'
                );


                const text =
                    createSvgElement(
                        'text'
                    );

                text.setAttribute(
                    'x',
                    center.labelX
                );

                text.setAttribute(
                    'y',
                    center.labelY
                );

                text.setAttribute(
                    'text-anchor',
                    'middle'
                );

                text.textContent =
                    name;


                function showTooltip(
                    event
                ){

                    tooltip.innerHTML =
                        '<strong>'
                        + name
                        + '</strong>'
                        + 'إجمالي الخيول: <b>'
                        + (
                            +stats.total
                            || 0
                        )
                        + '</b><br>'
                        + 'حصان: <b>'
                        + (
                            +stats.males
                            || 0
                        )
                        + '</b><br>'
                        + 'فرس: <b>'
                        + (
                            +stats.females
                            || 0
                        )
                        + '</b>';


                    tooltip.style.display =
                        'block';


                    const rect =
                        mapStage
                            .getBoundingClientRect();


                    let left =
                        event.clientX
                        - rect.left
                        + 14;

                    let top =
                        event.clientY
                        - rect.top
                        - 20;


                    left =
                        Math.min(
                            left,
                            rect.width
                            - 205
                        );

                    left =
                        Math.max(
                            8,
                            left
                        );

                    top =
                        Math.max(
                            8,
                            top
                        );


                    tooltip.style.left =
                        left + 'px';

                    tooltip.style.top =
                        top + 'px';
                }


                group.addEventListener(
                    'mouseenter',
                    function(event){

                        circle.setAttribute(
                            'r',
                            '8.5'
                        );

                        showTooltip(
                            event
                        );
                    }
                );


                group.addEventListener(
                    'mousemove',
                    showTooltip
                );


                group.addEventListener(
                    'mouseleave',
                    function(){

                        circle.setAttribute(
                            'r',
                            '5.5'
                        );

                        tooltip.style.display =
                            'none';
                    }
                );


                group.appendChild(
                    circle
                );

                group.appendChild(
                    text
                );

                pointsContainer.appendChild(
                    group
                );
            }
        );
}


renderGovernoratePoints();


/* =========================================
   DEPARTMENT CHARTS
========================================= */

makeChart(
    'samplesChart',
    {
        type:'bar',

        data:{
            labels:[
                'إجمالي العينات',
                'مطابقة',
                'مستبعدة',
                'قيد الاختبار'
            ],

            datasets:[
                {
                    label:'عدد العينات',

                    data:[
                        pageData[9],
                        pageData[10],
                        pageData[11],
                        pageData[12]
                    ],

                    backgroundColor:[
                        '#4E271E',
                        '#79503F',
                        '#B18468',
                        '#DCC3AA'
                    ],

                    borderRadius:7,

                    borderSkipped:false
                }
            ]
        },

        options:commonOptions
    }
);


makeChart(
    'registrationChart',
    {
        type:'bar',

        data:{
            labels:[
                'المالكين',
                'المولدين'
            ],

            datasets:[
                {
                    label:'العدد',

                    data:[
                        pageData[13],
                        pageData[14]
                    ],

                    backgroundColor:[
                        '#4E271E',
                        '#B18468'
                    ],

                    borderRadius:8,

                    borderSkipped:false
                }
            ]
        },

        options:commonOptions
    }
);


makeChart(
    'eventsChart',
    {
        type:'line',

        data:{
            labels:monthLabels,

            datasets:[
                {
                    label:'عدد الفعاليات',

                    data:
                        pageData[15],

                    borderColor:'#4E271E',

                    backgroundColor:
                        'rgba(177,132,104,.15)',

                    fill:true,

                    tension:.35,

                    pointRadius:4
                }
            ]
        },

        options:commonOptions
    }
);


makeChart(
    'importExportChart',
    {
        type:'bar',

        data:{
            labels:monthLabels,

            datasets:[
                {
                    label:'استيراد',

                    data:
                        pageData[16],

                    backgroundColor:
                        '#4E271E',

                    borderRadius:5,

                    borderSkipped:false
                },

                {
                    label:'تصدير',

                    data:
                        pageData[17],

                    backgroundColor:
                        '#B18468',

                    borderRadius:5,

                    borderSkipped:false
                }
            ]
        },

        options:commonOptions
    }
);


makeChart(
    'pedigreeChart',
    {
        type:'line',

        data:{
            labels:monthLabels,

            datasets:[
                {
                    label:
                        'الخيول المعتمدة',

                    data:
                        pageData[18],

                    borderColor:
                        '#4E271E',

                    backgroundColor:
                        'rgba(177,132,104,.14)',

                    fill:true,

                    tension:.35,

                    pointRadius:4
                }
            ]
        },

        options:commonOptions
    }
);


makeChart(
    'adminMonthlyChart',
    {
        type:'line',

        data:{
            labels:
                monthLabels,

            datasets:[
                {
                    label:
                        'خيول جديدة',

                    data:
                        pageData[19],

                    borderColor:
                        '#4E271E',

                    backgroundColor:
                        '#4E271E',

                    tension:.35
                },

                {
                    label:
                        'عينات جديدة',

                    data:
                        pageData[20],

                    borderColor:
                        '#79503F',

                    backgroundColor:
                        '#79503F',

                    tension:.35
                },

                {
                    label:
                        'مالكين جدد',

                    data:
                        pageData[21],

                    borderColor:
                        '#956C56',

                    backgroundColor:
                        '#956C56',

                    tension:.35
                },

                {
                    label:
                        'مولدين جدد',

                    data:
                        pageData[22],

                    borderColor:
                        '#B18468',

                    backgroundColor:
                        '#B18468',

                    tension:.35
                },

                {
                    label:
                        'فعاليات',

                    data:
                        pageData[23],

                    borderColor:
                        '#C8A486',

                    backgroundColor:
                        '#C8A486',

                    tension:.35
                },

                {
                    label:
                        'استيراد وتصدير',

                    data:
                        pageData[24],

                    borderColor:
                        '#A87558',

                    backgroundColor:
                        '#A87558',

                    tension:.35
                },

                {
                    label:
                        'كتب أنساب',
                    data:
                        pageData[25],
                    borderColor:
                        '#6B3A2B',
                    backgroundColor:
                        '#6B3A2B',
                    tension:.35
                }
            ]
        },

       options:commonOptions
    }
)


document.getElementById("year")?.addEventListener("change", function(){ this.form.submit(); });
