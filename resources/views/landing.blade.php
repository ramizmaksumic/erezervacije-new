@extends('layouts.app')

@section('content')


<!-- Hero section -->
<section class="relative py-32 overflow-hidden">

    <!-- background blur -->
    <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-emerald-200 rounded-full blur-[120px] opacity-40"></div>
    <div class="absolute top-40 right-0 w-[400px] h-[400px] bg-blue-200 rounded-full blur-[120px] opacity-40"></div>

    <div class="relative container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- LEFT -->
        <div>
            <h1 class="text-5xl md:text-7xl font-heading font-bold leading-tight">
                Rezervacije bez telefonskog haosa.
            </h1>

            <p class="mt-6 text-lg text-slate-600 max-w-xl">
                Profesionalni digitalni sistem rezervacija za restorane i hotele.
                Automatizujte rezervacije, smanjite greške i imajte potpunu kontrolu.
            </p>

            <div class="mt-8 flex gap-4">
                <a href="#demo" class="bg-emerald-500 hover:bg-emerald-600 text-white px-7 py-3 rounded-xl font-semibold shadow-lg shadow-emerald-200">
                    Zatraži demo
                </a>

                <a href="#funkcije" class="border border-slate-300 px-7 py-3 rounded-xl font-medium hover:bg-slate-50">
                    Kako funkcioniše
                </a>
            </div>
        </div>

        <!-- RIGHT -->
        <div>
            <div class="bg-white border border-slate-200 rounded-2xl shadow-2xl h-[420px] flex items-center justify-center">
                <img src="{{ asset('images/erezervacije.jpg') }}" alt="Dashboard preview">
            </div>
        </div>

    </div>
</section>

<!-- END HERO -->

<!-- ABOUT SECTION -->
<section class="py-24 bg-slate-50 relative overflow-hidden">

    <!-- soft gradient -->
    <div class="absolute -top-32 right-0 w-[400px] h-[400px] bg-emerald-100 rounded-full blur-[120px] opacity-40"></div>

    <div class="relative container mx-auto px-6">

        <!-- naslov -->
        <div class="text-center max-w-5xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-heading font-bold leading-tight">
                Trenutno su vam rezervacije svuda — ali ne i na jednom mjestu.
            </h2>


            <p class="mt-6 text-lg text-slate-600">
                Telefon zvoni. Poruke stižu na Instagram, Viber i WhatsApp.
                Rezervacije se zapisuju na papir ili u Excel.
                U sezoni nastaje haos — a greške postaju neizbježne.
            </p>
        </div>

        <!-- problem grid -->
        <div class="grid md:grid-cols-3 gap-8 mt-16">

            <!-- item -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="text-3xl mb-4">📞</div>
                <h3 class="font-semibold text-xl">Telefonske rezervacije</h3>
                <p class="text-slate-600 mt-2">
                    Pozivi u špici, zauzeta linija, izgubljene rezervacije.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="text-3xl mb-4">💬</div>
                <h3 class="font-semibold text-xl">DM i poruke</h3>
                <p class="text-slate-600 mt-2">
                    Instagram, Viber, WhatsApp… teško je sve pratiti.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="text-3xl mb-4">⚠️</div>
                <h3 class="font-semibold text-xl">Dupli booking</h3>
                <p class="text-slate-600 mt-2">
                    Dva gosta, isti sto, isto vrijeme. Neugodna situacija.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- END ABOUT -->

<!-- SOLUTION SECTION -->

<section class="py-28 bg-white relative overflow-hidden" id="kako-radi">

    <!-- blur detail -->
    <div class="absolute -bottom-40 left-0 w-[500px] h-[500px] bg-blue-100 rounded-full blur-[140px] opacity-40"></div>

    <div class="relative container mx-auto px-6">

        <!-- naslov -->
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-heading font-bold leading-tight">
                Sve rezervacije. Jedan sistem.
            </h2>

            <p class="mt-6 text-lg text-slate-600">
                Erezervacije vam daje potpunu kontrolu nad stolovima, terminima i gostima.
                Bez papira, bez duplih rezervacija i bez stresa.
            </p>
        </div>

        <!-- dashboard mockup -->
        <div class="mt-20 relative">

            <div class="bg-white border border-slate-200 rounded-3xl shadow-2xl p-6 md:p-10 hover:shadow-[0_40px_120px_-20px_rgba(0,0,0,0.25)] transition duration-500">

                <!-- top bar -->
                <div class="flex items-center justify-between mb-6">
                    <div class="font-heading font-bold text-lg">Dashboard</div>
                    <div class="flex gap-2">
                        <div class="w-3 h-3 bg-slate-300 rounded-full"></div>
                        <div class="w-3 h-3 bg-slate-300 rounded-full"></div>
                        <div class="w-3 h-3 bg-slate-300 rounded-full"></div>
                    </div>
                </div>

                <!-- table preview -->
                <div class="grid md:grid-cols-3 gap-6">

                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                        <div class="text-sm text-slate-500">Danas rezervacija</div>
                        <div class="text-3xl font-bold mt-2">24</div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                        <div class="text-sm text-slate-500">Slobodnih stolova</div>
                        <div class="text-3xl font-bold mt-2">12</div>
                    </div>

                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                        <div class="text-sm text-slate-500">Čeka potvrdu</div>
                        <div class="text-3xl font-bold mt-2">5</div>
                    </div>

                </div>

                <!-- reservations table -->
                <div class="mt-10 border border-slate-200 rounded-xl overflow-hidden">

                    <div class="grid grid-cols-4 bg-slate-50 p-4 text-sm font-semibold text-slate-600">
                        <div>Gost</div>
                        <div>Datum</div>
                        <div>Vrijeme</div>
                        <div>Sto</div>
                    </div>

                    <div class="grid grid-cols-4 p-4 border-t text-sm">
                        <div>Amir H.</div>
                        <div>12.03</div>
                        <div>19:00</div>
                        <div>Sto 4</div>
                    </div>

                    <div class="grid grid-cols-4 p-4 border-t text-sm">
                        <div>Ivana K.</div>
                        <div>12.03</div>
                        <div>20:30</div>
                        <div>Sto 7</div>
                    </div>

                    <div class="grid grid-cols-4 p-4 border-t text-sm">
                        <div>Marko D.</div>
                        <div>12.03</div>
                        <div>21:00</div>
                        <div>Sto 2</div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- END SOLUTION -->

<!-- SALES SECTION -->

<section id="funkcije" class="py-28 bg-slate-50">

    <div class="container mx-auto px-6">

        <!-- naslov -->
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-heading font-bold">
                Sve što vam treba za potpunu kontrolu rezervacija
            </h2>

            <p class="mt-6 text-lg text-slate-600">
                Erezervacije nije samo forma za rezervacije — to je kompletan sistem
                za upravljanje stolovima, gostima i terminima.
            </p>
        </div>

        <!-- grid -->
        <div class="grid md:grid-cols-3 gap-8 mt-20">

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">🗓</div>
                <h3 class="text-xl font-semibold">Online rezervacije 24/7</h3>
                <p class="mt-3 text-slate-600">
                    Gosti mogu rezervisati sto u bilo koje vrijeme — čak i kada restoran ne radi.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">🪑</div>
                <h3 class="text-xl font-semibold">Pregled zauzetosti stolova</h3>
                <p class="mt-3 text-slate-600">
                    Jasno vidite koji stolovi su slobodni, a koji rezervisani — bez zabune.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">🔔</div>
                <h3 class="text-xl font-semibold">Automatske potvrde</h3>
                <p class="mt-3 text-slate-600">
                    Gost dobija potvrdu rezervacije automatski putem emaila ili poruke.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">📊</div>
                <h3 class="text-xl font-semibold">Statistika rezervacija</h3>
                <p class="mt-3 text-slate-600">
                    Pratite broj rezervacija, termine i navike gostiju.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">⚙️</div>
                <h3 class="text-xl font-semibold">Admin panel</h3>
                <p class="mt-3 text-slate-600">
                    Jednostavan pregled i upravljanje svim rezervacijama na jednom mjestu.
                </p>
            </div>

            <!-- item -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="text-3xl mb-4">🌐</div>
                <h3 class="text-xl font-semibold">Integracija na web</h3>
                <p class="mt-3 text-slate-600">
                    Sistem se jednostavno povezuje s vašom web stranicom ili landingom.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- END SALES -->

<!-- PRICING SECTION -->
<section id="cijena" class="py-28 bg-white">

    <div class="container mx-auto px-6">

        <!-- naslov -->
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-heading font-bold">
                Profesionalni sistem rezervacija za ozbiljne objekte
            </h2>

            <p class="mt-6 text-lg text-slate-600">
                Svaki sistem se prilagođava vašem restoranu ili hotelu.
                Nije generički softver — već rješenje dizajnirano za vaš način rada.
            </p>
        </div>

        <!-- pricing cards -->
        <div class="grid md:grid-cols-3 gap-8 mt-20">

            <!-- START -->
            <div class="border border-slate-200 rounded-3xl p-10 bg-slate-50 hover:shadow-xl transition duration-300">
                <h3 class="text-2xl font-heading font-bold">Start</h3>
                <p class="text-slate-500 mt-2">Za manje i srednje objekte</p>

                <div class="mt-8 text-4xl font-bold">
                    od 3.000 KM
                </div>

                <p class="text-slate-500 mt-2">
                    implementacija sistema
                </p>

                <ul class="mt-8 space-y-3 text-slate-700">
                    <li>✔ Online rezervacije</li>
                    <li>✔ Admin panel</li>
                    <li>✔ Email potvrde</li>
                    <li>✔ Integracija na web</li>
                    <li>✔ Osnovna statistika</li>
                </ul>

                <div class="mt-10 text-sm text-slate-500">
                    Održavanje od 80 KM mjesečno
                </div>
            </div>

            <!-- PRO (highlight) -->
            <div class="border-2 border-emerald-500 rounded-3xl p-10 bg-white shadow-xl scale-105 hover:shadow-2xl transition duration-300">
                <div class="text-emerald-500 font-semibold mb-2">
                    NAJPOPULARNIJE
                </div>

                <h3 class="text-2xl font-heading font-bold">Pro</h3>
                <p class="text-slate-500 mt-2">Za restorane i hotele</p>

                <div class="mt-8 text-4xl font-bold">
                    4.500 – 5.500 KM
                </div>

                <p class="text-slate-500 mt-2">
                    kompletna implementacija
                </p>

                <ul class="mt-8 space-y-3 text-slate-700">
                    <li>✔ Sve iz Start paketa</li>
                    <li>✔ Napredna pravila rezervacija</li>
                    <li>✔ Više zona i stolova</li>
                    <li>✔ Automatske notifikacije</li>
                    <li>✔ Prioritetna podrška</li>
                </ul>

                <div class="mt-10 text-sm text-slate-500">
                    Održavanje 120–180 KM mjesečno
                </div>
            </div>

            <!-- PREMIUM -->
            <div class="border border-slate-200 rounded-3xl p-10 bg-slate-50 hover:shadow-xl transition duration-300">
                <h3 class="text-2xl font-heading font-bold">Premium</h3>
                <p class="text-slate-500 mt-2">Hoteli i high-end objekti</p>

                <div class="mt-8 text-4xl font-bold">
                    6.000+ KM
                </div>

                <p class="text-slate-500 mt-2">
                    custom rješenje
                </p>

                <ul class="mt-8 space-y-3 text-slate-700">
                    <li>✔ Interaktivna mapa stolova</li>
                    <li>✔ Više objekata</li>
                    <li>✔ Napredna analitika</li>
                    <li>✔ Custom funkcije</li>
                    <li>✔ VIP podrška</li>
                </ul>

                <div class="mt-10 text-sm text-slate-500">
                    Održavanje od 200 KM mjesečno
                </div>
            </div>

        </div>

        <!-- bottom CTA -->
        <div class="text-center mt-20">
            <a href="#demo" class="bg-emerald-500 hover:bg-emerald-600 text-white px-10 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-emerald-200">
                Zatražite demo prezentaciju
            </a>
        </div>

    </div>
</section>

<!-- END PRICING -->

<!-- LEAD SECTION -->

<section id="demo" class="py-32 bg-slate-900 text-white">

    <div class="container mx-auto px-6 max-w-4xl">

        <div class="text-center">
            <h2 class="text-4xl md:text-5xl font-heading font-bold">
                Zatražite demo prezentaciju
            </h2>

            <p class="mt-6 text-slate-300 text-lg">
                Ostavite podatke o vašem objektu i poslat ćemo vam prijedlog
                kako bi sistem rezervacija mogao izgledati za vas.
            </p>
        </div>

        @if(session('success'))
        <div class="bg-emerald-500 text-white p-4 rounded-xl mt-8 text-center">
            {{ session('success') }}
        </div>
        @endif

        <form action="/lead" method="POST" class="grid md:grid-cols-2 gap-6 mt-16">
            @csrf

            <input name="naziv_objekta" required placeholder="Naziv objekta"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none">

            <input name="grad" placeholder="Grad"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none">

            <input name="ime" placeholder="Vaše ime"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none">

            <input name="telefon" placeholder="Telefon"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none">

            <input name="email" required placeholder="Email"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none md:col-span-2">

            <input name="broj_stolova" placeholder="Broj stolova (okvirno)"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none md:col-span-2">

            <textarea name="poruka" placeholder="Poruka ili posebni zahtjevi"
                class="bg-white/10 border border-white/20 rounded-xl px-5 py-4 outline-none md:col-span-2 h-32"></textarea>

            <button class="md:col-span-2 bg-emerald-500 hover:bg-emerald-600 text-white py-5 rounded-xl font-semibold text-lg">
                Pošalji upit
            </button>
        </form>

    </div>
</section>


<!-- END LEAD -->

<!-- FOOTER -->
<footer class="bg-slate-950 text-white pt-20 pb-10">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10 text-center max-w-5xl mx-auto">

            <!-- brand -->
            <div class="flex flex-col items-center justify-center text-center">

                <!-- LOGO -->
                <a href="/" class="block mb-4">
                    <img
                        src="{{ asset('images/erezervacije-logo-white-final.png') }}"
                        alt="erezervacije logo"
                        class="w-48 mx-auto hover:opacity-90 transition duration-300">
                </a>

                <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                    Digitalni sistem rezervacija za restorane i hotele.
                    Jednostavno upravljanje stolovima, terminima i gostima.
                </p>

            </div>

            <!-- nav -->
            <div>
                <div class="text-xs uppercase tracking-wider text-slate-500 mb-4">
                    Navigacija
                </div>

                <div class="flex flex-col gap-2 text-sm">
                    <a href="#funkcije" class="text-slate-400 hover:text-white transition">
                        Funkcije
                    </a>
                    <a href="#cijena" class="text-slate-400 hover:text-white transition">
                        Cijene
                    </a>
                    <a href="#demo" class="text-slate-400 hover:text-white transition">
                        Zatraži demo
                    </a>
                </div>
            </div>

            <!-- kontakt -->
            <div>
                <div class="text-xs uppercase tracking-wider text-slate-500 mb-4">
                    Kontakt
                </div>

                <div class="text-sm text-slate-400">
                    info@erezervacije.net
                </div>

                <div class="text-xs text-slate-600 mt-2">
                    Odgovor u roku 24h
                </div>
            </div>

        </div>

        <!-- bottom -->
        <div class="border-t border-slate-800 mt-16 pt-6 text-center text-slate-500 text-sm">
            © {{ date('Y') }} erezervacije — Sva prava zadržana
            <span class="mx-2">|</span>
            Powered by Reunion
        </div>

    </div>

</footer>

@endsection