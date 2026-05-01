<x-layouts.public title="Hakkımızda & İletişim - Koğ Suit Otel" active="about">
    <section class="section-frame space-y-section-gap pt-32 pb-section-gap">
        <div class="grid items-center gap-gutter lg:grid-cols-2">
            <div>
                <h1 class="mb-6 font-display text-display-lg text-on-surface">Hikayemiz & Vizyonumuz</h1>
                <p class="mb-6 max-w-prose text-body-lg text-on-surface-variant">Varto'nun eşsiz doğasının kalbinde, modern konforu ve yöresel zarafeti bir araya getiren Koğ Suit Otel, misafirlerine sadece bir konaklama değil, unutulmaz bir deneyim sunmak için tasarlandı.</p>
                <p class="max-w-prose text-body-md text-on-surface-variant">Rugged Refinement felsefemizle, dağların yalın güzelliğini lüks bir sığınakla buluşturuyoruz. Amacımız, kalabalıktan uzak ama tüm modern olanaklara sahip dingin bir kaçış noktası yaratmak.</p>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-outline-variant/30">
                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCYsoFr8EDxcZz8hhkzUOpQ-jgJTQzvyA2rQUQIcr2iwWFzmh-kVXb_J3DyAThULfnK_MEJ3RjqxxaKo7V5_u0MIXFKePfj2QHFx3qftWOWmHeXGYyb0KBPM2mOqPj81-c8MnV-Oqs5lmT6iN-f6h7c2SDCP7d1LsW0X4yK0zRGIfXYbkVAFt26aRDdTuwlNP-nqcYZFr96a8E2l0LjNlS_2Jkt7gDzx00fAB7dMRsJy6VwkoECjHPCuZnvoz8NUDcPQvTWeCYhR_o" alt="Koğ Suit Otel dış görünüm" class="h-full w-full object-cover">
            </div>
        </div>

        <section id="iletisim" class="grid gap-gutter lg:grid-cols-3">
            <div class="flex flex-col gap-2">
                <div class="border border-outline-variant/20 bg-surface-container-low p-8 text-center">
                    <span class="material-symbols-outlined mb-4 text-4xl text-primary">location_on</span>
                    <h3 class="mb-3 font-display text-h3">Adres</h3>
                    <p class="text-on-surface-variant">Varto, Muş<br>Türkiye</p>
                </div>
                <div class="border border-outline-variant/20 bg-surface-container-low p-8 text-center">
                    <span class="material-symbols-outlined mb-4 text-4xl text-primary">call</span>
                    <h3 class="mb-3 font-display text-h3">Telefon</h3>
                    <p class="text-on-surface-variant">+90 555 123 45 67</p>
                </div>
                <div class="border border-outline-variant/20 bg-surface-container-low p-8 text-center">
                    <span class="material-symbols-outlined mb-4 text-4xl text-primary">mail</span>
                    <h3 class="mb-3 font-display text-h3">E-posta</h3>
                    <p class="text-on-surface-variant">info@kogsuitotel.com</p>
                </div>
            </div>
            <div id="konum" class="flex flex-col gap-2 lg:col-span-2">
                <div class="relative min-h-[420px] flex-1 overflow-hidden border border-outline-variant/30">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuB97FtGTLkTcyZcKD6qFCz8O0n0F1TNITMPTwVsvc29Qk3bG_FYaY-A_EBAmidueK2255SfJWCDc5PWUJB2joXvQA_CFWKnwq1zCT6k50DQcLe32tfDDhLX-Nq6x6EFfRySiF4XVjSPwYzwBgdrBAmFYQm-ejE6vpEOyEWveaxqSj_FOC6ExquUQov0C4pjQQp9Qi6jELLHzWHGYMphEDNYlvHPKjvVxaQ_oH_ql8Ok4_oIeoSecs1Itsv_4fuhaiyP1S3LYt1RINY" alt="Varto konum haritası" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 flex items-end bg-gradient-to-t from-surface/80 to-transparent p-6">
                        <span class="font-display text-h3">Varto Konumumuz</span>
                    </div>
                </div>
                <a href="https://wa.me/905551234567" class="flex items-center justify-center gap-4 bg-[#25D366] py-6 text-white transition hover:bg-[#1EBE5D]">
                    <span class="material-symbols-outlined text-3xl">forum</span>
                    <span class="font-display text-h3">WhatsApp ile Bize Ulaşın</span>
                </a>
            </div>
        </section>

        <section class="mx-auto max-w-3xl">
            <div class="mb-8 text-center">
                <h2 class="mb-2 font-display text-h2 text-on-surface">Sıkça Sorulan Sorular</h2>
                <p class="text-body-md text-on-surface-variant">Konaklamanız hakkında merak ettikleriniz.</p>
            </div>
            <div class="space-y-4">
                @foreach ([
                    'Otele evcil hayvan kabul ediliyor mu?' => 'Tesisimizin sakin ve temiz yapısını korumak amacıyla maalesef evcil hayvan kabul edememekteyiz.',
                    'Giriş ve çıkış saatleri nelerdir?' => 'Odalarımıza giriş saati 14:00, çıkış saati ise 11:00 olarak planlanmıştır. Talepler müsaitliğe göre değerlendirilir.',
                    'Havalimanı transfer hizmetiniz var mı?' => 'Evet, Muş Havalimanı için önceden talep edilmesi halinde transfer organizasyonu yapılabilir.',
                ] as $question => $answer)
                    <details class="group border border-outline-variant/20 bg-surface-container-low">
                        <summary class="flex cursor-pointer items-center justify-between p-6 font-display text-body-lg text-on-surface">
                            {{ $question }}
                            <span class="material-symbols-outlined transition group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-6 pb-6 text-body-md text-on-surface-variant">{{ $answer }}</div>
                    </details>
                @endforeach
            </div>
        </section>
    </section>
</x-layouts.public>
