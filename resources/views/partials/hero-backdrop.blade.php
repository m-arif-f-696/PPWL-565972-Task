{{-- Full-bleed atmospheric volumetric wave backdrop inspired by hero-37 --}}
<div class="pointer-events-none absolute inset-0 z-0 overflow-hidden bg-[#110D0A] hero-anim-bg" aria-hidden="true">
    <svg class="h-full w-full object-cover" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <radialGradient id="h37-warm-core" cx="56%" cy="54%" r="62%">
                <stop offset="0%" stop-color="#F97316" stop-opacity="0.92" />
                <stop offset="28%" stop-color="#D9380F" stop-opacity="0.78" />
                <stop offset="58%" stop-color="#5C1808" stop-opacity="0.52" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0" />
            </radialGradient>

            <radialGradient id="h37-left-amber" cx="14%" cy="58%" r="45%">
                <stop offset="0%" stop-color="#FB923C" stop-opacity="0.55" />
                <stop offset="40%" stop-color="#C2410C" stop-opacity="0.32" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0" />
            </radialGradient>

            <radialGradient id="h37-top-taupe" cx="24%" cy="10%" r="55%">
                <stop offset="0%" stop-color="#3F362E" stop-opacity="0.55" />
                <stop offset="60%" stop-color="#1B1612" stop-opacity="0.25" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0" />
            </radialGradient>

            <linearGradient id="h37-ribbon-1" x1="15%" y1="10%" x2="95%" y2="90%">
                <stop offset="0%" stop-color="#FDBA74" stop-opacity="0.28" />
                <stop offset="45%" stop-color="#EA580C" stop-opacity="0.65" />
                <stop offset="85%" stop-color="#7C2D12" stop-opacity="0.25" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0" />
            </linearGradient>

            <linearGradient id="h37-ribbon-2" x1="35%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#F97316" stop-opacity="0.45" />
                <stop offset="50%" stop-color="#9A3412" stop-opacity="0.35" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0.9" />
            </linearGradient>

            <linearGradient id="h37-scrim-left" x1="0%" y1="50%" x2="72%" y2="50%">
                <stop offset="0%" stop-color="#110D0A" stop-opacity="0.62" />
                <stop offset="55%" stop-color="#110D0A" stop-opacity="0.22" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0" />
            </linearGradient>

            <linearGradient id="h37-scrim-bottom" x1="50%" y1="72%" x2="50%" y2="100%">
                <stop offset="0%" stop-color="#110D0A" stop-opacity="0" />
                <stop offset="100%" stop-color="#110D0A" stop-opacity="0.95" />
            </linearGradient>

            <filter id="h37-blur-xl" x="-25%" y="-25%" width="150%" height="150%">
                <feGaussianBlur stdDeviation="65" />
            </filter>
            <filter id="h37-blur-md" x="-20%" y="-20%" width="140%" height="140%">
                <feGaussianBlur stdDeviation="32" />
            </filter>
        </defs>

        {{-- Base ground --}}
        <rect width="1440" height="900" fill="#110D0A" />

        {{-- Smoky taupe upper-left ambient tone --}}
        <ellipse cx="320" cy="120" rx="680" ry="420" fill="url(#h37-top-taupe)" />

        {{-- Warm left amber edge + central glowing core --}}
        <ellipse cx="180" cy="540" rx="520" ry="420" fill="url(#h37-left-amber)" filter="url(#h37-blur-xl)" />
        <ellipse cx="860" cy="490" rx="640" ry="430" fill="url(#h37-warm-core)" filter="url(#h37-blur-xl)" />

        {{-- Sweeping diagonal volumetric light-wave ribbons across right/bottom-right --}}
        <path d="M 320 -120 C 560 180, 960 220, 1520 520 L 1520 960 C 980 760, 620 460, 180 120 Z"
              fill="url(#h37-ribbon-1)" filter="url(#h37-blur-md)" />

        <path d="M 520 -80 C 780 260, 1140 300, 1540 660 L 1540 980 C 1100 880, 740 580, 380 160 Z"
              fill="url(#h37-ribbon-2)" filter="url(#h37-blur-md)" />

        {{-- Deep shadow ribbon fold creating hero-37 dark curved contrast --}}
        <path d="M 640 240 C 890 430, 1160 480, 1500 840 L 1500 940 C 1120 940, 820 790, 480 460 Z"
              fill="#0C0806" fill-opacity="0.72" filter="url(#h37-blur-md)" />

        {{-- Highlight crest along the inner fold --}}
        <path d="M 420 260 C 710 420, 1020 390, 1460 560"
              stroke="#FB923C" stroke-opacity="0.45" stroke-width="52" stroke-linecap="round" filter="url(#h37-blur-md)" />

        {{-- Readability scrims for WCAG AA text contrast and seamless bottom transition --}}
        <rect width="1440" height="900" fill="url(#h37-scrim-left)" />
        <rect width="1440" height="900" fill="url(#h37-scrim-bottom)" />
    </svg>
</div>
