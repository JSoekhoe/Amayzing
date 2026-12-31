<x-app-layout>

    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#FAF5EA] px-6 py-16 text-[#5B5916]">

        {{-- Background watermarks --}}
        <img
            src="{{ asset('images/beeldmerk.webp') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute -left-12 -top-12 z-0 w-72 rotate-[-8deg] object-contain opacity-[0.10] sm:w-96 lg:w-[480px]"
        >

        <img
            src="{{ asset('images/beeldmerk.webp') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute -bottom-12 -right-12 z-0 w-72 rotate-[8deg] object-contain opacity-[0.10] sm:w-96 lg:w-[480px]"
        >

        {{-- Main content --}}
        <section class="relative z-10 flex w-full max-w-5xl flex-col items-center text-center">

            {{-- Official wordmark --}}
            <img
                src="{{ asset('images/woordmerk.webp') }}"
                alt="Jamay Tuller Pâtisserie"
                class="mb-12 block h-auto w-72 object-contain sm:w-96"
            >

            <div class="mb-12 h-px w-20 bg-[#5B5916]"></div>

            <h1 class="font-serif text-4xl font-normal leading-tight tracking-tight sm:text-5xl md:text-7xl">
                Our New Website
                <span class="block">is Loading</span>
            </h1>

            <p class="mt-8 max-w-xl text-xs font-medium uppercase leading-relaxed tracking-[0.2em] sm:text-sm">
                A sweeter online experience is on its way
            </p>

            {{-- Animated loading bar --}}
            <div class="mt-20 h-[5px] w-full max-w-md overflow-hidden rounded-full bg-[#989259]/25">

                <div class="h-full w-1/3 rounded-full bg-[#5B5916] animate-[loading_1.8s_ease-in-out_infinite]"></div>

            </div>

        </section>

    </div>

</x-app-layout>
