<header class="topbar">
    <nav class="nav" aria-label="Primary">
        <a href="{{ $view === 'home' ? '#top' : $home }}" class="brand mono" dir="ltr">
            <span class="brand-mark">@include('_partials.logo', ['w' => 38, 'h' => 15])</span><span class="brand-text">{{ $page->siteName }}</span>
        </a>
        <div class="navlinks" id="site-menu">
            @foreach ($t->nav as $item)
                @php
                    // Away from the home page, "Work" opens the projects list and the other sections link back home.
                    $isWork = $item->href === '#work';
                    $onPage = $view === 'home' || $item->href === '#contact';
                    $href = $onPage ? $item->href : $home . ($isWork ? 'work/' : $item->href);
                @endphp
                <a class="navlink" href="{{ $href }}" @if ($isWork && $view !== 'home') aria-current="{{ $view === 'projects' ? 'page' : 'true' }}" @endif>{{ $item->label }}</a>
            @endforeach
        </div>
        <div class="nav-actions">
            <a class="btn lang-toggle" href="{{ $rtl ? $enUrl : $arUrl }}" hreflang="{{ $rtl ? 'en' : 'ar' }}" aria-label="{{ $t->toggleAria }}">{{ $t->toggle }}</a>
            <a class="btn hire" href="#contact">{{ $t->hire }} @include('_partials.arrow')</a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="{{ $t->menuOpen }}" data-label-open="{{ $t->menuOpen }}" data-label-close="{{ $t->menuClose }}">
                <span class="menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
        </div>
    </nav>
</header>
