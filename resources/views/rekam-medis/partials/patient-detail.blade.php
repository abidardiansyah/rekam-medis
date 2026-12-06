<!-- 2-Column Layout -->
<div id="contentArea" style="display: none;">
    <!-- Left: Patient Card -->
    <div>
        <div class="patient-card sticky top-4">
            <!-- Avatar -->
            <div class="flex flex-col items-center">
                <div id="avatar" class="w-24 h-24 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-3xl"></div>
                <h2 id="patientName" class="mt-3 text-xl font-bold text-center"></h2>
            </div>

            <!-- Basic Info -->
            <div class="section-divider">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Basic Info</h3>
                <div class="space-y-2 text-sm">
                    <div class="info-row">
                        <span class="text-gray-600">MR Number:</span>
                        <span id="patientRM" class="font-medium"></span>
                    </div>
                    <div class="info-row">
                        <span class="text-gray-600">Age:</span>
                        <span id="patientAge" class="font-medium"></span>
                    </div>
                    <div class="info-row">
                        <span class="text-gray-600">Gender:</span>
                        <span id="patientGender" class="font-medium"></span>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="section-divider">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Contact</h3>
                <div class="text-sm">
                    <span class="text-gray-600 block mb-1">Phone:</span>
                    <span id="patientPhone" class="font-medium"></span>
                </div>
            </div>

            <!-- Alamat -->
            <div class="section-divider">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Alamat</h3>
                <p id="patientAddress" class="text-sm"></p>
            </div>

            <!-- Penjamin -->
            <div class="section-divider">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Penjamin</h3>
                <div class="text-sm">
                    <span class="text-gray-600 block mb-1">Tipe:</span>
                    <span id="patientGuarantor" class="font-medium">Umum</span>
                </div>
            </div>

            <!-- Statistik -->
            <div class="section-divider">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Statistik</h3>
                <div class="stats-box">
                    <p id="totalRecords" class="text-4xl font-bold text-blue-600">0</p>
                    <p class="text-sm text-gray-600 mt-2">Total Rekam Medis</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Records Table -->
    <div>
        <div class="records-card">
            <div class="flex justify-end items-center" style="margin-bottom: 16px;">
                <button onclick="openAddRecordModal()" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                    <i class="fas fa-plus" style="margin-right: 6px;"></i>Tambah Record
                </button>
            </div>

            <!-- Table -->
            <div class="border rounded-lg overflow-hidden">
                <table class="w-full records-table">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Dokter</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Klinik</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Diagnosis</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">TD</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Suhu</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody id="recordsTable" class="divide-y"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
