<template>
  <div class="queue-page">
    <QueueOverview :summary="summary" :selected-date="selectedDate" :month-view="currentView === 'month'" />
    <div class="card scheduler"><div class="card-body">
        <header class="tools">
          <button v-for="tab in ['day','month']" :key="tab" :aria-pressed="currentView === tab" @click="currentView = tab">{{ tab === 'day' ? 'Timeline harian' : 'Bulanan' }}</button>
          <small>V2 · Experimental</small>
          <input v-model="search" type="search" aria-label="Cari pasien" placeholder="Cari pasien">
          <a href="/registrasi/create">＋ Daftarkan pasien</a>
        </header>
        <!-- Day View -->
        <AntreanDayView @overview="summary = $event" v-show="currentView === 'day'" :search="search" :selectedDate="selectedDate" :initialAntreans="antreans" :initialShifts="shifts" :initialDoktersByShift="doktersByShift" @dateChanged="fetchDataForDate" />

        <!-- Month View -->
        <AntreanMonthView :search="search" v-if="currentView === 'month'" :selectedDate="selectedDate" @switchToDay="switchToDay" @dateSelected="handleDateSelected" />
      </div>
    </div>
  </div>
</template>

<script setup>
import QueueOverview from './QueueOverview.vue'
import { ref } from 'vue'
import AntreanDayView from './AntreanDayView.vue'
import AntreanMonthView from './AntreanMonthView.vue'

const props = defineProps({
  antreans: Array,
  shifts: Array,
  doktersByShift: Object
})

const search = ref('')
const currentView = ref('day')
const selectedDate = ref(new Date(new Intl.DateTimeFormat('sv-SE',{timeZone:'Asia/Jakarta'}).format(new Date()) + 'T12:00:00'))
const summary = ref(null)

const handleDateSelected = (date) => {
  selectedDate.value = date
}

const switchToDay = () => {
  currentView.value = 'day'
}

const fetchDataForDate = (date) => {
  selectedDate.value = date
}
</script>

<style scoped>
:global(.clinic-frame .pc-content:has(#antrean-scheduler-v2)) {height:100%}
:global(#antrean-scheduler-v2) {flex:1;min-height:0;min-width:0}
.queue-page {display:flex;flex-direction:column;height:100%;gap:16px;min-width:0}
.scheduler {flex:1;min-width:0;min-height:0;margin:0;border:1px solid var(--shell-border);border-radius:20px;box-shadow:var(--shell-shadow);background:var(--shell-panel);overflow:auto}
.scheduler>.card-body {padding:24px}
@media(max-width:850px),(max-height:580px){.queue-page{height:auto;min-height:100%}.scheduler{flex:1 0 auto;overflow:visible}.scheduler>.card-body{padding:14px}}
.tools {display:flex;align-items:center;flex-wrap:wrap;gap:14px;border-bottom:1px solid #8993ab33;margin-bottom:12px}
.tools button {padding:12px 0;font-size:12px;font-weight:700;text-transform:uppercase;color:#828ca5;border-bottom:2px solid transparent}
.tools button[aria-pressed=true] {color:inherit;border-color:currentColor}
.tools small {background:#efecff;color:#6148bb;border-radius:12px;padding:3px 8px}
.tools input,.tools a {border-radius:22px;padding:7px 14px;font-size:13px}
.tools input {margin-inline-start:auto;border:1px solid #909bb633;background:#8391ad0d}
.tools a {background:#373c60;color:white;font-weight:600}
@media(max-width:700px){.tools{gap:8px;padding-bottom:8px}.tools input{margin:0;width:50%}}
</style>
