// assets/js/script.js

// 4. TOAST NOTIFICATION (Pesan Sukses/Error)
function showToast(type, msg) {
    const wrap = document.getElementById('toast-wrap');
    if(!wrap) return;
    const t = document.createElement('div');
    t.className = 'toast ' + type;
    t.style.display = 'flex';
    t.style.justifyContent = 'space-between';
    t.style.alignItems = 'center';
    t.innerHTML = `<span style="margin-right:15px;">${msg}</span><button class="toast-dismiss" onclick="this.parentElement.remove()" style="background:transparent; border:1px solid #000; padding:2px 6px; border-radius:4px; font-weight:bold; cursor:pointer; font-family:inherit;">X</button>`;
    wrap.appendChild(t);
    setTimeout(() => t.remove(), 4500);
}