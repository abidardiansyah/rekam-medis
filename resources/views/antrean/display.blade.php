<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Display Antrean · Dentalio</title>
<style>
* { box-sizing: border-box }
body { margin: 0; font: 500 clamp(16px, 1.9vw, 38px)/1.35 system-ui, sans-serif; color: #182432; background: #eff4f8 }
main { min-height: 100vh; min-height: 100dvh; padding: 2vmin; display: grid; gap: 2vmin; grid-template-rows: auto 1fr auto auto }
header, footer, .current { background: #204d89; color: white }
header, footer, section, article { border-radius: .6em }
header { padding: .8em 1em; display: flex; align-items: center; gap: .7em }
header small { display: block; font-size: .72em }
time { margin-left: auto; text-align: right; font-variant-numeric: tabular-nums }
time span { white-space: nowrap }
button { background: transparent; color: white; border: 0; font-size: 1.2em; cursor: pointer }
#sound { font-size: .75em; border: 1px solid #ffffff80; border-radius: .5em; padding: .45em .65em }
.panels, .stats { display: grid; gap: 1.4vmin; grid-template-columns: repeat(2,minmax(0,1fr)) }
section, article { padding: 1em; background: white }
.current, article, footer { text-align: center }
.current { display: flex; flex-direction: column; justify-content: center; gap: .4em }
.number { font-size: clamp(3rem,8vw,12rem); line-height: 1.15 }
.room { background: white; color: #204d89; padding: .55em; border-radius: .4em }
.next { display: flex; flex-direction: column }
h1 { font-size: 1.1em; color: #204d89; margin: 0 }
.queue-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .5em; flex: 1; margin-top: .8em }
.queue-card { text-align: center; padding: .65em .35em; border: 1px solid #cdddee; background: #f3f7fc; border-radius: .45em }
.queue-card dt { margin-bottom: .45em; border-bottom: 1px solid #cdddee; padding-bottom: .4em; color: #536781; font-size: .85em; font-weight: 650 }
.queue-card dd { margin: 0; color: #204d89; font-weight: 750; padding: .18em 0; font-size: clamp(1rem, 2.4vw, 3rem); font-variant-numeric: tabular-nums; overflow-wrap: anywhere }
.queue-cards:has(> :nth-child(4)) { grid-template-columns: repeat(2, minmax(0, 1fr)) }
dl.queue-cards { margin-bottom: 0 }
.stats { grid-template-columns: repeat(3,1fr) }
article { font-size: .85em }
article strong { display: block; font-size: 1.6em; color: #204d89 }
footer { padding: .7em; font-size: .8em }
@media(max-width:600px) { .panels { grid-template-columns: 1fr } article { padding: .6em } }
</style>
</head>
<body>
<main>
    <header><span aria-hidden="true">✚</span><div><strong>DENTALIO</strong><small>Sistem Informasi Antrean Pasien</small></div><time><span id="clock"></span><small id="date"></small></time><button id="sound" type="button" aria-pressed="false">Aktifkan suara</button><button id="fullscreen" type="button" aria-label="Alihkan layar penuh" title="Layar penuh">⛶</button></header>
    <div class="panels">
        <section class="current">
            <span>NOMOR ANTREAN</span>
            <strong class="number">{{ $number ?? '—' }}</strong>
            <span class="service">{{ $number ? ($poli ?? '') : 'Belum ada panggilan' }}</span>
            <strong class="room" @if(!$room) hidden @endif>{{ $room }}</strong>
        </section>
        <section class="next">
            <h1>Antrean Berikutnya</h1>
            <dl class="queue-cards">
                @foreach($nextByCode as $code => $tickets)
                    <div class="queue-card">
                        <dt>{{ $code }}</dt>
                        @forelse($tickets as $ticket)
                            <dd>{{ $ticket }}</dd>
                        @empty
                            <dd>—</dd>
                        @endforelse
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
    <div class="stats">@foreach($counts as $label => $total)<article>{{ $label }}<strong data-count="{{ $label }}">{{ $total }}</strong></article>@endforeach</div>
    <footer>Mohon menunggu hingga nomor antrean Anda dipanggil.</footer>
</main>
<script>
const select = selector => document.querySelector(selector);
const clock = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
const calendar = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', dateStyle: 'full' });
function tick() {
    const now = new Date();
    select('#clock').textContent = clock.format(now).replaceAll('.', ':') + ' WIB';
    select('#date').textContent = calendar.format(now);
    select('time').dateTime = now.toISOString();
}
tick();
setInterval(tick, 1000);
const fullscreen = select('#fullscreen');
fullscreen.hidden = !document.fullscreenEnabled;
fullscreen.onclick = () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();

const sound = select('#sound');
const ownerKey = 'dentalio:audio-display';
const tabId = String(Math.random());
let soundEnabled = false;
let lastCall = @json($calledAt);
let audioContext;
let recording;
let clips;
let playAfter = 0;

function announce(call) {
    const destination = (call.poli || 'poli tujuan').trim().toLowerCase();
    const poli = /^poli\b/.test(destination) ? destination : 'poli ' + destination;
    const direction = Object.hasOwn(clips, poli) && poli.includes(' ') ? [poli] : ['menuju', ...poli.split(/\s+/)];
    const [first, ...rest] = call.number.toLowerCase();
    const prefixClip = 'prefix-' + first;
    const prefix = Object.hasOwn(clips, prefixClip) ? [prefixClip] : ['nomor', first];
    const words = [...prefix, ...rest, ...direction];
    const keys = words.flatMap(word => Object.hasOwn(clips, word) ? [word] : Array.from(word))
        .filter(key => Object.hasOwn(clips, key));
    const rate = recording.sampleRate;
    const samples = recording.getChannelData(0);
    const parts = keys.map(key => {
        const [offset, duration] = clips[key];
        const first = Math.round(offset * rate);
        return { pcm: samples.subarray(first, first + Math.round(duration * rate)), gap: Math.round(rate * (key.length === 1 ? 0.085 : 0.12)) };
    });
    const buffer = audioContext.createBuffer(1, parts.reduce((n, part) => n + part.pcm.length + part.gap, 0), rate);
    let position = 0;
    for (const { pcm, gap } of parts) {
        buffer.copyToChannel(pcm, 0, position);
        position += pcm.length + gap;
    }
    const source = audioContext.createBufferSource();
    source.buffer = buffer;
    source.connect(audioContext.destination);
    const start = Math.max(audioContext.currentTime, playAfter);
    source.start(start);
    playAfter = start + buffer.duration + 0.25;
}

function mute() {
    soundEnabled = false;
    if (audioContext) audioContext.close();
    audioContext = null;
    playAfter = 0;
    sound.textContent = 'Aktifkan suara';
    sound.setAttribute('aria-pressed', 'false');
}

sound.onclick = async () => {
    if (soundEnabled) return mute();
    sound.disabled = true;
    try {
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        await audioContext.resume();
        if (!recording) {
            const base = @json(asset('assets/audio'));
            const responses = await Promise.all(['json', 'wav'].map(ext => fetch(base + '/antrean-id.' + ext + '?v=4')));
            if (responses.some(response => !response.ok)) throw new Error('Audio tidak tersedia');
            clips = await responses[0].json();
            recording = await audioContext.decodeAudioData(await responses[1].arrayBuffer());
        }
        localStorage.setItem(ownerKey, tabId);
        soundEnabled = true;
        sound.setAttribute('aria-pressed', 'true');
        sound.textContent = 'Matikan suara';
        refresh();
    } catch {
        mute();
        sound.textContent = 'Coba aktifkan suara';
    } finally {
        sound.disabled = false;
    }
};

let timer;
let fetching = false;
let pending = false;
async function refresh() {
    clearTimeout(timer);
    if (fetching) {
        pending = true;
        return;
    }
    fetching = true;
    try {
        const url = new URL(location.href);
        url.searchParams.set('audio', 'claim');
        url.searchParams.set('calls_after', lastCall || '1970-01-01');
        const response = await fetch(url, { headers: { Accept: 'application/json' }, cache: 'no-store' });
        if (!response.ok) throw new Error();
        const data = await response.json();
        for (const call of data.calls || []) {
            if (!soundEnabled || localStorage.getItem(ownerKey) !== tabId) continue;
            const claim = await fetch(call.claimUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                body: JSON.stringify({ calledAt: call.calledAt }),
            });
            if (!claim.ok) throw new Error('Gagal memeriksa panggilan');
            const { play } = await claim.json();
            if (play && soundEnabled && localStorage.getItem(ownerKey) === tabId) announce(call);
        }
        lastCall = data.calledAt;
        select('.number').textContent = data.number ?? '—';
        select('.service').textContent = data.number ? (data.poli ?? '') : 'Belum ada panggilan';
        select('.room').textContent = data.room ?? '';
        select('.room').hidden = !data.room;
        select('.queue-cards').replaceChildren(...Object.entries(data.nextByCode).map(([code, tickets]) => {
            const card = document.createElement('div');
            card.className = 'queue-card';
            const label = document.createElement('dt');
            label.textContent = code;
            card.append(label);
            for (const ticket of tickets.length ? tickets : ['—']) {
                const number = document.createElement('dd');
                number.textContent = ticket;
                card.append(number);
            }
            return card;
        }));
        document.querySelectorAll('[data-count]').forEach(el => el.textContent = data.counts[el.dataset.count]);
        select('footer').textContent = 'Mohon menunggu hingga nomor antrean Anda dipanggil.';
    } catch {
        select('footer').textContent = 'Pembaruan antrean tertunda. Menampilkan data terakhir.';
    } finally {
        fetching = false;
        timer = setTimeout(refresh, pending ? 0 : 1000);
        pending = false;
    }
}
window.addEventListener('storage', event => {
    if (event.key === ownerKey && event.newValue !== tabId && soundEnabled) mute();
    if (event.key === 'dentalio:antrean-updated') refresh();
});
document.addEventListener('visibilitychange', () => {
    if (!document.hidden) refresh();
});
refresh();
</script>
</body>
</html>
