<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-2">
        <button @click="goToPreviousDay" class="btn btn-sm btn-outline-secondary">
          <i class="ti ti-chevron-left"></i>
        </button>
        <button @click="goToToday" class="btn btn-sm btn-primary">Hari Ini</button>
        <button @click="goToNextDay" class="btn btn-sm btn-outline-secondary">
          <i class="ti ti-chevron-right"></i>
        </button>
      </div>
      <h2 class="text-lg font-semibold">{{ formattedDate }}</h2>
    </div>

    <!-- Shift Sections -->
    <div v-for="shift in shiftsWithDoctors" :key="shift.id" class="border rounded-lg bg-white shadow-sm overflow-hidden mb-4">
      <!-- Shift Header -->
      <div @click="toggleShift(shift.id)" class="px-6 py-3 border-b flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 cursor-pointer hover:from-gray-100 hover:to-gray-200 transition-colors" :style="{ borderLeftWidth: '4px', borderLeftColor: shift.color }">
        <div class="flex items-center gap-3">
          <i :class="['ti', isShiftCollapsed(shift.id) ? 'ti-chevron-right' : 'ti-chevron-down', 'text-gray-600']"></i>
          <div>
            <h3 class="font-semibold text-gray-900">{{ shift.name }}</h3>
            <p class="text-sm text-gray-500">{{ shift.start_time }} - {{ shift.end_time }}</p>
          </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold text-white" :style="{ backgroundColor: shift.color }">
          {{ shift.doctors.length }} {{ shift.doctors.length === 1 ? 'Doctor' : 'Doctors' }}
        </span>
      </div>

      <!-- Horizontal Timeline -->
      <div v-show="!isShiftCollapsed(shift.id)" class="overflow-x-auto" style="overflow-y: visible;">
        <!-- Empty State with Skeleton -->
        <div v-if="shift.doctors.length === 0" class="p-8">
          <div class="flex flex-col items-center gap-4 text-center">
            <!-- Animated Icon -->
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center animate-pulse">
              <i class="ti ti-calendar-off text-4xl text-gray-400"></i>
            </div>
            
            <!-- Message -->
            <div class="space-y-2">
              <p class="text-gray-600 font-semibold text-base">Tidak ada jadwal dokter</p>
              <p class="text-sm text-gray-500">Belum ada dokter yang terjadwal pada shift ini</p>
            </div>
            
            <!-- Skeleton Cards -->
            <div class="w-full max-w-2xl mt-4 space-y-3">
              <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg animate-pulse">
                <div class="w-12 h-12 rounded-full bg-gray-200"></div>
                <div class="flex-1 space-y-2">
                  <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                  <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                </div>
              </div>
              <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg animate-pulse">
                <div class="w-12 h-12 rounded-full bg-gray-200"></div>
                <div class="flex-1 space-y-2">
                  <div class="h-4 bg-gray-200 rounded w-2/3"></div>
                  <div class="h-3 bg-gray-200 rounded w-1/3"></div>
                </div>
              </div>
              <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg animate-pulse">
                <div class="w-12 h-12 rounded-full bg-gray-200"></div>
                <div class="flex-1 space-y-2">
                  <div class="h-4 bg-gray-200 rounded w-4/5"></div>
                  <div class="h-3 bg-gray-200 rounded w-2/5"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Timeline Grid -->
        <div v-else class="timeline-grid" :style="getGridStyle(shift)">
          <!-- Time Header -->
          <div class="timeline-header-cell">
            <span class="text-sm font-semibold text-gray-700">Dokter</span>
          </div>
          <div v-for="hour in getHoursForShift(shift)" :key="`header-${hour.hour}`" class="timeline-time-cell">
            <span class="text-xs font-semibold text-gray-600">{{ hour.label }}</span>
          </div>

          <!-- Doctor Rows -->
          <template v-for="(doctor, index) in shift.doctors" :key="doctor.id">
            <!-- Doctor Name Column -->
            <div :class="['timeline-doctor-cell', index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50']">
              <img :src="doctor.foto || 'https://i.pravatar.cc/150?img=1'" :alt="doctor.nama" class="w-9 h-9 rounded-full object-cover flex-shrink-0" />
              <div class="flex-1 min-w-0">
                <div class="text-sm font-semibold text-gray-900 truncate">{{ doctor.nama }}</div>
                <div v-for="assignment in doctor.schedule_assignments" :key="assignment.id" class="text-xs text-gray-500">
                  {{ assignment.poli?.nama || 'Poli belum diatur' }}<span v-if="assignment.poli?.kode_antrean"> ({{ assignment.poli.kode_antrean }})</span>
                </div>
              </div>
            </div>

            <!-- Timeline Cells -->
            <div v-for="hour in getHoursForShift(shift)" :key="`${doctor.id}-${hour.hour}`" :class="['timeline-track-cell', index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50']">
              <div v-for="event in getEventsForDoctorAtHour(doctor.id, hour.hour, shift)" :key="event.id" :style="getEventPositionInCell(event, shift)" class="timeline-event">
                 <div class="event-card" :style="statusStyle(event.status)" :title="displayStatus(event.status)?.label" @click="showDetail(event)">
                  <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background: currentColor"></div>
                  <span class="text-xs font-medium">{{ event.pasien.nama }}</span>
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>

    <dialog ref="callDialog" class="call-dialog" aria-labelledby="call-heading" aria-describedby="call-description">
      <form method="dialog">
        <div class="call-content">
          <span class="call-icon" aria-hidden="true"><i class="ti ti-speakerphone"></i></span>
          <h3 id="call-heading">Panggil pasien?</h3>
          <p id="call-description">Panggil nomor antrean <strong>{{ selectedEvent?.no_antrean }}</strong>
            ke <strong>{{ selectedEvent?.poli?.nama }}</strong> sekarang?</p>
        </div>
        <div class="modal-footer">
          <button class="queue-action secondary" autofocus>Batal</button>
          <button type="button" class="queue-action primary" @click="confirmCall">Ya, panggil</button>
        </div>
      </form>
    </dialog>

    <!-- Detail Modal -->
    <div v-if="showDetailDialog" class="modal-overlay" @click="closeDialog">
      <div class="modal-container" @click.stop>
        <div class="modal-header">
          <h3 class="modal-title">Detail Antrean</h3>
          <button @click="closeDialog" class="modal-close-btn">
            <i class="ti ti-x text-xl"></i>
          </button>
        </div>
        
        <div v-if="selectedEvent" class="modal-body">
          <div class="modal-field">
            <label class="modal-label">Nama Pasien</label>
            <p class="modal-value font-semibold">{{ selectedEvent.pasien.nama }}</p>
          </div>
          
          <div class="modal-field">
            <label class="modal-label">Dokter</label>
            <p class="modal-value">{{ selectedEvent.dokter.nama }}</p>
          </div>
          
          <div class="modal-field">
            <label class="modal-label">Keluhan</label>
            <p class="modal-value">{{ selectedEvent.keluhan || '-' }}</p>
          </div>
          
          <div class="modal-grid">
            <div class="modal-field">
              <label class="modal-label">Poli</label>
              <p v-if="selectedEvent.poli || selectedEvent.schedule_assignment?.poli" class="modal-value">
                {{ (selectedEvent.poli || selectedEvent.schedule_assignment.poli).nama }}
              </p>
              <select v-else-if="selectedEvent.status === 'menunggu'" v-model="chosenPoli" aria-label="Pilih poli" class="form-select">
                <option value="">Pilih poli</option>
                <option v-for="poli in polis" :key="poli.id" :value="poli.id">{{ poli.nama }}</option>
              </select>
              <p v-else class="modal-value">Belum tercatat</p>
            </div>
            <div class="modal-field">
              <label class="modal-label">Nomor Antrean</label>
              <p class="modal-value font-semibold">{{ selectedEvent.no_antrean || 'Belum terbit' }}</p>
            </div>
          </div>
          <div class="modal-grid">
            <div class="modal-field">
              <label class="modal-label">Jam Kunjungan</label>
              <p class="modal-value">
                {{ (selectedEvent.jam_mulai || selectedEvent.jam_kunjungan).slice(0, 5) }}<template v-if="selectedEvent.jam_selesai"> – {{ selectedEvent.jam_selesai.slice(0, 5) }}</template>
              </p>
            </div>
            <div class="modal-field">
              <label class="modal-label">No. Registrasi</label>
              <p class="modal-value">{{ selectedEvent.no_registrasi }}</p>
            </div>
          </div>
          
          <div class="modal-field">
            <label class="modal-label">Status</label>
            <span class="modal-badge" :style="statusStyle(selectedEvent.status)">
              {{ displayStatus(selectedEvent.status)?.label }}
            </span>
          </div>
        </div>
        
        <p v-if="actionError" role="alert" class="px-6 text-red-600">{{ actionError }}</p>
        <div class="modal-footer">
          <button type="button" class="queue-action secondary" :disabled="busy" @click="closeDialog">Tutup</button>
          <template v-if="selectedEvent?.status === 'menunggu'">
            <button v-if="!selectedEvent.poli_id" type="button" class="queue-action primary" :disabled="busy || !chosenPoli" @click="updateQueue('nomor')">
              Terbitkan nomor poli
            </button>
            <button v-else-if="selectedEvent.tanggal_kunjungan === todayWib()" type="button" class="queue-action primary" :disabled="busy" @click="callDialog.showModal()">
              <i class="ti ti-speakerphone" aria-hidden="true"></i> Panggil
            </button>
          </template>
          <button v-if="selectedEvent?.status === 'dipanggil' && selectedEvent.tanggal_kunjungan === todayWib()" type="button" class="queue-action primary" :disabled="busy" @click="updateQueue('periksa')">Mulai pemeriksaan</button>
          <button v-if="selectedEvent?.status === 'diperiksa'" type="button" class="queue-action primary" :disabled="busy" @click="updateQueue('selesai')">Akhiri pemeriksaan</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { displayStatus, statusStyle } from '../status'
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  selectedDate: Date,
  initialAntreans: Array,
  initialShifts: Array,
  initialDoktersByShift: Object
})

const emit = defineEmits(['dateChanged'])

const currentDate = ref(props.selectedDate || new Date())
const selectedEvent = ref(null)
const showDetailDialog = ref(false)
const antreans = ref(props.initialAntreans || [])
const shifts = ref(props.initialShifts || [])
const doktersByShift = ref(props.initialDoktersByShift || {})
const loading = ref(false)
const collapsedShifts = ref({})

const formattedDate = computed(() => {
  return currentDate.value.toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
})

const formatDateForAPI = (date) => {
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  return `${year}-${month}-${day}`
}

const fetchDataForDate = async (date) => {
  loading.value = true
  try {
    const formattedDate = formatDateForAPI(date)
    const response = await axios.get('/antrean-v2', {
      params: { date: formattedDate },
      headers: { 'Accept': 'application/json' }
    })
    
    antreans.value = response.data.antreans
    shifts.value = response.data.shifts
    doktersByShift.value = response.data.doktersByShift
  } catch (error) {
    console.error('Error fetching data:', error)
  } finally {
    loading.value = false
  }
}

watch(() => props.selectedDate, (newDate, oldDate) => {
  if (newDate && newDate !== oldDate) {
    currentDate.value = newDate
    fetchDataForDate(newDate)
  }
})

onMounted(() => {
  if (!props.initialShifts || props.initialShifts.length === 0) {
    fetchDataForDate(currentDate.value)
  }
})

const shiftsWithDoctors = computed(() => {
  return shifts.value.map(shift => ({
    ...shift,
    doctors: doktersByShift.value[shift.id] || []
  }))
})

const toggleShift = (shiftId) => {
  collapsedShifts.value[shiftId] = !collapsedShifts.value[shiftId]
}

const isShiftCollapsed = (shiftId) => {
  return collapsedShifts.value[shiftId] || false
}

const getHoursForShift = (shift) => {
  const startHour = parseInt(shift.start_time.split(':')[0])
  const endHour = parseInt(shift.end_time.split(':')[0])
  const hourCount = (endHour - startHour + 24) % 24 || 24
  
  return Array.from({ length: hourCount }, (_, i) => {
    const hour = (startHour + i) % 24
    return { hour, label: `${String(hour).padStart(2, '0')}:00` }
  })
}

const getGridStyle = (shift) => {
  const hours = getHoursForShift(shift)
  return {
    gridTemplateColumns: `224px repeat(${hours.length}, 1fr)`
  }
}

const getEventsForDoctorAtHour = (doctorId, hour, shift) => {
  return antreans.value.filter(a => {
    if (a.dokter_id !== doctorId || (a.work_schedule_id && a.work_schedule_id !== shift.id)) return false
    
    // Use jam_mulai if available, otherwise jam_kunjungan
    const startTime = a.jam_mulai || a.jam_kunjungan
    const eventHour = parseInt(startTime.split(':')[0])
    
    return eventHour === hour
  }).sort((a, b) => {
    const aStart = a.jam_mulai || a.jam_kunjungan
    const bStart = b.jam_mulai || b.jam_kunjungan
    return aStart.localeCompare(bStart)
  })
}

const getEventPositionInCell = (event, shift) => {
  // Use jam_mulai and jam_selesai if available
  const startTime = event.jam_mulai || event.jam_kunjungan
  const endTime = event.jam_selesai || event.jam_kunjungan
  
  const [startHour, startMinute] = startTime.split(':').map(Number)
  const [endHour, endMinute] = endTime.split(':').map(Number)
  
  // Calculate position within the hour cell (0-100%)
  const minutePercent = (startMinute / 60) * 100
  
  // Calculate duration in minutes
  const startTotalMinutes = startHour * 60 + startMinute
  const endTotalMinutes = endHour * 60 + endMinute
  const durationMinutes = endTotalMinutes - startTotalMinutes
  
  // Calculate width as percentage of one hour cell
  // If duration spans multiple hours, it will overflow to next cells
  const widthPercent = (durationMinutes / 60) * 100
  
  // Z-index based on start minute to prevent overlap
  const zIndex = 10 + startMinute
  
  return {
    left: `${minutePercent}%`,
    width: `${widthPercent}%`,
    top: '50%',
    transform: 'translateY(-50%)',
    zIndex: zIndex
  }
}

const polis = window.polisAntrean || []
const chosenPoli = ref('')
const busy = ref(false)
const actionError = ref('')
const todayWib = () => new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Jakarta' }).format(new Date())

const callDialog = ref(null)

const confirmCall = () => {
  callDialog.value.close()
  updateQueue('panggil')
}

const updateQueue = async (action) => {
  const visit = selectedEvent.value
  if (!visit || busy.value) return
  busy.value = true
  actionError.value = ''
  try {
    const payload = action === 'nomor' ? { poli_id: chosenPoli.value } : {}
    const response = await axios.post(`/antrean-v2/${visit.id}/${action}`, payload, {
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    if (typeof response.data !== 'object') throw new Error()
    Object.assign(visit, response.data)
    // Wake open waiting-room tabs after the server commits the change.
    try {
      localStorage.setItem('dentalio:antrean-updated', JSON.stringify([visit.id, action, Date.now()]))
    } catch {
      // Displays also synchronize independently when browser storage is unavailable.
    }
  } catch (error) {
    actionError.value = error.response?.data?.message || 'Gagal memperbarui antrean. Silakan muat ulang halaman.'
  } finally {
    busy.value = false
  }
}

const showDetail = (event) => {
  chosenPoli.value = event.schedule_assignment?.poli?.id || ''
  actionError.value = ''
  selectedEvent.value = event
  showDetailDialog.value = true
}

const closeDialog = () => {
  if (busy.value) return
  showDetailDialog.value = false
  selectedEvent.value = null
}

const goToPreviousDay = () => {
  const newDate = new Date(currentDate.value)
  newDate.setDate(newDate.getDate() - 1)
  currentDate.value = newDate
  fetchDataForDate(newDate)
  emit('dateChanged', newDate)
}

const goToNextDay = () => {
  const newDate = new Date(currentDate.value)
  newDate.setDate(newDate.getDate() + 1)
  currentDate.value = newDate
  fetchDataForDate(newDate)
  emit('dateChanged', newDate)
}

const goToToday = () => {
  const newDate = new Date()
  currentDate.value = newDate
  fetchDataForDate(newDate)
  emit('dateChanged', newDate)
}
</script>

<style scoped>
.timeline-grid {
  display: grid;
  min-width: 1200px;
  border-collapse: collapse;
  overflow: visible;
}

.timeline-header-cell {
  background: linear-gradient(to right, rgb(249 250 251), rgb(243 244 246));
  border-right: 1px solid rgb(229 231 235);
  border-bottom: 1px solid rgb(229 231 235);
  padding: 10px 16px;
  display: flex;
  align-items: center;
  background-color: white;
  overflow: visible;
}

.timeline-time-cell {
  background: linear-gradient(to right, rgb(249 250 251), rgb(243 244 246));
  border-right: 1px solid rgb(229 231 235);
  border-bottom: 1px solid rgb(229 231 235);
  padding: 10px 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  overflow: visible;
}

.timeline-doctor-cell {
  border-right: 1px solid rgb(229 231 235);
  border-bottom: 1px solid rgb(229 231 235);
  padding: 10px 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  min-height: 64px;
  overflow: visible;
}

.timeline-track-cell {
  border-right: 1px solid rgb(229 231 235);
  border-bottom: 1px solid rgb(229 231 235);
  position: relative;
  min-height: 64px;
  overflow: visible;
}

.timeline-event {
  position: absolute;
  padding: 0;
  z-index: 10;
  overflow: visible;
  pointer-events: auto;
}

.event-card {
  height: 32px;
  border-radius: 6px;
  padding: 0 10px;
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  transition: all 0.2s;
  border-width: 1px;
  border-style: solid;
  box-sizing: border-box;
  white-space: nowrap;
  overflow: hidden;
  position: relative;
  z-index: 10;
  min-width: 60px;
  pointer-events: auto;
}

.event-card span {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  flex: 1;
  min-width: 0;
}

.event-card:hover {
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
  transform: scale(1.02);
  z-index: 100 !important;
}

/* Modal Styles */
.call-dialog {
  margin: auto;
  padding: 0;
  width: min(390px, calc(100vw - 32px));
  border: 0;
  border-radius: 16px;
  background: white;
  color: #172033;
  box-shadow: 0 24px 70px #0f172a35;
}
.call-dialog::backdrop { background: rgb(15 23 42 / 32%); }
.call-content { padding: 24px; }
.call-icon {
  display: inline-grid;
  place-items: center;
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: #eaf1ff;
  color: #245ac9;
  font-size: 22px;
}
.call-content h3 { margin: 14px 0 6px; font-size: 20px; font-weight: 600; }
.call-content p { margin: 0; line-height: 1.55; color: #475569; }
@media (prefers-reduced-motion: no-preference) {
  .call-dialog[open] { animation: call-enter 180ms ease-out; }
  .call-dialog[open]::backdrop { animation: call-dim 180ms ease-out; }
}
@keyframes call-enter {
  from { opacity: 0; transform: translateY(8px) scale(.98); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes call-dim { from { opacity: 0; } to { opacity: 1; } }

.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(0, 0, 0, 0.5);
  padding: 16px;
}

.modal-container {
  background-color: white;
  border-radius: 12px;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  max-width: 500px;
  width: 100%;
  max-height: calc(100vh - 48px);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px;
  border-bottom: 1px solid rgb(229 231 235);
}

.modal-title {
  font-size: 18px;
  font-weight: 600;
  color: rgb(17 24 39);
  margin: 0;
}

.modal-close-btn {
  color: rgb(156 163 175);
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  transition: all 0.2s;
}

.modal-close-btn:hover {
  color: rgb(75 85 99);
  background-color: rgb(243 244 246);
}

.modal-body {
  padding: 24px;
  overflow-y: auto;
  flex: 1;
}

.modal-field {
  margin-bottom: 16px;
}

.modal-field:last-child {
  margin-bottom: 0;
}

.modal-label {
  display: block;
  font-size: 14px;
  font-weight: 500;
  color: rgb(107 114 128);
  margin-bottom: 4px;
}

.modal-value {
  font-size: 16px;
  color: rgb(17 24 39);
  margin: 0;
}

.modal-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-bottom: 16px;
}

.modal-badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 9999px;
  font-size: 12px;
  font-weight: 600;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  gap: 10px;
}

.queue-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 42px;
  padding: 8px 18px;
  border: 1px solid transparent;
  border-radius: 8px;
  font: inherit;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.queue-action.secondary { background: white; color: #334155; border-color: #cbd5e1; }
.queue-action.secondary:hover { background: #f1f5f9; }
.queue-action.primary { background: #245ac9; color: white; }
.queue-action.primary:hover { background: #194ba9; }
.queue-action:focus-visible { outline: 2px solid #245ac9; outline-offset: 3px; }
.queue-action:disabled { opacity: .55; cursor: default; }
</style>
