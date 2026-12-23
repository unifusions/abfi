<x-web-layout>

    <x-slot:title>
        Amateur Baseball Federation of India Official Website
        </x-slot>
        <!-- Hero Section -->
        <section class="relative h-[600px] w-full overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('https://lh3.googleusercontent.com/aida/AP1WRLvYxEM4tiA5uGSLFkNXW5CplhDhv8456xd9Cx-8i-8uPJY2yZhDesObAtNKDqL_OEadgbCcBk4VSTf5eJs8ol30SNMbflkS-hoii6CkHyMxUJTypqStBxKSLBOT_ric9RHj03w_PEopuM-JYcfPRATcDOg0H12jX_6tyDgpWi_StJscjgV7oGnwM2ybS-ypymJUFv_ktg898dG43gBtLC63wsUGiAc5sghXpR91BrzZ3D3QrpbSg7f-sCo')">
            </div>
            <div class="absolute inset-0 hero-gradient"></div>
            <div
                class="relative z-10 h-full max-w-container-max mx-auto px-margin-desktop flex flex-col justify-center items-start text-on-primary">
                <span
                    class="bg-secondary text-on-secondary px-4 py-1 font-label-lg text-label-lg rounded mb-6 inline-block">Nurturing
                    Excellence Since 1983</span>
                <h1 class="font-display-lg text-display-lg mb-6 max-w-2xl leading-tight">Official Home of Indian
                    Baseball
                </h1>
                <p class="font-body-lg text-body-lg max-w-xl mb-8 opacity-90">Governing and promoting the spirit of
                    baseball
                    across the Indian subcontinent through professional development and national championships.</p>
                <div class="flex gap-4">
                    <button
                        class="bg-primary-fixed text-on-primary-fixed px-8 py-3 rounded-full font-label-lg text-label-lg font-bold hover:shadow-lg transition-shadow">Latest
                        Events</button>
                    <button
                        class="border-2 border-on-primary text-on-primary px-8 py-3 rounded-full font-label-lg text-label-lg font-bold hover:bg-on-primary/10 transition-colors">Learn
                        Rules</button>
                </div>
            </div>
        </section>
        <!-- About & History Section (Bento Style) -->
        <section class="py-section-padding bg-surface-bright">
            <div class="max-w-container-max mx-auto px-margin-desktop">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                    <!-- Main History Card -->
                    <div
                        class="md:col-span-8 bg-surface-container-low p-10 rounded-xl border border-outline-variant/30">
                        <h2 class="font-headline-lg text-headline-lg mb-6 text-primary flex items-center gap-3">
                            <span class="material-symbols-outlined text-4xl"
                                style="font-variation-settings: 'FILL' 1;">history</span>
                            About ABFI
                        </h2>
                        <div class="prose max-w-none text-on-surface-variant leading-relaxed font-body-md space-y-4">
                            <p>The Federation was established in December 1983 with an object to promote this game. On
                                11th
                                December 1983 some Baseball lovers from Delhi, Manjpur, Haryana, Gujarat, M.P and West
                                Bengal met at Rohtak (Haryana) and agreed to form a baseball federation to promote
                                baseball
                                game through out the country.</p>
                            <p>The Baseball Leaders also agreed that the Federation should become a member of Asian
                                baseball
                                Federation and International Baseball Association. 1984 Officially form ABFI along with
                                Tamilnadu, Karnataka, Andhra Pradesh and Punjab Baseball Aassociation.</p>
                        </div>
                        <button class="mt-8 flex items-center gap-2 text-primary font-bold hover:underline">
                            Read Full History <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                    <!-- Side Links Sidebar -->
                    <div class="md:col-span-4 space-y-gutter">
                        <div class="bg-primary text-on-primary p-8 rounded-xl">
                            <h3 class="font-headline-md text-headline-md mb-4">Quick Links</h3>
                            <ul class="space-y-3">
                                <li><a class="flex items-center justify-between py-2 border-b border-on-primary/20 hover:text-primary-fixed transition-colors"
                                        href={{ route('election') }}><span>General Election 2025-29</span> <span
                                            class="material-symbols-outlined text-sm">open_in_new</span></a></li>
                                <li><a class="flex items-center justify-between py-2 border-b border-on-primary/20 hover:text-primary-fixed transition-colors"
                                        href="#"><span>National Championships</span> <span
                                            class="material-symbols-outlined text-sm">trophy</span></a></li>
                                <li><a class="flex items-center justify-between py-2 border-b border-on-primary/20 hover:text-primary-fixed transition-colors"
                                        href="#"><span>Join a Team</span> <span
                                            class="material-symbols-outlined text-sm">group_add</span></a>
                                </li>

                            </ul>
                        </div>
                        <div class="bg-tertiary text-on-tertiary p-8 rounded-xl flex items-center gap-4">
                            <span class="material-symbols-outlined text-5xl opacity-50">description</span>
                            <div>
                                <p class="font-label-sm text-label-sm uppercase tracking-widest opacity-70">Downloads
                                </p>
                                <p class="font-headline-md text-headline-md">Official Forms</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Knowledge Base Grid -->
        <section class="py-section-padding bg-stadium-gray border-y border-outline-variant/20">
            <div class="max-w-container-max mx-auto px-margin-desktop">
                <div class="text-center mb-16">
                    <h2 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">The
                        Knowledge Base</h2>
                    <div class="w-24 h-1.5 bg-secondary mx-auto mt-4"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                    <!-- Baseball Basic -->
                    <div
                        class="bg-white p-8 rounded-xl border border-outline-variant/30 card-hover transition-all text-center">
                        <div
                            class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-3xl">menu_book</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md mb-2">Baseball Basic</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6">Master the fundamental
                            concepts
                            and history of the game.</p>
                        <a class="inline-flex items-center gap-2 text-secondary font-bold uppercase text-label-lg group"
                            href="#">
                            Explore <span
                                class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                        </a>
                    </div>
                    <!-- Baseball Rules -->
                    <div
                        class="bg-white p-8 rounded-xl border border-outline-variant/30 card-hover transition-all text-center">
                        <div
                            class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-3xl">gavel</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md mb-2">Baseball Rules</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6">Official rulebooks, field
                            dimensions, and officiating guides.</p>
                        <a class="inline-flex items-center gap-2 text-secondary font-bold uppercase text-label-lg group"
                            href="#">
                            Explore <span
                                class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                        </a>
                    </div>
                    <!-- Baseball Glance -->
                    <div
                        class="bg-white p-8 rounded-xl border border-outline-variant/30 card-hover transition-all text-center">
                        <div
                            class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-3xl">public</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md mb-2">Baseball Glance</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6">A quick look at national
                            statistics and global rankings.</p>
                        <a class="inline-flex items-center gap-2 text-secondary font-bold uppercase text-label-lg group"
                            href="#">
                            Explore <span
                                class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                        </a>
                    </div>
                    <!-- Baseball Events -->
                    <div
                        class="bg-white p-8 rounded-xl border border-outline-variant/30 card-hover transition-all text-center">
                        <div
                            class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-3xl">sports_baseball</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md mb-2">Baseball Events</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6">Upcoming tournaments, trials,
                            and
                            championships across India.</p>
                        <a class="inline-flex items-center gap-2 text-secondary font-bold uppercase text-label-lg group"
                            href="#">
                            Explore <span
                                class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Executive Committee -->
        <section class="py-section-padding bg-surface">
            <div class="max-w-container-max mx-auto px-margin-desktop">
                <div class="flex justify-between items-end mb-16">
                    <div class="max-w-xl">
                        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">Executive Committee</h2>
                        <p class="font-body-lg text-body-lg text-on-surface-variant">Leading the growth of Indian
                            baseball
                            with visionary leadership and dedicated governance.</p>
                    </div>
                    <div class="hidden md:block">
                        <span class="text-outline font-label-lg text-label-lg uppercase tracking-widest">Leadership
                            2024</span>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Member 1 -->
                    <div class="group  ">
                        <div
                            class="aspect-[9/10] max-h-64  overflow-hidden rounded-xl mb-6 bg-surface-container-high relative mx-auto">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 "
                                data-alt="Professional studio portrait of Mr. M N Krishnamurthy, President of ABFI, a middle-aged man with a authoritative and kind expression, wearing a professional dark suit against a clean studio background. Corporate photography style, high-end lighting with soft shadows, representing institutional trust and leadership for the Amateur Baseball Federation of India."
                                src={{ asset('images/leadership/pankaj-l-mohanty.jpeg') }} />
                            <div
                                class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4 class="font-headline-md text-headline-md text-primary">Mr. Pankaj L Mohanty</h4>
                            <p
                                class="font-label-lg text-label-lg text-secondary uppercase font-bold tracking-widest mt-1">
                                President ABFI <br/>(Bhubaneswar)</p>
<p class="font-label-md text-label-md    mt-1">
                                president@baseballindia.com
                            </p>
                              
                        </div>
                    </div>
                    <!-- Member 2 -->
                    <div class="group">
                        <div
                            class="aspect-[9/10] max-h-64 overflow-hidden rounded-xl mb-6 bg-surface-container-high relative mx-auto">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Professional portrait of Mr. Harish Kumar, Secretary General of ABFI. A man in formal business attire with a focused and professional demeanor. The photo is taken in a modern office environment with professional lighting, clear focus on features, and a high-contrast corporate look mirroring the national sports federation's authority."
                                src={{ asset('images/leadership/aravind-kumar.jpeg') }} />
                            <div
                                class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4 class="font-headline-md text-headline-md text-primary">Mr.Arvind Kumar</h4>
                            <p
                                class="font-label-lg text-label-lg text-secondary uppercase font-bold tracking-widest mt-1">
                                Secretary General ABFI <br/>(Rohtak)</p>
                            <p class="font-label-md text-label-md     mt-1">
                                secretarygeneralabfi1@gmail.com </p>
                        </div>
                    </div>
                    <!-- Member 3 -->
                    <div class="group">
                        <div
                            class=" aspect-[9/10] max-h-64  overflow-hidden rounded-xl mb-6 bg-surface-container-high relative mx-auto">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="" src={{ asset('images/leadership/venkat.jpg') }} />
                            <div
                                class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4 class="font-headline-md text-headline-md text-primary">Mr.S.Venkat</h4>
                            <p
                                class="font-label-lg text-label-lg text-secondary uppercase font-bold tracking-widest mt-1">
                                Treasurer ABFI <br/>(Chennai)</p>
                            <p class="font-label-md text-label-md    mt-1">
                                treasurer@baseballindia.com
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer -->

</x-web-layout>