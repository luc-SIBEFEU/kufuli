<div
    class="security-house"
    aria-hidden="true"
>
    <svg
        viewBox="0 0 600 600"
        xmlns="http://www.w3.org/2000/svg"
    >

        <defs>

            {{-- ========================================= --}}
            {{-- GLOW --}}
            {{-- ========================================= --}}

            <filter
                id="securityGlow"
                x="-100%"
                y="-100%"
                width="300%"
                height="300%"
            >
                <feGaussianBlur
                    stdDeviation="3"
                    result="blur"
                />

                <feMerge>
                    <feMergeNode in="blur"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>


            {{-- ========================================= --}}
            {{-- CADENAS --}}
            {{-- ========================================= --}}

            <g id="padlock">

                {{-- Anse --}}
                <path
                    d="M-11,-7
                       V-18
                       C-11,-31 11,-31 11,-18
                       V-7"
                    fill="none"
                    stroke="white"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                {{-- Corps --}}
                <rect
                    x="-18"
                    y="-7"
                    width="36"
                    height="30"
                    rx="5"
                    fill="none"
                    stroke="white"
                    stroke-width="4"
                />

                {{-- Trou --}}
                <circle
                    cx="0"
                    cy="6"
                    r="4"
                    fill="white"
                />

                {{-- Tige --}}
                <line
                    x1="0"
                    y1="10"
                    x2="0"
                    y2="17"
                    stroke="white"
                    stroke-width="3"
                    stroke-linecap="round"
                />

            </g>

        </defs>


        {{-- ================================================= --}}
        {{-- GRANDE BORDURE EXTERIEURE --}}
        {{-- ================================================= --}}

        <circle
            cx="300"
            cy="300"
            r="270"
            fill="none"
            stroke="white"
            stroke-width="3"
            opacity="0.8"
            filter="url(#securityGlow)"
        />


        {{-- ================================================= --}}
        {{-- POINTS SUR LA BORDURE --}}
        {{-- ================================================= --}}

        <g
            fill="white"
            filter="url(#securityGlow)"
        >
            <circle cx="300" cy="30" r="6"/>
            <circle cx="570" cy="300" r="6"/>
            <circle cx="300" cy="570" r="6"/>
            <circle cx="30" cy="300" r="6"/>
        </g>


        {{-- ================================================= --}}
        {{-- ORBITE EXTERIEURE --}}
        {{-- ================================================= --}}

        <circle
            class="orbit-line orbit-line-outer"
            cx="300"
            cy="300"
            r="225"
            fill="none"
            stroke="white"
            stroke-width="3"
            stroke-dasharray="12 18"
            opacity="0.8"
        />


        {{-- ================================================= --}}
        {{-- ORBITE INTERMEDIAIRE --}}
        {{-- ================================================= --}}

        <circle
            class="orbit-line orbit-line-middle"
            cx="300"
            cy="300"
            r="175"
            fill="none"
            stroke="white"
            stroke-width="2.5"
            stroke-dasharray="24 14 6 14"
            opacity="0.65"
        />


        {{-- ================================================= --}}
        {{-- ORBITE INTERIEURE --}}
        {{-- ================================================= --}}

        <circle
            class="orbit-line orbit-line-inner"
            cx="300"
            cy="300"
            r="125"
            fill="none"
            stroke="white"
            stroke-width="2"
            stroke-dasharray="4 13"
            opacity="0.5"
        />


        {{-- ================================================= --}}
        {{-- GROUPE DES CADENAS --}}
        {{-- ================================================= --}}
        {{--

            Le groupe entier tourne lentement autour
            de la maison.

        --}}

        <g
            id="rotating-locks"
            class="rotating-locks"
        >

            {{-- Cadenas haut --}}
            <g transform="translate(300 75)">
                <use href="#padlock"/>
            </g>

            {{-- Haut droite --}}
            <g transform="translate(459 141)">
                <use href="#padlock"/>
            </g>

            {{-- Droite --}}
            <g transform="translate(525 300)">
                <use href="#padlock"/>
            </g>

            {{-- Bas droite --}}
            <g transform="translate(459 459)">
                <use href="#padlock"/>
            </g>

            {{-- Bas --}}
            <g transform="translate(300 525)">
                <use href="#padlock"/>
            </g>

            {{-- Bas gauche --}}
            <g transform="translate(141 459)">
                <use href="#padlock"/>
            </g>

            {{-- Gauche --}}
            <g transform="translate(75 300)">
                <use href="#padlock"/>
            </g>

            {{-- Haut gauche --}}
            <g transform="translate(141 141)">
                <use href="#padlock"/>
            </g>

        </g>


        {{-- ================================================= --}}
        {{-- MAISON CENTRALE --}}
        {{-- ================================================= --}}

        <g
            class="security-house-building"
            filter="url(#securityGlow)"
        >

            {{-- ============================================= --}}
            {{-- CORPS PRINCIPAL --}}
            {{-- ============================================= --}}

            <path
                d="
                    M190 290
                    V420
                    H410
                    V290
                "
                fill="rgba(255,255,255,0.025)"
                stroke="white"
                stroke-width="4"
            />


            {{-- ============================================= --}}
            {{-- AILE GAUCHE --}}
            {{-- ============================================= --}}

            <path
                d="
                    M190 305
                    H115
                    V420
                    H190
                "
                fill="rgba(255,255,255,0.02)"
                stroke="white"
                stroke-width="4"
            />


            {{-- Toit gauche --}}
            <path
                d="
                    M100 305
                    L152 255
                    L205 305
                "
                fill="none"
                stroke="white"
                stroke-width="5"
                stroke-linejoin="round"
            />


            {{-- ============================================= --}}
            {{-- AILE DROITE --}}
            {{-- ============================================= --}}

            <path
                d="
                    M410 305
                    H485
                    V420
                    H410
                "
                fill="rgba(255,255,255,0.02)"
                stroke="white"
                stroke-width="4"
            />


            {{-- Toit droit --}}
            <path
                d="
                    M395 305
                    L448 255
                    L500 305
                "
                fill="none"
                stroke="white"
                stroke-width="5"
                stroke-linejoin="round"
            />


            {{-- ============================================= --}}
            {{-- GRAND TOIT CENTRAL --}}
            {{-- ============================================= --}}

            <path
                d="
                    M155 290
                    L300 155
                    L445 290
                "
                fill="rgba(255,255,255,0.025)"
                stroke="white"
                stroke-width="6"
                stroke-linejoin="round"
            />


            {{-- Double ligne du toit --}}
            <path
                d="
                    M178 285
                    L300 175
                    L422 285
                "
                fill="none"
                stroke="white"
                stroke-width="2"
                opacity="0.7"
            />


            {{-- ============================================= --}}
            {{-- ETAGE --}}
            {{-- ============================================= --}}

            <path
                d="
                    M225 230
                    V335
                    H375
                    V230
                "
                fill="rgba(255,255,255,0.015)"
                stroke="white"
                stroke-width="3"
            />


            {{-- ============================================= --}}
            {{-- GRANDE PORTE --}}
            {{-- ============================================= --}}

            <path
                d="
                    M270 420
                    V345
                    C270 320 330 320 330 345
                    V420
                "
                fill="rgba(255,255,255,0.06)"
                stroke="white"
                stroke-width="5"
            />

            {{-- Porte intérieure --}}
            <line
                x1="300"
                y1="327"
                x2="300"
                y2="420"
                stroke="white"
                stroke-width="2"
                opacity="0.6"
            />


            {{-- Poignée --}}
            <circle
                cx="289"
                cy="378"
                r="3"
                fill="white"
            />

            <circle
                cx="311"
                cy="378"
                r="3"
                fill="white"
            />


            {{-- ============================================= --}}
            {{-- BALCON --}}
            {{-- ============================================= --}}

            <path
                d="
                    M245 295
                    H355
                "
                stroke="white"
                stroke-width="5"
            />

            <path
                d="
                    M245 295
                    V325
                    H355
                    V295
                "
                fill="none"
                stroke="white"
                stroke-width="3"
            />

            {{-- Barres balcon --}}
            <g
                stroke="white"
                stroke-width="2"
            >
                <line x1="255" y1="295" x2="255" y2="325"/>
                <line x1="270" y1="295" x2="270" y2="325"/>
                <line x1="285" y1="295" x2="285" y2="325"/>
                <line x1="300" y1="295" x2="300" y2="325"/>
                <line x1="315" y1="295" x2="315" y2="325"/>
                <line x1="330" y1="295" x2="330" y2="325"/>
                <line x1="345" y1="295" x2="345" y2="325"/>
            </g>


            {{-- ============================================= --}}
            {{-- FENETRE CENTRALE --}}
            {{-- ============================================= --}}

            <path
                d="
                    M275 210
                    V260
                    H325
                    V210
                "
                fill="rgba(255,255,255,0.08)"
                stroke="white"
                stroke-width="4"
            />

            <line
                x1="300"
                y1="210"
                x2="300"
                y2="260"
                stroke="white"
                stroke-width="2"
            />

            <line
                x1="275"
                y1="235"
                x2="325"
                y2="235"
                stroke="white"
                stroke-width="2"
            />


            {{-- ============================================= --}}
            {{-- FENETRES GAUCHES --}}
            {{-- ============================================= --}}

            <g
                fill="rgba(255,255,255,0.07)"
                stroke="white"
                stroke-width="3"
            >

                <rect
                    x="135"
                    y="330"
                    width="40"
                    height="45"
                />

                <rect
                    x="425"
                    y="330"
                    width="40"
                    height="45"
                />

            </g>


            {{-- croisillons --}}
            <g
                stroke="white"
                stroke-width="2"
            >

                <line x1="155" y1="330" x2="155" y2="375"/>
                <line x1="135" y1="352" x2="175" y2="352"/>

                <line x1="445" y1="330" x2="445" y2="375"/>
                <line x1="425" y1="352" x2="465" y2="352"/>

            </g>


            {{-- ============================================= --}}
            {{-- FENETRES ETAGE --}}
            {{-- ============================================= --}}

            <g
                fill="rgba(255,255,255,0.06)"
                stroke="white"
                stroke-width="3"
            >

                <rect
                    x="235"
                    y="245"
                    width="35"
                    height="38"
                />

                <rect
                    x="330"
                    y="245"
                    width="35"
                    height="38"
                />

            </g>


            {{-- ============================================= --}}
            {{-- GARAGE --}}
            {{-- ============================================= --}}

            <rect
                x="120"
                y="380"
                width="65"
                height="40"
                rx="3"
                fill="rgba(255,255,255,0.025)"
                stroke="white"
                stroke-width="3"
            />

            <g
                stroke="white"
                stroke-width="1.5"
                opacity="0.7"
            >
                <line x1="125" y1="390" x2="180" y2="390"/>
                <line x1="125" y1="400" x2="180" y2="400"/>
                <line x1="125" y1="410" x2="180" y2="410"/>
            </g>


            {{-- ============================================= --}}
            {{-- ESCALIERS --}}
            {{-- ============================================= --}}

            <path
                d="
                    M255 420
                    H345
                    L335 430
                    H265
                    Z
                "
                fill="none"
                stroke="white"
                stroke-width="3"
            />

            <path
                d="
                    M245 430
                    H355
                "
                stroke="white"
                stroke-width="3"
            />

            <path
                d="
                    M235 440
                    H365
                "
                stroke="white"
                stroke-width="3"
            />


            {{-- ============================================= --}}
            {{-- COLONNES --}}
            {{-- ============================================= --}}

            <path
                d="M225 300 V420"
                stroke="white"
                stroke-width="6"
            />

            <path
                d="M375 300 V420"
                stroke="white"
                stroke-width="6"
            />

        </g>


        {{-- ================================================= --}}
        {{-- LUMIERES DE LA MAISON --}}
        {{-- ================================================= --}}

        <g
            class="house-lights"
            fill="white"
            filter="url(#securityGlow)"
        >
            <circle cx="155" cy="352" r="4"/>
            <circle cx="445" cy="352" r="4"/>
            <circle cx="253" cy="263" r="3"/>
            <circle cx="347" cy="263" r="3"/>
            <circle cx="300" cy="235" r="4"/>
        </g>

    </svg>
</div>


<style>

    .security-house {
        width: min(600px, 94vw);
        aspect-ratio: 1;
        margin: 0 auto;
        position: relative;
    }

    .security-house svg {
        width: 100%;
        height: 100%;
        display: block;
        overflow: visible;
    }


    /* ========================================= */
    /* ORBITES */
    /* ========================================= */

    .orbit-line {
        animation: dash-flow linear infinite;
    }

    .orbit-line-outer {
        animation-duration: 14s;
    }

    .orbit-line-middle {
        animation-duration: 11s;
        animation-direction: reverse;
    }

    .orbit-line-inner {
        animation-duration: 8s;
    }

    @keyframes dash-flow {

        from {
            stroke-dashoffset: 0;
        }

        to {
            stroke-dashoffset: -160;
        }

    }


    /* ========================================= */
    /* ROTATION LENTE DES CADENAS */
    /* ========================================= */

    .rotating-locks {
        transform-box: fill-box;
        transform-origin: center;
        animation: slow-security-rotation 45s linear infinite;
    }

    @keyframes slow-security-rotation {

        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }

    }


    /* ========================================= */
    /* MAISON */
    /* ========================================= */

    .security-house-building {
        animation: house-breathe 4s ease-in-out infinite;
        transform-box: fill-box;
        transform-origin: center;
    }

    @keyframes house-breathe {

        0%,
        100% {
            opacity: .82;
        }

        50% {
            opacity: 1;
        }

    }


    /* ========================================= */
    /* LUMIERES */
    /* ========================================= */

    .house-lights {
        animation: lights-pulse 3s ease-in-out infinite;
    }

    @keyframes lights-pulse {

        0%,
        100% {
            opacity: .55;
        }

        50% {
            opacity: 1;
        }

    }


    /* ========================================= */
    /* ACCESSIBILITE */
    /* ========================================= */

    @media (prefers-reduced-motion: reduce) {

        .security-house * {
            animation: none !important;
        }

    }

</style>