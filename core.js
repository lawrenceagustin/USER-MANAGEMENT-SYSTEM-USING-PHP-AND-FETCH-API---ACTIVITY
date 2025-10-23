async function apiPost(action, payload = {}) {
    payload.action = action;
    try {
        const res = await fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        return { ok: res.ok, status: res.status, data: json };
    } catch (err) {
        return { ok: false, status: 0, data: { error: err.message } };
    }
}

function swSuccess(title, text) {
    if (window.Swal) Swal.fire({ icon: 'success', title, text });
    else alert(title + '\n' + text);
}
function swError(title, text) {
    if (window.Swal) Swal.fire({ icon: 'error', title, text });
    else alert(title + '\n' + text);
}
