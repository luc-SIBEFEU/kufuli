<div class="security-orbit" aria-hidden="true">
    <svg
        viewBox="0 0 500 500"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>

            <!-- Glow blanc -->
            <filter id="whiteGlow"
                    x="-100%"
                    y="-100%"
                    width="300%"
                    height="300%">
                <feGaussianBlur
                    stdDeviation="3"
                    result="blur"
                />

                <feMerge>
                    <feMergeNode in="blur"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>


            <!-- Cadenas -->
            <g id="lock">

                <!-- Anse -->
                <path
                    d="M-9 -5
                       V-13
                       C-9-23 9-23 9-13
                       V-5"
                    fill="none"
                    stroke="white"
                    stroke-width="3"
                    stroke-linecap="round"
                />

                <!-- Corps -->
                <rect
                    x="-15"
                    y="-5"
                    width="30"
                    height="23"
                    rx="4"
                    fill="none"
                    stroke="white"
                    stroke-width="3"
                />

                <!-- Trou de serrure -->
                <circle
                    cx="0"
                    cy="5"
                    r="3"
                    fill="white"
                />

                <line
                    x1="0"
                    y1="8"
                    x2="0"
                    y2="13"
                    stroke="white"
                    stroke-width="2"
                    stroke-linecap="round"
                />

            </g>

        </defs>


        <!-- ================================================= -->
        <!-- BORDURE EXTERIEURE -->
        <!-- ================================================= -->

        <circle
            cx="250"
            cy="250"
            r="210"
            fill="none"
            stroke="white"
            stroke-width="2"
            opacity="0.25"
        />


        <!-- ================================================= -->
        <!-- ORBITE 1 -->
        <!-- ================================================= -->

        <circle
            class="orbit orbit-1"
            cx="250"
            cy="250"
            r="165"
            fill="none"
            stroke="white"
            stroke-width="2"
            stroke-dasharray="5 12"
            opacity="0.7"
        />


        <!-- ================================================= -->
        <!-- ORBITE 2 -->
        <!-- ================================================= -->

        <circle
            class="orbit orbit-2"
            cx="250"
            cy="250"
            r="125"
            fill="none"
            stroke="white"
            stroke-width="2"
            stroke-dasharray="18 10 4 10"
            opacity="0.55"
        />


        <!-- ================================================= -->
        <!-- ORBITE 3 -->
        <!-- ================================================= -->

        <circle
            class="orbit orbit-3"
            cx="250"
            cy="250"
            r="90"
            fill="none"
            stroke="white"
            stroke-width="1.5"
            stroke-dasharray="3 10"
            opacity="0.4"
        />


        <!-- ================================================= -->
        <!-- CADENAS ORBITE 1 -->
        <!-- ================================================= -->

        <g class="lock-orbit lock-orbit-1">

            <use
                href="#lock"
                transform="translate(415 250)"
            />

            <use
                href="#lock"
                transform="translate(85 250)"
            />

        </g>


        <!-- ================================================= -->
        <!-- CADENAS ORBITE 2 -->
        <!-- ================================================= -->

        <g class="lock-orbit lock-orbit-2">

            <use
                href="#lock"
                transform="translate(250 125)"
            />

            <use
                href="#lock"
                transform="translate(250 375)"
            />

        </g>


        <!-- ================================================= -->
        <!-- MAISON CENTRALE -->
        <!-- ================================================= -->

        <g class="house">

            <!-- Toit -->
            <path
                d="M175 225
                   L250 160
                   L325 225"
                fill="none"
                stroke="white"
                stroke-width="6"
                stroke-linecap="round"
                stroke-linejoin="round"
                filter="url(#whiteGlow)"
            />

            <!-- Corps de la maison -->
            <path
                d="M195 215
                   V325
                   H305
                   V215"
                fill="rgba(255,255,255,0.03)"
                stroke="white"
                stroke-width="5"
                stroke-linejoin="round"
                filter="url(#whiteGlow)"
            />

            <!-- Porte -->
            <rect
                x="232"
                y="270"
                width="36"
                height="55"
                rx="3"
                fill="none"
                stroke="white"
                stroke-width="4"
            />

            <!-- Poignée -->
            <circle
                cx="258"
                cy="299"
                r="3"
                fill="white"
            />

            <!-- Fenêtre gauche -->
            <rect
                x="210"
                y="245"
                width="28"
                height="25"
                fill="none"
                stroke="white"
                stroke-width="3"
            />

            <line
                x1="224"
                y1="245"
                x2="224"
                y2="270"
                stroke="white"
                stroke-width="2"
            />

            <line
                x1="210"
                y1="257"
                x2="238"
                y2="257"
                stroke="white"
                stroke-width="2"
            />


            <!-- Fenêtre droite -->
            <rect
                x="262"
                y="245"
                width="28"
                height="25"
                fill="none"
                stroke="white"
                stroke-width="3"
            />

            <line
                x1="276"
                y1="245"
                x2="276"
                y2="270"
                stroke="white"
                stroke-width="2"
            />

            <line
                x1="262"
                y1="257"
                x2="290"
                y2="257"
                stroke="white"
                stroke-width="2"
            />

        </g>


        <!-- ================================================= -->
        <!-- POINTS LUMINEUX -->
        <!-- ================================================= -->

        <circle
            class="particle particle-1"
            cx="250"
            cy="85"
            r="3"
            fill="white"
        />

        <circle
            class="particle particle-2"
            cx="415"
            cy="250"
            r="3"
            fill="white"
        />

        <circle
            class="particle particle-3"
            cx="250"
            cy="415"
            r="3"
            fill="white"
        />

        <circle
            class="particle particle-4"
            cx="85"
            cy="250"
            r="3"
            fill="white"
        />

    </svg>
</div>


<style>

    .security-orbit {
        width: min(500px, 90vw);
        aspect-ratio: 1;
        margin: auto;
    }

    .security-orbit svg {
        width: 100%;
        height: 100%;
        overflow: visible;
    }


    /* ============================================= */
    /* ANIMATION DES ORBITES */
    /* ============================================= */

    .orbit {
        animation:
            dashMove 8s linear infinite;
    }

    .orbit-1 {
        animation-duration: 10s;
    }

    .orbit-2 {
        animation-duration: 7s;
        animation-direction: reverse;
    }

    .orbit-3 {
        animation-duration: 12s;
    }


    @keyframes dashMove {

        from {
            stroke-dashoffset: 0;
        }

        to {
            stroke-dashoffset: -100;
        }

    }


    /* ============================================= */
    /* ROTATION DES CADENAS */
    /* ============================================= */

    .lock-orbit-1 {
        transform-origin: 250px 250px;
        animation:
            rotateClockwise 12s linear infinite;
    }


    .lock-orbit-2 {
        transform-origin: 250px 250px;
        animation:
            rotateCounterClockwise 9s linear infinite;
    }


    @keyframes rotateClockwise {

        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }

    }


    @keyframes rotateCounterClockwise {

        from {
            transform: rotate(360deg);
        }

        to {
            transform: rotate(0deg);
        }

    }


    /* ============================================= */
    /* MAISON */
    /* ============================================= */

    .house {
        transform-origin: 250px 250px;

        animation:
            housePulse 3s ease-in-out infinite;
    }


    @keyframes housePulse {

        0%,
        100% {
            opacity: 0.75;
            transform: scale(0.98);
        }

        50% {
            opacity: 1;
            transform: scale(1.02);
        }

    }


    /* ============================================= */
    /* PARTICULES */
    /* ============================================= */

    .particle {
        filter: url(#whiteGlow);

        animation:
            particlePulse 2s ease-in-out infinite;
    }

    .particle-2 {
        animation-delay: 0.5s;
    }

    .particle-3 {
        animation-delay: 1s;
    }

    .particle-4 {
        animation-delay: 1.5s;
    }


    @keyframes particlePulse {

        0%,
        100% {
            opacity: 0.2;
            transform: scale(0.7);
        }

        50% {
            opacity: 1;
            transform: scale(1.5);
        }

    }


    /* ============================================= */
    /* ACCESSIBILITE */
    /* ============================================= */

    @media (prefers-reduced-motion: reduce) {

        .security-orbit * {
            animation: none !important;
        }

    }

</style>