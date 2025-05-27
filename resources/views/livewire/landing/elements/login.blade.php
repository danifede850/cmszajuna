@php
    $redes = [
        [
            'name' => 'Facebook',
            'url' => 'https://web.facebook.com/SENA/?locale=es_LA&_rdc=1&_rdr',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/senacomunica/?hl=es-la',
            'image' => 'https://zajuna.sena.edu.co/img/icons/instagram-icon.svg',
        ],
        [
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/channel/UCt5y885UFplu2okY39TBwCg',
            'image' => 'https://zajuna.sena.edu.co/img/icons/youtube-icon.svg',
        ],
        [
            'name' => 'Twitter',
            'url' => 'https://twitter.com/SENAComunica?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor',
            'image' => 'https://zajuna.sena.edu.co/img/icons/x-icon.svg',
        ],
    ];
@endphp

<x-landing.elements :content="$content">
    <div class="p-2">
        <div class="relative w-fit mx-auto">
            <div class="bg-[#e6e6e6] rounded-[50px] h-fit p-[40px] w-full flex flex-col ">
                <div class="flex gap-4 ">
                    <a href="#" class="text-[#04324d] font-bold text-[13px]" onclick="mostrarFormulario('aprendices')">Ingreso curso
                        Zajuna</a>
                    <div class=" border-l-4 border-[#39a900] "></div>
                    <a href="#" class="text-[#04324d] font-bold text-[13px]" onclick="mostrarFormulario('administrativos')">Ingreso
                        Administrativos Zajuna</a>
                </div>

                <div id="formulario-aprendices" class="pt-[20px] flex flex-col gap-2">
                    <h1 class="text-[18px] font-bold text-[#39a900]">Tipo de Documento</h1>
                    <select name="typeDocuments" class="bg-white border border-gray-300 rounded-xl p-4 w-full">
                        <option value="Cedula de Identidad">Cédula de Identidad</option>
                        <option value="DNI">DNI</option>
                        <option value="Carnet de Extranjeria">Carnet de Extranjería</option>
                        <option value="Pasaporte">Pasaporte</option>
                        <option value="PPT">Permiso por Protección Temporal</option>
                    </select>

                    <h1 class="text-[18px] font-bold text-[#39a900]">Número de Documento</h1>
                    <input type="text" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                        placeholder="Ingrese su número de documento">

                    <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                    <input type="password" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                        placeholder="Ingrese su contraseña">
                </div>

                <div id="formulario-administrativos" class="pt-[20px] flex flex-col gap-4 hidden">
                    <h1 class="text-[18px] font-bold text-[#39a900]">Usuario</h1>
                    <input type="text" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                        placeholder="Ingrese su número de documento">

                    <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                    <input type="password" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                        placeholder="Ingrese su contraseña">
                </div>

                <div class="flex flex-col p-2">
                    <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Olvidé mi Contraseña</a>
                    <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Mi usuario está bloqueado o inactivo</a>
                </div>

                <button class="bg-[#39a900] text-white rounded-xl p-2 font-bold text-[15px]">Iniciar Sesión</button>
            </div>
            <div class="flex flex-col gap-3 absolute right-[-60px] top-1/2 -translate-y-1/2">
                @foreach($redes as $red)
                    <a href="{{ $red['url'] }}" target="_blank">
                        <img src="{{ $red['image'] }}" alt="{{ $red['name'] }}" class="w-8 h-8" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function mostrarFormulario(tipo) {
            document.getElementById('formulario-aprendices').classList.add('hidden');
            document.getElementById('formulario-administrativos').classList.add('hidden');

            document.getElementById(`formulario-${tipo}`).classList.remove('hidden');
        }
    </script>
</x-landing.elements>