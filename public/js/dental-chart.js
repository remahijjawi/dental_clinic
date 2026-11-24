
document.addEventListener('DOMContentLoaded', () => {
    const layer = document.getElementById('upper-hotspots');

    if (!layer) return;

    // Coordinates - Upper Jaw
    const upper = [
        [25.5, 43.5], [27.5, 36.3], [29.3, 30.3], [31.3, 26.5],
        [34.3, 22.2], [37.3, 19.0], [42.4, 16.7], [47.0, 16.3],
        [52.8, 16.4], [57.6, 17.5], [61.1, 19.3], [64.7, 22.6],
        [67.3, 26.1], [70.4, 31.0], [72.1, 37.0], [74.3, 43.0]
    ];

    // Coordinates - Lower Jaw
    const lower = [
        [26.9, 53.3], [28.1, 59.6], [30.9, 64.7], [33.8, 70.3],
        [37.0, 74.6], [40.7, 76.4], [43.9, 77.6], [47.3, 78.6],
        [50.9, 78.4], [56.1, 77.8], [60.2, 76.2], [63.4, 73.6],
        [65.8, 69.8], [68.8, 65.0], [70.9, 59.4], [72.9, 53.6]
    ];

    const config = window.dentalStudioConfig;

    if (!config) {
        console.error('Dental Studio configuration is missing.');
        return;
    }

    const panel = {
        number: document.getElementById('selected-number'),
        jaw: document.getElementById('selected-jaw'),
        type: document.getElementById('selected-type'),
        status: document.getElementById('treatment-status'),
        treatment: document.getElementById('tooth-treatment'),
        notes: document.getElementById('clinical-notes'),
        message: document.getElementById('chart-message')
    };

    const saveButton = document.getElementById('save-tooth');

    let selectedId = null;

    // Saved records for this patient
    const records = {};

    (config.records || []).forEach(record => {
        records[record.tooth_number] = record;
    });

    function typeFor(id) {
        const n = id % 10;

        return ({
            1: 'Central Incisor',
            2: 'Lateral Incisor',
            3: 'Canine',
            4: 'First Premolar',
            5: 'Second Premolar',
            6: 'First Molar',
            7: 'Second Molar',
            8: 'Third Molar'
        })[n];
    }

    function showMessage(message, type = 'success') {
        panel.message.textContent = message;
        panel.message.className = 'small mt-3 text-' + type;
    }

    // Highlight teeth that have saved records
    function updateMarker(id) {
        document.querySelectorAll('.tooth-hotspot').forEach(button => {
            if (Number(button.textContent) === Number(id)) {
                button.classList.toggle(
                    'has-condition',
                    !!records[id]?.condition_status
                );
            }
        });
    }

    // Refresh all tooth markers
    function updateAllMarkers() {
        Object.keys(records).forEach(id => {
            updateMarker(Number(id));
        });
    }

    // Build the treatment summary table
    function renderSummary() {
        const tbody = document.getElementById('dental-summary-body');
        const emptyMessage = document.getElementById('dental-summary-empty');
        const count = document.getElementById('dental-summary-count');

        if (!tbody) return;

        tbody.innerHTML = '';

        const savedRecords = Object.values(records)
            .filter(record => record && record.condition_status)
            .sort((a, b) => Number(a.tooth_number) - Number(b.tooth_number));

        if (count) {
            count.textContent = savedRecords.length;
        }

        if (savedRecords.length === 0) {
            if (emptyMessage) {
                emptyMessage.style.display = 'block';
            }
            return;
        }

        if (emptyMessage) {
            emptyMessage.style.display = 'none';
        }

        savedRecords.forEach(record => {
            const row = document.createElement('tr');

            const savedDate = record.updated_at || record.created_at;

            const formattedDate = savedDate
                ? new Date(savedDate).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                })
                : '—';

            const values = [
                record.tooth_number,
                record.condition_status || '—',
                record.treatment || '—',
                record.treatment_status || '—',
                record.notes || '—',
                formattedDate
            ];

            values.forEach((value, index) => {
                const cell = document.createElement('td');
                cell.textContent = value;

                if (index === 0) {
                    cell.classList.add('fw-bold', 'tooth-number-cell');
                }

                row.appendChild(cell);
            });

            tbody.appendChild(row);
        });
    }

    function selectTooth(id, jaw, button) {
        selectedId = id;

        document.querySelectorAll('.tooth-hotspot')
            .forEach(el => el.classList.remove('active'));

        button.classList.add('active');

        panel.number.textContent = id;
        panel.jaw.textContent = jaw;
        panel.type.textContent = typeFor(id);

        const saved = records[id] || {};

        panel.status.value = saved.treatment_status || '';
        panel.treatment.value = saved.treatment || '';
        panel.notes.value = saved.notes || '';

        document.querySelectorAll('.condition').forEach(el => {
            el.classList.toggle(
                'active',
                el.dataset.condition === saved.condition_status
            );
        });

        panel.message.textContent = '';
    }

    function addMarkers(ids, positions, jaw) {
        ids.forEach((id, index) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'tooth-hotspot';
            button.textContent = id;

            button.style.left = positions[index][0] + '%';
            button.style.top = positions[index][1] + '%';

            button.setAttribute('aria-label', 'Select tooth ' + id);

            button.addEventListener('click', () => {
                selectTooth(id, jaw, button);
            });

            layer.appendChild(button);

            updateMarker(id);
        });
    }

    // Create all 32 tooth markers
    addMarkers(
        [18, 17, 16, 15, 14, 13, 12, 11, 21, 22, 23, 24, 25, 26, 27, 28],
        upper,
        'Upper Jaw'
    );

    addMarkers(
        [38, 37, 36, 35, 34, 33, 32, 31, 41, 42, 43, 44, 45, 46, 47, 48],
        lower,
        'Lower Jaw'
    );

    // Select tooth condition
    document.querySelectorAll('.condition').forEach(button => {
        button.addEventListener('click', () => {
            if (selectedId === null) {
                showMessage('Select a tooth first.', 'danger');
                return;
            }

            document.querySelectorAll('.condition')
                .forEach(el => el.classList.remove('active'));

            button.classList.add('active');
            panel.message.textContent = '';
        });
    });

    // Save tooth record
    saveButton.addEventListener('click', async () => {
        if (selectedId === null) {
            showMessage('Select a tooth first.', 'danger');
            return;
        }

        const activeCondition = document.querySelector('.condition.active');

        if (!activeCondition) {
            showMessage('Please select the tooth condition.', 'danger');
            return;
        }

        const toothId = selectedId;

        const data = {
            tooth_number: toothId,
            condition_status: activeCondition.dataset.condition,
            treatment_status: panel.status.value,
            treatment: panel.treatment.value,
            notes: panel.notes.value
        };

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        try {
            const response = await fetch(config.saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                if (result.errors) {
                    const firstError = Object.values(result.errors)[0][0];
                    throw new Error(firstError);
                }

                throw new Error(
                    result.message || 'Could not save tooth record.'
                );
            }

            // Update local record after successful database save
            records[toothId] = result.record;

            // Update chart and summary immediately
            updateMarker(toothId);
            renderSummary();

            showMessage(
                'Tooth ' + toothId + ' saved successfully!',
                'success'
            );

        } catch (error) {
            console.error(error);

            showMessage(
                error.message || 'An error occurred while saving.',
                'danger'
            );

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';
        }
    });

    // Clear the current form selection only
    document.getElementById('clear-tooth').addEventListener('click', () => {
        selectedId = null;

        panel.number.textContent = '—';
        panel.jaw.textContent = 'No tooth selected';
        panel.type.textContent = 'Choose a tooth';

        panel.status.value = '';
        panel.treatment.value = '';
        panel.notes.value = '';

        document.querySelectorAll('.tooth-hotspot, .condition')
            .forEach(el => el.classList.remove('active'));

        panel.message.textContent = '';
    });

    // Initial display from saved database records
    updateAllMarkers();
    renderSummary();
});
