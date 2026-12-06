@props(['title', 'subtitle', 'stats'])
<section class="card page-overview" aria-label="{{ $title }}">
    <header>
        <h2>{{ $title }}</h2>
        <p class="text-muted">{{ $subtitle }}</p>
        {{ $slot }}
    </header>
    <dl>
        @foreach($stats as $label => $value)
            <div><dt class="text-muted">{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
</section>
