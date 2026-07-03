<?php

namespace App\Controllers;

class Home extends BaseController
{
    /** Datos del portal: CodeIgniter 4 (framework real). */
    private function data(): array
    {
        $FW = [
            'name'    => 'CodeIgniter',
            'tagline' => 'Ligero y con curva de aprendizaje suave, poca "magia". Fácil de entender. Muy usado en proyectos pequeños y legacy.',
            'accent'  => '#EE4323',
            'accent2' => '#DC3419',
            'site'    => 'https://codeigniter.com',
            'kind'    => 'Framework real',
        ];
        $functions = [
            [
                'icon' => '🧭', 'title' => 'Enrutamiento', 'live' => true,
                'desc' => 'Rutas explícitas en app/Config/Routes.php (esta página y /api están enrutadas por CI4).',
                'code' => "\$routes->get('/saludo/(:segment)',\n    'Home::saludo/\$1');",
            ],
            [
                'icon' => '🎨', 'title' => 'Vistas', 'live' => true,
                'desc' => 'Helper view() renderiza plantillas PHP. Esta página se renderiza así.',
                'code' => "return view('page', \$datos);",
            ],
            [
                'icon' => '🔌', 'title' => 'API JSON', 'live' => true,
                'desc' => 'Respuesta JSON con el objeto Response. Aquí funciona de verdad.',
                'code' => "return \$this->response->setJSON([\n    'mensaje' => 'Hola Mundo',\n]);",
                'link' => 'api', 'linkText' => 'Probar el endpoint JSON (ruta real /api) →',
            ],
            [
                'icon' => '✅', 'title' => 'Validación', 'live' => true,
                'desc' => 'Servicio de validación de CI4. Aquí se valida un correo real.',
                'code' => "\$this->validate([\n    'email' => 'required|valid_email',\n]);",
                'form' => true,
            ],
            [
                'icon' => '🗄️', 'title' => 'Query Builder', 'live' => false,
                'desc' => 'Constructor de consultas y Modelos para la base de datos.',
                'code' => "\$usuarios = \$this->db->table('users')\n    ->where('activo', 1)->get()->getResult();",
            ],
        ];
        $compare = [
            ['Symfony',     'Enterprise, modular',        'Alta',              'Alto (corporativo)',  'Proyectos grandes'],
            ['Laravel',     'Full-stack, todo incluido',  'Media-alta',        'Muy alto (#1)',       'Apps modernas'],
            ['Laminas',     'Modular corporativo',        'Alta',              'Bajo (en declive)',   'Legacy empresarial'],
            ['Yii2',        'Full-stack + Gii',           'Media',             'Medio (regional)',    'Apps rápidas'],
            ['CakePHP',     'Convención sobre config.',   'Media',             'Modesto/estable',     'CRUD clásico'],
            ['Phalcon',     'Extensión C, rapidísimo',    'Media-alta (setup)','Nicho',               'Rendimiento extremo'],
            ['CodeIgniter', 'Ligero, poca magia',         'Baja',              'Medio (bajando)',     'Proyectos pequeños'],
            ['Slim',        'Micro-framework',            'Baja',              'Nicho (por diseño)',  'APIs pequeñas'],
            ['Lumen',       'Micro-Laravel',              'Baja',              'En declive',          'Microservicios (obsoleto)'],
        ];
        return compact('FW', 'functions', 'compare');
    }

    public function index(): string
    {
        $d = $this->data();
        $formResult = null;
        $email = $this->request->getGet('email');
        if ($email !== null) {
            $email = trim($email);
            $ok = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
            $formResult = $ok
                ? ['ok' => true,  'msg' => "✓ '$email' es un correo válido."]
                : ['ok' => false, 'msg' => "✗ '$email' no es un correo válido."];
        }
        return view('page', $d + ['formResult' => $formResult]);
    }

    public function api()
    {
        $FW = $this->data()['FW'];
        return $this->response->setJSON([
            'framework' => $FW['name'],
            'mensaje'   => 'Hola Mundo desde un endpoint JSON',
            'hora'      => date('c'),
            'ok'        => true,
        ]);
    }
}
