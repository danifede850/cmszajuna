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
        <div class=" w-fit mx-auto  flex flex-row gap-4 ">
            <div class="bg-[#e6e6e6] rounded-[50px] h-fit p-[40px] w-full flex flex-col ">
                <div class="flex gap-4 ">
                    <a href="#" class="text-[#04324d] font-bold text-[13px] {{ $showStudentForm ? 'underline' : '' }}" 
                       wire:click="toggleForm('students')">Ingreso curso Zajuna</a>
                    <div class=" border-l-4 border-[#39a900] "></div>
                    <a href="#" class="text-[#04324d] font-bold text-[13px] {{ !$showStudentForm ? 'underline' : '' }}" 
                       wire:click="toggleForm('admin')">Ingreso Administrativos Zajuna</a>
                </div>

                <!-- Mostrar errores -->
                @if($showError && $errorMessage)
                    <div class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ $errorMessage }}
                    </div>
                @endif

                <!-- Mostrar errores de validación -->
                @if($errors->any())
                    <div class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario de estudiantes -->
                @if($showStudentForm)
                    <form action="{{ route('zajuna.login.student') }}" method="POST" class="pt-[20px] flex flex-col gap-2">
                        @csrf
                        
                        <h1 class="text-[18px] font-bold text-[#39a900]">Tipo de Documento</h1>
                        <select name="typeDocument" class="bg-white border border-gray-300 rounded-xl p-4 w-full" required>
                            <option value="Cedula de Ciudadania" {{ old('typeDocument', $typeDocument) == 'Cedula de Ciudadania' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                            <option value="Tarjeta de Identidad" {{ old('typeDocument', $typeDocument) == 'Tarjeta de Identidad' ? 'selected' : '' }}>Tarjeta de Identidad</option>
                            <option value="DNI" {{ old('typeDocument', $typeDocument) == 'DNI' ? 'selected' : '' }}>DNI</option>
                            <option value="Carnet de Extranjeria" {{ old('typeDocument', $typeDocument) == 'Carnet de Extranjeria' ? 'selected' : '' }}>Carnet de Extranjería</option>
                            <option value="Pasaporte" {{ old('typeDocument', $typeDocument) == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            <option value="PPT" {{ old('typeDocument', $typeDocument) == 'PPT' ? 'selected' : '' }}>Permiso por Protección Temporal</option>
                        </select>

                        <h1 class="text-[18px] font-bold text-[#39a900]">Número de Documento</h1>
                        <input type="text" name="document" value="{{ old('document', $document) }}" 
                               class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                               placeholder="Ingrese su número de documento" required minlength="6">

                        <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                        <input type="password" name="password" 
                               class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                               placeholder="Ingrese su contraseña" required minlength="6">

                        <div class="flex flex-col p-2">
                            <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Olvidé mi Contraseña</a>
                            <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Mi usuario está bloqueado o inactivo</a>
                        </div>

                        <button type="submit" class="pointer bg-[#39a900] text-white rounded-xl p-2 font-bold text-[15px] hover:bg-[#2d7a00] transition-colors">
                            Iniciar Sesión
                        </button>
                    </form>
                @else
                    <!-- Formulario de administrativos -->
                    <form action="/zajuna/login/index.php" method="get" class="pt-[20px] flex flex-col gap-4">
                        <input type="hidden" name="logintoken" value="Qi1ugRPujlsHOdPXnCzQnhlytHYzRYCt" />
                        
                        <h1 class="text-[18px] font-bold text-[#39a900]">Usuario</h1>
                        <input type="text" name="inputName" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                            placeholder="Ingrese su usuario">

                        <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                        <input type="password" name="inputPassword" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                            placeholder="Ingrese su contraseña">

                        <div class="flex flex-col p-2">
                            <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Olvidé mi Contraseña</a>
                            <a href="#" class="text-[#04324d] underline font-bold text-[15px]">Mi usuario está bloqueado o inactivo</a>
                        </div>

                        <button type="submit" class="cursor-pointer bg-[#39a900] text-white rounded-xl p-2 font-bold text-[15px]">
                            Iniciar Sesión
                        </button>
                    </form>
                @endif
            </div>
            <div class="flex flex-col gap-3 justify-center">
                @foreach($redes as $red)
                    <a href="{{ $red['url'] }}" target="_blank">
                        <img src="{{ $red['image'] }}" alt="{{ $red['name'] }}" class="w-8 h-8" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-landing.elements>