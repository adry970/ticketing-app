<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Employee;
use App\Models\Agent;
use App\Models\User;
use App\Models\Category;
use App\Models\Priority;
use App\Models\Ticked;
use App\Models\Message;
use App\Models\StatusHistory;
use App\Enums\TickedStatus;
use Illuminate\Support\Facades\Hash;

class SistemTickedSeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name'=>'Hardware',    'description'=>'Problemas con equipos físicos',        'expected_response_time'=>2,  'expected_resolution_time'=>24, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['name'=>'Software',    'description'=>'Errores en aplicaciones y sistemas',   'expected_response_time'=>1,  'expected_resolution_time'=>12, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['name'=>'Red',         'description'=>'Problemas de conectividad e internet', 'expected_response_time'=>1,  'expected_resolution_time'=>8,  'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['name'=>'Accesos',     'description'=>'Cuentas, contraseñas y permisos',      'expected_response_time'=>2,  'expected_resolution_time'=>24, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['name'=>'Facturación', 'description'=>'Problemas con el sistema de cobros',   'expected_response_time'=>4,  'expected_resolution_time'=>48, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
        ]);

        Priority::insert([
            ['level'=>'LOW',      'weight'=>1, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['level'=>'MEDIUM',   'weight'=>2, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['level'=>'HIGH',     'weight'=>3, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
            ['level'=>'CRITICAL', 'weight'=>4, 'is_active'=>true, 'created_at'=>now(), 'updated_at'=>now()],
        ]);

        $adminPerson = Person::create(['first_name'=>'Admin','last_name'=>'General','email'=>'admin@ticketapp.com','phone'=>'70000000','is_active'=>true]);
        User::create(['person_id'=>$adminPerson->id,'username'=>'admin','password'=>Hash::make('password'),'role'=>'admin']);

        $agentesData = [
            ['first_name'=>'Carlos',   'last_name'=>'Mendoza',  'email'=>'c.mendoza@ticketapp.com'],
            ['first_name'=>'Lucia',    'last_name'=>'Vargas',   'email'=>'l.vargas@ticketapp.com'],
            ['first_name'=>'Roberto',  'last_name'=>'Flores',   'email'=>'r.flores@ticketapp.com'],
            ['first_name'=>'Patricia', 'last_name'=>'Solis',    'email'=>'p.solis@ticketapp.com'],
            ['first_name'=>'Miguel',   'last_name'=>'Cardenas', 'email'=>'m.cardenas@ticketapp.com'],
        ];
        $agents = collect($agentesData)->map(function ($data, $i) {
            $person = Person::create(array_merge($data, ['phone'=>'7111111'.$i,'is_active'=>true]));
            Employee::create(['id'=>$person->id,'department'=>'Tecnología','position'=>'Agente de soporte']);
            $agent = Agent::create(['id'=>$person->id,'employee_code'=>'AGT-'.str_pad($i+1,3,'0',STR_PAD_LEFT),'is_available'=>true]);
            User::create(['person_id'=>$person->id,'username'=>strtolower($data['first_name'].'.'.$data['last_name']),'password'=>Hash::make('password'),'role'=>'agente']);
            return $agent;
        });

        $soporteData = [
            ['first_name'=>'Ana',     'last_name'=>'Torres',    'email'=>'a.torres@ticketapp.com'],
            ['first_name'=>'Diego',   'last_name'=>'Ramos',     'email'=>'d.ramos@ticketapp.com'],
            ['first_name'=>'Valeria', 'last_name'=>'Gutierrez', 'email'=>'v.gutierrez@ticketapp.com'],
            ['first_name'=>'Andres',  'last_name'=>'Morales',   'email'=>'a.morales@ticketapp.com'],
            ['first_name'=>'Sofia',   'last_name'=>'Quispe',    'email'=>'s.quispe@ticketapp.com'],
        ];
        collect($soporteData)->each(function ($data) {
            $person = Person::create(array_merge($data, ['phone'=>'76000000','is_active'=>true]));
            Employee::create(['id'=>$person->id,'department'=>'Tecnología','position'=>'Técnico de soporte']);
            User::create(['person_id'=>$person->id,'username'=>strtolower($data['first_name'].'.'.$data['last_name']),'password'=>Hash::make('password'),'role'=>'soporte']);
        });

        $clientesData = [
            ['first_name'=>'Juan',     'last_name'=>'Perez',   'email'=>'j.perez@empresa.com',   'dept'=>'Finanzas'],
            ['first_name'=>'Maria',    'last_name'=>'Lopez',   'email'=>'m.lopez@empresa.com',   'dept'=>'Administración'],
            ['first_name'=>'Fernando', 'last_name'=>'Chavez',  'email'=>'f.chavez@empresa.com',  'dept'=>'Marketing'],
            ['first_name'=>'Gabriela', 'last_name'=>'Mamani',  'email'=>'g.mamani@empresa.com',  'dept'=>'RRHH'],
            ['first_name'=>'Luis',     'last_name'=>'Condori', 'email'=>'l.condori@empresa.com', 'dept'=>'Operaciones'],
            ['first_name'=>'Carmen',   'last_name'=>'Huanca',  'email'=>'c.huanca@empresa.com',  'dept'=>'Finanzas'],
            ['first_name'=>'Pablo',    'last_name'=>'Ticona',  'email'=>'p.ticona@empresa.com',  'dept'=>'Marketing'],
            ['first_name'=>'Rosa',     'last_name'=>'Apaza',   'email'=>'r.apaza@empresa.com',   'dept'=>'Administración'],
            ['first_name'=>'Hector',   'last_name'=>'Limachi', 'email'=>'h.limachi@empresa.com', 'dept'=>'Operaciones'],
            ['first_name'=>'Elena',    'last_name'=>'Colque',  'email'=>'e.colque@empresa.com',  'dept'=>'RRHH'],
        ];
        collect($clientesData)->each(function ($data) {
            $person = Person::create(['first_name'=>$data['first_name'],'last_name'=>$data['last_name'],'email'=>$data['email'],'phone'=>'60000000','is_active'=>true]);
            Employee::create(['id'=>$person->id,'department'=>$data['dept'],'position'=>'Empleado']);
            User::create(['person_id'=>$person->id,'username'=>strtolower($data['first_name'].'.'.$data['last_name']),'password'=>Hash::make('password'),'role'=>'cliente']);
        });

        $categories  = Category::all();
        $priorities  = Priority::all();
        $allEmployees = Employee::all();
        $allAgents    = Agent::all();

        $ticketsData = [
            ['subject'=>'Computadora no enciende',               'desc'=>'El equipo no responde al encender. Ya revisé el cable y todo está conectado.',                         'status'=>'OPEN',             'prio'=>'HIGH'],
            ['subject'=>'Sin acceso a internet',                 'desc'=>'Desde esta mañana no tengo conexión. Los demás del área sí tienen acceso.',                            'status'=>'IN_PROGRESS',      'prio'=>'CRITICAL'],
            ['subject'=>'Error al iniciar sesión en el sistema', 'desc'=>'El sistema muestra Credenciales incorrectas pero estoy seguro que la contraseña es correcta.',         'status'=>'WAITING_FOR_USER', 'prio'=>'MEDIUM'],
            ['subject'=>'Impresora no imprime',                  'desc'=>'La impresora aparece en estado Sin conexión aunque está encendida.',                                   'status'=>'IN_PROGRESS',      'prio'=>'MEDIUM'],
            ['subject'=>'Pantalla con distorsión',               'desc'=>'El monitor muestra líneas horizontales y colores distorsionados desde ayer.',                          'status'=>'OPEN',             'prio'=>'LOW'],
            ['subject'=>'Sistema muy lento',                     'desc'=>'El sistema tarda más de 5 minutos en cargar. Afecta a todo el equipo.',                                'status'=>'IN_PROGRESS',      'prio'=>'HIGH'],
            ['subject'=>'No puedo abrir el correo',              'desc'=>'El correo muestra error No se puede conectar al servidor. Ya reinicié dos veces.',                     'status'=>'RESOLVED',         'prio'=>'MEDIUM'],
            ['subject'=>'Virus detectado en equipo',             'desc'=>'El antivirus detectó un archivo sospechoso. No sé si eliminarlo o dejarlo en cuarentena.',             'status'=>'CLOSED',           'prio'=>'CRITICAL'],
            ['subject'=>'Sin acceso a carpeta compartida',       'desc'=>'No puedo acceder a la carpeta compartida donde guardamos los reportes.',                               'status'=>'OPEN',             'prio'=>'MEDIUM'],
            ['subject'=>'Solicitud de nueva contraseña',         'desc'=>'Mi cuenta fue bloqueada después de varios intentos fallidos.',                                         'status'=>'RESOLVED',         'prio'=>'LOW'],
            ['subject'=>'Error en sistema de facturación',       'desc'=>'El sistema no genera los PDF correctamente. Las facturas salen en blanco.',                            'status'=>'IN_PROGRESS',      'prio'=>'CRITICAL'],
            ['subject'=>'Proyector del salón no funciona',       'desc'=>'El proyector no muestra imagen. Hay una presentación importante mañana.',                              'status'=>'OPEN',             'prio'=>'HIGH'],
            ['subject'=>'Mouse deja de responder',               'desc'=>'El mouse inalámbrico deja de funcionar después de unos minutos. Ya cambié las pilas.',                 'status'=>'WAITING_FOR_USER', 'prio'=>'LOW'],
            ['subject'=>'Problema con VPN corporativa',          'desc'=>'No puedo conectarme a la VPN desde casa. El error dice Tiempo de conexión agotado.',                   'status'=>'IN_PROGRESS',      'prio'=>'HIGH'],
            ['subject'=>'Disco duro haciendo ruido',             'desc'=>'La computadora hace un ruido extraño tipo clic cuando está muy ocupada.',                              'status'=>'OPEN',             'prio'=>'HIGH'],
            ['subject'=>'No recibo notificaciones',              'desc'=>'Dejé de recibir las notificaciones del sistema de tickets.',                                            'status'=>'RESOLVED',         'prio'=>'LOW'],
            ['subject'=>'Backup no ejecutado',                   'desc'=>'El sistema de respaldo automático no corrió anoche. Pueden haberse perdido datos.',                    'status'=>'CLOSED',           'prio'=>'CRITICAL'],
            ['subject'=>'Instalación de software requerido',     'desc'=>'Necesito que instalen el programa de diseño que solicité hace dos semanas.',                           'status'=>'IN_PROGRESS',      'prio'=>'MEDIUM'],
            ['subject'=>'Falla en servidor de archivos',         'desc'=>'El servidor de archivos está caído. No podemos acceder a ningún documento.',                          'status'=>'OPEN',             'prio'=>'CRITICAL'],
            ['subject'=>'Correo no llega al destino',            'desc'=>'Envié documentos importantes a un cliente externo pero no les llegó.',                                 'status'=>'WAITING_FOR_USER', 'prio'=>'MEDIUM'],
        ];

        $mensajes = [
            'Revisé el equipo y el problema persiste. ¿Pueden enviar a alguien?',
            'Se actualizó el sistema pero el error sigue apareciendo.',
            'El usuario ya puede acceder con sus nuevas credenciales.',
            'Revisamos el servidor, estamos trabajando en ello.',
            'Por favor confirmar si el problema fue resuelto.',
            'Se realizó la prueba y el sistema funciona correctamente ahora.',
            'Necesitamos más información sobre el error.',
            'El ticket fue escalado al equipo de nivel 2.',
            'Se reinició el servicio, por favor verifique.',
            'El problema fue identificado, es una configuración incorrecta.',
        ];

        $allUsers = User::all();
        foreach ($ticketsData as $i => $t) {
            $priority = $priorities->firstWhere('level', $t['prio']);
            $category = $categories->random();
            $employee = $allEmployees->random();
            $agent    = rand(0,1) ? $allAgents->random() : null;

            $ticked = Ticked::create([
                'reference_code'    => 'TCK-'.str_pad($i+1,4,'0',STR_PAD_LEFT),
                'subject'           => $t['subject'],
                'description'       => $t['desc'],
                'status'            => $t['status'],
                'reporter_id'       => $employee->id,
                'assigned_agent_id' => $agent?->id,
                'category_id'       => $category->id,
                'priority_id'       => $priority->id,
            ]);

            StatusHistory::create([
                'ticked_id'       => $ticked->id,
                'previous_status' => 'OPEN',
                'new_status'      => $t['status'],
                'changed_by'      => $agents->random()->id,
                'changed_at'      => now(),
                'comment'         => 'Registro inicial del ticket',
            ]);

            for ($m = 0; $m < rand(1,3); $m++) {
                Message::create([
                    'ticked_id'   => $ticked->id,
                    'content'     => $mensajes[array_rand($mensajes)],
                    'is_internal' => rand(0,4) === 0,
                    'author_id'   => $allUsers->random()->id,
                ]);
            }
        }
    }
}