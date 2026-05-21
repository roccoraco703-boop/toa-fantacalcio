<?php

namespace Modules\Players\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Players\Models\PlayerImportModel;
use Modules\Players\Models\PlayerModel;

class ImportController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new PlayerImportModel();
    }

    public function index()
    {
        return view('Modules\Players\Views\Admin\imports\index', [
            'title'   => 'Import Giocatori',
            'imports' => $this->model->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Players\Views\Admin\imports\form', [
            'title'  => 'Nuovo Import',
            'import' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/players/imports')->with('success', 'Import registrato');
    }

    /**
     * Esegue un import da CSV.
     */
    public function executeCsv(int $importId)
    {
        $import = $this->model->find($importId);

        if (!$import || !$import['file_path']) {
            return redirect()->back()->with('error', 'File non trovato');
        }

        $filePath = FCPATH . '../' . $import['file_path'];

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File non leggibile: ' . $filePath);
        }

        $playerModel = new PlayerModel();
        $handle      = fopen($filePath, 'r');
        $header      = fgetcsv($handle);
        $count       = 0;
        $errors      = [];

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);

            if (empty($data['name'])) {
                continue;
            }

            $insert = [
                'external_id' => $data['external_id'] ?? null,
                'name'        => $data['name'],
                'team'        => $data['team'] ?? null,
                'role'        => $data['role'] ?? 'P',
                'price'       => (int) ($data['price'] ?? 0),
                'photo'       => $data['photo'] ?? null,
            ];

            if (!$playerModel->insert($insert)) {
                $errors[] = 'Errore su: ' . $data['name'];
            } else {
                $count++;
            }
        }

        fclose($handle);

        $this->model->update($importId, [
            'status'        => $errors ? 'partial' : 'completed',
            'records_count' => $count,
            'log'           => implode("\n", $errors) ?: 'OK',
            'imported_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/players/imports')->with('success', "Importato {$count} giocatori");
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/players/imports')->with('success', 'Import eliminato');
    }
}
