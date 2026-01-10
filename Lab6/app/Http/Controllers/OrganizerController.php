<?php
//
//namespace App\Http\Controllers;
//
//use App\Http\Requests\Organizer\OrganizerStoreRequest;
//use App\Http\Requests\Organizer\OrganizerUpdateRequest;
//use App\Models\Organizer;
//use Illuminate\Http\Request;
//
//class OrganizerController extends Controller
//{
//    /**
//     * Display a listing of the resource.
//     */
//    public function index(Request $request)
//    {
//        //
//        $organizers = Organizer::paginate(10);
//
//        return view('organizers.index', compact('organizers'));
//    }
//
//    /**
//     * Show the form for creating a new resource.
//     */
//    public function create()
//    {
//        //
//        return view('organizers/create');
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     */
//    public function store(OrganizerStoreRequest $request)
//    {
//        //
//        Organizer::create($request->validated());
//
//        return redirect()->route('organizers.index')->with('success', 'organizer created successfully');
//
//    }
//
//    /**
//     * Display the specified resource.
//     */
//    public function show(Organizer $organizer)
//    {
//        //
//        $events = $organizer->events;
//
//        return view('organizers.show', compact('organizer', 'events'));
//    }
//
//    /**
//     * Show the form for editing the specified resource.
//     */
//    public function edit(Organizer $organizer)
//    {
//        //
//        return view('organizers.edit', compact('organizer'));
//
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(OrganizerUpdateRequest $request, Organizer $organizer)
//    {
//        //
//        $organizer->update($request->validated());
//
//        return redirect()->route('organizers.index')->with('success', 'organizer updated successfully');
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(Organizer $organizer)
//    {
//        //
//        $organizer->delete();
//
//        return redirect()->route('organizers.index')->with('success', 'organizer deleted successfully');
//
//    }
//}


namespace App\Http\Controllers;

use App\Http\Requests\Organizer\OrganizerStoreRequest;
use App\Http\Requests\Organizer\OrganizerUpdateRequest;
use App\Models\Organizer;
use App\Repositories\Organizer\OrganizerRepositoryInterface;
use Illuminate\Http\Request;

class OrganizerController extends Controller
{
    protected OrganizerRepositoryInterface $organizerRepository;

    public function __construct(OrganizerRepositoryInterface $organizerRepository)
    {
        $this->organizerRepository = $organizerRepository;
    }

    /**
     * Display a listing of the organizers.
     */
    public function index(Request $request)
    {
        $organizers = $this->organizerRepository->all();

        return view('organizers.index', compact('organizers'));
    }

    /**
     * Show the form for creating a new organizer.
     */
    public function create()
    {
        return view('organizers.create');
    }

    /**
     * Store a newly created organizer.
     */
    public function store(OrganizerStoreRequest $request)
    {
        $this->organizerRepository->create($request->validated());

        return redirect()
            ->route('organizers.index')
            ->with('success', 'Organizer created successfully.');
    }

    /**
     * Display the specified organizer.
     */
    public function show($id)
    {
        $organizer = $this->organizerRepository->find($id);
        $events = $organizer->events;

        return view('organizers.show', compact('organizer', 'events'));
    }

    /**
     * Show the form for editing the specified organizer.
     */
    public function edit($id)
    {
        $organizer = $this->organizerRepository->find($id);

        return view('organizers.edit', compact('organizer'));
    }

    /**
     * Update the specified organizer.
     */
    public function update(OrganizerUpdateRequest $request, $id)
    {
        $organizer = $this->organizerRepository->find($id);

        $this->organizerRepository->update($organizer, $request->validated());

        return redirect()
            ->route('organizers.index')
            ->with('success', 'Organizer updated successfully.');
    }

    /**
     * Remove the specified organizer.
     */
    public function destroy($id)
    {
        $organizer = $this->organizerRepository->find($id);

        $this->organizerRepository->delete($organizer);

        return redirect()
            ->route('organizers.index')
            ->with('success', 'Organizer deleted successfully.');
    }
}

