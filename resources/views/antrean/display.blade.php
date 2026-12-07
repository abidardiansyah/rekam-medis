<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Display Antrean · Rekam medis</title>
<link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}">
<link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
<link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
<style>
* { box-sizing: border-box }
[hidden] { display: none !important }
:root { color: #152140; background: #edf3fa; font: 500 clamp(14px, .84vw, 23px)/1.4 'Inter var', system-ui, sans-serif }
body { margin: 0 }
main { min-height: 100vh; min-height: 100dvh; padding: 1.5rem 1rem; display: grid; grid-template-rows: auto 1fr auto; gap: 1.2rem }
header, .brand, .controls, .section-heading, .summary, .stats, .stat, .notice, button { display: flex; align-items: center }
header, .summary, .section-heading { justify-content: space-between; gap: 1rem }
header { min-height: 3.85rem }
.brand { gap: .9rem }
.brand-icon { display: grid; place-items: center; width: 3.35rem; height: 3.35rem; border-radius: 1rem; background: linear-gradient(140deg,#244be5,#13bba2); color: white; font-size: 1.65rem }
.brand strong, time strong { display: block; line-height: 1.05; font-weight: 800 }
.brand strong { font-size: 1.75rem; letter-spacing: -.04em }
.brand small, time small, .section-heading span, .queue-card dt, .stat { color: #596b8c }
.brand small, time small { display: block; font-size: 1rem; margin-top: .2rem }
.controls { gap: 1.2rem }
time { text-align: right; font-variant-numeric: tabular-nums }
time strong { font-size: 2.25rem }
time b { font-size: .95rem; color: #596b8c }
button { cursor: pointer; gap: .5rem; justify-content: center; padding: .75rem 1.15rem; border-radius: 2rem; border: 1px solid #d6e2f8; background: white; color: inherit; font-family: inherit; font-size: 1rem; font-weight: 600 }
button:hover { background: #f5f8ff }
#fullscreen { width: 3rem; height: 3rem; padding: 0 }
.panels { display: grid; grid-template-columns: minmax(0,1.15fr) minmax(0,1fr); gap: 1.2rem }
.current, .next { border-radius: 2rem; min-width: 0 }
.current { color: white; background: radial-gradient(ellipse at 91% 100%,#164e80 0 16%,transparent 21%), radial-gradient(ellipse at 91% 0%, #3365fa,transparent 58%), linear-gradient(155deg,#1c3daf,#14296e); text-align: center; display: grid; grid-template-rows: auto 1fr auto; justify-items: center; align-items: center; padding: 2.3rem 1rem; container-type: inline-size }
.call-status { padding: .5rem .9rem; border-radius: 2rem; background: #ffffff26; font-weight: 700; letter-spacing: .09em; text-transform: uppercase }
.call-status::before { content: ''; display: inline-block; width: .65rem; height: .65rem; margin-right: .65rem; border-radius: 50%; background: #18c7ae; box-shadow: 0 0 0 .35rem #18c7ae38 }
.number { font-size: min(30cqw,32vh); font-weight: 850; line-height: 1; letter-spacing: -.045em; overflow-wrap: anywhere; max-width: 100% }
.destination { display: grid; justify-items: center; gap: .85rem }
.service { font-size: 2.25rem; font-weight: 750 }
.room { background: white; color: #16296d; border-radius: 1.1rem; padding: .4rem 1.65rem; font-size: 1.9rem }
.room::before { content: '→'; margin-right: .5em }
.next { background: white; padding: 1.75rem 2.15rem 2rem; display: flex; flex-direction: column }
h1 { font-size: 1.6rem; margin: 0; letter-spacing: -.025em }
.queue-cards { flex: 1; display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 1rem; margin: .7rem 0 0 }
.queue-cards:has(> :nth-child(4)):not(:has(> :nth-child(5))) { grid-template-columns: repeat(2,minmax(0,1fr)) }
.queue-card { display: flex; flex-direction: column; background: #f5f8fc; border-radius: 1.5rem; padding: 1.1rem; text-align: center; overflow-wrap: anywhere }
.queue-card dt { display: grid; justify-items: center; gap: .5rem; border-bottom: 1px solid #d9e4f5; padding-bottom: .85rem }
.queue-card dt b { display: grid; place-items: center; min-width: 3.55rem; min-height: 3.55rem; padding-inline: .3em; border-radius: 1.1rem; background: #254be3; color: white; font-size: 1.8rem; font-weight: 800 }
.queue-card:nth-child(3n+2) dt b { background: #19bea9; color: #073d38 }
.queue-card:nth-child(3n) dt b { background: #152140 }
.queue-card dd { margin: 0; font-variant-numeric: tabular-nums }
.queue-card dd:not(.empty) { margin-top: .625rem; padding: .4rem .15rem; background: white; border: 1px solid #d6e2fa; border-radius: 1rem; font-size: clamp(1.25rem,1.8vw,2.7rem); font-weight: 800 }
.queue-card dt + dd:not(.empty) { color: #254be3; background: #e8efff; border-color: #b8ceff }
.queue-card dd.empty { margin: auto 0; font-size: 1rem; font-weight: 500; color: #596b8c }
.summary { padding: 1rem 1.2rem 1rem 1.6rem; border-radius: 1.5rem; background: white }
.stats { flex-wrap: wrap }
.stat { gap: .7rem; padding-inline: 1.3rem; line-height: 1; border-left: 1px solid #d8e2f4 }
.stat:first-child { padding-left: 0; border: 0 }
.stat strong { font-size: 2.45rem; font-weight: 800; color: #152140 }
.stat:first-child strong { color: #254be3 }
.notice { gap: .8rem; padding: 1rem 1.6rem; border-radius: 1rem; background: #152140; color: white }
.notice i { color: #12d1b7 }
.notice a { color: inherit }
@media(min-width: 761px) { main { height: 100dvh; grid-template-rows: auto minmax(0,1fr) auto } }
@media(max-height: 800px) and (min-width: 761px) {
    .next:has(.queue-card:nth-child(4)) .queue-card { padding: .65rem }
    .next:has(.queue-card:nth-child(4)) dd:not(.empty) { margin-top: .3rem; font-size: 1.3rem; padding: .12em 0 }
}
@media(max-width: 760px) {
    header, .summary, .controls { flex-wrap: wrap }
    .controls { gap: .55rem }
    .panels { grid-template-columns: 1fr }
    .current { min-height: 22rem; padding: 1.5rem }
    .number { font-size: min(26cqw,9rem) }
    .next { padding: 1.2rem }
    .queue-cards { min-height: 13rem; gap: .55rem }
    .queue-card { padding: .7rem .4rem }
    .summary { gap: 1rem }
    .stat { padding-inline: .65rem }
    .stat strong { font-size: 1.6rem }
    .notice { flex: 1 1 100% }
}
@media(max-width: 480px) {
    .controls { width: 100%; justify-content: space-between }
    time { text-align: left }
    time strong { font-size: 1.65rem }
    .queue-cards:has(> :nth-child(4)) { grid-template-columns: repeat(2,minmax(0,1fr)) }
}
</style>
</head>
<body>
<main>
    <header>
        <div class="brand"><span class="brand-icon"><i class="fas fa-tooth" aria-hidden="true"></i></span><div><strong>Rekam medis</strong><small>Sistem Informasi Antrean Pasien</small></div></div>
        <div class="controls">
            <time><strong><span id="clock"></span> <b>WIB</b></strong><small id="date"></small></time>
            @unless($preview ?? false)
                <button id="sound" type="button" aria-pressed="false"><i class="ti ti-volume" aria-hidden="true"></i><span>Aktifkan suara</span></button>
            @endunless
            <button id="fullscreen" type="button" aria-label="Alihkan layar penuh" title="Layar penuh"><i class="ti ti-maximize" aria-hidden="true"></i></button>
        </div>
    </header>
    <div class="panels">
        <section class="current">
            <span class="call-status">{{ $number ? 'Sedang dipanggil' : 'Menunggu panggilan' }}</span>
            <strong class="number">{{ $number ?? '—' }}</strong>
            <div class="destination"><span class="service">{{ $number ? ($poli ?? '') : 'Belum ada panggilan' }}</span>
                <strong class="room" @if(!$room) hidden @endif>{{ $room }}</strong></div>
        </section>
        <section class="next">
            <div class="section-heading"><h1>Antrean berikutnya</h1><span>Siap-siap, ya</span></div>
            <dl class="queue-cards">
                @foreach($nextByCode as $code => $tickets)
                    <div class="queue-card">
                        <dt><b>{{ $code }}</b><span>{{ $poliNames[$code] ?? '' }}</span></dt>
                        @forelse($tickets as $ticket)
                            <dd>{{ $ticket }}</dd>
                        @empty
                            <dd class="empty">Belum ada</dd>
                        @endforelse
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
    <footer class="summary">
        <div class="stats">@foreach($counts as $label => $total)<div class="stat"><strong data-count="{{ $label }}">{{ $total }}</strong>{{ $label }}</div>@endforeach</div>
        <div class="notice"><i class="ti ti-clock" aria-hidden="true"></i><span id="notice-text">
            @if($preview ?? false)
                Pratinjau enam poli · <a href="{{ route('display-antrean') }}">Kembali ke antrean aktual</a>
            @else
                Mohon menunggu hingga nomor antrean Anda dipanggil.
            @endif
        </span></div>
    </footer>
</main>
<script>
const select = selector => document.querySelector(selector);
const clock = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
const calendar = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', dateStyle: 'full' });
function tick() {
    const now = new Date();
    select('#clock').textContent = clock.format(now).replaceAll('.', ':');
    select('#date').textContent = calendar.format(now);
    select('time').dateTime = now.toISOString();
}
tick();
setInterval(tick, 1000);
const fullscreen = select('#fullscreen');
fullscreen.hidden = !document.fullscreenEnabled;
fullscreen.onclick = () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();

@unless($preview ?? false)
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
    const ticket = call.number.toLowerCase().replace(/[^a-z0-9]/g, '');
    const code = ticket.match(/^[a-z]+/)?.[0] ?? '';
    const digits = ticket.slice(code.length);
    const destinationClips = direction.flatMap(word => Object.hasOwn(clips, word) ? [word] : Array.from(word));
    const prefixKey = 'prefix-' + code;
    const prefix = Object.hasOwn(clips, prefixKey)
        ? [{ key: prefixKey, pause: 0.42 }]
        : [{ key: 'nomor', pause: 0.2 }, ...Array.from(code, key => ({ key, pause: 0.25 }))];
    const partsToRead = [
        ...prefix,
        ...Array.from(digits, (key, index) => ({ key, pause: index === digits.length - 1 ? 0.28 : 0.09 })),
        ...destinationClips.map(key => ({ key, pause: 0.12 })),
    ].filter(({ key }) => Object.hasOwn(clips, key));
    const rate = recording.sampleRate;
    const samples = recording.getChannelData(0);
    const parts = partsToRead.map(({ key, pause }) => {
        const [offset, duration] = clips[key];
        const first = Math.round(offset * rate);
        return { pcm: samples.subarray(first, first + Math.round(duration * rate)), gap: Math.round(rate * pause) };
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
    select('#sound span').textContent = 'Aktifkan suara';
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
            const responses = await Promise.all(['json', 'wav'].map(ext => fetch(base + '/antrean-id.' + ext + '?v=10')));
            if (responses.some(response => !response.ok)) throw new Error('Audio tidak tersedia');
            clips = await responses[0].json();
            recording = await audioContext.decodeAudioData(await responses[1].arrayBuffer());
        }
        localStorage.setItem(ownerKey, tabId);
        soundEnabled = true;
        sound.setAttribute('aria-pressed', 'true');
        select('#sound span').textContent = 'Matikan suara';
        refresh();
    } catch {
        mute();
        select('#sound span').textContent = 'Coba aktifkan suara';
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
        select('.call-status').textContent = data.number ? 'Sedang dipanggil' : 'Menunggu panggilan';
        const currentNumber = select('.number');
        const nextNumber = data.number ?? '—';
        const motion = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (currentNumber.textContent !== nextNumber) {
            currentNumber.textContent = nextNumber;
            if (motion && data.number) {
                currentNumber.animate([
                    { opacity: 0, transform: 'translateY(.06em) scale(.96)' },
                    { opacity: 1, transform: 'none' },
                ], { duration: 440, easing: 'ease-out' });
            }
        }
        select('.service').textContent = data.number ? (data.poli ?? '') : 'Belum ada panggilan';
        select('.room').textContent = data.room ?? '';
        select('.room').hidden = !data.room;
        if (motion) {
            const waiting = new Set(Object.values(data.nextByCode).flat());
            const leaving = [...document.querySelectorAll('.queue-card dd:not(.empty)')]
                .filter(row => !waiting.has(row.textContent));
            await Promise.allSettled(leaving.map(row => row.animate([
                { opacity: 1, transform: 'none' },
                { opacity: 0, transform: 'translateY(-.25rem)' },
            ], { duration: 320, easing: 'ease-in', fill: 'forwards' }).finished));
        }
        select('.queue-cards').replaceChildren(...Object.entries(data.nextByCode).map(([code, tickets]) => {
            const card = document.createElement('div');
            card.className = 'queue-card';
            const label = document.createElement('dt');
            const poliName = data.poliNames[code];
            const badge = document.createElement('b');
            badge.textContent = code;
            const name = document.createElement('span');
            name.textContent = poliName ?? '';
            label.append(badge, name);
            card.append(label);
            for (const ticket of tickets.length ? tickets : ['Belum ada']) {
                const number = document.createElement('dd');
                if (!tickets.length) number.className = 'empty';
                number.textContent = ticket;
                card.append(number);
            }
            return card;
        }));
        document.querySelectorAll('[data-count]').forEach(el => el.textContent = data.counts[el.dataset.count]);
        select('#notice-text').textContent = 'Mohon menunggu hingga nomor antrean Anda dipanggil.';
    } catch {
        select('#notice-text').textContent = 'Pembaruan antrean tertunda. Menampilkan data terakhir.';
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
@endunless
</script>
</body>
</html>
