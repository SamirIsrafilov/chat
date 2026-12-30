// Oxunmamış mesaj sayğacı: sol panel, üst panel və brauzer tabının adı

const { userId, sidebarUrl } = document.body.dataset;

if (userId) startUnread();

function startUnread() {
    const box = document.getElementById('messages');
    const total = document.getElementById('unread-total');
    const title = document.title;
    const headers = { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' };

    let timer = null;
    let lastRead = 0;
    let turn = 0;

    // Bir anda gələn bir neçə siqnal bir sorğuya birləşir
    function sync() {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            try {
                await markRead();
                await refresh();
            } catch {
                // əlaqə yoxdursa, növbəti siqnalda yenidən cəhd olunacaq
            }
        }, 300);
    }

    // Yalnız tab görünəndə oxunmuş sayılır
    async function markRead() {
        if (box?.dataset.live !== '1' || document.visibilityState !== 'visible') return;

        const ids = [...box.querySelectorAll('[data-message-id]')].map((el) => Number(el.dataset.messageId));
        const last = Math.max(0, ...ids);
        if (last <= lastRead) return;

        const body = new FormData();
        body.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        body.append('message_id', last);

        const res = await fetch(box.dataset.readUrl, { method: 'POST', body, headers });
        if (res.ok) lastRead = last;
    }

    // Sol paneli serverdən yeniləyir: saylar həmişə bazadakı ilə eyni olur
    async function refresh() {
        const mine = ++turn;
        const res = await fetch(`${sidebarUrl}?active=${box?.dataset.roomId ?? 0}`, { headers });
        if (!res.ok) return;

        const tpl = document.createElement('template');
        tpl.innerHTML = (await res.text()).trim();
        if (mine !== turn) return; // daha yeni sorğu gedib

        const fresh = tpl.content.firstElementChild;
        const rail = document.querySelector('.rail');

        if (rail) {
            const focused = rail.contains(document.activeElement) ? document.activeElement.getAttribute('href') : null;
            rail.innerHTML = fresh.innerHTML;
            if (focused) rail.querySelector(`a[href="${focused}"]`)?.focus();
        }

        showCounts(fresh);
    }

    function showCounts(fresh) {
        const count = Number(fresh.dataset.total);
        paint(total, count);
        document.title = count ? `(${count}) ${title}` : title;

        // Otaqlar səhifəsindəki siyahılar
        document.querySelectorAll('[data-unread-for]').forEach((el) => {
            const link = fresh.querySelector(`[data-rail-room="${el.dataset.unreadFor}"]`);
            paint(el, Number(link?.dataset.unread ?? 0));
        });
    }

    function paint(el, count) {
        el.textContent = count > 99 ? '99+' : count;
        el.classList.toggle('d-none', !count);
    }

    // ---------- Nə vaxt yenilənir ----------

    sync(); // səhifə açılanda

    document.addEventListener('visibilitychange', () => document.visibilityState === 'visible' && sync());

    // chat.js yeni mesajı ekrana yazanda
    if (box) new MutationObserver(sync).observe(box, { childList: true });

    if (!window.Echo) return;

    // başqa otaqda mesaj gələndə, otağa əlavə olunanda və ya çıxarılanda
    window.Echo.private(`App.Models.User.${userId}`).listen('RoomActivity', sync);
    window.Echo.connector.pusher.connection.bind('connected', sync);
}