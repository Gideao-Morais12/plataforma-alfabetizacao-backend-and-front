// resources/js/monitor.js

/* ── Indicador WebSocket ── */
function setWsStatus(status) {
    const indicator = document.getElementById('wsIndicator');
    const label     = document.getElementById('wsLabel');
    if (!indicator || !label) return;

    indicator.className = 'ws-indicator ' + status;
    const labels = { connected: 'Tempo real', error: 'Sem ligação', '': 'A ligar…' };
    label.textContent = labels[status] ?? 'A ligar…';
}

/* ── Actualiza card sem reload ── */
function updateCard(data) {
    const card = document.querySelector(`.monitor-card[data-aluno-id="${data.aluno_id}"]`);
    if (!card) return;

    const limite   = data.limite_minutos ?? parseInt(card.dataset.limite, 10);
    const usado    = data.minutos_usados;
    const restante = Math.max(limite - usado, 0);
    const pct      = Math.min((usado / Math.max(limite, 1)) * 100, 100).toFixed(0);

    if (data.limite_minutos) card.dataset.limite = limite;

    let badgeText, badgeClass, barColor, statClass;
    if (pct >= 100) {
        badgeText = 'Esgotado'; badgeClass = 'badge-danger';
        barColor  = 'linear-gradient(90deg,var(--rose),#f9a8d4)'; statClass = 'rose';
    } else if (pct >= 70) {
        badgeText = 'Atenção'; badgeClass = 'badge-warn';
        barColor  = 'linear-gradient(90deg,var(--amber),#fde68a)'; statClass = 'amber';
    } else {
        badgeText = 'Normal'; badgeClass = 'badge-ok';
        barColor  = 'linear-gradient(90deg,var(--green),#6ee7b7)'; statClass = 'green';
    }

    card.querySelector('[data-badge]').className     = `mc-badge ${badgeClass}`;
    card.querySelector('[data-badge]').textContent   = badgeText;

    const elUsado = card.querySelector('[data-stat-usado]');
    elUsado.className = `mc-stat-value ${statClass}`;
    elUsado.innerHTML = `${usado}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;

    if (data.limite_minutos) {
        card.querySelector('[data-stat-limite]').innerHTML =
            `${limite}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;
        card.querySelector('[data-input-limite]').value = limite;
    }

    const elRest = card.querySelector('[data-stat-restante]');
    elRest.className = `mc-stat-value ${restante === 0 ? 'rose' : 'green'}`;
    elRest.innerHTML = `${restante}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;

    card.querySelector('[data-prog-bar]').style.width      = `${pct}%`;
    card.querySelector('[data-prog-bar]').style.background = barColor;
    card.querySelector('[data-prog-pct]').textContent      = `${pct}%`;

    card.classList.remove('rt-updated');
    void card.offsetWidth;
    card.classList.add('rt-updated');
}

/* ── Boot Echo (já existe no window porque bootstrap.js correu antes) ── */
function bootEcho() {
    if (!window.Echo) {
        console.error('[Reverb] window.Echo não disponível.');
        setWsStatus('error');
        return;
    }

    const responsavelId = document.body.dataset.responsavelId;
    if (!responsavelId) {
        console.error('[Reverb] data-responsavel-id não encontrado no <body>.');
        return;
    }

    const conn = window.Echo.connector.pusher.connection;
    conn.bind('connected',    () => setWsStatus('connected'));
    conn.bind('disconnected', () => setWsStatus('error'));
    conn.bind('failed',       () => setWsStatus('error'));
    if (conn.state === 'connected') setWsStatus('connected');

    window.Echo.private(`responsavel.${responsavelId}`)
        .listen('.SessaoAtualizada', updateCard)
        .error(err => {
            console.error('[Reverb] Canal privado:', err);
            setWsStatus('error');
        });
}

document.addEventListener('DOMContentLoaded', bootEcho);