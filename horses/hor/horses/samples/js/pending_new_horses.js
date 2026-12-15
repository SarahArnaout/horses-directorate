window.HORSE_APP = {
            baseUrl: document.currentScript.dataset.baseUrl
        };

        const pendingEnglishName=document.getElementById('pendingEnglishName');
        const pendingEnglishWarning=document.getElementById('pendingEnglishWarning');
        function updatePendingEnglishWarning(){
            if(!pendingEnglishName || !pendingEnglishWarning) return;
            const len=pendingEnglishName.value.length;
            pendingEnglishWarning.textContent=len>17 ? `تنبيه: الاسم تجاوز 17 محرفاً (${len}).` : '';
            pendingEnglishWarning.style.color=len>17 ? '#88434c' : '';
            pendingEnglishWarning.style.fontWeight=len>17 ? '700' : '';
        }
        pendingEnglishName?.addEventListener('input',updatePendingEnglishWarning);
        updatePendingEnglishWarning();
