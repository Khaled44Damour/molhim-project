const pullCord = document.getElementById('pullCord');
const body = document.body;

let isLightOn = false;

// عند النقر أو السحب على الخيط
pullCord.addEventListener('mousedown', () => {
    // إضافة كلاس حركة الشد للأسفل
    pullCord.classList.add('pulling');
});

pullCord.addEventListener('mouseup', () => {
    // إزالة كلاس الشد وإرجاع الخيط لمكانه
    pullCord.classList.remove('pulling');
    
    // تبديل حالة الإضاءة وتشغيل/إطفاء المصباح
    isLightOn = !isLightOn;

    if (isLightOn) {
        body.classList.add('light-on');
    } else {
        body.classList.remove('light-on');
    }
});