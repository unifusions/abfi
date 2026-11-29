<x-web-layout>
    <x-slot:pageHeader>
        <x-slot:preTitle>
            Media Archive
        </x-slot:preTitle>
        <x-slot:title>
            Photo & Event Gallery
        </x-slot:title>
        <x-slot:heroDescription>
            Capturing historic championship moments, national tournaments, coaching camps, and international delegations
            across Indian baseball. </x-slot:heroDescription>
    </x-slot:pageHeader>
<section class="max-w-container-max mx-auto">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="gallery-grid">
        @foreach ($images as $img )
  <div class="gallery-item group flex flex-col rounded-xl bg-surface-container-lowest overflow-hidden shadow-sm hover:shadow-md transition-all duration-300"
            data-cat="national">
            <div class="relative w-full aspect-[4/3] overflow-hidden bg-surface-container">
                <img  
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    
                   src="{{ asset('images/gallery/' . $img->getFilename()) }}"
                    />
              
            </div>
          
        </div>
        @endforeach
      
    </div>
</section>
  
</x-web-layout>
  <!-- <div class="absolute top-3 left-3">
                    <span
                        class="px-2.5 py-1 rounded-lg text-xs font-label-sm font-semibold tracking-wider bg-primary/90 backdrop-blur-sm text-on-primary">
                        SENIOR NATIONALS
                    </span>
                </div> -->
                <!-- <button
                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-sm hover:bg-surface-container-lowest"
                    title="View Fullsize">
                    <span class="material-symbols-outlined text-sm font-bold">fullscreen</span>
                </button> -->
<!--   <div class="flex flex-col p-4 gap-1.5 flex-1 justify-between">
                <div>
                    <h3
                        class="font-headline-md text-label-lg font-bold text-on-surface group-hover:text-primary transition-colors line-clamp-2">
                        38th Senior National Baseball Championship - Final Match
                    </h3>
                    <p class="font-body-md text-xs text-on-surface-variant mt-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm text-outline">location_on</span>
                        Amravati Stadium, Maharashtra
                    </p>
                </div>
                <div class="flex items-center justify-between pt-3 text-xs font-label-sm text-outline">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">event</span>
                        Dec 2024
                    </span>
                    <span class="text-secondary font-semibold">Championship Finals</span>
                </div>
            </div>
             -->