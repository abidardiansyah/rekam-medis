<!-- Add Record Modal -->
<div id="addModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; background: rgba(0, 0, 0, 0.5);">
    <div style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px;">
        <div style="width: min(880px, 90vw); max-height: 85vh; display: flex; flex-direction: column; background: #ffffff; border-radius: 14px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15); overflow: hidden;">
            <div style="padding: 24px 28px; border-bottom: 1px solid #E5E7EB;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h2 style="font-size: 20px; font-weight: 600; color: #111827; margin: 0;">Tambah Rekam Medis</h2>
                    <button onclick="closeAddModal()" style="padding: 8px; border: none; background: transparent; cursor: pointer; border-radius: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div style="flex: 1; overflow-y: auto; padding: 28px;">
                <form id="addRecordForm">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Dokter *</label>
                            <select name="dokter_id" class="form-select choices-select" data-search-placeholder="Cari dokter..." required>
                                <option value="">Pilih Dokter</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Tanggal Kunjungan *</label>
                            <input type="date" name="tanggal_kunjungan" required style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                    </div>
                    <div style="margin-top: 20px;">
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Keluhan Utama *</label>
                        <textarea name="keluhan_utama" required rows="3" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none; resize: vertical;"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Tekanan Darah</label>
                            <input type="text" name="tekanan_darah" placeholder="120/80" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Suhu (°C)</label>
                            <input type="number" name="suhu_badan" step="0.1" placeholder="36.5" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nadi (bpm)</label>
                            <input type="number" name="nadi" placeholder="80" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Pernapasan (/min)</label>
                            <input type="number" name="pernapasan" placeholder="20" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Berat Badan (kg)</label>
                            <input type="number" name="berat_badan" step="0.1" placeholder="70" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Tinggi Badan (cm)</label>
                            <input type="number" name="tinggi_badan" step="0.1" placeholder="170" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Saturasi Oksigen (%)</label>
                            <input type="number" name="saturasi_oksigen" placeholder="98" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Diagnosis *</label>
                            <input type="text" name="diagnosa" required placeholder="Diagnosis penyakit" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Kode Diagnosis</label>
                            <input type="text" name="diagnosa_code" placeholder="ICD-10" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none;">
                        </div>
                    </div>
                    <div style="margin-top: 20px;">
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Rencana Tindakan</label>
                        <textarea name="rencana_tindakan" rows="2" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none; resize: vertical;"></textarea>
                    </div>

                    <!-- Resep Obat Section -->
                    <div style="margin-top: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <label style="font-size: 14px; font-weight: 500; color: #374151;">Resep Obat</label>
                            <button type="button" onclick="addObatItem()" class="btn btn-sm btn-primary">
                                <i class="ti ti-plus"></i> Tambah Obat
                            </button>
                        </div>
                        <div id="obatContainer"></div>
                        <input type="hidden" name="resep_obat" id="resepObatData">
                    </div>

                    <div style="margin-top: 20px;">
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Hasil Lab</label>
                        <textarea name="hasil_lab" rows="2" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none; resize: vertical;"></textarea>
                    </div>
                    <div style="margin-top: 20px;">
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Catatan Dokter</label>
                        <textarea name="catatan_dokter" rows="2" style="width: 100%; padding: 10px 12px; border: none; border-bottom: 2px solid #E5E7EB; font-size: 14px; outline: none; resize: vertical;"></textarea>
                    </div>
                    <div style="margin-top: 20px;">
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Status *</label>
                        <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
                            <option value="draft">Draft</option>
                            <option value="completed">Selesai</option>
                            <option value="reviewed">Ditinjau</option>
                        </select>
                    </div>
                </form>
            </div>
            <div style="padding: 20px 28px; border-top: 1px solid #E5E7EB; display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" form="addRecordForm" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
