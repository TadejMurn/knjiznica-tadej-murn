<!DOCTYPE html>
<html lang="sl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <style>
        :root {
            --barva-besedilo: #1d1d1f;
            --barva-besedilo-sibko: #6e6e73;
            --barva-ozadje: #ffffff;
            --barva-ploscica: #f5f5f7;
            --barva-crta: #d2d2d7;
            --barva-modra: #0071e3;
            --barva-modra-hover: #0077ed;
            --barva-uspeh: #1d8a3a;
            --barva-napaka: #d70015;
            --jezik-sl: #0071e3;
            --jezik-hr: #c1121f;
            --jezik-en: #0b7a75;
            --jezik-de: #8a6100;
            --jezik-it: #248a3d;
            --jezik-drugo: #515154;
            --pisava: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Inter', 'Segoe UI', sans-serif;
            --zaobljenost-ploscice: 18px;
            --zaobljenost-polja: 12px;
            --tableta: 980px;
            --sirina: 1024px;
        }

        [data-theme=light],
        :root:not([data-theme=dark]) {
            --pico-font-family: var(--pisava);
            --pico-background-color: var(--barva-ozadje);
            --pico-color: var(--barva-besedilo);
            --pico-muted-color: var(--barva-besedilo-sibko);
            --pico-muted-border-color: var(--barva-crta);
            --pico-primary: var(--barva-modra);
            --pico-primary-background: var(--barva-modra);
            --pico-primary-border: var(--barva-modra);
            --pico-primary-underline: transparent;
            --pico-primary-hover: var(--barva-modra-hover);
            --pico-primary-hover-background: var(--barva-modra-hover);
            --pico-primary-hover-border: var(--barva-modra-hover);
            --pico-primary-focus: rgba(0, 113, 227, 0.3);
            --pico-primary-inverse: #ffffff;
            --pico-border-radius: var(--zaobljenost-polja);
            --pico-form-element-background-color: #ffffff;
            --pico-form-element-border-color: var(--barva-crta);
        }

        body {
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 {
            color: var(--barva-besedilo);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        a:focus-visible,
        button:focus-visible,
        [role=button]:focus-visible {
            outline: 2px solid var(--barva-modra);
            outline-offset: 3px;
        }

        button,
        [role=button] {
            padding: 0.6rem 1.35rem;
            border-radius: var(--tableta);
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
        }

        [role=button]:hover {
            text-decoration: none;
        }

        /* Zgornja navigacija */
        .navigacija {
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.78);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            backdrop-filter: saturate(180%) blur(20px);
        }

        .navigacija-notranja {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: var(--sirina);
            height: 52px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .znak {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--barva-besedilo);
            font-size: 1rem;
            font-weight: 600;
        }

        .znak:hover {
            text-decoration: none;
        }

        .znak svg {
            width: 20px;
            height: 20px;
        }

        .meni {
            display: flex;
            gap: 2rem;
        }

        .meni a {
            color: var(--barva-besedilo);
            font-size: 0.85rem;
            opacity: 0.75;
        }

        .meni a:hover,
        .meni a[aria-current="page"] {
            opacity: 1;
            text-decoration: none;
        }

        .meni a[aria-current="page"] {
            font-weight: 600;
        }

        /* Vsebina */
        .vsebina {
            max-width: var(--sirina);
            margin: 0 auto;
            padding: 1rem 1.5rem 4rem;
        }

        .obvestilo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: fit-content;
            margin: 1rem auto 0;
            padding: 0.55rem 1.1rem;
            border-radius: var(--tableta);
            background: #e9f6ec;
            color: var(--barva-uspeh);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .obvestilo svg {
            width: 16px;
            height: 16px;
        }

        .glava-strani {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 3.5rem 0 2.5rem;
            text-align: center;
        }

        .glava-strani h1 {
            margin: 0;
            font-size: clamp(2.25rem, 6vw, 3.5rem);
            line-height: 1.07;
        }

        .glava-strani p {
            margin: 0;
            color: var(--barva-besedilo-sibko);
            font-size: 1.25rem;
        }

        .glava-strani [role=button] {
            margin-top: 0.75rem;
        }

        .povratek {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-top: 1.5rem;
            color: var(--barva-modra);
            font-size: 0.9rem;
        }

        .povratek svg {
            width: 16px;
            height: 16px;
        }

        /* Iskanje in legenda */
        .iskanje {
            display: flex;
            gap: 0.5rem;
            max-width: 560px;
            margin: 0 auto 1.25rem;
        }

        .iskanje input[type=search] {
            margin: 0;
            border-radius: var(--tableta);
            background: var(--barva-ploscica);
            border-color: transparent;
        }

        .iskanje button {
            width: auto;
            margin: 0;
        }

        .legenda {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.4rem 1.25rem;
            margin: 0 0 3rem;
            padding: 0;
            color: var(--barva-besedilo-sibko);
            font-size: 0.8rem;
        }

        .legenda li {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin: 0;
            list-style: none;
        }

        .vzorec {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--barva-platnice);
        }

        .jezik-sl { --barva-platnice: var(--jezik-sl); }
        .jezik-hr { --barva-platnice: var(--jezik-hr); }
        .jezik-en { --barva-platnice: var(--jezik-en); }
        .jezik-de { --barva-platnice: var(--jezik-de); }
        .jezik-it { --barva-platnice: var(--jezik-it); }
        .jezik-drugo { --barva-platnice: var(--jezik-drugo); }

        /* Knjige kot ploščice */
        .police {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.25rem;
        }

        .police-mala {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .knjiga {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1.5rem 1.5rem;
            border-radius: var(--zaobljenost-ploscice);
            background: var(--barva-ploscica);
            text-align: center;
        }

        .platnica {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            aspect-ratio: 3 / 4;
            padding: 0.9rem 0.9rem 0.9rem 1.3rem;
            overflow: hidden;
            border-radius: 3px 8px 8px 3px;
            background: var(--barva-platnice, var(--barva-modra));
            box-shadow: 0 14px 28px -12px rgba(0, 0, 0, 0.35);
            color: #ffffff;
            text-align: left;
        }

        .knjiga .platnica {
            width: 64%;
            margin-bottom: 1.5rem;
        }

        .platnica::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 7px;
            background: rgba(0, 0, 0, 0.18);
        }

        .platnica:hover,
        .platnica:focus {
            color: #ffffff;
            text-decoration: none;
        }

        .platnica-naslov {
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .platnica-podnaslov {
            display: block;
            margin-top: 0.3rem;
            font-size: 0.7rem;
            font-weight: 400;
            opacity: 0.85;
        }

        .platnica-avtor {
            font-size: 0.7rem;
            opacity: 0.9;
        }

        .knjiga h3 {
            margin: 0 0 0.25rem;
            font-size: 1.2rem;
        }

        .knjiga h3 a {
            color: var(--barva-besedilo);
        }

        .knjiga p {
            margin: 0 0 0.25rem;
            color: var(--barva-besedilo-sibko);
            font-size: 0.9rem;
        }

        .knjiga-povezave {
            display: flex;
            gap: 1.25rem;
            margin-top: auto;
            padding-top: 1rem;
            font-size: 0.9rem;
        }

        .stanje {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .stanje::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .stanje-da { color: var(--barva-uspeh); }
        .stanje-ne { color: var(--barva-napaka); }

        .prazno {
            padding: 4rem 1.5rem;
            border-radius: var(--zaobljenost-ploscice);
            background: var(--barva-ploscica);
            color: var(--barva-besedilo-sibko);
            text-align: center;
        }

        .prazno h3 {
            margin-bottom: 0.5rem;
        }

        .ostranjevanje {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
            color: var(--barva-besedilo-sibko);
            font-size: 0.9rem;
        }

        .ostranjevanje span:empty {
            display: none;
        }

        /* Tabela avtorjev */
        .tabela {
            --pico-background-color: transparent;
            overflow-x: auto;
            padding: 0.5rem 1.5rem;
            border-radius: var(--zaobljenost-ploscice);
            background: var(--barva-ploscica);
        }

        .tabela table {
            margin: 0;
        }

        .tabela th {
            color: var(--barva-besedilo-sibko);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .tabela td,
        .tabela th {
            border-bottom-color: var(--barva-crta);
        }

        .tabela tr:last-child td {
            border-bottom: none;
        }

        .oseba {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--barva-besedilo);
            font-weight: 500;
        }

        .zacetnice {
            display: grid;
            flex: none;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(180deg, #a1a1a6, #6e6e73);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .zacetnice-velike {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            font-size: 2.4rem;
        }

        /* Podrobnosti in obrazci */
        .panel {
            padding: 2rem;
            border-radius: var(--zaobljenost-ploscice);
            background: var(--barva-ploscica);
        }

        .podrobnosti {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 3rem;
            align-items: start;
            margin-top: 2.5rem;
        }

        .podrobnosti h1 {
            margin-bottom: 0.25rem;
            font-size: clamp(2rem, 5vw, 2.75rem);
            line-height: 1.1;
        }

        .podnaslov {
            margin-bottom: 1.5rem;
            color: var(--barva-besedilo-sibko);
            font-size: 1.25rem;
        }

        .podatki {
            display: grid;
            grid-template-columns: max-content minmax(0, 1fr);
            gap: 0.9rem 2rem;
            margin: 0 0 2rem;
        }

        .podatki dt {
            color: var(--barva-besedilo-sibko);
        }

        .podatki dd {
            margin: 0;
            font-weight: 500;
        }

        .akcije {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
        }

        .akcije form {
            margin: 0;
        }

        .akcije button,
        .akcije [role=button] {
            width: auto;
            margin: 0;
        }

        button.gumb-nevaren {
            border: 1px solid transparent;
            background: transparent;
            color: var(--barva-napaka);
        }

        button.gumb-nevaren:hover {
            background: #fdecee;
            color: var(--barva-napaka);
        }

        .obrazec {
            max-width: 720px;
            margin: 0 auto;
        }

        .polja {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 1.25rem;
        }

        .polje-celo {
            grid-column: 1 / -1;
        }

        .obrazec label {
            font-size: 0.85rem;
            font-weight: 500;
        }

        .obrazec .akcije {
            justify-content: flex-end;
            margin-top: 0.5rem;
        }

        .razdelek {
            margin-top: 4rem;
        }

        .razdelek h2 {
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
            text-align: center;
        }

        /* Noga */
        .noga {
            border-top: 1px solid var(--barva-crta);
            background: var(--barva-ploscica);
        }

        .noga p {
            max-width: var(--sirina);
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            color: var(--barva-besedilo-sibko);
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .podrobnosti,
            .polja {
                grid-template-columns: 1fr;
            }

            .podrobnosti > .platnica {
                width: 200px;
                margin: 0 auto;
            }

            .meni {
                gap: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <header class="navigacija">
        <div class="navigacija-notranja">
            <a href="{{ route('books.index') }}" class="znak">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>Knjižnica | Tadej Murn</span>
            </a>
            <nav class="meni" aria-label="Glavni meni">
                <a href="{{ route('books.index') }}" @if (request()->routeIs('books.*')) aria-current="page" @endif>Knjige</a>
                <a href="{{ route('authors.index') }}" @if (request()->routeIs('authors.*')) aria-current="page" @endif>Avtorji</a>
            </nav>
        </div>
    </header>

    <main class="vsebina">
        @if (session('success'))
            <div class="obvestilo" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="noga">
        <p>&copy; {{ date('Y') }} Knjižnica. Projekt pri predmetu Spletne tehnologije.</p>
    </footer>
</body>
</html>
