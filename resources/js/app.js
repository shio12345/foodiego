const onReady = (callback) => {
    if (document.readyState !== 'loading') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

const closeDrawers = () => {
    document.querySelectorAll('[data-drawer]').forEach((drawer) => {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
    });
    document.querySelectorAll('[data-drawer-backdrop]').forEach((backdrop) => {
        backdrop.hidden = true;
    });
    document.body.classList.remove('drawer-open');
};

const openDrawer = (id) => {
    const drawer = document.getElementById(id);
    if (!drawer) {
        return;
    }

    const backdrop = document.querySelector(`[data-drawer-backdrop="${id}"]`);
    if (backdrop) {
        backdrop.hidden = false;
    }

    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('drawer-open');
};

const initDrawers = () => {
    document.querySelectorAll('[data-drawer-target]').forEach((button) => {
        button.addEventListener('click', () => {
            openDrawer(button.dataset.drawerTarget);
        });
    });

    document.querySelectorAll('[data-drawer-close]').forEach((button) => {
        button.addEventListener('click', closeDrawers);
    });

    document.querySelectorAll('[data-drawer-backdrop]').forEach((backdrop) => {
        backdrop.addEventListener('click', closeDrawers);
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDrawers();
        }
    });
};

const initDetailsMenus = () => {
    document.querySelectorAll('details.account').forEach((details) => {
        document.addEventListener('click', (event) => {
            if (!details.contains(event.target)) {
                details.removeAttribute('open');
            }
        });
    });
};

const initModals = () => {
    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.dataset.modalOpen);
            if (modal) {
                modal.hidden = false;
                const focusTarget = modal.querySelector('input, button, [href]');
                if (focusTarget) {
                    focusTarget.focus();
                }
            }
        });
    });

    document.querySelectorAll('.modal').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.hidden = true;
            }
        });

        modal.querySelectorAll('[data-modal-close]').forEach((button) => {
            button.addEventListener('click', () => {
                modal.hidden = true;
            });
        });
    });

    window.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.modal:not([hidden])').forEach((modal) => {
            modal.hidden = true;
        });
    });
};

const initPaymentOptions = () => {
    document.querySelectorAll('[data-payment-option]').forEach((radio) => {
        const update = () => {
            document.querySelectorAll('[data-payment-option]').forEach((option) => {
                const wrapper = option.closest('.payment-option');
                if (wrapper) {
                    wrapper.classList.toggle('is-selected', option.checked);
                }
            });

            document.querySelectorAll('[data-payment-panel]').forEach((panel) => {
                panel.hidden = panel.dataset.paymentPanel !== radio.value || !radio.checked;
            });
        };

        radio.addEventListener('change', update);
        if (radio.checked) {
            update();
        }
    });
};

const initImagePreviews = () => {
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const preview = document.getElementById(input.dataset.imageInput);
        if (!preview) {
            return;
        }

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) {
                preview.hidden = true;
                preview.removeAttribute('src');
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    });
};

const initConfirmForms = () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
};

const initAlerts = () => {
    document.querySelectorAll('[data-alert-close]').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('.alert');
            if (alert) {
                alert.remove();
            }
        });
    });

    document.querySelectorAll('.alert[data-autodismiss]').forEach((alert) => {
        window.setTimeout(() => alert.remove(), 6000);
    });
};

const initPrintButtons = () => {
    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });
};

const initQuantitySteppers = () => {
    document.querySelectorAll('[data-qty-stepper]').forEach((stepper) => {
        const input = stepper.querySelector('input');
        if (!input) {
            return;
        }

        const min = Number(input.min || 1);
        const max = Number(input.max || 20);

        stepper.querySelectorAll('[data-qty-change]').forEach((button) => {
            button.addEventListener('click', () => {
                const current = Number(input.value || 1);
                const next = current + Number(button.dataset.qtyChange);
                input.value = String(Math.min(max, Math.max(min, next)));
            });
        });
    });
};

onReady(() => {
    initDrawers();
    initDetailsMenus();
    initModals();
    initPaymentOptions();
    initImagePreviews();
    initConfirmForms();
    initAlerts();
    initPrintButtons();
    initQuantitySteppers();
});
