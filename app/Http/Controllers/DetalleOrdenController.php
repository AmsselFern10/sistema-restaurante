<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDetalleOrdenRequest;
use App\Http\Requests\UpdateDetalleOrdenRequest;
use App\Http\Controllers\AppBaseController;
use App\Repositories\DetalleOrdenRepository;
use Illuminate\Http\Request;
use Flash;

class DetalleOrdenController extends AppBaseController
{
    /** @var DetalleOrdenRepository $detalleOrdenRepository*/
    private $detalleOrdenRepository;

    public function __construct(DetalleOrdenRepository $detalleOrdenRepo)
    {
        $this->detalleOrdenRepository = $detalleOrdenRepo;
    }

    /**
     * Display a listing of the DetalleOrden.
     */
    public function index(Request $request)
    {
        $detalleOrdens = $this->detalleOrdenRepository->paginate(10);

        return view('detalle_ordens.index')
            ->with('detalleOrdens', $detalleOrdens);
    }

    /**
     * Show the form for creating a new DetalleOrden.
     */
    public function create()
    {
        return view('detalle_ordens.create');
    }

    /**
     * Store a newly created DetalleOrden in storage.
     */
    public function store(CreateDetalleOrdenRequest $request)
    {
        $input = $request->all();

        $detalleOrden = $this->detalleOrdenRepository->create($input);

        Flash::success('Detalle Orden saved successfully.');

        return redirect(route('detalleOrdens.index'));
    }

    /**
     * Display the specified DetalleOrden.
     */
    public function show($id)
    {
        $detalleOrden = $this->detalleOrdenRepository->find($id);

        if (empty($detalleOrden)) {
            Flash::error('Detalle Orden not found');

            return redirect(route('detalleOrdens.index'));
        }

        return view('detalle_ordens.show')->with('detalleOrden', $detalleOrden);
    }

    /**
     * Show the form for editing the specified DetalleOrden.
     */
    public function edit($id)
    {
        $detalleOrden = $this->detalleOrdenRepository->find($id);

        if (empty($detalleOrden)) {
            Flash::error('Detalle Orden not found');

            return redirect(route('detalleOrdens.index'));
        }

        return view('detalle_ordens.edit')->with('detalleOrden', $detalleOrden);
    }

    /**
     * Update the specified DetalleOrden in storage.
     */
    public function update($id, UpdateDetalleOrdenRequest $request)
    {
        $detalleOrden = $this->detalleOrdenRepository->find($id);

        if (empty($detalleOrden)) {
            Flash::error('Detalle Orden not found');

            return redirect(route('detalleOrdens.index'));
        }

        $detalleOrden = $this->detalleOrdenRepository->update($request->all(), $id);

        Flash::success('Detalle Orden updated successfully.');

        return redirect(route('detalleOrdens.index'));
    }

    /**
     * Remove the specified DetalleOrden from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        $detalleOrden = $this->detalleOrdenRepository->find($id);

        if (empty($detalleOrden)) {
            Flash::error('Detalle Orden not found');

            return redirect(route('detalleOrdens.index'));
        }

        $this->detalleOrdenRepository->delete($id);

        Flash::success('Detalle Orden deleted successfully.');

        return redirect(route('detalleOrdens.index'));
    }
}
