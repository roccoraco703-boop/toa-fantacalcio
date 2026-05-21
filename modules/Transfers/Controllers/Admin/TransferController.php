<?php

namespace Modules\Transfers\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Services\TransferService;
use Modules\Transfers\Models\TransferModel;

class TransferController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new TransferModel();
    }

    public function index()
    {
        return view('Modules\Transfers\Views\index', [
            'title'     => 'Gestione Trasferimenti',
            'transfers' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Transfers\Views\form', [
            'title'    => 'Nuovo Trasferimento',
            'transfer' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        $result = TransferService::execute($data);

        if (!$result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        return redirect()->to('/admin/transfers')->with('success', $result['message']);
    }

    public function edit(int $id)
    {
        return view('Modules\Transfers\Views\form', [
            'title'    => 'Modifica Trasferimento',
            'transfer' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/transfers')->with('success', 'Trasferimento aggiornato');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/transfers')->with('success', 'Trasferimento eliminato');
    }
}
