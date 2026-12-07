@extends('layouts.app')

@section('content')
    @php
        $brand = config('nudji.brand');
        $shop = config('nudji.shop');
    @endphp

    <x-sections.hero-inner
        :breadcrumb="$contactPage['hero']['breadcrumb']"
        badge="GET IN TOUCH"
        :title="$contactPage['hero']['title']"
        :subtitle="$contactPage['hero']['subtitle']"
    />

    <section class="section-pad bg-cream">
        <div class="container-nudji">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                {{-- Left Column: Contact Info from Config --}}
                <div class="lg:col-span-5 space-y-6" data-reveal>
                    <div class="rounded-3xl bg-brand-900 text-white p-7 sm:p-8 space-y-6 shadow-nudji-card">
                        <div class="space-y-2">
                            <x-section-label tone="apricot">CONTACT INFO</x-section-label>
                            <h2 class="font-display font-extrabold text-3xl sm:text-4xl uppercase text-white leading-none">
                                CONNECT WITH NUDJI DAILY.
                            </h2>
                            <p class="text-sm text-white/75 leading-relaxed">
                                Pick whichever channel works best for you. Fields marked TODO can be updated anytime in <code class="text-apricot text-xs">config/nudji.php</code>.
                            </p>
                        </div>

                        <ul class="space-y-4 text-sm">
                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="instagram" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">Instagram</p>
                                    <a href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:text-apricot transition-colors">
                                        {{ $brand['instagram_handle'] }}
                                    </a>
                                </div>
                            </li>

                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="shop" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">Marketplace</p>
                                    <a href="{{ $shop['shopee_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:text-apricot transition-colors">
                                        {{ $shop['shopee_label'] }}
                                    </a>
                                </div>
                            </li>

                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="whatsapp" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">WhatsApp</p>
                                    <p class="font-semibold text-white">{{ $contactInfo['whatsapp_display'] }}</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="mail" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">Email</p>
                                    <a href="mailto:{{ $contactInfo['email'] }}" class="font-semibold text-white hover:text-apricot transition-colors break-all">
                                        {{ $contactInfo['email'] }}
                                    </a>
                                    <span class="block text-[11px] text-apricot/80">TODO: confirm official email with client</span>
                                </div>
                            </li>

                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="map-pin" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">Address</p>
                                    <p class="text-white/85 leading-relaxed">{{ $contactInfo['address'] }}</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-2xl bg-white/10 text-apricot flex items-center justify-center shrink-0">
                                    <x-icon name="clock" class="w-5 h-5" />
                                </span>
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-white/55">Support Hours</p>
                                    <p class="text-white/85">{{ $contactInfo['hours'] }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Right Column: Client-Side Validated Form -> Opens WhatsApp --}}
                <div class="lg:col-span-7" data-reveal data-reveal-delay="2">
                    <div
                        class="rounded-3xl bg-white border border-brand-900/10 p-6 sm:p-8 md:p-10 shadow-nudji-card"
                        x-data="{
                            name: '',
                            contact: '',
                            topic: '{{ $contactPage['topics'][0] }}',
                            message: '',
                            errors: {},
                            waUrl: '',
                            sent: false,
                            whatsappNumber: '{{ preg_replace('/[^0-9]/', '', $contactInfo['whatsapp_number']) }}',
                            validateAndOpen() {
                                this.errors = {};
                                this.sent = false;

                                if (this.name.trim().length < 2) {
                                    this.errors.name = 'Please enter your name (at least 2 characters).';
                                }
                                if (this.contact.trim().length < 5) {
                                    this.errors.contact = 'Please enter an email or WhatsApp number we can reach.';
                                }
                                if (this.message.trim().length < 10) {
                                    this.errors.message = 'Please write at least 10 characters so we can help you clearly.';
                                }

                                if (Object.keys(this.errors).length > 0) {
                                    return;
                                }

                                const text = [
                                    'Hi Nudji Daily team!',
                                    '',
                                    'Name: ' + this.name.trim(),
                                    'Email/WhatsApp: ' + this.contact.trim(),
                                    'Topic: ' + this.topic,
                                    'Message: ' + this.message.trim(),
                                ].join('\n');

                                this.waUrl = 'https://wa.me/' + this.whatsappNumber + '?text=' + encodeURIComponent(text);
                                this.sent = true;
                                window.open(this.waUrl, '_blank', 'noopener,noreferrer');
                            }
                        }"
                    >
                        <div class="space-y-2 mb-7">
                            <x-section-label>SEND A MESSAGE</x-section-label>
                            <h2 class="heading-section text-brand-900">
                                DROP US A NOTE BELOW.
                            </h2>
                            <p class="text-sm text-ink/70">
                                Fill out the form and click send — WhatsApp will open automatically with your message pre-filled.
                            </p>
                        </div>

                        <form @submit.prevent="validateAndOpen()" class="space-y-5" novalidate>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="contact-name" class="block text-xs font-bold uppercase tracking-wider text-brand-900 mb-2">
                                        Full Name <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        id="contact-name"
                                        type="text"
                                        x-model="name"
                                        placeholder="e.g. Nadia Pratama"
                                        class="w-full rounded-2xl border bg-cream/40 px-4 py-3 text-sm text-ink placeholder:text-ink/40 focus:bg-white focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-apricot"
                                        :class="errors.name ? 'border-red-500' : 'border-brand-900/15'"
                                    >
                                    <p x-show="errors.name" x-cloak x-text="errors.name" class="mt-1.5 text-xs text-red-700"></p>
                                </div>

                                <div>
                                    <label for="contact-info" class="block text-xs font-bold uppercase tracking-wider text-brand-900 mb-2">
                                        Email / WhatsApp <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        id="contact-info"
                                        type="text"
                                        x-model="contact"
                                        placeholder="+62 812xxxx or you@example.com"
                                        class="w-full rounded-2xl border bg-cream/40 px-4 py-3 text-sm text-ink placeholder:text-ink/40 focus:bg-white focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-apricot"
                                        :class="errors.contact ? 'border-red-500' : 'border-brand-900/15'"
                                    >
                                    <p x-show="errors.contact" x-cloak x-text="errors.contact" class="mt-1.5 text-xs text-red-700"></p>
                                </div>
                            </div>

                            <div>
                                <label for="contact-topic" class="block text-xs font-bold uppercase tracking-wider text-brand-900 mb-2">
                                    Topic
                                </label>
                                <select
                                    id="contact-topic"
                                    x-model="topic"
                                    class="w-full rounded-2xl border border-brand-900/15 bg-cream/40 px-4 py-3 text-sm text-ink focus:bg-white focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-apricot"
                                >
                                    @foreach ($contactPage['topics'] as $topic)
                                        <option value="{{ $topic }}">{{ $topic }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="contact-message" class="block text-xs font-bold uppercase tracking-wider text-brand-900 mb-2">
                                    Message <span class="text-red-600">*</span>
                                </label>
                                <textarea
                                    id="contact-message"
                                    rows="5"
                                    x-model="message"
                                    placeholder="Ask us about flavors, 6- or 12-sachet bundles, or partnerships..."
                                    class="w-full rounded-2xl border bg-cream/40 px-4 py-3 text-sm text-ink placeholder:text-ink/40 focus:bg-white focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-apricot"
                                    :class="errors.message ? 'border-red-500' : 'border-brand-900/15'"
                                ></textarea>
                                <p x-show="errors.message" x-cloak x-text="errors.message" class="mt-1.5 text-xs text-red-700"></p>
                            </div>

                            <div class="pt-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <x-button type="submit" variant="apricot" size="lg">
                                    Send via WhatsApp
                                </x-button>
                                <p class="text-xs text-ink/55">
                                    No account required — connects directly to WhatsApp.
                                </p>
                            </div>

                            <div x-show="sent" x-cloak class="rounded-2xl bg-brand-900 text-white p-4 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <span>Your message is ready! If WhatsApp didn’t open automatically, tap the button on the right.</span>
                                <a :href="waUrl" target="_blank" rel="noopener noreferrer" class="shrink-0 rounded-full bg-apricot text-ink font-semibold text-xs px-4 py-2 text-center">
                                    Open WhatsApp →
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Map Embed Placeholder --}}
            <div class="mt-14 md:mt-16" data-reveal>
                <div class="rounded-3xl bg-cream-dark/80 border border-brand-900/15 p-6 sm:p-10 relative overflow-hidden">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-20">
                        <svg class="w-full h-full text-terracotta" viewBox="0 0 1200 360" preserveAspectRatio="xMidYMid slice">
                            <path d="M0 90 Q 300 40, 600 120 T 1200 80" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="8 8"/>
                            <path d="M0 240 Q 420 180, 780 260 T 1200 220" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="6 10"/>
                            <path d="M260 0 L 340 360 M 780 0 L 710 360" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.5"/>
                        </svg>
                    </div>

                    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-terracotta text-white flex items-center justify-center shrink-0 shadow-md">
                                <x-icon name="map-pin" class="w-6 h-6" />
                            </span>
                            <div class="space-y-1">
                                <x-section-label>LOCATION (MAP PLACEHOLDER)</x-section-label>
                                <h2 class="font-display font-extrabold text-2xl sm:text-3xl uppercase text-brand-900">
                                    {{ $contactInfo['address'] }}
                                </h2>
                                <p class="text-xs sm:text-sm text-ink/70 max-w-xl">
                                    An official Google Maps embed can replace this placeholder once the studio or pickup address is confirmed by the client. (TODO: confirm with client)
                                </p>
                            </div>
                        </div>

                        <x-button :href="$shop['shopee_url']" variant="dark" size="sm" :external="true" class="shrink-0">
                            Visit Shopee Store
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-sections.faq-accordion
        :faqs="$shortFaqs"
        label="QUICK FAQ"
        heading="COMMON QUESTIONS BEFORE YOU CHAT."
        subtitle="Quick answers to the questions we hear most often."
    />
@endsection
