<x-web-layout>
    
  <x-slot:pageHeader>
        <x-slot:preTitle>
            Financial Audits
        </x-slot:preTitle>
        <x-slot:title>
            Audit - ACCOUNTS
        </x-slot:title>
        <x-slot:heroDescription>
           Official Financial Audit Statements of the Federation
        </x-slot:heroDescription>
    </x-slot:pageHeader>

    <div class=" px-margin-mobile max-w-container-max mx-auto">
    <section class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-16 mt-6 ">
        
        @foreach ($categories as $cat )

        <div class="doc-row bg-surface-container-lowest rounded-lg p-5 shadow-sm hover:shadow-md transition-shadow mb-6"
            data-cat="balance-sheet utilization tax-10b" data-year="2022-23">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
              <div class="flex items-start gap-4">
                <!-- <div
                  class="w-12 h-12 rounded bg-surface-container flex-shrink-0 flex flex-col items-center justify-center text-primary font-headline-md font-bold">
                  <span class="text-xs text-on-surface-variant font-label-sm">FY</span>
                  <span class="text-sm">22-23</span>
                </div> -->
                <div>
                  <div class="flex items-center gap-2 flex-wrap mb-1">
                    <span class="font-headline-md text-headline-md text-primary font-bold">
                        {{ $cat['title'] }}
                    </span>

                    <x-lucide-arrow-up-right class="w-6 h-6 text-primary"/>

                  
                    <!-- <span
                      class="px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">Adopted:
                    {{ $cat['created_at'] }}
                    </span> -->
                    
                  </div>
                 
                  <!-- <div class="flex items-center gap-4 text-xs font-label-sm text-on-surface-variant">
                    <span>Auditor: M/s V. K. Aggarwal &amp; Co.</span>
                    <span>•</span>
                    <span>Total Expenditure: ₹ 2,18,44,210</span>
                    <span>•</span>
                    <span class="text-primary font-semibold">Tax Exemption: Section 12A Verified</span>
                  </div> -->
                </div>
              </div>
              <!-- Document Action Buttons -->
              <div class="flex items-center gap-2 flex-wrap lg:flex-nowrap justify-start lg:justify-end">
                
                <a class="px-3.5 py-2 rounded bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center gap-1.5 transition-colors"
                  href={{ $cat['href'] }}>
                  <span class="material-symbols-outlined text-base">picture_as_pdf</span>
                  <span>Audited Report (PDF {{ $cat['size'] }})</span>
                </a>
                
              </div>
            </div>
          </div>
           @endforeach
        </section>

   
   
    </div>
    
</x-web-layout>