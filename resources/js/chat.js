const box = document.getElementById('messages');

if (box) startChat(box);

function startChat(box) {
    const { roomId, messagesUrl, leaveUrl } = box.dataset;
    const live = box.dataset.live === '1'; // köhnə tarixçə səhifəsində 0-dır
    const composer = document.getElementById('composer');
    const input = document.getElementById('body');
    const jump = document.getElementById('jump');
    const alertBox = document.getElementById('chat-error');
    const onlineCount = document.getElementById('online-count');
    const typingBox = document.getElementById('typing');
    const me = Number(box.dataset.userId);

    const deleted = new Set();
    const online = new Map(); // istifadəçi ID -> ad
    const typing = new Map(); // istifadəçi ID -> taymer
    let lastTypingSent = 0;

    // ---------- Köməkçilər ----------

    const toElement = (html) => {
        const tpl = document.createElement('template');
        tpl.innerHTML = html.trim();
        return tpl.content.firstElementChild;
    };
    const idOf = (el) => Number(el.dataset.messageId);
    const nearBottom = () => box.scrollHeight - box.scrollTop - box.clientHeight < 120;
    const toBottom = () => {
        box.scrollTop = box.scrollHeight;
        jump.classList.add('d-none');
    };
    const showError = (text) => {
        alertBox.textContent = text;
        alertBox.classList.toggle('d-none', !text);
    };

    const headers = () => {
        const h = { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' };
        const socketId = window.Echo?.socketId();
        if (socketId) h['X-Socket-ID'] = socketId; // toOthers() bununla göndərəni tanıyır
        return h;
    };

    // ---------- Ekrana yazmaq / silmək ----------

    function put(el, forceScroll = false) {
        const id = idOf(el);
        if (deleted.has(id)) return;

        const old = document.getElementById(el.id);
        if (old) {
            old.replaceWith(el);
            return;
        }

        const stick = forceScroll || nearBottom();
        document.getElementById('empty')?.remove();

        // cavablar qarışıq ardıcıllıqla gələ bilər: ID-yə görə yerinə qoyuruq
        const next = [...box.querySelectorAll('[data-message-id]')].find((n) => idOf(n) > id);
        if (next) next.before(el);
        else box.append(el);

        if (stick) toBottom();
        else jump.classList.remove('d-none');
    }

    function drop(id) {
        deleted.add(id);
        document.getElementById(`message-${id}`)?.remove();
    }

    // ---------- Onlayn və "yazır..." ----------

    function renderOnline() {
        // birbaşa söhbətdə say yox, qarşı tərəfin onlayn olması maraqlıdır
        if (box.dataset.direct === '1') onlineCount.textContent = online.size > 1 ? '● onlayn' : '';
        else onlineCount.textContent = online.size ? `● ${online.size} onlayn` : '';

        document.querySelectorAll('[data-member-id]').forEach((li) => {
            const isOnline = online.has(Number(li.dataset.memberId));
            li.querySelector('.online-label').classList.toggle('d-none', !isOnline);
        });
    }

    function setTyping(id, active) {
        clearTimeout(typing.get(id));
        typing.delete(id);
        // "dayandı" siqnalı gəlməsə belə 3.5 saniyədən sonra özü silinir
        if (active) typing.set(id, setTimeout(() => setTyping(id, false), 3500));

        // ad brauzerdən gələn mesajdan yox, serverin təsdiqlədiyi siyahıdan götürülür
        const names = [...typing.keys()].map((key) => online.get(key)).filter(Boolean);
        if (!names.length) typingBox.textContent = '';
        else if (names.length > 2) typingBox.textContent = `${names.length} nəfər yazır...`;
        else typingBox.textContent = `${names.join(' və ')} yazır...`;
    }

    function goOffline(id) {
        online.delete(id);
        setTyping(id, false);
        renderOnline();
    }

    // ---------- Server ----------

    // Event yalnız ID gətirir, mesajın özünü server icazəni yoxlayıb verir
    async function refresh(id) {
        const res = await fetch(`${messagesUrl}/${id}`, { headers: headers() });
        if (res.status === 403) return location.assign(leaveUrl); // otaqdan çıxarılıb
        if (!res.ok) return;

        const el = toElement(await res.text());
        put(el);
        setTyping(Number(el.dataset.authorId), false); // mesaj gəldi, artıq yazmır
    }

    // Uğurlu olsa HTML, xəta olsa null qaytarır
    async function post(form) {
        showError('');
        try {
            const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: headers() });
            if (res.ok) return await res.text();

            const data = await res.json().catch(() => ({}));
            const known = {
                403: 'Bu əməliyyata icazəniz yoxdur.',
                419: 'Sessiya bitib, səhifəni yeniləyin.',
                429: 'Çox tez-tez yazırsınız, bir az gözləyin.',
            };
            showError(Object.values(data.errors ?? {})[0]?.[0] ?? known[res.status] ?? 'Xəta baş verdi, yenidən cəhd edin.');
        } catch {
            showError('Serverlə əlaqə yoxdur.');
        }
        return null;
    }

    async function loadPage(url) {
        const res = await fetch(url);
        return new DOMParser().parseFromString(await res.text(), 'text/html');
    }

    // ---------- Formalar ----------

    composer.addEventListener('submit', async (e) => {
        if (!live) return; // tarixçə səhifəsində adi form kimi göndərilir
        e.preventDefault();

        const text = input.value;
        if (!text.trim()) return;

        const request = post(composer); // FormData burada oxunur, sonra sahəni boşaldırıq
        input.value = '';
        lastTypingSent = 0;

        const html = await request;
        if (html !== null) put(toElement(html), true);
        else if (!input.value) input.value = text; // alınmadısa mətn itməsin
    });

    box.addEventListener('submit', async (e) => {
        if (e.defaultPrevented) return; // confirm() ləğv edilib
        e.preventDefault();

        const form = e.target;
        const id = idOf(form.closest('[data-message-id]'));
        const isDelete = form.elements._method.value === 'DELETE';

        const html = await post(form);
        if (html === null) return;
        if (isDelete) drop(id);
        else put(toElement(html));
    });

    // ---------- Köhnə mesajlar ----------

    box.addEventListener('click', async (e) => {
        const link = e.target.closest('#older a');
        if (!link) return;
        e.preventDefault();

        const page = await loadPage(link.href);
        const older = document.getElementById('older');
        const height = box.scrollHeight;
        const top = box.scrollTop;

        older.after(...page.querySelectorAll('#messages [data-message-id]'));
        const nextLink = page.getElementById('older');
        if (nextLink) older.replaceWith(nextLink);
        else older.remove();

        box.scrollTop = top + (box.scrollHeight - height); // oxunan yer tərpənməsin
    });

    jump.addEventListener('click', toBottom);
    box.addEventListener('scroll', () => nearBottom() && jump.classList.add('d-none'));

    // ---------- Real-time ----------

    if (!window.Echo) return;

    const channel = window.Echo.join(`room.${roomId}`)
        .here((users) => {
            online.clear();
            users.forEach((u) => online.set(u.id, u.name));
            renderOnline();
        })
        .joining((u) => {
            online.set(u.id, u.name);
            renderOnline();
        })
        .leaving((u) => goOffline(u.id))
        .listen('MessageSent', ({ id }) => live && refresh(id))
        .listen('MessageUpdated', ({ id }) => document.getElementById(`message-${id}`) && refresh(id))
        .listen('MessageDeleted', ({ id }) => drop(id))
        .listen('MemberRemoved', ({ id }) => {
            if (id === me) return location.assign(leaveUrl); // məni çıxarıblar
            goOffline(id);
            document.querySelector(`[data-member-id="${id}"]`)?.remove();
        })
        .listenForWhisper('typing', ({ id, active }) => id !== me && setTyping(id, active))
        .error(() => showError('Canlı bağlantı qurulmadı, yeni mesajlar üçün səhifəni yeniləyin.'));

    // Hər düymədə yox, ən çox 2 saniyədə bir siqnal göndəririk
    input.addEventListener('input', () => {
        const active = input.value.trim() !== '';
        if (!online.has(me)) return; // hələ kanala qoşulmayıb
        if (active && Date.now() - lastTypingSent < 2000) return;

        lastTypingSent = active ? Date.now() : 0;
        channel.whisper('typing', { id: me, active });
    });

    const connection = window.Echo.connector.pusher.connection;

    // Bağlantı kəsiləndə köhnə onlayn siyahısı qalmasın (qoşulanda here() yenidən doldurur)
    connection.bind('state_change', ({ current }) => {
        if (current === 'connected') return;
        online.clear();
        renderOnline();
    });

    // Bağlantı qırılıb bərpa olunanda aradakı mesajları gətiririk
    let wasConnected = false;
    connection.bind('connected', async () => {
        if (wasConnected && live) {
            const page = await loadPage(location.href);
            page.querySelectorAll('#messages [data-message-id]').forEach((el) => put(el));
        }
        wasConnected = true;
    });
}