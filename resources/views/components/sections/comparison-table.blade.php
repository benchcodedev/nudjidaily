@props(['comparison'])

<section class="section-pad bg-cream-dark/45 border-y border-brand-900/10">
    <div class="container-nudji">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Column: Heading + 3 Key Points --}}
            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div class="space-y-4">
                    <x-section-label>{{ $comparison['label'] }}</x-section-label>
                    <h2 class="heading-section text-brand-900">
                        {{ $comparison['heading'] }}
                    </h2>
                    <p class="text-sm sm:text-base text-ink/75 leading-relaxed">
                        {{ $comparison['subtitle'] }}
                    </p>
                </div>

                <div class="divide-y divide-brand-900/15 border-t border-brand-900/15">
                    @foreach ($comparison['left_points'] as $point)
                        <div class="py-4 space-y-1">
                            <h3 class="font-display font-bold text-xl uppercase text-brand-900">
                                {{ $point['title'] }}
                            </h3>
                            <p class="text-sm text-ink/75 leading-relaxed">
                                {{ $point['body'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right Column: Clean, Symmetrical 3-Column Comparison Table --}}
            <div class="lg:col-span-7" data-reveal data-reveal-delay="2">
                <div class="rounded-3xl bg-white border border-brand-900/10 p-5 sm:p-7 md:p-8 shadow-nudji-card overflow-x-auto">
                    <table class="w-full min-w-[500px] border-separate border-spacing-0 text-left">
                        <colgroup>
                            <col class="w-[46%]">
                            <col class="w-[20%]">
                            <col class="w-[17%]">
                            <col class="w-[17%]">
                        </colgroup>
                        <thead>
                            <tr>
                                <th scope="col" class="pb-5 pr-4 align-bottom text-[11px] font-bold uppercase tracking-[0.16em] text-ink/45">
                                    Daily Factor
                                </th>
                                <th scope="col" class="pt-5 pb-4 px-3 text-center align-bottom rounded-t-2xl bg-apricot-soft/75 border-t border-x border-terracotta/30">
                                    <span class="mx-auto mb-2 inline-flex w-8 h-8 rounded-full bg-apricot items-center justify-center shadow-sm" aria-hidden="true">
                                        <svg viewBox="0 0 40 40" class="w-full h-full">
                                            <circle cx="20" cy="20" r="20" fill="#F4A950"/>
                                            <ellipse cx="20" cy="20" rx="6.5" ry="10.5" transform="rotate(-24 20 20)" fill="#FFFFFF"/>
                                            <path d="M16.8 13.5 C19.5 18.5, 20.5 21.5, 23.2 26.5" stroke="#E56A36" stroke-width="2" stroke-linecap="round" fill="none"/>
                                        </svg>
                                    </span>
                                    <span class="block font-brand font-black text-lg lowercase tracking-tight text-terracotta leading-none">
                                        nudji daily
                                    </span>
                                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-brand-900/65 whitespace-nowrap">
                                        Oatmeal Shake
                                    </span>
                                </th>
                                <th scope="col" class="pb-5 px-2 text-center align-bottom">
                                    <span class="block font-display font-bold text-base uppercase tracking-wide text-ink/65 leading-tight">
                                        Fast Food
                                    </span>
                                </th>
                                <th scope="col" class="pb-5 px-2 text-center align-bottom">
                                    <span class="block font-display font-bold text-base uppercase tracking-wide text-ink/65 leading-tight">
                                        Skip Meals
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comparison['rows'] as $rowIndex => $row)
                                @php $isLast = $rowIndex === count($comparison['rows']) - 1; @endphp
                                <tr>
                                    <th scope="row" class="py-4 pr-4 border-t border-brand-900/10 align-middle font-normal">
                                        <span class="block text-sm font-semibold text-brand-900 leading-snug">
                                            {{ $row['feature'] }}
                                        </span>
                                        @if (!empty($row['sub']))
                                            <span class="block text-xs text-ink/55 mt-0.5 leading-snug">
                                                {{ $row['sub'] }}
                                            </span>
                                        @endif
                                    </th>
                                    <td class="py-4 px-3 text-center align-middle bg-apricot-soft/55 border-t border-terracotta/15 border-x border-x-terracotta/30 {{ $isLast ? 'rounded-b-2xl border-b border-b-terracotta/30 pb-5' : '' }}">
                                        @if ($row['nudji'])
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-terracotta text-white shadow-sm" aria-label="Yes">
                                                <x-icon name="check" class="w-4 h-4" />
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-900/10 text-ink/40" aria-label="No">
                                                <x-icon name="cross" class="w-3.5 h-3.5" />
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-2 text-center align-middle border-t border-brand-900/10">
                                        @if ($row['fastfood'])
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-900/10 text-brand-900" aria-label="Yes">
                                                <x-icon name="check" class="w-4 h-4" />
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-cream-dark/80 text-ink/35" aria-label="No">
                                                <x-icon name="cross" class="w-3.5 h-3.5" />
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-2 text-center align-middle border-t border-brand-900/10">
                                        @if ($row['skip'])
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-900/10 text-brand-900" aria-label="Yes">
                                                <x-icon name="check" class="w-4 h-4" />
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-cream-dark/80 text-ink/35" aria-label="No">
                                                <x-icon name="cross" class="w-3.5 h-3.5" />
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
