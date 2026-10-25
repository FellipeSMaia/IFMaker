@extends('app')

@section('content')
    <section class="border-b border-gray-200 bg-white py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">Conecte-se conosco</span>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Entre em Contato</h1>
                <p class="mt-3 text-sm leading-relaxed text-gray-500">
                    Tem alguma dúvida, quer propor uma parceria ou saber mais sobre os projetos do IFMaker Uruaçu? Escolha o melhor canal abaixo e fale com nossa equipe.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 lg:py-20">
        <div class="mx-auto max-w-7xl space-y-5 px-5 lg:px-8">
            <div class="grid gap-5 md:grid-cols-3">
                
                <a href="tel:+556233578150" class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:border-ifg-700">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700 transition-colors duration-300 group-hover:text-white group-hover:bg-ifg-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-ifg-700">Telefone</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">Ligue para <strong>(62) 3357-8150</strong>. Atendimento em horário comercial.</p>
                    <span class="mt-auto pt-5 text-xs font-semibold text-ifg-700">Ligar agora →</span>
                </a>
                
                <a href="https://ig.me/m/ifmaker_uruacu" target="_blank" rel="noopener noreferrer" class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:border-pink-500">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700 transition-colors duration-300 group-hover:text-white group-hover:bg-gradient-to-r group-hover:from-[#833ab4] group-hover:via-[#fd1d1d] group-hover:to-[#fcb045]">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-pink-600">Instagram</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">Acompanhe nossos projetos, eventos e envie um Direct.</p>
                    <span class="mt-auto pt-5 text-xs font-semibold text-ifg-700">Acessar perfil →</span>
                </a>

                <a href="https://www.linkedin.com/in/ifmaker-urua%C3%A7u-128623241/" target="_blank" rel="noopener noreferrer" class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:border-[#0A66C2]">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700 transition-colors duration-300 group-hover:text-white group-hover:bg-[#0A66C2]">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-[#0A66C2]">LinkedIn</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">Conecte-se profissionalmente e veja oportunidades e parcerias.</p>
                    <span class="mt-auto pt-5 text-xs font-semibold text-ifg-700">Ver página →</span>
                </a>
            </div>

            <div class="flex flex-col gap-6 rounded-2xl bg-ifg-950 p-6 text-white sm:p-8 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-ifg-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold">E-mail Institucional</h2>
                        <p class="mt-0.5 font-mono text-sm text-white/65">gabinete.uruacu@ifg.edu.br</p>
                    </div>
                </div>
                <a href="mailto:contato.gabinete.uruacu@ifg.edu.br" class="inline-flex items-center justify-center rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-ifg-400">
                    Enviar E-mail
                </a>
            </div>
        </div>
    </section>
@endsection
