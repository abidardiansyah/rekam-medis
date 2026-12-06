<template>
  <section class="month">
    <header class="toolbar">
      <span v-for="(entry,key) in queueStatuses" :key="key" class="pill" :class="key">{{ entry.label }} <b>{{ totals[key] || 0 }}</b></span>
      <nav><span><i class="ti ti-circle-check"></i> {{ totals.selesai || 0 }}/{{ visits.length }} selesai</span>
        <button aria-label="Bulan sebelumnya" @click="move(-1)">‹</button>
        <strong><i class="ti ti-calendar"></i> {{ label }}</strong>
        <button aria-label="Bulan berikutnya" @click="move(1)">›</button>
        <button class="today-button" @click="cursor = new Date()">Hari ini</button>
      </nav>
    </header>
    <p v-if="loading" role="status">Memuat kalender…</p>
    <p v-else-if="error" role="alert">Gagal memuat kalender. <button @click="retry++">Coba lagi</button></p>
    <template v-else>
      <div class="metrics">
        <div v-for="stat in metrics" :key="stat[0]"><small>{{ stat[0] }}</small><strong>{{ stat[1] }}</strong> {{ stat[2] }}</div>
      </div>
      <div class="scroll"><div class="grid-month">
        <strong v-for="name in ['Min','Sen','Sel','Rab','Kam','Jum','Sab']" :key="name" class="weekday">{{ name }}</strong>
        <button v-for="day in days" :key="day.key" class="cell" :class="{outside:!day.inside,today:day.key===today}" @click="openDay(day.date)">
          <span class="day-heading"><b>{{ day.date.getDate() }}</b><small v-if="day.events.length">{{ day.events.length }} ps</small></span>
          <span v-if="day.events.length" class="bar"><i v-for="(_,status) in queueStatuses" :key="status" :class="status" :style="{flexGrow:day.counts[status] || 0}"></i></span>
          <span v-for="event in day.events.slice(0,2)" :key="event.id" class="patient" :class="event.status">{{ event.pasien?.nama }}</span>
          <small v-if="day.events.length>2" class="more">+{{ day.events.length-2 }} lainnya</small>
        </button>
      </div></div>
    </template>
  </section>
</template>
<script setup>
import { computed, ref, watch } from 'vue'
import axios from 'axios'
import { queueStatuses } from '../status'

const props = defineProps({ selectedDate: Date, search: String })
const emit = defineEmits(['dateSelected','switchToDay'])
const cursor = ref(props.selectedDate || new Date())
const rows = ref([])
const loading = ref(false)
const error = ref(false)
const retry = ref(0)
const dateKey = date => [date.getFullYear(), String(date.getMonth()+1).padStart(2,'0'), String(date.getDate()).padStart(2,'0')].join('-')
const month = computed(() => dateKey(cursor.value).slice(0,7))
const today = new Intl.DateTimeFormat('sv-SE',{timeZone:'Asia/Jakarta'}).format(new Date())
const label = computed(() => cursor.value.toLocaleDateString('id-ID',{month:'long',year:'numeric'}))
function move(offset) { cursor.value = new Date(cursor.value.getFullYear(),cursor.value.getMonth()+offset,1) }
function openDay(date) { emit('dateSelected',date); emit('switchToDay') }

watch([month,retry], async ([value], old, cleanup) => {
  const controller = new AbortController()
  cleanup(() => controller.abort())
  loading.value = true
  error.value = false
  rows.value = []
  try {
    const { data } = await axios.get('/antrean-v2',{params:{month:value},signal:controller.signal,headers:{Accept:'application/json'}})
    if (!controller.signal.aborted) rows.value = data.antreans
  } catch {
    if (!controller.signal.aborted) error.value = true
  } finally {
    if (!controller.signal.aborted) loading.value = false
  }
},{immediate:true})

const byDate = computed(() => {
  const groups = {}
  const query = (props.search || '').trim().toLowerCase()
  for (const visit of rows.value) {
    if (query && !visit.pasien?.nama?.toLowerCase().includes(query)) continue
    const key = visit.tanggal_kunjungan.slice(0,10)
    ;(groups[key] ||= []).push(visit)
  }
  return groups
})
function counts(events) {
  return events.reduce((sum,event) => { sum[event.status] = (sum[event.status] || 0)+1; return sum },{})
}
const days = computed(() => {
  const year = cursor.value.getFullYear(), index = cursor.value.getMonth()
  const offset = new Date(year,index,1).getDay()
  const length = Math.ceil((offset + new Date(year,index+1,0).getDate())/7)*7
  return Array.from({length}, (_,i) => {
    const date = new Date(year,index,1+i-offset)
    const key = dateKey(date), events = byDate.value[key] || []
    return {date,key,events,inside:date.getMonth()===index,counts:counts(events)}
  })
})
const activeDays = computed(() => days.value.filter(day => day.inside && day.events.length))
const visits = computed(() => activeDays.value.flatMap(day => day.events))
const totals = computed(() => counts(visits.value))
const metrics = computed(() => {
  const total = visits.value.length, cancelled = totals.value.batal || 0
  const busiest = activeDays.value.reduce((best,day) => !best || day.events.length>best.events.length ? day : best,null)
  return [
    ['Total kunjungan',total,'pasien'],
    ['Rata-rata per hari',Math.round(total/(activeDays.value.length || 1)),'pasien'],
    ['Hari tersibuk',busiest?.date.toLocaleDateString('id-ID',{weekday:'short',day:'numeric',month:'short'}) || '—',busiest ? busiest.events.length+' pasien' : ''],
    ['Tingkat pembatalan',(cancelled/(total || 1)).toLocaleString('id-ID',{style:'percent',maximumFractionDigits:1}),cancelled+' batal']
  ]
})
</script>
<style scoped>
.month {font-size:12px;--line:#dce4f6;--soft:#f7f9fd;color:#343957}
.toolbar,.toolbar nav,.pill,.day-heading {display:flex;align-items:center;gap:6px}
.toolbar,.toolbar nav {flex-wrap:wrap}.toolbar nav {margin-inline-start:auto}.toolbar nav span {padding-inline:6px}
.toolbar button,.pill,.day-heading small {border-radius:20px;padding:4px 9px;background:#f1f3f9}
.toolbar .today-button,.today .day-heading b {background:#373c60;color:white}
.pill b {border-radius:12px;background:#ffffffc9;padding:0 5px}
.metrics {display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:12px 0}
.metrics div {padding:8px 12px;border:1px solid var(--line);border-radius:12px;background:var(--soft);color:#73809e}
.metrics small {display:block}.metrics strong {font-size:15px;color:#343957}
.scroll {overflow:auto;border:1px solid var(--line);border-radius:14px}
.grid-month {display:grid;grid-template-columns:repeat(7,minmax(0,1fr));min-width:650px}
.weekday,.cell {border-inline-end:1px solid var(--line);border-bottom:1px solid var(--line)}
.weekday {background:var(--soft);font-size:10px;letter-spacing:.06em;padding:9px;text-transform:uppercase;color:#7884a2}
.cell {display:flex;flex-direction:column;gap:4px;min-height:122px;padding:8px;text-align:start}
.cell:hover,.cell.today {background:#f4f1ff;outline:1px solid #7563ff;outline-offset:-1px}
.outside {background:repeating-linear-gradient(135deg,#f7f9fd 0 6px,#e3e8f4 6px 7px)}
.day-heading {justify-content:space-between}.day-heading b {border-radius:50%;padding:2px 6px}.day-heading small {padding:1px 6px}
.patient {border-radius:16px;padding:2px 9px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
.menunggu {background:#ffdcba}.dipanggil {background:#bcefdc}.diperiksa {background:#d7cffb}.selesai {background:#e1e5ec}.batal {background:#ffc8d8}.patient.batal {text-decoration:line-through}
.bar {height:4px;display:flex;overflow:hidden;border-radius:5px}.bar i {flex-basis:0;filter:saturate(1.8) brightness(.89)}
.more {color:#6657cd}
@media(max-width:760px){.metrics{grid-template-columns:repeat(2,1fr)}.toolbar nav{margin:6px 0}}
</style>
