<?php
//namespace App\Http\Controllers;
//
//use App\Enums\EventTypeEnum;
//use App\Http\Requests\Event\EventStoreRequest;
//use App\Http\Requests\Event\EventUpdateRequest;
//use App\Models\Event;
//use App\Models\Organizer;
//use App\Repositories\Event\EventRepositoryInterface;
//use App\Repositories\Organizer\OrganizerRepository;
//use App\Repositories\Organizer\OrganizerRepositoryInterface;
//use Illuminate\Http\Request;
//use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
//
//class EventController extends Controller
//{
//
//    protected EventRepositoryInterface $eventRepository;
//    protected OrganizerRepositoryInterface $organizerRepository;
//
//    public function __construct(EventRepositoryInterface $eventRepository){
//        $this->eventRepository = $eventRepository;
//        $this->organizerRepository = new OrganizerRepository();
//    }
//
//    /**
//     * Display a listing of the resource.
//     */
//    public function index(Request $request)
//    {
//        //
//        // $events=Event::with('organizer')->paginate(10);
////        $events = Event::query()
////            ->when($request->has('search'),
////                fn ($query) => $query->where('name', 'like', '%'.$request->get('search').'%'))
////            ->latest()
////            ->paginate(10);
////
////        return view('events/index', compact('events'));
//        $search = request()->input('search');
//
//        $events = $this->eventRepository->search($search);
//
//        return view('events.index', compact('events', 'search'));
//
//    }
//
//    /**
//     * Show the form for creating a new resource.
//     */
//    public function create()
//    {
//        //
//       // $organizers = Organizer::all();
//        $organizers= $this->eventRepository->all();
//
//        $types = EventTypeEnum::cases();
//
//        return view('events.create', compact('organizers', 'types'));
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     */
//    public function store(EventStoreRequest $request)
//    {
//        //Event::create($request->validated());
//
//        $this->eventRepository->create($request->validated());
//
//
//        return redirect()->route('events.index')
//            ->with('success', 'Event created successfully');
//    }
//
//    /**
//     * Display the specified resource.
//     */
//    public function show($id)
//    {
//        //
//        //return view('events/show', compact('event'));
//        $event = $this->eventRepository->find($id);
//
//        return view('events.show', compact('event'));
//    }
//
//    /**
//     * Show the form for editing the specified resource.
//     */
//    public function edit($id)
//    {
//        //
//       // $organizers = Organizer::all();
//        $types = EventTypeEnum::cases();
//        $organizers = $this->organizerRepository->find($id);
//
//        return view('events/edit', compact('event', 'organizers', 'types'));
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(EventUpdateRequest $request, Event $event)
//    {
//        //
//        $event->update($request->validated());
//
//        return redirect()->route('events.index')->with('success', 'event updated successfully');
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy($id)
//    {
//        //
//        //$event->delete();
//
//
//        $event = $this->eventRepository->find($id);
//
//        $this->eventRepository->delete($event);
//        return redirect()->route('events.index')->with('success', 'event deleted successfully');
//    }
//    }
//}
//
//
//


namespace App\Http\Controllers;

use App\Enums\EventTypeEnum;
use App\Http\Requests\Event\EventStoreRequest;
use App\Http\Requests\Event\EventUpdateRequest;
use App\Repositories\Event\EventRepositoryInterface;
use App\Repositories\Organizer\OrganizerRepositoryInterface;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected EventRepositoryInterface $eventRepository;
    protected OrganizerRepositoryInterface $organizerRepository;

    public function __construct(
        EventRepositoryInterface $eventRepository,
        OrganizerRepositoryInterface $organizerRepository
    ) {
        $this->eventRepository = $eventRepository;
        $this->organizerRepository = $organizerRepository;
    }

    /**
     * Display a listing of events.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('type');
        $organizer = $request->input('organizer');

        $events = $this->eventRepository->filter($search, $type, $organizer);

        return view('events.index', compact('events', 'search', 'type', 'organizer'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $organizers = $this->organizerRepository->all();
        $types = EventTypeEnum::cases();

        return view('events.create', compact('organizers', 'types'));
    }

    /**
     * Store a newly created event.
     */
    public function store(EventStoreRequest $request)
    {
        $this->eventRepository->create($request->validated());

        return redirect()
            ->route('events.index')
            ->with('success', 'Event created successfully');
    }

    /**
     * Display a specific event.
     */
    public function show($id)
    {
        $event = $this->eventRepository->find($id);

        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing an event.
     */
    public function edit($id)
    {
        $event = $this->eventRepository->find($id);
        $organizers = $this->organizerRepository->all();
        $types = EventTypeEnum::cases();

        return view('events.edit', compact('event', 'organizers', 'types'));
    }

    /**
     * Update an existing event.
     */
    public function update(EventUpdateRequest $request, $id)
    {
        $this->eventRepository->update($id, $request->validated());

        return redirect()
            ->route('events.index')
            ->with('success', 'Event updated successfully');
    }

    /**
     * Delete an event.
     */
    public function destroy($id)
    {
        $event = $this->eventRepository->find($id);

        $this->eventRepository->delete($event);

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully');
    }
}
