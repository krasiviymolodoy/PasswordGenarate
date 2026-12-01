// показываем значение ползунка рядом с ним
const slider = document.getElementById('length');
const lengthValue = document.getElementById('length-value');

slider.addEventListener('input', function () {
    lengthValue.textContent = slider.value;
});

// всплывающее уведомление
const toast = document.getElementById('toast');
let timer;

function showToast(text) {
    toast.textContent = text;
    toast.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(function () {
        toast.classList.remove('show');
    }, 2000);
}

// запасное копирование через скрытое поле (работает на обычном http)
function oldCopy(text) {
    const area = document.createElement('textarea');
    area.value = text;
    document.body.appendChild(area);
    area.select();
    document.execCommand('copy');
    document.body.removeChild(area);
    return Promise.resolve();
}

function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
        return navigator.clipboard.writeText(text).catch(function () {
            return oldCopy(text);
        });
    }
    return oldCopy(text);
}

// кнопка "Скопировать"
const copyBtn = document.getElementById('copy-btn');
if (copyBtn) {
    copyBtn.addEventListener('click', function () {
        const text = document.getElementById('password-text').textContent;
        copyText(text).then(function () {
            showToast('Пароль скопирован ✓');
        });
    });
}

// клик по паролю из истории тоже копирует его
document.querySelectorAll('.history-item').forEach(function (item) {
    item.addEventListener('click', function () {
        copyText(item.dataset.password).then(function () {
            showToast('Скопировано из истории ✓');
        });
    });
});