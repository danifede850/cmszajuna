<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'user-circle'">
  <!--
  Este componente Svelte representa un formulario de inicio de sesión con dos modos: 
  uno para usuarios generales y otro para administradores. 

  Variables:
  - loginAdmin: Booleano que indica si el modo de inicio de sesión es para administradores.
  - redes: Array de objetos que contiene información sobre redes sociales.

  Funciones:
  - toggleLogin: Alterna el valor de loginAdmin.
  - isCAP: Verifica si la URL actual es "https://caplms.sena.edu.co/".

  Hooks:
  - onMount: Al montar el componente, verifica si la URL es "https://caplms.sena.edu.co/" y establece loginAdmin en true si es así.

  Estructura del componente:
  - Un contenedor principal con clases de estilo.
  - Un div que contiene los botones para alternar entre los modos de inicio de sesión.
  - Un formulario de inicio de sesión para usuarios generales que se muestra si loginAdmin es false y la URL no es "https://caplms.sena.edu.co/".
  - Un formulario de inicio de sesión para administradores que se muestra si loginAdmin es true o la URL es "https://caplms.sena.edu.co/".
  - Un contenedor que muestra enlaces a redes sociales.

  Estilos:
  - Se eliminan los botones de incremento y decremento del input de tipo número con id "documentNumber".
  - Se define un estilo para cambiar el color de los enlaces de redes sociales al pasar el cursor sobre ellos.
-->
<script>
  import { onMount } from "svelte";
  let loginAdmin = false;

  function toggleLogin() {
    loginAdmin = !loginAdmin;
  }

  function isCAP() {
    return (
      typeof window !== "undefined" &&
      window.location.href === "https://caplms.sena.edu.co/"
    );
  }

  let redes = [
    {
      name: "Facebook",
      url: "https://www.facebook.com/zajunacollege",
      color: "#3B5998",
    },
    {
      name: "Instagram",
      url: "https://www.instagram.com/zajunacollege/",
      color: "#C13584",
    },
    {
      name: "Youtube",
      url: "https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg",
      color: "#FF0000",
    },
    {
      name: "Twitter",
      url: "https://twitter.com/zajunacollege",
      color: "#00acee",
    },
  ];
  onMount(() => {
    if (isCAP()) {
      loginAdmin = true;
    }
  });
</script>

<div class="flex flex-col lg:flex-row items-center gap-2 w-full">
  <div class="bg-gray-200 rounded-3xl shadow p-9 overflow-hidden">
    <div
      class="w-full h-auto grid grid-cols-2 items-center gap-1 text-sm font-semibold text-balance text-secondary-default"
    >
      @if(!$isCAP)
        <button wire:click="toggleLogin" class="{{ !$loginAdmin ? 'underline font-bold' : '' }} text-start border-r-4 border-primary-default">
          Ingreso Cursos Zajuna
        </button>
      @endif
      <button wire:click="toggleLogin" class="{{ $loginAdmin ? 'underline font-bold' : '' }} pl-2 text-start {{ $isCAP ? 'col-span-2 justify-self-center' : '' }}">
        Ingreso Administrativos
      </button>
    </div>
    @if(!$loginAdmin && !$isCAP)
      <form class="flex flex-col mt-2 gap-2" action="{{ route('login') }}" method="get">
        <label class="text-primary-default text-lg font-bold" for="documentType">Tipo de documento</label>
        <select class="px-3 py-2 rounded-xl focus-visible:outline-none w-full" id="documentType" name="typeDocument" required>
          <option value="" disabled selected>Seleccione su documento</option>
          <option value="CC">Cedula de ciudadania</option>
          <option value="TI">Tarjeta de identidad</option>
          <option value="CE">Cedula de Extrangeria</option>
          <option value="PEP">PEP</option>
          <option value="PPT">Permiso por Portección Temporal</option>
        </select>

        <label class="text-primary-default text-lg font-bold" for="documentNumber">Número de documento</label>
        <input class="px-3 py-2 rounded-xl focus-visible:outline-none w-full" type="number" id="documentNumber" name="document" placeholder="Escriba su documento" required />

        <label class="text-primary-default text-lg font-bold" for="password">Contraseña</label>
        <input class="px-3 py-2 rounded-xl focus-visible:outline-none w-full" type="password" id="password" name="password" placeholder="Escriba su contraseña" required />

        <a class="text-secondary-default font-semibold hover:underline text-sm underline" href="{{ route('password.request') }}">Olvidé mi contraseña</a>
        <a class="text-secondary-default font-semibold hover:underline text-sm underline" href="{{ route('login') }}">Mi usuario está bloqueado o inactivo</a>

        <button class="bg-primary-default w-44 font-bold text-white p-1 rounded-2xl mt-2 self-center" type="submit" name="form_login_user">
          Ingresar
        </button>
      </form>
    @else
      <form class="flex flex-col mt-12 gap-2" action="/zajuna/login/index.php" method="get">
        <input type="hidden" name="logintoken" value="Qi1ugRPujlsHOdPXnCzQnhlytHYzRYCt" />
        
        <label class="text-primary-default text-lg font-bold" for="inputName">Usuario</label>
        <input class="px-3 py-2 rounded-xl focus-visible:outline-none w-full" type="text" id="inputName" name="inputName" placeholder="Escriba su usuario" />

        <label class="text-primary-default text-lg font-bold" for="inputPassword">Contraseña</label>
        <input class="px-3 py-2 rounded-xl focus-visible:outline-none w-full" type="password" id="inputPassword" name="inputPassword" placeholder="Escriba su contraseña" />

        <a class="text-secondary-default font-semibold hover:underline text-sm underline" href="{{ route('password.request') }}">Olvidé mi contraseña</a>
        <a class="text-secondary-default font-semibold hover:underline text-sm underline" href="{{ route('login') }}">Mi usuario está bloqueado o inactivo</a>

        <button class="pointer bg-primary-default w-44 font-bold text-white p-1 rounded-2xl mt-2 self-center" type="submit">
          Ingresar
        </button>
      </form>
    @endif
  </div>
  <div class="flex flex-row lg:flex-col gap-3">
    @foreach($redes as $red)
      <a href="{{ $red['url'] }}" class="flex justify-center items-center">
        <img 
          src="{{ $red['image'] }}" 
          alt="{{ $red['name'] }}"
          class="w-10 h-10 hover:scale-105 hover:drop-shadow-sm transition-all duration-300"
        />
      </a>
    @endforeach
  </div>
</div>

<flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Editar Login</flux:heading>
            <flux:text class="mt-2">Configura el ancho del login.</flux:text>
        </div>
        <!-- Colspan configuración -->
        <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
            <flux:heading size="sm">Configuración del bloque</flux:heading>
            <div class="mt-4">
                <div class="flex items-start gap-2 p-4">
                    <flux:field class="flex-1">
                        <flux:label>Ancho (1-12)</flux:label>
                        <flux:input wire:model="colspan" type="number" min="1" max="12" />
                        @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </flux:field>
                    <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                </div>
            </div>
        </div>
        <div class="flex justify-end">
            <flux:button wire:click="saveChanges" variant="primary">
                Guardar cambios
            </flux:button>
        </div>
    </div>
</flux:modal>

<style>
  /* Remueve el spin o las flechas que por defecto trae el imput de tipo numerico pero del imput que contine el id documentNumber */
  input[type="number"]#documentNumber::-webkit-outer-spin-button,
  input[type="number"]#documentNumber::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  .link:hover {
    color: var(--link-color);
  }
</style>

</x-dashboard.editor.card-elements>