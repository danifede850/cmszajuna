<x-landing.elements :content="$content">
    <div class="p-2">
        <div class="bg-[#e6e6e6] rounded-[50px] h-fit p-[40px] w-[79%] flex flex-col ">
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
    </div>

    <script>
        function mostrarFormulario(tipo) {
            document.getElementById('formulario-aprendices').classList.add('hidden');
            document.getElementById('formulario-administrativos').classList.add('hidden');

            document.getElementById(`formulario-${tipo}`).classList.remove('hidden');
        }
    </script>
</x-landing.elements>