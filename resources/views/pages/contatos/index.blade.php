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
                <a href="https://wa.me/5500000000000" target="_blank" rel="noopener noreferrer" class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:border-[#25D366]">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700 transition-colors duration-300 group-hover:text-white group-hover:bg-[#25D366]">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-[#25D366]">WhatsApp</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">Resposta rápida para dúvidas pontuais. Atendimento em horário comercial.</p>
                    <span class="mt-auto pt-5 text-xs font-semibold text-ifg-700">Iniciar conversa →</span>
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
                        <p class="mt-0.5 font-mono text-sm text-white/65">contato.ifmaker@ifg.edu.br</p>
                    </div>
                </div>
                <a href="mailto:contato.ifmaker@ifg.edu.br" class="inline-flex items-center justify-center rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-ifg-400">
                    Enviar E-mail
                </a>
            </div>
        </div>
    </section>
@endsection
