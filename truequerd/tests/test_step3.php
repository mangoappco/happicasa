<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();
require_once __DIR__ . '/../app/Core/helpers.php';

echo "=== PROBANDO COMPONENTES Y VISTAS PASO 3 ===\n";

// 1. Probar Normalización de Teléfonos Dominicanos
echo "1. Normalización de Teléfonos:\n";
$t1 = \App\Services\WhatsAppService::normalizePhone('809-555-0101');
$t2 = \App\Services\WhatsAppService::normalizePhone('8295551234');
$t3 = \App\Services\WhatsAppService::normalizePhone('18495559876');
$t4 = \App\Services\WhatsAppService::normalizePhone('123456');
echo "   809-555-0101 -> $t1\n";
echo "   8295551234   -> $t2\n";
echo "   18495559876  -> $t3\n";
echo "   123456       -> " . ($t4 === null ? "RECHAZADO (Correcto)" : "FALLO") . "\n";

// 2. Probar Token CSRF y Sesión
echo "\n2. Sesión y CSRF:\n";
\App\Core\Session::start();
$token = \App\Core\Csrf::getToken();
echo "   Token CSRF generado: " . substr($token, 0, 16) . "...\n";
$valid = \App\Core\Csrf::validate($token);
echo "   Validación de token: " . ($valid ? "VALIDO" : "FALLO") . "\n";

// 3. Probar Renderizado de Vista Login
echo "\n3. Vista Login:\n";
ob_start();
\App\Core\View::render('auth.login', ['title' => 'Acceso Comunitario - TruequeRD']);
$loginHtml = ob_get_clean();
echo "   Bytes generados: " . strlen($loginHtml) . "\n";
echo "   ¿Contiene selector RD?: " . (str_contains($loginHtml, '809 555 0101') ? "SI" : "NO") . "\n";

// 4. Probar Renderizado de Vista Verificación OTP
echo "\n4. Vista Verificar OTP:\n";
ob_start();
\App\Core\View::render('auth.verify_otp', [
    'title' => 'Verificar Código',
    'phone' => '+18095550101',
    'sandboxOtp' => ['code' => '987654', 'phone' => '+18095550101']
]);
$otpHtml = ob_get_clean();
echo "   Bytes generados: " . strlen($otpHtml) . "\n";
echo "   ¿Contiene Banner Sandbox con código 987654?: " . (str_contains($otpHtml, '987654') ? "SI" : "NO") . "\n";

// 5. Probar Router
echo "\n5. Router RESTful:\n";
$router = new \App\Core\Router();
$router->get('login', function() { echo "HANDLER_LOGIN_OK"; });
$router->get('api/municipios/{id}', function($id) { echo "MUNICIPIOS_FOR_$id"; });
$_SERVER['REQUEST_METHOD'] = 'GET';

ob_start();
$router->dispatch('login');
$out1 = ob_get_clean();
echo "   Ruta 'login': $out1\n";

ob_start();
$router->dispatch('api/municipios/25');
$out2 = ob_get_clean();
echo "   Ruta dinámica 'api/municipios/25': $out2\n";

echo "\nTodos los tests del Paso 3 ejecutados exitosamente.\n";
