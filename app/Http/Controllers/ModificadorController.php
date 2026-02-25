<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateModificadorRequest;
use App\Http\Requests\UpdateModificadorRequest;
use App\Http\Controllers\AppBaseController;
use App\Repositories\ModificadorRepository;
use Illuminate\Http\Request;
use Flash;

class ModificadorController extends AppBaseController
{
    /** @var ModificadorRepository $modificadorRepository*/
    private $modificadorRepository;

    public function __construct(ModificadorRepository $modificadorRepo)
    {
        $this->modificadorRepository = $modificadorRepo;
    }

    /**
     * Display a listing of the Modificador.
     */
    public function index(Request $request)
    {
        $modificadors = $this->modificadorRepository->paginate(10);

        return view('modificadors.index')
            ->with('modificadors', $modificadors);
    }

    /**
     * Show the form for creating a new Modificador.
     */
    public function create()
    {
        return view('modificadors.create');
    }

    /**
     * Store a newly created Modificador in storage.
     */
    public function store(CreateModificadorRequest $request)
    {
        $input = $request->all();

        $modificador = $this->modificadorRepository->create($input);

        Flash::success('Modificador saved successfully.');

        return redirect(route('modificadors.index'));
    }

    /**
     * Display the specified Modificador.
     */
    public function show($id)
    {
        $modificador = $this->modificadorRepository->find($id);

        if (empty($modificador)) {
            Flash::error('Modificador not found');

            return redirect(route('modificadors.index'));
        }

        return view('modificadors.show')->with('modificador', $modificador);
    }

    /**
     * Show the form for editing the specified Modificador.
     */
    public function edit($id)
    {
        $modificador = $this->modificadorRepository->find($id);

        if (empty($modificador)) {
            Flash::error('Modificador not found');

            return redirect(route('modificadors.index'));
        }

        return view('modificadors.edit')->with('modificador', $modificador);
    }

    /**
     * Update the specified Modificador in storage.
     */
    public function update($id, UpdateModificadorRequest $request)
    {
        $modificador = $this->modificadorRepository->find($id);

        if (empty($modificador)) {
            Flash::error('Modificador not found');

            return redirect(route('modificadors.index'));
        }

        $modificador = $this->modificadorRepository->update($request->all(), $id);

        Flash::success('Modificador updated successfully.');

        return redirect(route('modificadors.index'));
    }

    /**
     * Remove the specified Modificador from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        $modificador = $this->modificadorRepository->find($id);

        if (empty($modificador)) {
            Flash::error('Modificador not found');

            return redirect(route('modificadors.index'));
        }

        $this->modificadorRepository->delete($id);

        Flash::success('Modificador deleted successfully.');

        return redirect(route('modificadors.index'));
    }
}
