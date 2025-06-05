<?php

namespace App\Services;

class LmsLoginService
{
    /**
     * Genera el formulario auto-submit para login al LMS
     */
    public function generateLmsLoginForm($username, $password, $typeDocument)
    {
        // Contraseña genérica estática para el LMS
        $hashedPassword = htmlspecialchars(password_hash('Sena12345678!@#$#%', PASSWORD_BCRYPT));
        
        // Configuración de encriptación
        $key = "777777668909432456789065563234567"; 
        $iv = "0005557774446789"; 
        $message = 'jQd5&#PvzF#uA4b';
        $cipher = "AES-256-CBC";
        $encrypted = openssl_encrypt($message, $cipher, $key, 0, $iv);
        
        return [
            'josso' => htmlspecialchars($encrypted),
            'logintoken' => 'Qi1ugRPujlsHOdPXnCzQnhlytHYzRYCt',
            'typeDocument' => $typeDocument,
            'username' => $username,
            'password' => $hashedPassword,
            'action_url' => '/zajuna/login/index.php'
        ];
    }
    
    /**
     * Genera el HTML del formulario auto-submit
     */
    public function generateAutoSubmitHtml($formData)
    {
        return '
        <script type="text/javascript">
            function enviarForm(){
                document.getElementById("loginForm").submit();
            }
            enviarForm()
        </script>

        <body onLoad="enviarForm();">
            <form style="display:none;" id="loginForm" action="' . $formData['action_url'] . '" class="form" method="POST" autocomplete="nop">
                <input type="hidden" name="josso" value="' . $formData['josso'] . '">
                <input type="hidden" name="logintoken" value="' . $formData['logintoken'] . '">
                <input type="hidden" id="typeDocument" name="typeDocument" value="' . $formData['typeDocument'] . '">
                <input type="text" id="username" name="username" value="' . $formData['username'] . '">
                <input type="password" id="password" name="password" autocomplete="nop" value="' . $formData['password'] . '">
                <input type="submit" value="Submit">
            </form>
        </body>';
    }
} 