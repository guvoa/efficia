<?php
declare(strict_types=1);

/*
|-------------------------------------------------------------
| App: EFICIENCIA-T / efficia (UVP)
| Configuración global para incluir en todos los archivos.
|-------------------------------------------------------------
*/

# ===== Zona / Locale =====
session_name("efficia_sesion");
define('TIMEZONE', 'America/Mexico_City');
define('DEFAULT_LANG', 'es-MX');
date_default_timezone_set(TIMEZONE);
const SESSION_TIMEOUT = 300; // segundos = 5 minutos
session_name("efficia_sesion");
setlocale(LC_ALL, 'es_MX.UTF-8', 'es_MX', 'es');

# ===== Identidad del sitio =====
define('APP_NAME',    'efficia');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'Plataforma para seguimiento de eficiencia terminal por programa/carrera y modalidad de titulación.');
define('APP_KEYWORDS', 'eficiencia terminal, UVP, ISTI, IA, IM, IC, IB, cohortes, titulación');
define('APP_AUTHOR', 'UVP - División de Ingenierías @oskar');
define('APP_FAVICON', 'assets/img/favicon.png');

# ===== URLs base (ajusta según tu entorno) =====
define('BASE_URL',   'http://localhost/efficia');
define('ASSETS_URL', BASE_URL . '/assets');
define('LIB_URL', BASE_URL . '/lib');

# ===== Títulos (constantes reutilizables) =====
define('TITLE_HOME',        'Home | ' . APP_NAME);
define('TITLE_SIGNIN',      'Iniciar Sesión | ' . APP_NAME);
define('TITLE_DASHBOARD',   'Dashboard | ' . APP_NAME);
define('TITLE_ET',          'Eficiencia Terminal | ' . APP_NAME);
define('TITLE_COHORTES',    'Cohortes | ' . APP_NAME);
define('TITLE_ALUMNOS',     'Alumnos | ' . APP_NAME);
define('TITLE_CARRERAS',    'Carreras | ' . APP_NAME);
define('TITLE_PROGRAMAS',   'Programas | ' . APP_NAME);
define('TITLE_MODALIDADES', 'Modalidades de Titulación | ' . APP_NAME);
define('TITLE_REPORTES',    'Reportes | ' . APP_NAME);
define('TITLE_IMPORT',      'Importación de Datos | ' . APP_NAME);
define('TITLE_CONFIG',      'Configuración | ' . APP_NAME);
define('TITLE_404',         'Página no encontrada | ' . APP_NAME);

# ===== Mapa de páginas, navegación, metadatos, DB y paths =====
$APP = [
  'meta' => [
    'author'      => 'UVP - División de Ingenierías',
    'description' => 'Plataforma para seguimiento de eficiencia terminal por programa/carrera y modalidad de titulación.',
    'keywords'    => 'eficiencia terminal, UVP, ISTI, IA, IM, IC, IB, cohortes, titulación',
    'lang'        => DEFAULT_LANG,
    'version'     => APP_VERSION,
    'description' => APP_DESCRIPTION,
    'keywords'    => APP_KEYWORDS,
    'author'      => APP_AUTHOR,
  ],

  // Clave de página => título + archivo (para routers simples por include)
  'pages' => [
    'home'        => ['title' => TITLE_HOME,        'file' => '/index.php'],
    'signin'      => ['title' => TITLE_SIGNIN,      'file' => '/template/frontend/page-signin.php'],
    'dashboard'   => ['title' => TITLE_DASHBOARD,   'file' => '/dashboard.php'],
    'et'          => ['title' => TITLE_ET,          'file' => '/modules/et/index.php'],
    'cohortes'    => ['title' => TITLE_COHORTES,    'file' => '/modules/cohortes/index.php'],
    'alumnos'     => ['title' => TITLE_ALUMNOS,     'file' => '/modules/alumnos/index.php'],
    'carreras'    => ['title' => TITLE_CARRERAS,    'file' => '/modules/carreras/index.php'],
    'programas'   => ['title' => TITLE_PROGRAMAS,   'file' => '/modules/programas/index.php'],
    'modalidades' => ['title' => TITLE_MODALIDADES, 'file' => '/modules/modalidades/index.php'],
    'reportes'    => ['title' => TITLE_REPORTES,    'file' => '/modules/reportes/index.php'],
    'import'      => ['title' => TITLE_IMPORT,      'file' => '/modules/import/index.php'],
    'config'      => ['title' => TITLE_CONFIG,      'file' => '/modules/config/index.php'],
    '404'         => ['title' => TITLE_404,         'file' => '/errors/404.php'],
  ],

  // Navegación principal (útil para pintar el menú)
  'nav' => [
    ['key' => 'home',        'label' => 'Dashboard',   'url' => BASE_URL . '/',                          'icon' => 'home'],
    ['key' => 'et',          'label' => 'Eficiencia T.', 'url' => BASE_URL . '/modules/et/',              'icon' => 'activity'],
    ['key' => 'cohortes',    'label' => 'Cohortes',     'url' => BASE_URL . '/modules/cohortes/',         'icon' => 'layers'],
    ['key' => 'alumnos',     'label' => 'Alumnos',      'url' => BASE_URL . '/modules/alumnos/',          'icon' => 'users'],
    ['key' => 'carreras',    'label' => 'Carreras',     'url' => BASE_URL . '/modules/carreras/',         'icon' => 'briefcase'],
    ['key' => 'programas',   'label' => 'Programas',    'url' => BASE_URL . '/modules/programas/',        'icon' => 'grid'],
    ['key' => 'modalidades', 'label' => 'Modalidades',  'url' => BASE_URL . '/modules/modalidades/',      'icon' => 'award'],
    ['key' => 'reportes',    'label' => 'Reportes',     'url' => BASE_URL . '/modules/reportes/',         'icon' => 'bar-chart-2'],
    ['key' => 'import',      'label' => 'Importación',  'url' => BASE_URL . '/modules/import/',           'icon' => 'upload'],
    ['key' => 'config',      'label' => 'Configuración','url' => BASE_URL . '/modules/config/',           'icon' => 'settings'],
  ],

  
  // Rutas locales a carpetas
  'paths' => [
    'root'     => __DIR__,
    'views'    => __DIR__ . '/views',
    'partials' => __DIR__ . '/views/partials',
    'storage'  => __DIR__ . '/storage',
    'uploads'  => __DIR__ . '/storage/uploads',
  ],

  // Recursos estáticos
  'assets' => [
    'css' => ASSETS_URL . '/css',
    'js'  => ASSETS_URL . '/js',
    'img' => ASSETS_URL . '/img',
  ],
];

# ===== Helpers simples =====

/**
 * Devuelve el arreglo de la página por clave.
 */
function app_page(string $key): ?array {
  global $APP;
  return $APP['pages'][$key] ?? null;
}

/**
 * Devuelve el título por clave de página, o el de HOME por defecto.
 */
function page_title(string $key = 'home'): string {
  $p = app_page($key);
  return $p['title'] ?? TITLE_HOME;
}