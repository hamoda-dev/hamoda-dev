<header class="topbar">
    <nav class="nav" aria-label="Primary">
        <a href="#top" class="brand mono" dir="ltr">
            <span class="brand-mark">@include('_partials.logo', ['w' => 38, 'h' => 15])</span><span class="brand-text">{{ $page->siteName }}</span>
        </a>
        <div class="navlinks">
            @foreach ($t->nav as $item)
                <a class="navlink" href="{{ $item->href }}">{{ $item->label }}</a>
            @endforeach
        </div>
        <div class="nav-actions">
            <a class="btn lang-toggle" href="{{ $page->baseUrl }}{{ $other }}" hreflang="{{ $rtl ? 'en' : 'ar' }}" aria-label="{{ $t->toggleAria }}">{{ $t->toggle }}</a>
            <a class="btn hire" href="#contact">{{ $t->hire }} @include('_partials.arrow')</a>
        </div>
    </nav>
</header>
