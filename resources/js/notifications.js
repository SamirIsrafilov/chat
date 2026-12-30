// Zəng: canlı bildirişlər, sayğac və açılan siyahı

const bell = document.getElementById('bell');

if (bell) startBell(bell);

function startBell(bell) {
    const { listUrl, readUrl, roomsUrl } = bell.dataset;
    const badge = document.getElementById('bell-count');
    const list = document.getElementById('bell-list');
    const headers = { 'X-Requested-With': 'XMLHttpRequest' };
    let count = Number(bell.dataset.count);

    setCount(count);

    function setCount(value) {
        count = value;
        badge.textContent = count > 99 ? '99+' : count;
        badge.classList.toggle('d-none', !count);
    }

    // Siyahı açılanda yüklənir, sonra hamısı oxunmuş sayılır
    bell.addEventListener('show.bs.dropdown', async () => {
        document.querySelectorAll('.bell-toast').forEach((el) => el.remove()); // siyahının üstünü örtməsin
        try {
            const res = await fetch(listUrl, { headers });
            if (!res.ok) throw new Error(res.status);
            list.innerHTML = await res.text(); // Blade-dən gəlir, mətn artıq escape olunub

            if (!count) return;
            const body = new FormData();
            body.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            const done = await fetch(readUrl, { method: 'POST', body, headers });
            if (done.ok) setCount(0);
        } catch {
            list.textContent = 'Bildirişlər yüklənmədi, səhifəni yeniləyin.';
        }
    });

    // Sağ yuxarıda qısa mesaj, 8 saniyədən sonra bağlanır
    function toast(text) {
        const el = document.createElement('div');
        el.className = 'bell-toast panel shadow-sm p-3 mb-2';
        el.setAttribute('role', 'status');
        el.append(text); // mətn kimi əlavə olunur, HTML kimi yox

        const link = document.createElement('a');
        link.href = roomsUrl;
        link.textContent = 'Otaqlara bax';
        link.className = 'd-block small mt-1';
        el.append(link);

        document.querySelector('.flash-area').append(el);
        setTimeout(() => el.remove(), 8000);
    }

    window.Echo?.private(`App.Models.User.${document.body.dataset.userId}`)
        .notification((notification) => {
            setCount(count + 1);
            toast(notification.text);
        });
}