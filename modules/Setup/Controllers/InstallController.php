<?php

namespace Modules\Setup\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Shield\Entities\User;
use Modules\Setup\Services\EnvWriterService;
use Modules\Setup\Services\RequirementService;

class InstallController extends BaseController
{
    protected $helpers = ['installer'];

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        if (isInstalled() && $request->getUri()->getPath() !== 'install/finish') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function index()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }
        return view('Modules\Setup\Views\welcome');
    }

    public function requirements()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }
        $result = RequirementService::check();
        return view('Modules\Setup\Views\requirements', $result);
    }

    public function database()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }
        return view('Modules\Setup\Views\database');
    }

    public function saveDatabase()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }

        $data = $this->request->getPost();
        $config = [
            'hostname' => $data['hostname'] ?? 'localhost',
            'database' => $data['database'] ?? 'toa_fantacalcio',
            'username' => $data['username'] ?? 'root',
            'password' => $data['password'] ?? '',
            'prefix'   => $data['prefix'] ?? '',
        ];

        // Test connection
        try {
            $dsn = "mysql:host={$config['hostname']};charset=utf8mb4";
            $pdo = new \PDO($dsn, $config['username'], $config['password'], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        } catch (\PDOException $e) {
            return redirect()->back()->with('error', 'Connessione DB fallita: ' . $e->getMessage());
        }

        // Write .env
        EnvWriterService::write($config);

        // Reload config
        return redirect()->to('/install/migrate');
    }

    public function migrate()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }

        $runner = new \CodeIgniter\Database\MigrationRunner(
            \Config\Services::migrations(),
            \Config\Database::connect()
        );

        try {
            $runner->latest();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Migration error: ' . $e->getMessage());
        }

        // Seed core
        try {
            $seeder = \Config\Database::seeder();
            $seeder->call('Modules\Setup\Database\Seeds\CoreSeeder');
            $seeder->call('Modules\Setup\Database\Seeds\SettingsSeeder');
            $seeder->call('Modules\Setup\Database\Seeds\RolesSeeder');
        } catch (\Exception $e) {
            // Seeder potrebbero non esistere ancora
        }

        return redirect()->to('/install/admin');
    }

    public function admin()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }
        return view('Modules\Setup\Views\admin');
    }

    public function saveAdmin()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }

        $username = $this->request->getPost('username');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if (!$username || !$email || !$password) {
            return redirect()->back()->with('error', 'Tutti i campi sono obbligatori');
        }
        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Le password non coincidono');
        }
        if (strlen($password) < 8) {
            return redirect()->back()->with('error', 'Password minimo 8 caratteri');
        }

        $users = auth()->getProvider();

        $user = new User([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
        ]);
        $users->save($user);

        $saved = $users->findByCredentials(['email' => $email]);
        if ($saved) {
            $saved->addGroup('admin');
            $saved->addGroup('superadmin');
        }

        return redirect()->to('/install/finish');
    }

    public function finish()
    {
        if (isInstalled()) {
            return redirect()->to('/');
        }

        installerLock();

        return view('Modules\Setup\Views\finish');
    }

    public function recovery()
    {
        // Recovery mode per reinstallazione
        $token = $this->request->getGet('token');
        $valid = $this->validateRecoveryToken($token);

        if (!$valid) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        installerUnlock();
        return redirect()->to('/install');
    }

    protected function validateRecoveryToken(?string $token): bool
    {
        if (!$token) return false;
        $path = WRITEPATH . 'install_recovery.json';
        if (!file_exists($path)) return false;
        $data = json_decode(file_get_contents($path), true);
        return ($data['token'] ?? '') === $token && time() < ($data['expires_at'] ?? 0);
    }
}
