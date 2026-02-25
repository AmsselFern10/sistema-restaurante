<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrdenRequest;
use App\Http\Requests\UpdateOrdenRequest;
use App\Http\Controllers\AppBaseController;
use App\Repositories\OrdenRepository;
use Illuminate\Http\Request;
use Flash;

class OrdenController extends AppBaseController
{
    /** @var OrdenRepository $ordenRepository*/
    private $ordenRepository;

    public function __construct(OrdenRepository $ordenRepo)
    {
        $this->ordenRepository = $ordenRepo;
    }

    /**
     * Display a listing of the Orden.
     */
    public function index(Request $request)
    {
        $ordens = $this->ordenRepository->paginate(10);

        return view('ordens.index')
            ->with('ordens', $ordens);
    }

    /**
     * Show the form for creating a new Orden.
     */
    public function create()
    {
        return view('ordens.create');
    }

    /**
     * Store a newly created Orden in storage.
     */
    public function store(CreateOrdenRequest $request)
    {
        $input = $request->all();

        $orden = $this->ordenRepository->create($input);

        Flash::success('Orden saved successfully.');

        return redirect(route('ordens.index'));
    }

    /**
     * Display the specified Orden.
     */
    public function show($id)
    {
        $orden = $this->ordenRepository->find($id);

        if (empty($orden)) {
            Flash::error('Orden not found');

            return redirect(route('ordens.index'));
        }

        return view('ordens.show')->with('orden', $orden);
    }

    /**
     * Show the form for editing the specified Orden.
     */
    public function edit($id)
    {
        $orden = $this->ordenRepository->find($id);

        if (empty($orden)) {
            Flash::error('Orden not found');

            return redirect(route('ordens.index'));
        }

        return view('ordens.edit')->with('orden', $orden);
    }

    /**
     * Update the specified Orden in storage.
     */
    public function update($id, UpdateOrdenRequest $request)
    {
        $orden = $this->ordenRepository->find($id);

        if (empty($orden)) {
            Flash::error('Orden not found');

            return redirect(route('ordens.index'));
        }

        $orden = $this->ordenRepository->update($request->all(), $id);

        Flash::success('Orden updated successfully.');

        return redirect(route('ordens.index'));
    }

    /**
     * Remove the specified Orden from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        $orden = $this->ordenRepository->find($id);

        if (empty($orden)) {
            Flash::error('Orden not found');

            return redirect(route('ordens.index'));
        }

        $this->ordenRepository->delete($id);

        Flash::success('Orden deleted successfully.');

        return redirect(route('ordens.index'));
    }
}
