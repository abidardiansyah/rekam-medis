import { createApp } from 'vue'
import AntreanScheduler from '@/features/antrean/components/AntreanScheduler.vue'
import AntreanSchedulerV2 from '@/features/antrean/components/AntreanSchedulerV2.vue'

if (document.getElementById('antrean-scheduler')) {
    const app = createApp(AntreanScheduler, {
        antreans: window.antreans || [],
        dokters: window.dokters || []
    })
    app.mount('#antrean-scheduler')
}

if (document.getElementById('antrean-scheduler-v2')) {
    const app = createApp(AntreanSchedulerV2, {
        antreans: window.antreansV2 || [],
        shifts: window.shiftsV2 || [],
        doktersByShift: window.doktersByShiftV2 || {}
    })
    app.mount('#antrean-scheduler-v2')
}

