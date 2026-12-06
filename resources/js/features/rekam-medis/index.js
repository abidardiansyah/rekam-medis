import '../../../css/rekam-medis.css';
import { queueStatuses } from '../antrean/status.js';

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char]);
}

let selectedPatientId = null;
let selectedPatient = null;
let allRecords = [];
let currentRecord = null;

const contentArea = document.getElementById('contentArea');
const todayVisits = document.getElementById('todayVisits');
let visitSearchTimer;
let visitSearchVersion = 0;
todayVisits.addEventListener('input', () => {
    clearTimeout(visitSearchTimer);
    const version = ++visitSearchVersion;
    const url = new URL(location.pathname, location.origin);
    todayVisits.querySelectorAll('input[name]').forEach(input => {
        if (input.value.trim()) url.searchParams.set(input.name, input.value.trim());
    });
    visitSearchTimer = setTimeout(async () => {
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error();
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (version !== visitSearchVersion) return;
            for (const selector of ['tbody', '#visitPagination']) {
                todayVisits.querySelector(selector).replaceChildren(...page.querySelector('#todayVisits ' + selector).children);
            }
            history.replaceState(null, '', url);
        } catch {
            if (version === visitSearchVersion) location.assign(url);
        }
    }, 300);
});
const backToVisits = document.getElementById('backToVisits');
let activeVisit = null;

function updateVisitBadge(id, status) {
    const badge = todayVisits.querySelector('[data-visit-status="' + CSS.escape(String(id)) + '"]');
    const entry = queueStatuses[status];
    if (!badge || !entry) return;
    badge.textContent = entry.label;
    badge.style.color = entry.color;
    badge.style.backgroundColor = entry.background;
    const action = badge.closest('tr').querySelector('[data-visit]');
    if (action && status === 'selesai') action.disabled = true;
}
window.addEventListener('storage', event => {
    if (event.key !== 'dentalio:antrean-updated' || !event.newValue) return;
    const [id, action] = JSON.parse(event.newValue);
    updateVisitBadge(id, { panggil: 'dipanggil', periksa: 'diperiksa', selesai: 'selesai' }[action]);
});
function notifyQueue(id, action, status) {
    updateVisitBadge(id, status);
    try { localStorage.setItem('dentalio:antrean-updated', JSON.stringify([id, action, Date.now()])); } catch {}
}
todayVisits.addEventListener('click', async event => {
    const action = event.target.closest('[data-visit]');
    if (action) {
        const patient = action.closest('tr').querySelector('[data-patient-id]');
        action.disabled = true;
        try {
            const response = await fetch(action.dataset.url, {
                method: 'POST',
                headers: {Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            });
            if (!response.ok) throw new Error((await response.json()).message);
            notifyQueue(action.dataset.visit, 'periksa', 'diperiksa');
            await selectPatient(Number(patient.dataset.patientId), patient.textContent.trim(), patient.dataset.rm, action.dataset);
        } catch (error) {
            alert(error.message || 'Gagal membuka pemeriksaan.');
        } finally {
            action.disabled = false;
        }
        return;
    }
    const button = event.target.closest('[data-patient-id]');
    if (button) selectPatient(Number(button.dataset.patientId), button.textContent.trim(), button.dataset.rm);
});
const modal = document.getElementById('modal');

backToVisits.addEventListener('click', () => {
    selectedPatientId = null;
    activeVisit = null;
    selectedPatient = null;
    contentArea.classList.add('hidden');
    contentArea.classList.remove('show-grid');
    todayVisits.style.display = '';
    backToVisits.hidden = true;
});

async function selectPatient(id, name, rm, visit = null) {
    activeVisit = visit;
    selectedPatientId = id;
    selectedPatient = {id, nama: name, no_rm: rm};
    
    const res = await fetch(`/api/rekam-medis/pasien/${id}`);
    const data = await res.json();
    
    if (selectedPatientId !== id) return;

    // Update patient card
    document.getElementById('avatar').textContent = name.charAt(0);
    document.getElementById('patientName').textContent = name;
    document.getElementById('patientRM').textContent = rm;
    document.getElementById('patientAge').textContent = data.pasien.umur + ' years';
    document.getElementById('patientGender').textContent = data.pasien.jenis_kelamin === 'L' ? 'Male' : 'Female';
    document.getElementById('patientPhone').textContent = data.pasien.no_hp || '-';
    document.getElementById('patientAddress').textContent = data.pasien.alamat || '-';
    document.getElementById('totalRecords').textContent = data.records.length;
    
    allRecords = data.records;
    
    renderRecords();
    
    todayVisits.style.display = 'none';
    backToVisits.hidden = false;
    contentArea.classList.remove('hidden');
    contentArea.classList.add('show-grid');
}

function renderRecords() {
    
    const tbody = document.getElementById('recordsTable');
    tbody.innerHTML = allRecords.map(r => {
        const statusColors = {
            draft: 'bg-gray-100 text-gray-700',
            completed: 'bg-blue-100 text-blue-700',
            reviewed: 'bg-green-100 text-green-700'
        };
        const statusLabels = {draft: 'Draft', completed: 'Completed', reviewed: 'Reviewed'};
        
        return `
            <tr class="hover:bg-gray-50 cursor-pointer" onclick="openRecord(${Number(r.id)})">
                <td class="font-medium">${new Date(r.tanggal_kunjungan).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'})}</td>
                <td>${escapeHtml(r.dokter?.nama || '-')}</td>
                <td>${escapeHtml(r.dokter?.spesialisasi || '-')}</td>
                <td>
                    <p class="font-medium">${escapeHtml(r.diagnosa || '-')}</p>
                    <p class="text-xs text-gray-600 font-mono" style="margin-top: 2px;">${escapeHtml(r.diagnosa_code || '')}</p>
                </td>
                <td>${escapeHtml(r.tekanan_darah || '-')}</td>
                <td>${r.suhu ? r.suhu.toFixed(1) + '°C' : '-'}</td>
                <td>
                    <span class="text-xs px-2 py-1 rounded-full font-medium ${statusColors[r.status]}">${statusLabels[r.status]}</span>
                </td>
            </tr>
        `;
    }).join('');
}


async function openRecord(id) {
    try {
        const res = await fetch(`/api/rekam-medis/${id}`);
        if (!res.ok) throw new Error('Failed to fetch record');
        
        currentRecord = await res.json();
        
        // Header
        document.getElementById('modalSubtitle').textContent = `${currentRecord.nomor_rekam} • ${new Date(currentRecord.tanggal_kunjungan).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}`;
        
        // Patient & Doctor Info
        document.getElementById('modalPatient').textContent = currentRecord.pasien.nama;
        document.getElementById('modalPatientInfo').textContent = `${currentRecord.pasien.no_rm} • ${currentRecord.pasien.umur} yrs • ${currentRecord.pasien.jenis_kelamin === 'L' ? 'Male' : 'Female'}`;
        document.getElementById('modalDoctor').textContent = currentRecord.dokter?.nama || '-';
        document.getElementById('modalDoctorSpec').textContent = currentRecord.dokter?.spesialisasi || '';
        
        // Chief Complaint
        document.getElementById('modalComplaint').textContent = currentRecord.keluhan_utama || 'No complaint recorded';
        
        // Vital Signs
        const vitalsHTML = `
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Blood Pressure</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.tekanan_darah || '-')}</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Temperature</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${currentRecord.suhu ? currentRecord.suhu.toFixed(1) + '°C' : '-'}</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Pulse</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.nadi || '-')} bpm</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Respiratory</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.pernapasan || '-')}/min</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Weight</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.berat_badan || '-')} kg</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">Height</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.tinggi_badan || '-')} cm</p>
            </div>
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">BMI</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.bmi || '-')}</p>
            </div>
            ${currentRecord.saturasi_oksigen ? `
            <div>
                <p style="font-size: 12px; color: #6B7280; margin: 0 0 6px 0;">SpO2</p>
                <p style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">${escapeHtml(currentRecord.saturasi_oksigen)}%</p>
            </div>` : ''}
        `;
        document.getElementById('modalVitals').innerHTML = vitalsHTML;
        
        // Diagnosis
        const diagnosisHTML = `
            <div style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 16px; background: #DBEAFE; border: 1px solid #93C5FD; border-radius: 8px;">
                <span style="font-size: 16px; font-weight: 600; color: #1E40AF;">${escapeHtml(currentRecord.diagnosa || 'Tidak ada diagnosis')}</span>
                ${currentRecord.diagnosa_code ? `<span style="font-size: 13px; font-family: monospace; color: #3B82F6; opacity: 0.8;">${escapeHtml(currentRecord.diagnosa_code)}</span>` : ''}
            </div>
        `;
        document.getElementById('modalDiagnosis').innerHTML = diagnosisHTML;
        document.getElementById('modalTreatment').textContent = currentRecord.rencana_tindakan || 'Tidak ada rencana perawatan';
        
        // Prescriptions
        const prescriptions = currentRecord.resep_obat || [];
        document.getElementById('rxCount').textContent = `(${prescriptions.length})`;
        
        if (prescriptions.length > 0) {
            const rxHTML = prescriptions.map(rx => `
                <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; padding: 16px;">
                    <p style="font-size: 15px; font-weight: 600; color: #111827; margin: 0 0 8px 0;">${escapeHtml(rx.medication)}</p>
                    <p style="font-size: 13px; color: #6B7280; margin: 0;">${escapeHtml(rx.dosage)} • ${escapeHtml(rx.frequency)} • ${escapeHtml(rx.duration)}</p>
                    ${rx.notes ? `<p style="font-size: 13px; color: #3B82F6; margin: 8px 0 0 0;">${escapeHtml(rx.notes)}</p>` : ''}
                </div>
            `).join('');
            document.getElementById('modalPrescriptions').innerHTML = rxHTML;
        } else {
            document.getElementById('modalPrescriptions').innerHTML = '<p style="font-size: 14px; color: #9CA3AF;">Tidak ada resep</p>';
        }
        
        // Lab Results & Notes
        document.getElementById('modalLabResults').textContent = currentRecord.hasil_lab || 'Tidak ada hasil lab';
        document.getElementById('modalDoctorNotes').textContent = currentRecord.catatan_dokter || 'Tidak ada catatan tambahan';
        
        // Status
        const statusColors = {
            draft: 'background: #F3F4F6; color: #374151;',
            completed: 'background: #DBEAFE; color: #1E40AF;',
            reviewed: 'background: #D1FAE5; color: #065F46;'
        };
        const statusLabels = {
            draft: 'Draft',
            completed: 'Selesai',
            reviewed: 'Ditinjau'
        };
        document.getElementById('modalStatus').innerHTML = `<span style="padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; ${statusColors[currentRecord.status] || statusColors.draft}">${statusLabels[currentRecord.status] || escapeHtml(currentRecord.status)}</span>`;
        
        // Show modal
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Error loading medical record:', error);
        alert('Gagal memuat detail rekam medis. Silakan coba lagi.');
    }
}

function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

async function openAddRecordModal() {
    if (!selectedPatient) {
        alert('Silakan pilih pasien terlebih dahulu');
        return;
    }
    
    // Load doctors and obats
    await loadMasterObats();
    const res = await fetch('/api/dokters');
    const dokters = await res.json();
    const dokterSelect = document.querySelector('#addRecordForm select[name="dokter_id"]');
    dokterSelect.innerHTML = '<option value="">Pilih Dokter</option>' + 
        dokters.map(d => `<option value="${Number(d.id)}">${escapeHtml(d.nama)} - ${escapeHtml(d.spesialisasi)}</option>`).join('');
    if (activeVisit) dokterSelect.value = activeVisit.doctor;
    if (window.refreshSearchableSelect) {
        window.refreshSearchableSelect(dokterSelect);
    }
    
    // Set today's date
    document.querySelector('#addRecordForm input[name="tanggal_kunjungan"]').value = todayVisits.dataset.date;
    
    document.getElementById('addModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('addRecordForm').reset();
    document.getElementById('obatContainer').innerHTML = '';
    obatItems = [];
}

let obatItems = [];
let masterObats = [];

async function loadMasterObats() {
    const res = await fetch('/api/obats');
    masterObats = await res.json();
}

function addObatItem() {
    const id = Date.now();
    const item = {
        id: id,
        obat_id: '',
        medication: '',
        dosage: '',
        frequency: '',
        duration: '',
        notes: ''
    };
    obatItems.push(item);
    renderObatItems();
}

function removeObatItem(id) {
    obatItems = obatItems.filter(item => item.id !== id);
    renderObatItems();
}

function updateObatItem(id, field, value) {
    const item = obatItems.find(i => i.id === id);
    if (item) {
        item[field] = value;
        if (field === 'obat_id') {
            const obat = masterObats.find(o => o.id == value);
            if (obat) {
                item.medication = obat.nama_obat;
            }
        }
        updateResepObatData();
    }
}

function updateResepObatData() {
    document.getElementById('resepObatData').value = JSON.stringify(obatItems);
}

function renderObatItems() {
    const container = document.getElementById('obatContainer');
    
    if (obatItems.length === 0) {
        container.innerHTML = '<p style="color: #9CA3AF; font-size: 14px; text-align: center; padding: 20px;">Belum ada obat ditambahkan</p>';
        return;
    }
    
    container.innerHTML = obatItems.map(item => `
        <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; padding: 16px; margin-bottom: 12px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h4 style="font-size: 14px; font-weight: 600; color: #111827; margin: 0;">Obat #${obatItems.indexOf(item) + 1}</h4>
                <button type="button" onclick="removeObatItem(${Number(item.id)})" style="background: #EF4444; color: white; border: none; padding: 4px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                    <i class="ti ti-trash"></i> Hapus
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; color: #6B7280; margin-bottom: 4px;">Nama Obat</label>
                    <select onchange="updateObatItem(${Number(item.id)}, 'obat_id', this.value)" class="form-select" data-search-placeholder="Cari obat...">
                        <option value="">Pilih Obat</option>
                        ${masterObats.map(obat => `<option value="${Number(obat.id)}" ${item.obat_id == obat.id ? 'selected' : ''}>${escapeHtml(obat.nama_obat)} (${escapeHtml(obat.satuan)})</option>`).join('')}
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; color: #6B7280; margin-bottom: 4px;">Dosis</label>
                    <input type="text" value="${escapeHtml(item.dosage)}" onchange="updateObatItem(${Number(item.id)}, 'dosage', this.value)" placeholder="3x1" style="width: 100%; padding: 8px; border: 1px solid #E5E7EB; border-radius: 4px; font-size: 14px;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; color: #6B7280; margin-bottom: 4px;">Frekuensi</label>
                    <input type="text" value="${escapeHtml(item.frequency)}" onchange="updateObatItem(${Number(item.id)}, 'frequency', this.value)" placeholder="Setelah makan" style="width: 100%; padding: 8px; border: 1px solid #E5E7EB; border-radius: 4px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-size: 12px; color: #6B7280; margin-bottom: 4px;">Durasi</label>
                    <input type="text" value="${escapeHtml(item.duration)}" onchange="updateObatItem(${Number(item.id)}, 'duration', this.value)" placeholder="7 hari" style="width: 100%; padding: 8px; border: 1px solid #E5E7EB; border-radius: 4px; font-size: 14px;">
                </div>
            </div>
            <div style="margin-top: 12px;">
                <label style="display: block; font-size: 12px; color: #6B7280; margin-bottom: 4px;">Catatan</label>
                <input type="text" value="${escapeHtml(item.notes)}" onchange="updateObatItem(${Number(item.id)}, 'notes', this.value)" placeholder="Catatan tambahan" style="width: 100%; padding: 8px; border: 1px solid #E5E7EB; border-radius: 4px; font-size: 14px;">
            </div>
        </div>
    `).join('');
    
    updateResepObatData();
}

document.getElementById('addRecordForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    data.pasien_id = selectedPatient.id;
    if (activeVisit) data.registrasi_id = activeVisit.visit;
    
    // Parse resep_obat JSON
    if (data.resep_obat) {
        try {
            data.resep_obat = JSON.parse(data.resep_obat);
        } catch (e) {
            data.resep_obat = [];
        }
    }
    
    try {
        const res = await fetch('/api/rekam-medis', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });
        
        const result = await res.json();
        
        if (result.success) {
            if (data.registrasi_id) {
                notifyQueue(data.registrasi_id, 'selesai', 'selesai');
                const action = todayVisits.querySelector('[data-visit="' + data.registrasi_id + '"]');
                if (action) action.disabled = true;
            }
            closeAddModal();
            // Reload patient data
            await selectPatient(selectedPatient.id, selectedPatient.nama, selectedPatient.no_rm);
            alert('Rekam medis berhasil ditambahkan');
        } else {
            alert(result.message || 'Gagal menambahkan rekam medis');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan data');
    }
});

function toggleSection(section) {
    const content = document.getElementById(section + 'Content');
    const icon = document.getElementById(section + 'Icon');
    
    if (content.style.display === 'none') {
        content.style.display = 'block';
        icon.innerHTML = '<path d="m18 15-6-6-6 6"></path>';
    } else {
        content.style.display = 'none';
        icon.innerHTML = '<path d="m6 9 6 6 6-6"></path>';
    }
}

document.getElementById('closeModalBtn').addEventListener('click', closeModal);
modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
});

Object.assign(window, { openRecord, closeModal, openAddRecordModal, closeAddModal, toggleSection, addObatItem, removeObatItem, updateObatItem });
