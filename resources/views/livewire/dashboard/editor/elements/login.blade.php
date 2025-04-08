<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    <div class="p-4">
        <div class="bg-[#e6e6e6] rounded-[50px] h-fit p-[50px] w-full flex flex-col gap-4">
            <div class="flex gap-4 ">
                <a href="#" class="text-[#04324d] font-bold" onclick="mostrarFormulario('aprendices')">Ingreso curso
                    Zajuna</a>
                <div class=" border-l-4 border-[#39a900] "></div>
                <a href="#" class="text-[#04324d] font-bold" onclick="mostrarFormulario('administrativos')">Ingreso
                    Administrativos Zajuna</a>
            </div>

            <div id="formulario-aprendices" class="pt-[20px] flex flex-col gap-4">
                <h1 class="text-2xl font-bold text-[#39a900]">Tipo de Documento</h1>
                <select name="typeDocuments" class="bg-white border border-gray-300 rounded-xl p-4 w-full">
                    <option value="Cedula de Identidad">Cédula de Identidad</option>
                    <option value="DNI">DNI</option>
                    <option value="Carnet de Extranjeria">Carnet de Extranjería</option>
                    <option value="Pasaporte">Pasaporte</option>
                    <option value="PPT">Permiso por Protección Temporal</option>
                </select>

                <h1 class="text-2xl font-bold text-[#39a900]">Número de Documento</h1>
                <input type="text" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                    placeholder="Ingrese su número de documento">

                <h1 class="text-2xl font-bold text-[#39a900]">Contraseña</h1>
                <input type="password" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                    placeholder="Ingrese su contraseña">
            </div>

            <div id="formulario-administrativos" class="pt-[20px] flex flex-col gap-4 hidden">


                <h1 class="text-2xl font-bold text-[#39a900]">Usuario</h1>
                <input type="text" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                    placeholder="Ingrese su número de documento">

                <h1 class="text-2xl font-bold text-[#39a900]">Contraseña</h1>
                <input type="password" class="bg-white border border-gray-300 rounded-xl p-2 w-full"
                    placeholder="Ingrese su contraseña">
            </div>

            <div class="flex flex-col">
                <a href="#" class="text-[#04324d] underline font-bold">Olvidé mi Contraseña</a>
                <a href="#" class="text-[#04324d] underline font-bold">Mi usuario está bloqueado o inactivo</a>
            </div>

            <button class="bg-[#39a900] text-white rounded-xl p-2 font-bold text-2xl">Iniciar Sesión</button>
        </div>
    </div>

    <script>
        function mostrarFormulario(tipo) {
            document.getElementById('formulario-aprendices').classList.add('hidden');
            document.getElementById('formulario-administrativos').classList.add('hidden');

            document.getElementById(`formulario-${tipo}`).classList.remove('hidden');
        }
    </script>
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            colspan: {{ $content['colspan'] }},
        }">
            <div>
                <flux:heading size="lg">Editar Login</flux:heading>
                <flux:text class="mt-2">Haz cambios al login.</flux:text>
            </div>
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>