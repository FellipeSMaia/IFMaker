@extends('app')

@section('content')
    <div class="min-h-screen bg-white px-5 py-16 font-sans relative overflow-hidden">
        
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-72 h-72 bg-green-50 rounded-full opacity-50 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 bg-blue-50 rounded-full opacity-50 blur-3xl pointer-events-none"></div>

        <div class="mx-auto max-w-5xl space-y-16 relative z-10">
            
            <!-- Cabeçalho da Página -->
            <div class="text-center space-y-4">
                <p class="text-sm font-bold uppercase tracking-widest text-[#0B3B24] opacity-80">Conecte-se conosco</p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Entre em Contato
                </h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    Tem alguma dúvida, quer propor uma parceria ou saber mais sobre os projetos do IFMaker Uruaçu? Escolha o melhor canal abaixo e fale com nossa equipe.
                </p>
            </div>

            <!-- Grid de Contatos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-10">
                
                <!-- Card WhatsApp -->
                <a href="https://wa.me/5500000000000" target="_blank" rel="noopener noreferrer" class="group flex flex-col items-center p-8 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl hover:border-[#25D366] transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mb-5 group-hover:bg-[#25D366] group-hover:text-white transition-colors duration-300 shadow-inner">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-[#25D366] transition-colors">WhatsApp</h3>
                    <p class="text-sm text-gray-500 mt-3 text-center leading-relaxed">
                        Resposta rápida para dúvidas pontuais. Atendimento em horário comercial.
                    </p>
                    <span class="mt-6 text-sm font-semibold text-[#25D366] opacity-0 group-hover:opacity-100 transition-opacity">Iniciar conversa &rarr;</span>
                </a>

                <!-- Card Instagram -->
                <a href="https://ig.me/m/ifmaker_uruacu" target="_blank" rel="noopener noreferrer" class="group flex flex-col items-center p-8 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 hover:border-pink-500 relative overflow-hidden">
                    <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mb-5 group-hover:bg-gradient-to-r group-hover:from-[#833ab4] group-hover:via-[#fd1d1d] group-hover:to-[#fcb045] group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-pink-600 transition-colors">Instagram</h3>
                    <p class="text-sm text-gray-500 mt-3 text-center leading-relaxed">
                        Acompanhe nossos projetos, eventos e envie um Direct.
                    </p>
                    <span class="mt-6 text-sm font-semibold text-pink-600 opacity-0 group-hover:opacity-100 transition-opacity">Acessar perfil &rarr;</span>
                </a>

                <!-- Card LinkedIn -->
                <a href="https://www.linkedin.com/in/ifmaker-urua%C3%A7u-128623241/" target="_blank" rel="noopener noreferrer" class="group flex flex-col items-center p-8 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl hover:border-[#0A66C2] transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mb-5 group-hover:bg-[#0A66C2] group-hover:text-white transition-colors duration-300 shadow-inner">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-[#0A66C2] transition-colors">LinkedIn</h3>
                    <p class="text-sm text-gray-500 mt-3 text-center leading-relaxed">
                        Conecte-se profissionalmente e veja oportunidades e parcerias.
                    </p>
                    <span class="mt-6 text-sm font-semibold text-[#0A66C2] opacity-0 group-hover:opacity-100 transition-opacity">Ver página &rarr;</span>
                </a>

            </div>

            <div class="mt-16 bg-green-50/50 rounded-2xl p-8 border border-green-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white rounded-full shadow-sm text-[#0B3B24]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">E-mail Institucional</h4>
                        <p class="text-gray-600">contato.ifmaker@ifg.edu.br</p>
                    </div>
                </div>
                <a href="mailto:contato.ifmaker@ifg.edu.br" class="px-6 py-2.5 bg-[#0B3B24] text-white text-sm font-semibold rounded-lg hover:bg-opacity-90 transition shadow-sm whitespace-nowrap">
                    Enviar E-mail
                </a>
            </div>

        </div>
    </div>
@endsection