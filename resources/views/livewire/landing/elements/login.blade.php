@php
    $redes = [
        [
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/zajunacollege/',
            'image' => 'https://zajuna.sena.edu.co/img/icons/instagram-icon.svg',
        ],
        [
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg',
            'image' => 'https://zajuna.sena.edu.co/img/icons/youtube-icon.svg',
        ],
        [
            'name' => 'Twitter',
            'url' => 'https://twitter.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/x-icon.svg',
        ],
    ];
@endphp

<x-landing.elements :content="$content">
    <div class="p-2">
        <div class=" w-fit mx-auto  md:flex md:flex-row md:gap-4 ">
            <div class="bg-[#e6e6e6] rounded-[50px] h-fit p-[40px] w-full flex flex-col ">
                <div class="flex gap-4 ">
                    <a href="#" class="text-[#04324d] font-bold text-[13px] {{ $showStudentForm ? 'underline' : '' }}" 
                       wire:click="toggleForm('students')">Ingreso curso Zajuna</a>
                    <div class=" border-l-4 border-[#39a900] "></div>
                    <a href="#" class="text-[#04324d] font-bold text-[13px] {{ !$showStudentForm ? 'underline' : '' }}" 
                       wire:click="toggleForm('admin')">Ingreso Administrativos Zajuna</a>
                </div>

                <!-- Formulario de estudiantes -->
                @if($showStudentForm)
                    <form action="{{ route('login') }}" method="GET" class="pt-[20px] flex flex-col gap-2">
                        
                        <h1 class="text-[18px] font-bold text-[#39a900]">Tipo de Documento</h1>
                        <select name="typeDocument" class="bg-white border border-gray-300 rounded-xl p-4 w-full" required>
                            <option value="" disabled selected>Seleccione su documento</option>
                            <option value="CC">Cedula de ciudadania</option>
                            <option value="TI">Tarjeta de identidad</option>
                            <option value="CE">Cedula de Extrangeria</option>
                            <option value="PEP">PEP</option>
                            <option value="PPT">Permiso por Portección Temporal</option>
                        </select>

                        <h1 class="text-[18px] font-bold text-[#39a900]">Número de Documento</h1>
                        <input type="number" name="document" 
                               class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                               placeholder="Escriba su documento" required>

                        <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                        <input type="password" name="password" 
                               class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                               placeholder="Escriba su contraseña" required>

                        <div class="flex flex-col p-2">
                            <a href="{{ route('password.request') }}" class="text-[#04324d] underline font-bold text-[15px]">Olvidé mi Contraseña</a>
                            <a href="{{ route('login') }}" class="text-[#04324d] underline font-bold text-[15px]">Mi usuario está bloqueado o inactivo</a>
                        </div>

                        <button type="submit" name="form_login_user" class="pointer bg-[#39a900] text-white rounded-xl p-2 font-bold text-[15px] hover:bg-[#2d7a00] transition-colors">
                            Ingresar
                        </button>
                    </form>
                @else
                    <!-- Formulario de administrativos -->
                    <form action="/zajuna/login/index.php" method="post" class="pt-[20px] flex flex-col gap-4">
                        <input type="hidden" name="logintoken" value="Qi1ugRPujlsHOdPXnCzQnhlytHYzRYCt" />
                        
                        <h1 class="text-[18px] font-bold text-[#39a900]">Usuario</h1>
                        <input type="text" name="username" id="inputName" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                            placeholder="Escriba su usuario">

                        <h1 class="text-[18px] font-bold text-[#39a900]">Contraseña</h1>
                        <input type="password" name="password" id="inputPassword" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                            placeholder="Escriba su contraseña">

                        <div class="flex flex-col p-2">
                            <a href="{{ route('password.request') }}" class="text-[#04324d] underline font-bold text-[15px]">Olvidé mi Contraseña</a>
                            <a href="{{ route('login') }}" class="text-[#04324d] underline font-bold text-[15px]">Mi usuario está bloqueado o inactivo</a>
                        </div>

                        <button type="submit" class="cursor-pointer bg-[#39a900] text-white rounded-xl p-2 font-bold text-[15px]">
                            Ingresar
                        </button>
                    </form>
                @endif
            </div>
            <div class="flex md:flex-col gap-3 justify-center pt-4">
                @foreach($redes as $red)
                    <a href="{{ $red['url'] }}" target="_blank">
                        <img src="{{ $red['image'] }}" alt="{{ $red['name'] }}" class="w-8 h-8" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-landing.elements>