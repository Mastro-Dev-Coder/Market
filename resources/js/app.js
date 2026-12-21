const onReady = (fn) => {
    if (document.readyState !== 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
};

const escapeHtml = (value) => {
    const div = document.createElement('div');
    div.textContent = value;
    return div.innerHTML;
};

function showToast(message, type = 'success') {
    if (!message) return;

    let stack = document.getElementById('toast-stack');
    if (!stack) {
        stack = document.createElement('div');
        stack.id = 'toast-stack';
        stack.className = 'pointer-events-none fixed bottom-5 right-5 z-[120] flex w-[calc(100%-2.5rem)] max-w-sm flex-col gap-2';
        document.body.appendChild(stack);
    }

    const item = document.createElement('div');
    item.setAttribute('role', 'status');
    item.className =
        'pointer-events-auto flex translate-y-2 items-start gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-white opacity-0 shadow-soft transition duration-300 ' +
        (type === 'error' ? 'bg-red-600' : 'bg-ink-950');

    const dot = document.createElement('span');
    dot.className = 'mt-1 h-2 w-2 shrink-0 rounded-full ' + (type === 'error' ? 'bg-white' : 'bg-brand-400');

    const text = document.createElement('span');
    text.className = 'flex-1 leading-snug';
    text.textContent = message;

    item.append(dot, text);
    stack.appendChild(item);

    requestAnimationFrame(() => {
        item.classList.remove('translate-y-2', 'opacity-0');
    });

    window.setTimeout(() => {
        item.classList.add('translate-y-2', 'opacity-0');
        window.setTimeout(() => item.remove(), 320);
    }, 3400);
}

window.vicinoToast = showToast;

onReady(() => {
    /* Flash messages */
    document.querySelectorAll('[data-dismiss]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.closest('[data-flash]') || button.parentElement;
            if (target) target.remove();
        });
    });

    document.querySelectorAll('[data-flash]').forEach((flash) => {
        if (flash.dataset.flash === 'alert') return;
        window.setTimeout(() => {
            flash.classList.add('opacity-0', '-translate-y-2');
            window.setTimeout(() => flash.remove(), 300);
        }, 6500);
    });

    /* Dropdown menus */
    const closeDropdowns = () => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
        document.querySelectorAll('[data-dropdown-toggle]').forEach((toggle) => toggle.setAttribute('aria-expanded', 'false'));
    };

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-dropdown-toggle]');
        if (toggle) {
            event.preventDefault();
            const target = document.querySelector(toggle.dataset.dropdownToggle);
            if (!target) return;
            const wasHidden = target.classList.contains('hidden');
            closeDropdowns();
            if (wasHidden) {
                target.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
            return;
        }

        if (!event.target.closest('[data-dropdown-menu]')) {
            closeDropdowns();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDropdowns();
        }
    });

    /* Mobile menu */
    const mobileMenu = document.getElementById('mobile-menu');
    const setMobileMenu = (open) => {
        if (!mobileMenu) return;
        mobileMenu.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
        document.querySelectorAll('[data-mobile-toggle]').forEach((b) => b.setAttribute('aria-expanded', open ? 'true' : 'false'));
    };

    document.querySelectorAll('[data-mobile-toggle]').forEach((button) => {
        button.addEventListener('click', () => setMobileMenu(mobileMenu?.classList.contains('hidden')));
    });
    document.querySelectorAll('[data-mobile-close]').forEach((button) => {
        button.addEventListener('click', () => setMobileMenu(false));
    });

    /* Admin sidebar */
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminOverlay = document.getElementById('admin-overlay');
    const setAdminMenu = (open) => {
        if (!adminSidebar) return;
        adminSidebar.classList.toggle('-translate-x-full', !open);
        adminOverlay?.classList.toggle('hidden', !open);
    };
    document.querySelectorAll('[data-admin-menu]').forEach((button) => {
        button.addEventListener('click', () => setAdminMenu(adminSidebar?.classList.contains('-translate-x-full')));
    });
    document.querySelectorAll('[data-admin-close]').forEach((button) => {
        button.addEventListener('click', () => setAdminMenu(false));
    });
    adminOverlay?.addEventListener('click', () => setAdminMenu(false));

    /* Confirm dialogs */
    document.addEventListener(
        'submit',
        (event) => {
            const form = event.target.closest('form[data-confirm]');
            if (form && !window.confirm(form.dataset.confirm || 'Confermi l\'operazione?')) {
                event.preventDefault();
            }
        },
        true
    );

    /* Auto submit selects */
    document.querySelectorAll('[data-auto-submit]').forEach((field) => {
        field.addEventListener('change', () => field.form?.requestSubmit());
    });

    /* Favorite toggle (AJAX with graceful fallback) */
    document.querySelectorAll('form[data-favorite-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }

                if (!response.ok) throw new Error('Richiesta non riuscita');

                const data = await response.json();

                document
                    .querySelectorAll(`form[data-favorite-form][data-listing-id="${form.dataset.listingId}"] button[type="submit"]`)
                    .forEach((btn) => {
                        btn.classList.toggle('text-brand-500', data.favorited);
                        btn.classList.toggle('text-ink-500', !data.favorited);
                        btn.setAttribute('aria-pressed', data.favorited ? 'true' : 'false');
                        btn.setAttribute('aria-label', data.favorited ? 'Rimuovi dai preferiti' : 'Salva nei preferiti');
                        const svg = btn.querySelector('svg');
                        if (svg) svg.setAttribute('fill', data.favorited ? 'currentColor' : 'none');
                        const label = btn.querySelector('[data-favorite-label]');
                        if (label) label.textContent = data.favorited ? 'Salvato nei preferiti' : 'Salva nei preferiti';
                    });

                showToast(data.message);
            } catch (error) {
                form.submit();
            } finally {
                if (button) button.disabled = false;
            }
        });
    });

    /* Listing gallery */
    const gallery = document.querySelector('[data-gallery]');
    if (gallery) {
        const main = gallery.querySelector('[data-gallery-main]');
        const counter = gallery.querySelector('[data-gallery-counter]');
        const thumbs = Array.from(gallery.querySelectorAll('[data-gallery-thumb]'));
        const prev = gallery.querySelector('[data-gallery-prev]');
        const next = gallery.querySelector('[data-gallery-next]');
        let index = Math.max(
            0,
            thumbs.findIndex((thumb) => thumb.getAttribute('aria-current') === 'true')
        );

        const render = (newIndex) => {
            if (!main || thumbs.length === 0) return;
            index = (newIndex + thumbs.length) % thumbs.length;
            const active = thumbs[index];
            main.src = active.dataset.src || main.src;
            main.alt = active.dataset.alt || main.alt;

            thumbs.forEach((thumb, i) => {
                const isActive = i === index;
                thumb.setAttribute('aria-current', isActive ? 'true' : 'false');
                thumb.classList.toggle('ring-brand-500', isActive);
                thumb.classList.toggle('ring-transparent', !isActive);
                thumb.classList.toggle('opacity-60', !isActive);
            });

            if (counter) counter.textContent = `${index + 1} / ${thumbs.length}`;
        };

        prev?.addEventListener('click', () => render(index - 1));
        next?.addEventListener('click', () => render(index + 1));
        thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => render(i)));

        gallery.addEventListener('keydown', (event) => {
            if (thumbs.length < 2) return;
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                render(index - 1);
            }
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                render(index + 1);
            }
        });
    }

    /* New listing image previews */
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.imagePreview);
        if (!preview) return;
        let objectUrls = [];

        input.addEventListener('change', () => {
            objectUrls.forEach((url) => URL.revokeObjectURL(url));
            objectUrls = [];
            preview.innerHTML = '';

            const files = Array.from(input.files || []).slice(0, 6);
            files.forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                const url = URL.createObjectURL(file);
                objectUrls.push(url);

                const cell = document.createElement('div');
                cell.className = 'relative aspect-[4/3] overflow-hidden rounded-2xl border border-ink-100 bg-ink-50';

                const img = document.createElement('img');
                img.src = url;
                img.alt = file.name;
                img.className = 'h-full w-full object-cover';

                const tag = document.createElement('span');
                tag.className = 'absolute left-2 top-2 rounded-full bg-ink-950/80 px-2 py-0.5 text-[10px] font-bold text-white';
                tag.textContent = 'Nuova';

                cell.append(img, tag);
                preview.appendChild(cell);
            });

            const count = document.querySelector(input.dataset.imageCount);
            if (count) count.textContent = input.files ? String(input.files.length) : '0';

            const name = document.querySelector(input.dataset.fileName);
            if (name) {
                name.textContent = input.files && input.files.length > 0
                    ? `${input.files.length} ${input.files.length === 1 ? 'foto selezionata' : 'foto selezionate'}`
                    : 'Nessun file selezionato';
            }
        });
    });

    /* Avatar preview */
    document.querySelectorAll('[data-avatar-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.avatarPreview);
        const fallback = document.querySelector(input.dataset.avatarFallback);

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;
            const url = URL.createObjectURL(file);
            if (preview) {
                preview.src = url;
                preview.classList.remove('hidden');
            }
            fallback?.classList.add('hidden');
        });
    });

    /* Dynamic city select based on region */
    document.querySelectorAll('[data-region-select]').forEach((regionSelect) => {
        const citySelect = document.querySelector(regionSelect.dataset.cityTarget);
        if (!citySelect) return;

        let cities = {};
        try {
            cities = JSON.parse(citySelect.dataset.cities || '{}');
        } catch (error) {
            cities = {};
        }

        const placeholder = citySelect.dataset.placeholder || 'Scegli la città';
        const allowAll = citySelect.dataset.all === '1';
        const initial = citySelect.dataset.selected || citySelect.value || '';
        const allCities = Object.values(cities)
            .flat()
            .sort((a, b) => a.localeCompare(b, 'it'));

        const fill = (regionName, selected) => {
            citySelect.innerHTML = '';
            const empty = document.createElement('option');
            empty.value = '';
            empty.textContent = placeholder;
            citySelect.appendChild(empty);

            const list = regionName ? cities[regionName] || [] : allowAll ? allCities : [];

            list.forEach((city) => {
                const option = document.createElement('option');
                option.value = city;
                option.textContent = city;
                if (city === selected) option.selected = true;
                citySelect.appendChild(option);
            });

            if (selected && !list.includes(selected)) {
                citySelect.value = '';
            }
        };

        fill(regionSelect.value, initial);
        regionSelect.addEventListener('change', () => fill(regionSelect.value, ''));
    });

    /* Show phone number */
    document.querySelectorAll('[data-phone-reveal]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.dataset.phoneTarget);
            if (target) {
                target.classList.remove('hidden');
                target.classList.add('inline-flex');
                button.classList.add('hidden');
            }
        });
    });

    /* Report dialog */
    document.querySelectorAll('[data-report-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.reportOpen || 'report-dialog');
            if (dialog?.showModal) dialog.showModal();
        });
    });

    document.querySelectorAll('[data-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => button.closest('dialog')?.close());
    });

    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    });

    /* "Regalo" toggle for price */
    document.querySelectorAll('[data-free-toggle]').forEach((checkbox) => {
        const input = document.querySelector(checkbox.dataset.freeToggle);
        if (!input) return;
        input.dataset.originalPlaceholder = input.getAttribute('placeholder') || '0';

        const sync = () => {
            if (checkbox.checked) {
                if (!input.disabled) input.dataset.previousValue = input.value;
                input.value = '';
                input.disabled = true;
                input.placeholder = 'Regalo';
            } else {
                input.disabled = false;
                input.placeholder = input.dataset.originalPlaceholder;
                input.value = input.dataset.previousValue || '';
            }
        };

        sync();
        checkbox.addEventListener('change', sync);
    });

    /* Character counters */
    document.querySelectorAll('[data-counter]').forEach((input) => {
        const target = document.querySelector(input.dataset.counter);
        if (!target) return;
        const update = () => {
            target.textContent = String(input.value.length);
        };
        update();
        input.addEventListener('input', update);
    });

    /* Profile cover color preview */
    document.querySelectorAll('[data-cover-radio]').forEach((radio) => {
        radio.addEventListener('change', () => {
            const preview = document.querySelector('[data-cover-preview]');
            if (preview) preview.style.setProperty('--cover', radio.value);
            document.querySelectorAll('[data-cover-option]').forEach((label) => {
                const isActive = label.querySelector('input')?.checked;
                label.classList.toggle('ring-2', isActive);
                label.classList.toggle('ring-ink-950', isActive);
                label.classList.toggle('ring-offset-2', isActive);
            });
        });
    });

    /* Demo login autofill */
    document.querySelectorAll('[data-fill-email]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.getElementById('login-form');
            if (!form) return;
            const email = form.querySelector('input[name="email"]');
            const password = form.querySelector('input[name="password"]');
            if (email) email.value = button.dataset.fillEmail;
            if (password) password.value = button.dataset.fillPassword || 'password';
            form.querySelector('input[name="email"]')?.focus();
            showToast('Credenziali demo inserite. Premi "Accedi" per entrare.');
        });
    });

    /* Chat scroll + auto-grow textarea */
    const chatScroll = document.querySelector('[data-chat-scroll]');
    if (chatScroll) {
        chatScroll.scrollTop = chatScroll.scrollHeight;
    }

    document.querySelectorAll('[data-autogrow]').forEach((textarea) => {
        const resize = () => {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 160) + 'px';
        };
        resize();
        textarea.addEventListener('input', resize);
        if (textarea.dataset.submitOnEnter !== undefined) {
            textarea.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    textarea.form?.requestSubmit();
                }
            });
        }
    });
});
