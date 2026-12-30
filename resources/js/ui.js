// Yalnız görünüş: rejim düyməsi, bildirişlər, otaq axtarışı, mesajların qruplaşdırılması

// ---------- Açıq / qaranlıq rejim ----------

document.getElementById('theme-toggle')?.addEventListener('click', () => {
    const root = document.documentElement;
    const next = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    root.dataset.bsTheme = next;
    try {
        localStorage.setItem('theme', next);
    } catch {
        // yaddaş bağlıdırsa, seçim yalnız bu səhifədə qalır
    }
});

// ---------- Uğur mesajı 5 saniyədən sonra bağlanır ----------

document.querySelectorAll('[data-autoclose]').forEach((el) => setTimeout(() => el.remove(), 5000));

// ---------- Otaq axtarışı ----------

const filter = document.getElementById('room-filter');

filter?.addEventListener('input', () => {
    const text = filter.value.trim().toLocaleLowerCase('az');
    document.querySelectorAll('[data-room-name]').forEach((row) => {
        row.classList.toggle('d-none', !row.dataset.roomName.toLocaleLowerCase('az').includes(text));
    });
});

// ---------- Mesajlar: gün ayırıcıları və qruplaşdırma ----------

const GROUP_SECONDS = 5 * 60; // eyni adamın 5 dəqiqə içindəki mesajları bir qrupdur
const list = document.getElementById('messages');

if (list) startArranging(list);

function startArranging(list) {
    // chat.js mesaj əlavə edəndə, dəyişəndə və ya siləndə siyahını yenidən düzürük
    const observer = new MutationObserver(arrange);
    arrange();

    function arrange() {
        observer.disconnect();

        // düzülüş hündürlüyü dəyişir, ona görə oxunan yeri yadda saxlayırıq
        const atBottom = list.scrollHeight - list.scrollTop - list.clientHeight < 5;
        const messages = [...list.querySelectorAll('[data-message-id]')];
        const anchor = messages.find((m) => m.offsetTop + m.offsetHeight > list.scrollTop);
        const offset = anchor ? anchor.offsetTop - list.scrollTop : 0;

        const keep = new Set();
        let previous = null;

        messages.forEach((m) => {
            const newDay = previous?.dataset.day !== m.dataset.day;

            if (newDay) {
                const before = m.previousElementSibling;
                const sep = before?.classList.contains('day-sep') ? before : createSeparator(m);
                const label = dayLabel(m.dataset.day);
                if (sep.textContent !== label) sep.textContent = label;
                keep.add(sep);
            }

            m.classList.toggle('is-grouped', !newDay
                && previous.dataset.authorId === m.dataset.authorId
                && m.dataset.time - previous.dataset.time < GROUP_SECONDS);
            previous = m;
        });

        list.querySelectorAll('.day-sep').forEach((sep) => keep.has(sep) || sep.remove());

        if (atBottom) list.scrollTop = list.scrollHeight;
        else if (anchor) list.scrollTop = anchor.offsetTop - offset;

        observer.observe(list, { childList: true });
    }
}

function createSeparator(message) {
    const sep = document.createElement('div');
    sep.className = 'day-sep';
    message.before(sep);
    return sep;
}

function dayLabel(day) {
    const local = (date) => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');

    const yesterday = new Date();
    yesterday.setDate(yesterday.getDate() - 1);

    if (day === local(new Date())) return 'Bu gün';
    if (day === local(yesterday)) return 'Dünən';
    return day.split('-').reverse().join('.');
}