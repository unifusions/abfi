<x-web-layout>
    <x-slot:pageHeader>
        <x-slot:preTitle>
            Contact Us
        </x-slot:preTitle>
        <x-slot:title>
            Get in Touch with ABFI
        </x-slot:title>
        <x-slot:heroDescription>
          Whether you are a state association official, athlete, coach, or member of the press, reach out directly to the national governing body.
        </x-slot:heroDescription>
    </x-slot:pageHeader>

        <section class="w-full max-w-container-max mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter my-6">
        <!-- LEFT COLUMN: DIRECT INQUIRY FORM (7 COLS) -->
        <div class="lg:col-span-7 flex flex-col">
          <div class="bg-surface-container-lowest p-6 md:p-8 rounded-lg shadow-md flex flex-col justify-between h-full">
            <div>
              <!-- Card Header -->
              <div
                class="flex items-center justify-between pb-6 mb-6 bg-surface-container-low/50 -mx-6 -mt-6 p-6 rounded-t-lg">
                <div>
                  <span
                    class="font-label-sm text-label-sm uppercase text-secondary font-bold tracking-widest block mb-1">Official
                    Submission</span>
                  <h2 class="font-headline-md text-headline-md text-primary font-bold">Direct Correspondence Desk</h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-xl">outgoing_mail</span>
                </div>
              </div>
              <!-- The Form -->
              <form class="space-y-5" id="abfi-contact-form" action = {{ route('contact.store') }} method="post">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <!-- Full Name -->
                  <div>
                    <label class="block font-label-lg text-label-lg text-primary font-semibold mb-2" for="full-name">
                      Full Name <span class="text-secondary">*</span>
                    </label>
                    <div class="relative">
                      <span
                        class="material-symbols-outlined absolute left-3 top-3 text-outline text-lg pointer-events-none">person</span>
                      <input
                        class="w-full pl-10 pr-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md placeholder:text-outline-variant transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none"
                        id="full-name"
                        name="full_name" placeholder="e.g. Vikramaditya Singh" required="" type="text">
                    </div>
                  </div>
                  <!-- Email Address -->
                  <div>
                    <label class="block font-label-lg text-label-lg text-primary font-semibold mb-2"
                      for="email-address">
                      Email Address <span class="text-secondary">*</span>
                    </label>
                    <div class="relative">
                      <span
                        class="material-symbols-outlined absolute left-3 top-3 text-outline text-lg pointer-events-none">mail</span>
                      <input
                        class="w-full pl-10 pr-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md placeholder:text-outline-variant transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none"
                        id="email-address"
                        name="email_address"
                        placeholder="officer@statebaseball.in" required="" type="email">
                    </div>
                  </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <!-- Phone Number -->
                  <div>
                    <label class="block font-label-lg text-label-lg text-primary font-semibold mb-2" for="phone-number">
                      Phone Number
                    </label>
                    <div class="relative">
                      <span
                        class="material-symbols-outlined absolute left-3 top-3 text-outline text-lg pointer-events-none">phone</span>
                      <input
                        class="w-full pl-10 pr-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md placeholder:text-outline-variant transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none"
                        id="phone-number" 
                        name="phone_number"
                        placeholder="+91 98765 43210" type="tel">
                    </div>
                  </div>
                  <!-- Category / Affiliation -->
                  <div>
                    <label class="block font-label-lg text-label-lg text-primary font-semibold mb-2"
                      for="affiliation-category">
                      Category / Affiliation <span class="text-secondary">*</span>
                    </label>
                    <div class="relative">
                      <select
                        class="w-full px-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none appearance-none cursor-pointer"
                        id="affiliation-category" required="" name="category">
                        <option disabled="" selected="" value="">Select Federation Role...</option>
                        <option value="state">State Association Official</option>
                        <option value="athlete">Athlete / Player</option>
                        <option value="coach">Certified Coach</option>
                        <option value="media">Media &amp; Press Correspondent</option>
                        <option value="umpire">Technical Official / Umpire</option>
                        <option value="general">General Sports Inquiry</option>
                      </select>
                      <span
                        class="material-symbols-outlined absolute right-3 top-3 text-outline text-lg pointer-events-none">arrow_drop_down</span>
                    </div>
                  </div>
                </div>
                <!-- Subject -->
                <div>
                  <label class="block font-label-lg text-label-lg text-primary font-semibold mb-2" for="subject-field">
                    Subject Line <span class="text-secondary">*</span>
                  </label>
                  <input
                    class="w-full px-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md placeholder:text-outline-variant transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none"
                    id="subject-field" placeholder="e.g., Sanction letter request for 38th Junior National Championship"
                    required="" type="text" name="subject">
                </div>
                <!-- Message Textarea -->
                <div>
                  <div class="flex items-center justify-between mb-2">
                    <label class="block font-label-lg text-label-lg text-primary font-semibold" for="message-content">
                      Official Communication <span class="text-secondary">*</span>
                    </label>
                    <span class="font-label-sm text-label-sm text-outline">Max 1500 chars</span>
                  </div>
                  <textarea
                    class="w-full px-3 py-2.5 bg-surface-container-low rounded text-on-surface font-body-md text-body-md placeholder:text-outline-variant transition-colors focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none resize-y"
                    id="message-content" name="message"
                    placeholder="Provide detailed specifics including affiliation ID, state federation certificate reference, or nature of technical inquiry..."
                    required="" rows="5"></textarea>
                </div>
                <!-- Action Button & SLA Notice -->
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <button
                    class="px-8 py-3 bg-secondary hover:bg-secondary-container text-on-secondary font-label-lg text-label-lg rounded font-bold uppercase tracking-wider transition-all shadow-md active:scale-95 flex items-center justify-center gap-2 group"
                    type="submit">
                    <span>Send Message</span>
                    <span
                      class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">send</span>
                  </button>
                  <div class="flex items-center gap-2 text-outline font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-secondary text-base">schedule</span>
                    <span>Formal turnaround: <strong>2–3 business days</strong></span>
                  </div>
                </div>
              </form>
              <!-- Success Alert Container (Hidden initially) -->
              <div class="hidden mt-6 p-4 bg-field-green/50 text-tertiary rounded-lg shadow-sm flex items-start gap-3"
                id="form-success-banner">
                <span class="material-symbols-outlined text-2xl text-secondary mt-0.5">check_circle</span>
                <div>
                  <span class="font-label-lg text-label-lg font-bold block">Transmission Logged Successfully</span>
                  <p class="font-body-md text-body-md text-on-surface-variant">Your dispatch has been assigned a
                    reference ticket and routed to the Federation General Secretariat desk.</p>
                </div>
              </div>
            </div>
            <div
              class="mt-8 pt-4 bg-surface-container-low/40 p-4 rounded text-outline font-label-sm text-label-sm flex items-center gap-2">
              <span class="material-symbols-outlined text-base">security</span>
              <span>Official communications are digitally archived.</span>
            </div>
          </div>
        </div>
        <!-- RIGHT COLUMN: HEADQUARTERS & DIRECT DIRECTORY (5 COLS) -->
        <div class="lg:col-span-5 flex flex-col gap-6">
          <!-- National Headquarters Card -->
          <div class="bg-surface-container-lowest p-6 rounded-lg shadow-md relative overflow-hidden">
            <div class="flex items-center justify-between mb-4">
              <span class="font-label-sm text-label-sm uppercase tracking-widest font-bold text-secondary">National
                Secretariat</span>
              
            </div>
            <h3 class="font-headline-md text-headline-md text-primary font-bold mb-3 flex items-center gap-2">
              <span>Amateur Baseball Federation of India</span>
            </h3>
            <div class="flex items-start gap-3 text-on-surface-variant font-body-md text-body-md mb-4">
              <span class="material-symbols-outlined text-secondary text-xl shrink-0 mt-0.5">location_on</span>
              <span>65 Forest Park,
Bhubaneswar 751009. Odisha, India</span>
            </div>
            <div class="flex items-center gap-3 text-on-surface-variant font-body-md text-body-md mb-4"><span
                class="material-symbols-outlined text-secondary text-xl shrink-0">call</span><a
                class="font-mono hover:text-primary transition-colors" href="tel:+911124360000">+91 88900 29024</a>
            </div>
            <!-- Google Map static integration placeholder -->

            <div class="bg-surface-container-low p-4 rounded-lg flex items-center justify-between text-on-surface">
              <div class="flex items-center gap-2.5 font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-primary text-lg">calendar_month</span>
                <div>
                  <span class="font-bold block text-primary">Office Hours (IST)</span>
                  <span class="text-on-surface-variant font-medium">Mon – Fri: 09:30 – 17:30</span>
                </div>
              </div>
              <div
                class="px-2.5 py-1 bg-surface-container-lowest rounded font-label-sm text-label-sm font-semibold text-primary shadow-sm">
                UTC +05:30
              </div>
            </div>
          </div>
          <!-- Direct Key Department Contacts -->

        </div>
      </section>
    </x-web-layout>