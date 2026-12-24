// Small extras. Every page also works without this file.

// Buttons that open and close the side menu or the order on a phone.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle]');
    if (button) document.body.classList.toggle(button.dataset.toggle);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') document.body.classList.remove('nav-open', 'ticket-open');
});

// Ask before deleting.
const dialog = document.querySelector('dialog.confirm');
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;
    event.preventDefault();
    dialog.querySelector('p').textContent = form.dataset.confirm;
    dialog.returnValue = '';
    dialog.showModal();
    dialog.onclose = () => {
        if (dialog.returnValue === 'yes') {
            form.dataset.confirmed = '1';
            form.submit();
        }
    };
});

// Swap in new content only when it changed, and keep the keyboard focus in place.
function replaceContent(box, html) {
    if (box.dataset.last === html) return;
    box.dataset.last = html;
    const focused = box.contains(document.activeElement) ? document.activeElement.id : '';
    box.innerHTML = html;
    if (focused) document.getElementById(focused)?.focus();
}

// Parts of a page that keep themselves up to date.
let changes = 0;
document.querySelectorAll('[data-poll]').forEach((box) => {
    setInterval(async () => {
        if (document.hidden) return;
        const before = changes;
        try {
            const response = await fetch(box.dataset.poll);
            if (response.redirected) return location.reload();
            const html = await response.text();
            if (response.ok && before === changes) replaceContent(box, html);
        } catch { /* offline: try again next time */ }
    }, box.dataset.every * 1000);
});

// Adding and removing dishes without reloading the page. One change at a time, in order.
const ticket = document.getElementById('ticket');
let queue = Promise.resolve();
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!ticket || !form.matches('[data-order]')) return;
    event.preventDefault();
    const data = new FormData(form, event.submitter);
    const card = form.querySelector('.dish');
    if (card) {
        card.classList.remove('added');
        void card.offsetWidth;
        card.classList.add('added');
    }
    changes++;
    queue = queue.then(async () => {
        try {
            const response = await fetch(form.getAttribute('action'), { method: 'POST', body: data, headers: { 'X-Requested-With': 'fetch' } });
            if (response.redirected || !response.ok) return location.reload();
            replaceContent(ticket, await response.text());
            changes++;
        } catch {
            alert('No connection. The last change was not saved.');
        }
    });
});

// Search and category tabs above the dishes.
document.querySelectorAll('[data-filter]').forEach((area) => {
    const search = area.querySelector('input[type=search]');
    const tabs = [...area.querySelectorAll('.tabs button')];
    const dishes = [...area.querySelectorAll('.dishes > *')];
    const update = () => {
        const words = search.value.trim().toLowerCase();
        const category = tabs.find((tab) => tab.getAttribute('aria-pressed') === 'true').dataset.category;
        let shown = 0;
        dishes.forEach((dish) => {
            const match = dish.dataset.name.toLowerCase().includes(words) && (!category || dish.dataset.category === category);
            dish.hidden = !match;
            if (match) shown++;
        });
        area.querySelector('[data-none]').hidden = shown > 0;
    };
    search.addEventListener('input', update);
    tabs.forEach((tab) => tab.addEventListener('click', () => {
        tabs.forEach((other) => other.setAttribute('aria-pressed', String(other === tab)));
        update();
    }));
});
