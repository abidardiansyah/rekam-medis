<template>
  <div class="daily">
    <header class="day-tools">
      <span v-for="(entry,key) in queueStatuses" :key="key" class="legend" :class="key">{{ entry.label }} <b>{{ counts[key] || 0 }}</b></span>
      <nav><small>{{ counts.selesai || 0 }}/{{ antreans.length }} selesai</small>
        <button aria-label="Hari sebelumnya" @click="goToPreviousDay">‹</button>
        <strong>{{ formattedDate }}</strong>
        <button aria-label="Hari berikutnya" @click="goToNextDay">›</button>
        <button class="today" @click="goToToday">Hari ini</button>
      </nav>
    </header>
    <section v-for="shift in shiftsWithDoctors" :key="shift.id" class="shift">
      <div class="timeline-grid" :style="getGridStyle(shift)">
        <button class="shift-title" :aria-expanded="!isShiftCollapsed(shift.id)" @click="toggleShift(shift.id)">
          {{ isShiftCollapsed(shift.id) ? '›' : '⌄' }} {{ shift.name }} <small>{{ shift.doctors.length }} dr · {{ shift.visits.length }} ps</small>
        </button>
        <div v-for="hour in getHoursForShift(shift)" :key="hour.hour" class="hour">
          {{ hour.label }}
          <span v-if="isCurrentHour(hour.hour)" class="now-label" :style="{left: 'clamp(30px, ' + clockPosition + '%, calc(100% - 30px))'}">{{ clockLabel }}</span>
        </div>
        <template v-if="!isShiftCollapsed(shift.id)">
          <template v-for="(doctor,index) in shift.doctors" :key="doctor.id">
            <div class="doctor">
              <img v-if="doctor.foto && !failedPhotos.has(doctor.foto)" :src="doctorPhotoUrl(doctor.foto)" alt="" class="avatar doctor-photo" @error="failedPhotos.add(doctor.foto)">
              <b v-else class="avatar">{{ doctor.nama.replace(/^dr[.\s]+/i,'').split(' ').slice(0,2).map(n=>n[0]).join('') }}</b>
              <div><strong :title="doctor.nama">{{ doctor.nama }}</strong>
                <small v-for="assignment in doctor.schedule_assignments" :key="assignment.id">{{ assignment.poli?.nama || 'Poli belum diatur' }} {{ assignment.poli?.kode_antrean ? '('+assignment.poli.kode_antrean+')' : '' }}</small>
              </div>
              <small class="doctor-count" title="Kunjungan selesai / total">{{ doctor.completed }}/{{ doctor.total }}</small>
            </div>
            <div v-for="hour in getHoursForShift(shift)" :key="hour.hour" class="track" :class="{alternate:index%2, current:isCurrentHour(hour.hour)}">
              <i v-if="isCurrentHour(hour.hour)" class="now-line" :style="{left: clockPosition + '%'}"></i>
              <button v-for="event in getEventsForDoctorAtHour(doctor.id,hour.hour,shift)" :key="event.id" class="ticket" :class="[event.status, { dimmed: !matchesSearch(event) }]" :style="getEventPositionInCell(event,shift)" :title="event.pasien.nama" @click="previewVisit(event,$event)">{{ event.pasien.nama }}</button>
            </div>
          </template>
        </template>
      </div>
      <p v-if="!isShiftCollapsed(shift.id) && !shift.doctors.length" class="p-3 text-muted">Tidak ada jadwal dokter</p>
    </section>
    <div ref="preview" popover class="visit-preview">
      <template v-if="selectedEvent">
        <header class="preview-head">
          <b class="preview-avatar">{{ selectedEvent.dokter.nama.replace(/^dr[g]?[.\s]+/i,'').trim().split(/\s+/).slice(0,2).map(word => word[0]).join('') }}</b>
          <span :title="selectedEvent.dokter.nama">{{ selectedEvent.dokter.nama }}</span>
          <button type="button" aria-label="Tutup ringkasan" @click="preview.hidePopover()"><i class="ti ti-x"></i></button>
        </header>
        <h4>{{ selectedEvent.pasien.nama }}</h4>
        <p class="preview-meta">No. RM {{ selectedEvent.pasien.no_rm || '—' }} · Antrean {{ selectedEvent.no_antrean || '—' }}</p>
        <p class="preview-line"><i class="ti ti-clock"></i>{{ (selectedEvent.jam_mulai || selectedEvent.jam_kunjungan).slice(0,5) }} – {{ selectedEvent.jam_selesai?.slice(0,5) || '—' }}<span v-if="durationMinutes !== null">· {{ durationMinutes }} menit</span></p>
        <p class="preview-line"><i class="ti ti-home"></i>{{ previewPoli?.nama || 'Poli belum diatur' }} {{ previewPoli?.kode_antrean ? '(' + previewPoli.kode_antrean + ')' : '' }}</p>
        <div class="preview-status">Status: <b>{{ displayStatus(selectedEvent.status)?.label }}</b></div>
        <footer><button class="preview-call" v-if="selectedEvent.status === 'menunggu' && selectedEvent.poli_id && selectedEvent.tanggal_kunjungan === todayWib()" @click="openCall">Panggil pasien</button>
          <button class="preview-detail" @click="preview.hidePopover(); showDetail(selectedEvent)">Detail</button></footer>
      </template>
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
import { queueStatuses, displayStatus, statusStyle } from '../status'
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue'
import axios from 'axios'

const props = defineProps({
  search: {type:String, default:''},
  selectedDate: Date,
  initialAntreans: Array,
  initialShifts: Array,
  initialDoktersByShift: Object
})

const failedPhotos = ref(new Set())
const doctorPhotoUrl = photo => /^(https?:\/\/|\/)/i.test(photo) ? photo : '/storage/' + photo

const emit = defineEmits(['dateChanged','overview'])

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

const loadError = ref(false)
let requestVersion = 0
const fetchDataForDate = async (date) => {
  const version = ++requestVersion
  loadError.value = false
  loading.value = true
  try {
    const formattedDate = formatDateForAPI(date)
    const response = await axios.get('/antrean-v2', {
      params: { date: formattedDate },
      headers: { 'Accept': 'application/json' }
    })
    
    if (version !== requestVersion) return
    antreans.value = response.data.antreans
    shifts.value = response.data.shifts
    doktersByShift.value = response.data.doktersByShift
  } catch (error) {
    if (version !== requestVersion) return
    loadError.value = true
    console.error('Error fetching data:', error)
  } finally {
    if (version === requestVersion) loading.value = false
  }
}

watch(() => props.selectedDate, (newDate, oldDate) => {
  if (newDate && formatDateForAPI(newDate) !== formatDateForAPI(currentDate.value)) {
    currentDate.value = newDate
    fetchDataForDate(newDate)
  }
})

const syncQueue = event => {
  if (event.key === 'dentalio:antrean-updated') fetchDataForDate(currentDate.value)
}
onUnmounted(() => window.removeEventListener('storage', syncQueue))
onMounted(() => {
  window.addEventListener('storage', syncQueue)
  if (formatDateForAPI(currentDate.value) !== todayWib() || !props.initialShifts?.length) {
    fetchDataForDate(currentDate.value)
  }
})

const counts = computed(() => antreans.value.reduce((sum,event) => {
  sum[event.status] = (sum[event.status] || 0) + 1
  return sum
}, {}))
const searchTerm = computed(() => props.search.trim().toLowerCase())
const matchesSearch = event => !searchTerm.value || event.pasien?.nama?.toLowerCase().includes(searchTerm.value)
const shiftsWithDoctors = computed(() => shifts.value.map(shift => {
  const hours = getHoursForShift(shift).map(slot => slot.hour)
  const doctors = doktersByShift.value[shift.id] || []
  const visits = antreans.value.filter(event => doctors.some(d => d.id === event.dokter_id) && (!event.work_schedule_id || event.work_schedule_id === shift.id) && hours.includes(Number((event.jam_mulai || event.jam_kunjungan).slice(0,2))))
  return {...shift, visits, doctors: doctors.map(doctor => {
    const bookings = visits.filter(event => event.dokter_id === doctor.id)
    return {...doctor, total: bookings.length, completed: bookings.filter(event => event.status === 'selesai').length}
  })}
}))
const clock = ref(new Date())
const clockFormat = new Intl.DateTimeFormat('en-GB', {
  timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
})
const clockLabel = computed(() => clockFormat.format(clock.value))
const currentMinute = computed(() => clockLabel.value.slice(0,5))
const activeShift = computed(() => shifts.value.find(shift => {
  const start = shift.start_time.slice(0,5), end = shift.end_time.slice(0,5)
  const time = currentMinute.value
  return start < end ? start <= time && time < end : time >= start || time < end
}))
const overview = computed(() => ({
  loading: loading.value,
  error: loadError.value,
  total: antreans.value.length,
  completed: counts.value.selesai || 0,
  doctors: new Set(Object.values(doktersByShift.value).flat().map(doctor => doctor.id)).size,
  shift: activeShift.value
}))
watch(overview, value => emit('overview', value), { immediate:true })

const clockPosition = computed(() => (clock.value.getUTCMinutes() * 60 + clock.value.getUTCSeconds()) / 36)
let clockTimer
function syncClock() {
  clearTimeout(clockTimer)
  clock.value = new Date()
  clockTimer = setTimeout(syncClock, 1000 - clock.value.getMilliseconds())
}
onMounted(() => {
  syncClock()
  document.addEventListener('visibilitychange', syncClock)
})
onUnmounted(() => {
  clearTimeout(clockTimer)
  document.removeEventListener('visibilitychange', syncClock)
})
const isCurrentHour = hour => formatDateForAPI(currentDate.value) === todayWib() && Number(clockLabel.value.slice(0,2)) === hour
const previewPoli = computed(() => selectedEvent.value?.poli || selectedEvent.value?.schedule_assignment?.poli)
const durationMinutes = computed(() => {
  const event = selectedEvent.value
  const start = event?.jam_mulai || event?.jam_kunjungan
  if (!start || !event.jam_selesai) return null
  const minutes = time => Number(time.slice(0,2)) * 60 + Number(time.slice(3,5))
  return (minutes(event.jam_selesai) - minutes(start) + 1440) % 1440
})
const preview = ref(null)
async function previewVisit(event, click) {
  if (!preview.value.showPopover) return showDetail(event)
  const rect = click.currentTarget.getBoundingClientRect()
  selectedEvent.value = event
  await nextTick()
  preview.value.showPopover()
  const panel = preview.value
  panel.style.left = Math.max(8,Math.min(rect.left,innerWidth-panel.offsetWidth-8))+'px'
  panel.style.top = (rect.bottom+panel.offsetHeight+8 < innerHeight ? rect.bottom+4 : Math.max(8,rect.top-panel.offsetHeight-4))+'px'
}
function openCall() {
  preview.value.hidePopover()
  showDetail(selectedEvent.value)
  callDialog.value.showModal()
}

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
    gridTemplateColumns: `195px repeat(${hours.length}, minmax(95px,1fr))`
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
  const newDate = new Date(todayWib() + 'T12:00:00')
  currentDate.value = newDate
  fetchDataForDate(newDate)
  emit('dateChanged', newDate)
}
</script>

<style scoped>
.daily {font-size:13px}
.day-tools,.day-tools nav,.visit-preview footer {display:flex;align-items:center;flex-wrap:wrap;gap:6px}
.day-tools nav {margin-inline-start:auto}
.day-tools nav button {background:#eef0f7;color:#363c60;padding:5px 11px;border-radius:20px}
.day-tools nav .today {background:#363c60;color:white}
.legend {display:inline-flex;align-items:center;gap:5px;border-radius:20px;padding:4px 9px;color:#30354f}
.legend b {background:#ffffffc9;border-radius:12px;padding:0 5px}
.menunggu {background:#ffdcba}.dipanggil {background:#bcefdc}.diperiksa {background:#d7cffb}.selesai {background:#e1e5ec}.batal {background:#ffc8d8}
.shift {overflow-x:auto;margin-top:15px;padding-bottom:3px}
.timeline-grid {display:grid}
.hour,.shift-title {height:30px;align-content:center;text-align:start;font-size:12px}
.hour {position:relative;color:#727d99;padding-inline:6px}
.shift-title {font-weight:700;text-transform:uppercase}.shift-title small,.doctor small {font-weight:400;color:#79849e}
.doctor {display:flex;align-items:center;gap:9px;min-width:0;padding-right:8px}
.doctor div {min-width:0}.doctor strong,.doctor small {display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.doctor-count {margin-inline-start:auto;background:#8593b416;border-radius:12px;padding:2px 5px;flex:none}
.avatar.doctor-photo {padding:0;object-fit:cover}
.avatar {width:32px;height:32px;flex:none;display:grid;place-items:center;background:#e2e8ff;color:#474e9e;border-radius:50%;padding:7px;font-size:11px}
.track {position:relative;height:48px;background:#edf1fa;border-inline-start:1px solid #d9e2f4}
.track.alternate {background:#f7f8fc}.track.current {background:#e4e2fa}
.now-label,.now-line {position:absolute}.now-label {top:2px;background:#383d60;color:white;border-radius:12px;padding:2px 5px;transform:translateX(-50%)}
.now-line {inset-block:0;border-left:1px dashed #7466ce}
.ticket {position:absolute;border-radius:18px;height:28px;min-width:9px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:0 8px;color:#30354f;text-align:start;font-size:12px}
.ticket.dimmed:not(:focus-visible) {opacity:.18}
.ticket.batal {text-decoration:line-through}.ticket:hover,.ticket:focus-visible {outline:1px dashed currentColor}
.visit-preview {position:fixed;inset:auto;margin:0;border:1px solid #edf0f7;border-radius:16px;padding:14px;width:min(272px,calc(100vw - 16px));background:white;color:#353959;box-shadow:0 16px 44px #28355426;font-size:12px;line-height:1.5}
.preview-head,.preview-line,.preview-status {display:flex;align-items:center;gap:7px}
.preview-head {font-size:11px;color:#697298;margin-bottom:10px}
.preview-head span {flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.preview-head button {width:24px;height:24px}
.preview-avatar {display:grid;place-items:center;background:#dce6ff;color:#4558af;width:22px;height:22px;border-radius:50%;font-size:9px}
.visit-preview h4 {font-size:14px;font-weight:700;margin:0}
.preview-meta,.preview-status {color:#697298}
.preview-line {margin-top:10px}.preview-line i {color:#8992b1}
.preview-status {border-top:1px solid #edf0f7;margin-top:10px;padding-top:10px}
.preview-status b,.preview-call {color:white;background:#373b60;border-radius:20px}
.preview-status b {padding:3px 9px;font-size:11px}
.visit-preview footer {margin-top:10px}
.visit-preview footer button {height:32px;font-weight:600;padding:0 14px}
.preview-call {flex:1}.preview-detail {border:1px solid #dfe4f2;border-radius:20px;margin-inline-start:auto}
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
