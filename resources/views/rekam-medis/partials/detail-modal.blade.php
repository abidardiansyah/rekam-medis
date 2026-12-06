<!-- View Modal -->
<div id="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; background: rgba(0, 0, 0, 0.5);">
    <div style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px;">
        <div style="width: min(1000px, 90vw); max-height: 85vh; display: flex; flex-direction: column; background: #ffffff; border-radius: 14px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15); overflow: hidden;">
            <!-- Header -->
            <div style="padding: 24px 28px; border-bottom: 1px solid #E5E7EB; background: linear-gradient(to right, #EFF6FF, #ffffff);">
                <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                    <div>
                        <h2 style="font-size: 22px; font-weight: 700; color: #111827; margin: 0;">Detail Rekam Medis</h2>
                        <p id="modalSubtitle" style="font-size: 14px; color: #6B7280; margin: 6px 0 0 0;"></p>
                    </div>
                    <button id="closeModalBtn" style="padding: 8px; border: none; background: transparent; cursor: pointer; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6B7280;">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Body (Scrollable) -->
            <div style="flex: 1; overflow-y: auto; padding: 28px;">
                <!-- Patient & Doctor Info (2 Columns) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <!-- Patient Card -->
                    <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 10px; padding: 20px;">
                        <p style="font-size: 12px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 12px 0;">Patient Information</p>
                        <p id="modalPatient" style="font-size: 18px; font-weight: 600; color: #111827; margin: 0 0 8px 0;"></p>
                        <p id="modalPatientInfo" style="font-size: 14px; color: #6B7280; margin: 0;"></p>
                    </div>

                    <!-- Doctor Card -->
                    <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 10px; padding: 20px;">
                        <p style="font-size: 12px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 12px 0;">Informasi Dokter</p>
                        <p id="modalDoctor" style="font-size: 18px; font-weight: 600; color: #111827; margin: 0 0 8px 0;"></p>
                        <p id="modalDoctorSpec" style="font-size: 14px; color: #6B7280; margin: 0;"></p>
                    </div>
                </div>

                <!-- Chief Complaint -->
                <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #1E40AF; margin: 0 0 10px 0;">Keluhan Utama</h3>
                    <p id="modalComplaint" style="font-size: 14px; color: #374151; margin: 0; line-height: 1.6;"></p>
                </div>

                <!-- Vital Signs -->
                <div style="border: 1px solid #E5E7EB; border-radius: 10px; overflow: hidden; margin-bottom: 16px;">
                    <button type="button" onclick="toggleSection('vitals')" style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #F9FAFB; border: none; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='#F9FAFB'">
                        <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">Tanda Vital</h3>
                        <svg id="vitalsIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6B7280;">
                            <path d="m18 15-6-6-6 6"></path>
                        </svg>
                    </button>
                    <div id="vitalsContent" style="padding: 20px; background: #ffffff;">
                        <div id="modalVitals" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;"></div>
                    </div>
                </div>

                <!-- Diagnosis & Treatment -->
                <div style="border: 1px solid #E5E7EB; border-radius: 10px; overflow: hidden; margin-bottom: 16px;">
                    <button type="button" onclick="toggleSection('diagnosis')" style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #F9FAFB; border: none; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='#F9FAFB'">
                        <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">Diagnosis & Perawatan</h3>
                        <svg id="diagnosisIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6B7280;">
                            <path d="m18 15-6-6-6 6"></path>
                        </svg>
                    </button>
                    <div id="diagnosisContent" style="padding: 20px; background: #ffffff;">
                        <div style="margin-bottom: 20px;">
                            <p style="font-size: 13px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0;">Diagnosis Utama</p>
                            <div id="modalDiagnosis"></div>
                        </div>
                        <div>
                            <p style="font-size: 13px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0;">Rencana Perawatan</p>
                            <p id="modalTreatment" style="font-size: 14px; color: #374151; margin: 0; line-height: 1.6;"></p>
                        </div>
                    </div>
                </div>

                <!-- Prescriptions -->
                <div style="border: 1px solid #E5E7EB; border-radius: 10px; overflow: hidden; margin-bottom: 16px;">
                    <button type="button" onclick="toggleSection('prescription')" style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #F9FAFB; border: none; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='#F9FAFB'">
                        <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">Resep Obat <span id="rxCount" style="color: #6B7280;"></span></h3>
                        <svg id="prescriptionIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6B7280;">
                            <path d="m18 15-6-6-6 6"></path>
                        </svg>
                    </button>
                    <div id="prescriptionContent" style="padding: 20px; background: #ffffff;">
                        <div id="modalPrescriptions" style="display: flex; flex-direction: column; gap: 12px;"></div>
                    </div>
                </div>

                <!-- Lab Results & Notes -->
                <div style="border: 1px solid #E5E7EB; border-radius: 10px; overflow: hidden;">
                    <button type="button" onclick="toggleSection('notes')" style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #F9FAFB; border: none; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='#F9FAFB'">
                        <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">Hasil Lab & Catatan</h3>
                        <svg id="notesIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6B7280;">
                            <path d="m18 15-6-6-6 6"></path>
                        </svg>
                    </button>
                    <div id="notesContent" style="padding: 20px; background: #ffffff;">
                        <div style="margin-bottom: 20px;">
                            <p style="font-size: 13px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0;">Hasil Lab</p>
                            <p id="modalLabResults" style="font-size: 14px; color: #374151; margin: 0; line-height: 1.6;"></p>
                        </div>
                        <div>
                            <p style="font-size: 13px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0;">Catatan Dokter</p>
                            <p id="modalDoctorNotes" style="font-size: 14px; color: #374151; margin: 0; line-height: 1.6;"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 28px; border-top: 1px solid #E5E7EB; background: #F9FAFB;">
                <div id="modalStatus"></div>
                <button onclick="closeModal()" style="padding: 10px 24px; background: #3B82F6; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#2563EB'" onmouseout="this.style.background='#3B82F6'">Tutup</button>
            </div>
        </div>
    </div>
</div>
