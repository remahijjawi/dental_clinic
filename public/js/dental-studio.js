/*
 * Dental Studio - treatment planning on one screen.
 *
 * Colors: red = needs treatment (no step done), orange = in progress,
 * green = all steps done. Every change is saved immediately and the
 * server sends back the full plan, which is re-rendered everywhere.
 */
document.addEventListener('DOMContentLoaded', () => {
    const config = window.dentalStudioConfig;

    if (!config) {
        console.error('Dental Studio configuration is missing.');
        return;
    }

    // ------------------------------------------------------------------
    // Text
    // ------------------------------------------------------------------
    const TEXT = {
        ar: {
            tooth: 'سن',
            general: 'عام',
            generalTitle: 'علاجات عامة (كل الفم)',
            upper: 'الفك العلوي',
            lower: 'الفك السفلي',
            right: 'يمين',
            left: 'يسار',
            types: {
                1: 'قاطع أمامي', 2: 'قاطع جانبي', 3: 'ناب', 4: 'ضاحك أول',
                5: 'ضاحك ثاني', 6: 'رحى أولى', 7: 'رحى ثانية', 8: 'ضرس العقل'
            },
            status: { planned: 'بحاجة علاج', in_progress: 'قيد العلاج', completed: 'مكتمل' },
            stepsDone: 'خطوات منجزة',
            next: 'التالي',
            markDone: 'تم',
            open: 'فتح',
            paid: 'مدفوع',
            unpaid: 'غير مدفوع',
            noPrice: 'بدون سعر',
            price: 'السعر',
            date: 'التاريخ',
            total: 'المجموع',
            paidOf: 'مدفوع',
            notes: 'ملاحظات',
            saveNotes: 'حفظ الملاحظات',
            remove: 'حذف العلاج',
            confirmRemove: 'حذف هذا العلاج من خطة المريض؟',
            noTreatments: 'لا يوجد علاجات على هذا السن. اضغط "إضافة علاج".',
            noGeneral: 'لا يوجد علاجات عامة. اضغط "إضافة علاج".',
            oldRecord: 'سجل سابق',
            selectedTeeth: 'الأسنان المختارة',
            none: 'لا شيء',
            other: 'أخرى (اكتب الاسم)',
            stepsOf: 'خطوات العلاج',
            chooseTeeth: 'اختر سناً واحداً على الأقل أو فعّل "علاج عام".',
            chooseProcedure: 'اختر العلاج.',
            writeName: 'اكتب اسم العلاج.',
            saving: 'جارٍ الحفظ...',
            error: 'حدث خطأ، حاول مرة أخرى.',
            doneBy: 'بواسطة',
            emptyCompleted: 'لا يوجد علاجات مكتملة بعد.',
            allDone: 'كل العلاجات مكتملة 🎉',
            moveUp: 'تقديم',
            moveDown: 'تأخير'
        },
        en: {
            tooth: 'Tooth',
            general: 'General',
            generalTitle: 'Whole-mouth treatments',
            upper: 'Upper',
            lower: 'Lower',
            right: 'right',
            left: 'left',
            types: {
                1: 'Central incisor', 2: 'Lateral incisor', 3: 'Canine', 4: 'First premolar',
                5: 'Second premolar', 6: 'First molar', 7: 'Second molar', 8: 'Wisdom tooth'
            },
            status: { planned: 'To treat', in_progress: 'In progress', completed: 'Completed' },
            stepsDone: 'steps done',
            next: 'Next',
            markDone: 'Done',
            open: 'Open',
            paid: 'Paid',
            unpaid: 'Unpaid',
            noPrice: 'No charge',
            price: 'Price',
            date: 'Date',
            total: 'Total',
            paidOf: 'paid',
            notes: 'Notes',
            saveNotes: 'Save notes',
            remove: 'Remove treatment',
            confirmRemove: "Remove this treatment from the patient's plan?",
            noTreatments: 'No treatments on this tooth. Press "Add treatment".',
            noGeneral: 'No whole-mouth treatments. Press "Add treatment".',
            oldRecord: 'Previous record',
            selectedTeeth: 'Selected teeth',
            none: 'none',
            other: 'Other (type a name)',
            stepsOf: 'Treatment steps',
            chooseTeeth: 'Choose at least one tooth, or turn on "Whole mouth".',
            chooseProcedure: 'Choose a treatment.',
            writeName: 'Type the treatment name.',
            saving: 'Saving...',
            error: 'Something went wrong, please try again.',
            doneBy: 'by',
            emptyCompleted: 'No completed treatments yet.',
            allDone: 'All treatments are completed 🎉',
            moveUp: 'Move up',
            moveDown: 'Move down'
        }
    };

    const T = TEXT[config.locale] || TEXT.en;

    // ------------------------------------------------------------------
    // State
    // ------------------------------------------------------------------
    const state = {
        items: config.items || [],
        filter: 'open',
        details: null,          // { tooth: number|null } or { itemId: number }
        diag: { teeth: new Set(), general: false, procedureId: null, custom: false },
        busy: false
    };

    const UPPER = [18, 17, 16, 15, 14, 13, 12, 11, 21, 22, 23, 24, 25, 26, 27, 28];
    const LOWER = [38, 37, 36, 35, 34, 33, 32, 31, 41, 42, 43, 44, 45, 46, 47, 48];

    // Positions on dental-arches.png (percent of width / height)
    const UPPER_POS = [
        [25.5, 43.5], [27.5, 36.3], [29.3, 30.3], [31.3, 26.5],
        [34.3, 22.2], [37.3, 19.0], [42.4, 16.7], [47.0, 16.3],
        [52.8, 16.4], [57.6, 17.5], [61.1, 19.3], [64.7, 22.6],
        [67.3, 26.1], [70.4, 31.0], [72.1, 37.0], [74.3, 43.0]
    ];

    const LOWER_POS = [
        [26.9, 53.3], [28.1, 59.6], [30.9, 64.7], [33.8, 70.3],
        [37.0, 74.6], [40.7, 76.4], [43.9, 77.6], [47.3, 78.6],
        [50.9, 78.4], [56.1, 77.8], [60.2, 76.2], [63.4, 73.6],
        [65.8, 69.8], [68.8, 65.0], [70.9, 59.4], [72.9, 53.6]
    ];

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------
    const $ = (id) => document.getElementById(id);

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Local YYYY-MM-DD (not UTC, so it is still "today" late in the evening).
    function today() {
        const d = new Date();
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }

    function money(value) {
        return (Number(value) || 0).toFixed(2);
    }

    function url(template, id) {
        return template.replace('__ID__', encodeURIComponent(id));
    }

    function toothLabel(tooth) {
        if (tooth === null || tooth === undefined) {
            return T.general;
        }

        return String(tooth);
    }

    function toothDescription(tooth) {
        const quadrant = Math.floor(tooth / 10);
        const jaw = quadrant <= 2 ? T.upper : T.lower;
        const side = (quadrant === 1 || quadrant === 4) ? T.right : T.left;

        return T.types[tooth % 10] + ' - ' + jaw + ' ' + side;
    }

    // Item totals
    function itemMoney(item) {
        let total = 0;
        let paid = 0;
        let due = 0;

        item.steps.forEach(step => {
            const price = Number(step.price) || 0;

            total += price;

            if (step.is_paid) {
                paid += price;
            } else if (step.is_done) {
                due += price;
            }
        });

        return { total, paid, due };
    }

    // A tooth shows the "most active" state of its treatments.
    function toothStatus(tooth) {
        const statuses = state.items
            .filter(item => item.tooth === tooth)
            .map(item => item.status);

        if (statuses.includes('in_progress')) return 'in_progress';
        if (statuses.includes('planned')) return 'planned';
        if (statuses.includes('completed')) return 'completed';

        return null;
    }

    let toastTimer = null;

    function toast(message, isError = false) {
        if (!message) return;

        const box = $('studio-toast');

        box.textContent = message;
        box.classList.toggle('error', isError);
        box.classList.remove('d-none');

        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => box.classList.add('d-none'), isError ? 5000 : 2500);
    }

    async function api(method, endpoint, body) {
        const response = await fetch(endpoint, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body ? JSON.stringify(body) : undefined
        });

        let data = {};

        try {
            data = await response.json();
        } catch (e) {
            data = {};
        }

        // Even refused actions send back the current plan.
        if (Array.isArray(data.items)) {
            state.items = data.items;
            renderAll();
        }

        if (!response.ok) {
            let message = data.message || T.error;

            if (data.errors) {
                const first = Object.values(data.errors)[0];
                message = Array.isArray(first) ? first[0] : first;
            }

            if (response.status === 419) {
                message = config.locale === 'ar'
                    ? 'انتهت الجلسة، حدّث الصفحة.'
                    : 'Session expired, please refresh the page.';
            }

            const error = new Error(message);
            error.handled = false;
            throw error;
        }

        return data;
    }

    // Run one request at a time; show the error if it fails.
    async function run(task, element) {
        if (state.busy) return null;

        state.busy = true;
        element?.classList.add('busy');

        try {
            return await task();
        } catch (error) {
            console.error(error);
            toast(error.message || T.error, true);
            renderAll(); // put checkboxes back to the stored state
            return null;
        } finally {
            state.busy = false;
            element?.classList.remove('busy');
        }
    }

    // ------------------------------------------------------------------
    // Chart
    // ------------------------------------------------------------------
    const hotspotLayer = $('tooth-hotspots');
    const hotspots = {};

    function buildChart() {
        [[UPPER, UPPER_POS], [LOWER, LOWER_POS]].forEach(([teeth, positions]) => {
            teeth.forEach((tooth, index) => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'tooth-hotspot';
                button.textContent = tooth;
                button.style.left = positions[index][0] + '%';
                button.style.top = positions[index][1] + '%';
                button.title = T.tooth + ' ' + tooth + ' - ' + toothDescription(tooth);
                button.setAttribute('aria-label', button.title);

                button.addEventListener('click', () => openDetails({ tooth }));

                hotspotLayer.appendChild(button);
                hotspots[tooth] = button;
            });
        });
    }

    function renderChart() {
        Object.entries(hotspots).forEach(([tooth, button]) => {
            const status = toothStatus(Number(tooth));

            button.classList.remove('s-planned', 's-in_progress', 's-completed');

            if (status) {
                button.classList.add('s-' + status);
            }
        });

        $('general-count').textContent = state.items.filter(item => item.tooth === null).length;
    }

    // ------------------------------------------------------------------
    // Summary
    // ------------------------------------------------------------------
    function renderSummary() {
        let total = 0;
        let paid = 0;
        let due = 0;

        state.items.forEach(item => {
            const m = itemMoney(item);
            total += m.total;
            paid += m.paid;
            due += m.due;
        });

        $('stat-planned').textContent = state.items.filter(i => i.status === 'planned').length;
        $('stat-progress').textContent = state.items.filter(i => i.status === 'in_progress').length;
        $('stat-completed').textContent = state.items.filter(i => i.status === 'completed').length;
        $('stat-total').textContent = money(total);
        $('stat-paid').textContent = money(paid);
        $('stat-due').textContent = money(due);
    }

    // ------------------------------------------------------------------
    // Treatment plan list
    // ------------------------------------------------------------------
    function renderPlan() {
        const list = $('plan-list');
        const empty = $('plan-empty');

        const visible = state.items.filter(item => {
            if (state.filter === 'open') return item.status !== 'completed';
            if (state.filter === 'completed') return item.status === 'completed';
            return true;
        });

        list.innerHTML = '';

        if (state.items.length === 0) {
            empty.classList.remove('d-none');
            return;
        }

        empty.classList.add('d-none');

        if (visible.length === 0) {
            list.innerHTML = '<p class="text-center text-muted py-4 mb-0">' +
                esc(state.filter === 'open' ? T.allDone : T.emptyCompleted) + '</p>';
            return;
        }

        // Arrows move within the full plan order.
        const ids = state.items.map(item => item.id);

        visible.forEach(item => {
            const doneCount = item.steps.filter(step => step.is_done).length;
            const stepCount = item.steps.length;
            const percent = stepCount ? Math.round((doneCount / stepCount) * 100) : 0;
            const nextStep = item.steps.find(step => !step.is_done);
            const m = itemMoney(item);
            const position = ids.indexOf(item.id);

            const card = document.createElement('div');
            card.className = 'plan-item s-' + item.status;

            card.innerHTML = `
                <div class="d-flex align-items-center gap-2">
                    <span class="plan-order">${item.order}</span>
                    <span class="tooth-chip s-${item.status}">${esc(toothLabel(item.tooth))}</span>
                    <strong class="flex-grow-1">${esc(item.procedure)}</strong>
                    <div class="d-flex flex-column gap-1">
                        <button type="button" class="order-btn" data-move="up" title="${esc(T.moveUp)}"
                            ${position === 0 ? 'disabled' : ''}><i class="fas fa-chevron-up"></i></button>
                        <button type="button" class="order-btn" data-move="down" title="${esc(T.moveDown)}"
                            ${position === ids.length - 1 ? 'disabled' : ''}><i class="fas fa-chevron-down"></i></button>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mt-2 small text-muted">
                    <span>${doneCount}/${stepCount} ${esc(T.stepsDone)}</span>
                    <div class="progress progress-thin flex-grow-1">
                        <div class="progress-bar ${item.status === 'completed' ? 'bg-success' : 'bg-warning'}"
                            style="width:${percent}%"></div>
                    </div>
                    ${m.total > 0 ? `<span>${money(m.paid)} / ${money(m.total)}</span>` : ''}
                </div>

                <div class="d-flex align-items-center gap-2 mt-2">
                    ${nextStep ? `
                        <button type="button" class="btn btn-sm btn-success next-step-btn flex-grow-1 text-truncate" data-next="${nextStep.id}">
                            <i class="fas fa-check me-1"></i>${esc(T.markDone)}: ${esc(nextStep.name)}
                        </button>` : `
                        <span class="flex-grow-1 small text-success fw-semibold">
                            <i class="fas fa-circle-check me-1"></i>${esc(T.status.completed)} ${esc(item.completed_at || '')}
                        </span>`}
                    <button type="button" class="btn btn-sm btn-outline-dark" data-open>
                        <i class="fas fa-up-right-from-square me-1"></i>${esc(T.open)}
                    </button>
                </div>
            `;

            card.querySelectorAll('[data-move]').forEach(button => {
                button.addEventListener('click', () => run(
                    () => api('POST', url(config.urls.move, item.id), { direction: button.dataset.move }),
                    card
                ));
            });

            card.querySelector('[data-next]')?.addEventListener('click', () => run(
                () => api('PATCH', url(config.urls.step, nextStep.id), { is_done: true }),
                card
            ));

            card.querySelector('[data-open]').addEventListener('click', () => openDetails({ itemId: item.id }));

            list.appendChild(card);
        });
    }

    document.querySelectorAll('#plan-filter [data-filter]').forEach(button => {
        button.addEventListener('click', () => {
            state.filter = button.dataset.filter;

            document.querySelectorAll('#plan-filter [data-filter]')
                .forEach(b => b.classList.toggle('active', b === button));

            renderPlan();
        });
    });

    // ------------------------------------------------------------------
    // Details modal (one tooth, whole mouth, or one treatment)
    // ------------------------------------------------------------------
    const detailsModalEl = $('detailsModal');
    const detailsModal = new bootstrap.Modal(detailsModalEl);

    function openDetails(target) {
        state.details = target;
        renderDetails();
        detailsModal.show();
    }

    detailsModalEl.addEventListener('hidden.bs.modal', () => {
        state.details = null;
    });

    function detailsTooth() {
        if (!state.details) return undefined;

        if ('tooth' in state.details) return state.details.tooth;

        const item = state.items.find(i => i.id === state.details.itemId);

        return item ? item.tooth : undefined;
    }

    function renderDetails() {
        if (!state.details) return;

        const title = $('details-title');
        const body = $('details-body');

        let items;

        if ('itemId' in state.details) {
            items = state.items.filter(item => item.id === state.details.itemId);

            // The treatment was removed: close the popup.
            if (items.length === 0) {
                detailsModal.hide();
                return;
            }
        } else {
            items = state.items.filter(item => item.tooth === state.details.tooth);
        }

        const tooth = detailsTooth();

        if (tooth === null) {
            title.innerHTML = `<i class="fas fa-teeth-open me-1"></i> ${esc(T.generalTitle)}`;
        } else if (tooth !== undefined) {
            const status = toothStatus(tooth);
            title.innerHTML = `
                <span class="tooth-chip ${status ? 's-' + status : ''}">${tooth}</span>
                ${esc(T.tooth)} ${tooth}
                <small class="text-muted fw-normal ms-1">${esc(toothDescription(tooth))}</small>`;
        }

        body.innerHTML = '';

        // Record from the previous chart version, if any.
        const legacy = tooth ? (config.legacy || {})[tooth] : null;

        if (legacy && 'tooth' in state.details) {
            const parts = [legacy.condition_status, legacy.treatment, legacy.treatment_status, legacy.notes]
                .filter(Boolean)
                .map(esc)
                .join(' · ');

            if (parts) {
                body.insertAdjacentHTML('beforeend',
                    `<div class="legacy-note mb-3"><strong>${esc(T.oldRecord)}:</strong> ${parts}</div>`);
            }
        }

        if (items.length === 0) {
            body.insertAdjacentHTML('beforeend', `<p class="text-muted text-center py-4 mb-0">${
                esc(tooth === null ? T.noGeneral : T.noTreatments)}</p>`);
            return;
        }

        items.forEach(item => body.appendChild(buildTreatmentCard(item)));
    }

    function buildTreatmentCard(item) {
        const m = itemMoney(item);
        const card = document.createElement('div');

        card.className = 'treat-card';

        const steps = item.steps.map((step, index) => {
            const hasPrice = Number(step.price) > 0;

            return `
                <div class="step-line ${step.is_done ? 'done' : ''}" data-step="${step.id}">
                    <input type="checkbox" class="form-check-input big-check" data-field="is_done"
                        ${step.is_done ? 'checked' : ''} aria-label="${esc(T.markDone)}">

                    <div class="flex-grow-1">
                        <div class="step-name fw-semibold">${index + 1}. ${esc(step.name)}</div>
                        ${step.is_done && step.done_by ? `<small class="text-muted">${esc(T.doneBy)} ${esc(step.done_by)}</small>` : ''}
                    </div>

                    <input type="date" class="form-control form-control-sm step-date"
                        value="${esc(step.done_at || today())}" aria-label="${esc(T.date)}" title="${esc(T.date)}">

                    <input type="number" class="form-control form-control-sm step-price" min="0" step="0.01"
                        value="${hasPrice ? Number(step.price) : ''}" placeholder="${esc(T.price)}"
                        ${step.is_paid ? 'disabled' : ''} aria-label="${esc(T.price)}">

                    ${hasPrice ? `
                        <label class="paid-toggle">
                            <input type="checkbox" class="form-check-input" data-field="is_paid" ${step.is_paid ? 'checked' : ''}>
                            <span class="${step.is_paid ? 'text-primary fw-semibold' : 'text-muted'}">
                                ${esc(step.is_paid ? T.paid : T.unpaid)}
                            </span>
                        </label>` : `<span class="small text-muted text-nowrap">${esc(T.noPrice)}</span>`}
                </div>`;
        }).join('');

        card.innerHTML = `
            <div class="treat-card-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="plan-order">${item.order}</span>
                    <span class="tooth-chip s-${item.status}">${esc(toothLabel(item.tooth))}</span>
                    <strong>${esc(item.procedure)}</strong>
                </div>
                <div class="d-flex align-items-center gap-2">
                    ${m.total > 0 ? `<small class="text-muted">${esc(T.total)}: <strong>${money(m.total)}</strong>
                        · ${esc(T.paidOf)}: <strong class="text-success">${money(m.paid)}</strong></small>` : ''}
                    <span class="status-badge s-${item.status}">${esc(T.status[item.status])}</span>
                </div>
            </div>

            <div class="steps">${steps}</div>

            <div class="p-3 border-top">
                <label class="form-label small fw-semibold mb-1">${esc(T.notes)}</label>
                <textarea class="form-control form-control-sm item-notes" rows="2" maxlength="2000">${esc(item.notes || '')}</textarea>
                <div class="d-flex justify-content-between mt-2">
                    <button type="button" class="btn btn-sm btn-outline-danger" data-remove>
                        <i class="fas fa-trash me-1"></i>${esc(T.remove)}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-dark d-none" data-save-notes>
                        <i class="fas fa-save me-1"></i>${esc(T.saveNotes)}
                    </button>
                </div>
            </div>
        `;

        // Done / paid ticks
        card.querySelectorAll('.step-line').forEach(line => {
            const stepId = line.dataset.step;
            const dateInput = line.querySelector('.step-date');
            const doneInput = line.querySelector('[data-field="is_done"]');

            line.querySelectorAll('input[data-field]').forEach(input => {
                input.addEventListener('change', () => {
                    const body = { [input.dataset.field]: input.checked };

                    // Ticking done uses the date in the field (today unless changed).
                    if (input === doneInput && input.checked && dateInput.value) {
                        body.done_at = dateInput.value;
                    }

                    run(() => api('PATCH', url(config.urls.step, stepId), body), card);
                });
            });

            // Changing the date of a step that is already done saves it right away.
            dateInput.addEventListener('change', () => {
                if (doneInput.checked && dateInput.value) {
                    run(() => api('PATCH', url(config.urls.step, stepId), { done_at: dateInput.value }), card);
                }
            });

            // Price: saved when the field is left (or Enter).
            const priceInput = line.querySelector('.step-price');
            const original = priceInput.value;

            priceInput.addEventListener('keydown', event => {
                if (event.key === 'Enter') priceInput.blur();
            });

            priceInput.addEventListener('change', () => {
                if (priceInput.value === original) return;

                const value = priceInput.value === '' ? null : Number(priceInput.value);

                if (value !== null && (Number.isNaN(value) || value < 0)) {
                    priceInput.value = original;
                    return;
                }

                run(() => api('PATCH', url(config.urls.step, stepId), { price: value }), card);
            });
        });

        // Notes
        const notes = card.querySelector('.item-notes');
        const saveNotes = card.querySelector('[data-save-notes]');

        notes.addEventListener('input', () => {
            saveNotes.classList.toggle('d-none', notes.value === (item.notes || ''));
        });

        saveNotes.addEventListener('click', () => run(async () => {
            const data = await api('PATCH', url(config.urls.item, item.id), { notes: notes.value });
            toast(data.message);
        }, card));

        // Remove
        card.querySelector('[data-remove]').addEventListener('click', () => {
            if (!confirm(T.confirmRemove)) return;

            run(async () => {
                const data = await api('DELETE', url(config.urls.item, item.id));
                toast(data.message);
            }, card);
        });

        return card;
    }

    $('details-add').addEventListener('click', () => {
        const tooth = detailsTooth();
        const preset = tooth === null ? { general: true } : (tooth ? { teeth: [tooth] } : {});

        // Open the diagnosis popup only after this one has fully closed,
        // otherwise Bootstrap's backdrops overlap.
        detailsModalEl.addEventListener('hidden.bs.modal', () => openDiagnosis(preset), { once: true });

        detailsModal.hide();
    });

    $('btn-general').addEventListener('click', () => openDetails({ tooth: null }));

    // ------------------------------------------------------------------
    // Diagnosis modal
    // ------------------------------------------------------------------
    const diagModalEl = $('diagnosisModal');
    const diagModal = new bootstrap.Modal(diagModalEl);

    function buildTeethPicker() {
        const picker = $('diag-teeth');

        // Patient's right is on the viewer's left (standard chart view).
        const rows = [
            [[18, 17, 16, 15, 14, 13, 12, 11], [21, 22, 23, 24, 25, 26, 27, 28]],
            [[48, 47, 46, 45, 44, 43, 42, 41], [31, 32, 33, 34, 35, 36, 37, 38]]
        ];

        picker.innerHTML = rows.map((row, rowIndex) => `
            ${rowIndex === 1 ? '<div class="jaw-divider"></div>' : ''}
            <div class="jaw-row">
                ${row.map(quadrant => `
                    <div class="quadrant">
                        ${quadrant.map(tooth => `<button type="button" class="pick-tooth" data-tooth="${tooth}"
                            title="${esc(toothDescription(tooth))}">${tooth}</button>`).join('')}
                    </div>`).join('')}
            </div>`).join('');

        picker.querySelectorAll('.pick-tooth').forEach(button => {
            button.addEventListener('click', () => {
                const tooth = Number(button.dataset.tooth);

                if (state.diag.teeth.has(tooth)) {
                    state.diag.teeth.delete(tooth);
                } else {
                    state.diag.teeth.add(tooth);
                }

                renderDiagnosis();
            });
        });
    }

    function buildProcedurePicker() {
        const picker = $('diag-procedures');

        const buttons = (config.procedures || []).map(procedure =>
            `<button type="button" class="pick-procedure" data-procedure="${procedure.id}">${esc(procedure.name)}</button>`
        );

        buttons.push(`<button type="button" class="pick-procedure" data-procedure="custom">
            <i class="fas fa-pen me-1"></i>${esc(T.other)}</button>`);

        picker.innerHTML = buttons.join('');

        picker.querySelectorAll('.pick-procedure').forEach(button => {
            button.addEventListener('click', () => {
                if (button.dataset.procedure === 'custom') {
                    state.diag.custom = true;
                    state.diag.procedureId = null;
                } else {
                    state.diag.custom = false;
                    state.diag.procedureId = Number(button.dataset.procedure);
                }

                renderDiagnosis();

                if (state.diag.custom) {
                    $('diag-custom-name').focus();
                }
            });
        });
    }

    function renderDiagnosis() {
        const d = state.diag;

        $('diag-general').checked = d.general;
        $('diag-teeth').classList.toggle('disabled', d.general);

        document.querySelectorAll('#diag-teeth .pick-tooth').forEach(button => {
            button.classList.toggle('selected', d.teeth.has(Number(button.dataset.tooth)));
        });

        const selected = [...d.teeth].sort((a, b) => a - b);

        $('diag-teeth-selected').textContent = d.general
            ? T.generalTitle
            : T.selectedTeeth + ': ' + (selected.length ? selected.join(', ') : T.none);

        document.querySelectorAll('#diag-procedures .pick-procedure').forEach(button => {
            const value = button.dataset.procedure;
            button.classList.toggle('selected',
                (value === 'custom' && d.custom) || (!d.custom && Number(value) === d.procedureId));
        });

        $('diag-custom').classList.toggle('d-none', !d.custom);

        // Steps preview for the chosen procedure
        const preview = $('diag-steps-preview');
        const procedure = (config.procedures || []).find(p => p.id === d.procedureId);

        if (!d.custom && procedure) {
            const total = procedure.steps.reduce((sum, step) => sum + (Number(step.price) || 0), 0);
            const steps = procedure.steps.length ? procedure.steps : [{ name: procedure.name, price: null }];

            preview.innerHTML = `
                <div class="fw-semibold mb-1">${esc(T.stepsOf)}: ${esc(procedure.name)}</div>
                <ol class="mb-1 ps-3">
                    ${steps.map(step => `<li>${esc(step.name)}
                        <span class="text-muted">${Number(step.price) > 0 ? '— ' + money(step.price) : ''}</span></li>`).join('')}
                </ol>
                ${total > 0 ? `<div class="small">${esc(T.total)}: <strong>${money(total)}</strong></div>` : ''}`;

            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }

        $('diag-error').classList.add('d-none');
    }

    function resetDiagnosis(preset = {}) {
        state.diag = {
            teeth: new Set(preset.teeth || []),
            general: !!preset.general,
            procedureId: null,
            custom: false
        };

        $('diag-custom-name').value = '';
        $('diag-custom-price').value = '';
        $('diag-notes').value = '';

        renderDiagnosis();
    }

    function openDiagnosis(preset = {}) {
        resetDiagnosis(preset);
        diagModal.show();
    }

    $('diag-general').addEventListener('change', event => {
        state.diag.general = event.target.checked;
        renderDiagnosis();
    });

    function showDiagError(message) {
        const box = $('diag-error');
        box.textContent = message;
        box.classList.remove('d-none');
    }

    async function saveDiagnosis(keepOpen) {
        const d = state.diag;

        if (!d.general && d.teeth.size === 0) {
            showDiagError(T.chooseTeeth);
            return;
        }

        if (!d.custom && !d.procedureId) {
            showDiagError(T.chooseProcedure);
            return;
        }

        const customName = $('diag-custom-name').value.trim();

        if (d.custom && !customName) {
            showDiagError(T.writeName);
            return;
        }

        const customPrice = $('diag-custom-price').value;

        const payload = {
            teeth: d.general ? [] : [...d.teeth],
            general: d.general,
            procedure_id: d.custom ? null : d.procedureId,
            custom_name: d.custom ? customName : null,
            custom_price: d.custom && customPrice !== '' ? Number(customPrice) : null,
            notes: $('diag-notes').value.trim() || null
        };

        const buttons = [$('diag-save'), $('diag-save-more')];

        buttons.forEach(b => (b.disabled = true));

        const result = await run(() => api('POST', config.urls.store, payload), diagModalEl.querySelector('.modal-body'));

        buttons.forEach(b => (b.disabled = false));

        if (!result) return;

        toast(result.message, result.success === false);

        if (keepOpen) {
            resetDiagnosis();
        } else {
            diagModal.hide();
        }
    }

    $('diag-save').addEventListener('click', () => saveDiagnosis(false));
    $('diag-save-more').addEventListener('click', () => saveDiagnosis(true));

    $('btn-new-diagnosis').addEventListener('click', () => openDiagnosis());

    // ------------------------------------------------------------------
    // Render everything
    // ------------------------------------------------------------------
    function renderAll() {
        renderChart();
        renderSummary();
        renderPlan();

        if (state.details) {
            renderDetails();
        }
    }

    buildChart();
    buildTeethPicker();
    buildProcedurePicker();
    renderAll();
});
