<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMesaRequest;
use App\Http\Requests\UpdateMesaRequest;
use App\Http\Controllers\AppBaseController;
use App\Repositories\MesaRepository;
use Illuminate\Http\Request;
use Flash;

class MesaController extends AppBaseController
{
    /** @var MesaRepository $mesaRepository*/
    private $mesaRepository;

    public function __construct(MesaRepository $mesaRepo)
    {
        $this->mesaRepository = $mesaRepo;
    }

    /**
     * Display a listing of the Mesa.
     */
    public function index(Request $request)
    {
        $mesas = $this->mesaRepository->paginate(10);

        return view('mesas.index')
            ->with('mesas', $mesas);
    }

    /**
     * Show the form for creating a new Mesa.
     */
    public function create()
    {
        return view('mesas.create');
    }

    /**
     * Store a newly created Mesa in storage.
     */
    public function store(CreateMesaRequest $request)
    {
        $input = $request->all();

        $mesa = $this->mesaRepository->create($input);

        Flash::success('Mesa saved successfully.');

        return redirect(route('mesas.index'));
    }

    /**
     * Display the specified Mesa.
     */
    public function show($id)
    {
        $mesa = $this->mesaRepository->find($id);

        if (empty($mesa)) {
            Flash::error('Mesa not found');

            return redirect(route('mesas.index'));
        }

        return view('mesas.show')->with('mesa', $mesa);
    }

    /**
     * Show the form for editing the specified Mesa.
     */
    public function edit($id)
    {
        $mesa = $this->mesaRepository->find($id);

        if (empty($mesa)) {
            Flash::error('Mesa not found');

            return redirect(route('mesas.index'));
        }

        return view('mesas.edit')->with('mesa', $mesa);
    }

    /**
     * Update the specified Mesa in storage.
     */
    public function update($id, UpdateMesaRequest $request)
    {
        $mesa = $this->mesaRepository->find($id);

        if (empty($mesa)) {
            Flash::error('Mesa not found');

            return redirect(route('mesas.index'));
        }

        $mesa = $this->mesaRepository->update($request->all(), $id);

        Flash::success('Mesa updated successfully.');

        return redirect(route('mesas.index'));
    }

    /**
     * Remove the specified Mesa from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        $mesa = $this->mesaRepository->find($id);

        if (empty($mesa)) {
            Flash::error('Mesa not found');

            return redirect(route('mesas.index'));
        }

        $this->mesaRepository->delete($id);

        Flash::success('Mesa deleted successfully.');

        return redirect(route('mesas.index'));
    }
}
