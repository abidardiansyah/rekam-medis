<template>
  <section class="card overview" aria-labelledby="queue-overview-title" :aria-busy="pending">
    <header>
      <div><h2 id="queue-overview-title">Manajemen Antrean</h2>
        <p>Pantau jadwal dan antrean pasien secara real-time.</p></div>
      <small v-if="summary?.error" role="status">Data belum tersedia</small>
      <small v-else-if="pending" role="status">Memuat…</small>
      <small v-else-if="monthView">{{ selectedDate.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}) }}</small>
    </header>
    <dl>
      <div><dt><i class="ti ti-users" aria-hidden="true"></i>Total pasien</dt><dd>{{ ready ? summary.total : '—' }}</dd></div>
      <div><dt><i class="ti ti-stethoscope" aria-hidden="true"></i>Dokter bertugas</dt><dd>{{ ready ? summary.doctors : '—' }} <small v-if="ready">dokter</small></dd></div>
      <div><dt><i class="ti ti-calendar" aria-hidden="true"></i>Shift aktif</dt><dd class="shift">{{ ready ? (summary.shift?.name || 'Tidak ada shift aktif') : '—' }}</dd>
        <small v-if="ready && summary.shift">{{ summary.shift.start_time }} – {{ summary.shift.end_time }} WIB</small></div>
      <div><dt><i class="ti ti-chart-bar" aria-hidden="true"></i>Progres pelayanan</dt><dd class="progress-value">{{ ready ? summary.completed + '/' + summary.total : '—' }}
        <small v-if="ready">{{ percentage }}%</small></dd>
        <progress :value="percentage" max="100" aria-label="Progres pelayanan"></progress></div>
    </dl>
  </section>
</template>
<script setup>
import { computed } from 'vue'
const props = defineProps({ summary:Object, selectedDate:Date, monthView:Boolean })
const pending = computed(() => !props.summary || props.summary.loading)
const ready = computed(() => !pending.value && !props.summary.error)
const percentage = computed(() => ready.value && props.summary.total ? Math.round(100 * props.summary.completed / props.summary.total) : 0)
</script>
<style scoped>
.overview {display:block;margin:0;padding:24px;border:1px solid var(--shell-border);border-radius:20px;box-shadow:var(--shell-shadow);background:var(--shell-panel);color:var(--shell-text)}
header {display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
h2 {font-size:clamp(24px,1.5vw,28px);line-height:1.15;font-weight:700;margin:0}
p {margin:4px 0 0;font-size:13px;line-height:1.3}
p,dt,small {color:var(--bs-secondary-color,inherit);opacity:.75}
dl {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px 20px;border-top:1px solid #8893aa40;padding-top:12px;margin:12px 0 0}
dt,small {font-size:12px;font-weight:500}
dd {margin:2px 0 0;font-size:24px;line-height:1.15;font-weight:600;font-variant-numeric:tabular-nums}
.shift,.progress-value {font-size:18px;line-height:1.35}
.progress-value {display:flex;align-items:baseline;justify-content:space-between}
progress {display:block;width:100%;height:5px;border:0;border-radius:4px;overflow:hidden;margin-top:5px;background:#8993aa33}
progress::-webkit-progress-bar {background:#8993aa33}
progress::-webkit-progress-value {background:#18ab94}
progress::-moz-progress-bar {background:#18ab94}
dl>div {position:relative;padding-inline-start:72px;min-height:56px;align-content:center}
dl>div+div {border-inline-start:1px solid var(--shell-border);padding-inline-start:84px}
dt i {position:absolute;inset-inline-start:0;top:50%;transform:translateY(-50%);display:grid;place-items:center;width:56px;height:56px;background:var(--shell-icon-bg);color:var(--shell-accent);border-radius:14px;font-size:28px}
dl>div+div i {inset-inline-start:12px}
dt {opacity:1}
@media(max-width:1200px){dl>div,dl>div+div{padding-inline-start:48px}dt i{width:36px;height:36px;font-size:22px}dl>div+div i{inset-inline-start:6px}}
@media(max-width:520px){dl>div,dl>div+div{padding-inline-start:0;border:0}dt i{display:none}}
@media(max-width:850px){dl{grid-template-columns:repeat(2,minmax(0,1fr))}.overview{padding:16px}}
</style>
