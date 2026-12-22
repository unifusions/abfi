<?php

namespace App\Domains\Tournament\Controllers;

use App\Domains\Compliance\Models\Category;
use App\Domains\Compliance\Models\CodeSequence;
use App\Domains\Compliance\Models\State;
use App\Domains\Organization\Models\Organization;
use App\Domains\Shared\Resources\SelectCategoryResource;
use App\Domains\Shared\Resources\SelectStateResource;
use App\Domains\Tournament\Competition\Engine\Fixture\Enums\FixtureStageEnum;
use App\Domains\Tournament\Competition\Engine\Fixture\Enums\FixtureStatusEnum;
use App\Domains\Tournament\Competition\Services\CompetitionResultService;
use App\Domains\Tournament\Enums\TournamentStatus;
use App\Domains\Tournament\Enums\TournamentTypeEnum;
use App\Domains\Tournament\Models\Tournament;
use App\Domains\Tournament\Requests\StoreTournamentRequest;
use App\Domains\Tournament\Requests\UpdateTournamentRequest;
use App\Domains\Tournament\Resources\ActiveTournamentResource;
use App\Domains\Tournament\Resources\TournamentListResource;
use App\Domains\Tournament\Resources\TournamentRosterResource;
use App\Domains\Tournament\Roster\Enums\RosterStatusEnum;
use App\Domains\Tournament\Roster\Models\Roster;
use App\Domains\Tournament\Roster\Resources\RosterListResource;
use App\Domains\Tournament\Services\TournamentService;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Domains\Venue\Models\Venue;
use Number;


class TournamentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected TournamentService $service
    ) {}

    public function index()
    {

        $activeNow = Tournament::where('status', TournamentStatus::PUBLISHED)->count();

        $registrationOpen = Tournament::where('registration_open_at', '>=', Carbon::now())->where('registration_close_at', '<=', Carbon::now())->get()->count();
        $activeTournament = Tournament::latest()->first();
        $totalTeams = Roster::where('status', RosterStatusEnum::APPROVED)->count();
        $activeTournament = $activeTournament ? new ActiveTournamentResource($activeTournament) : [];
        $completedMTD = Tournament::where('status', TournamentStatus::ARCHIVED)->orWhere('status', TournamentStatus::COMPLETED)

            ->count();


        return inertia('tournament/tournament-index', [

            'tournaments' => TournamentListResource::collection(Tournament::latest()->paginate(15)),
            'activeTournament' => $activeTournament,
            'activeNow' => $activeNow,
            'registrationOpen' => $registrationOpen,
            'totalTeams' => $totalTeams,
            'completedMTD' => $completedMTD,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        $year = now()->year;
        $sequenceNames = collect(TournamentTypeEnum::cases())
            ->mapWithKeys(fn(TournamentTypeEnum $type) => [
                $type->value => $type->value,
            ]);

           
        $sequences = CodeSequence::whereIn('name', $sequenceNames->keys())
            ->pluck('last_number', 'name');


        $existingTournaments = Tournament::query()
            ->whereIn('tournament_type', $sequenceNames->values())
            ->whereYear('starts_at', $year)
            ->pluck('id', 'tournament_type');

        $tournaments = collect(TournamentTypeEnum::cases())
            ->mapWithKeys(function (TournamentTypeEnum $type) use ($sequences, $existingTournaments) {
                $lastNumber = $sequences->get($type->value, 0);
                $exists = $existingTournaments->has($type->value);
                $nameNumber = Number::ordinal($lastNumber) . " " . $type->name();
                 
                return [
                    $type->value => [
                        'type' => $type->value,
                        'label' => $type->label(),
                        'code' => $type->codeLabel(),
                        'last_number' => $lastNumber,
                        'next_number' => $lastNumber + 1,
                        'available' => !$exists,
                        'tournament' => Tournament::find($existingTournaments->get($type->value)),
                        'name' => $nameNumber,
                        'competitions' => $type->competitions(),
                    ],
                ];
            });



        return inertia('tournament/tournament-create', [
            'types' => $tournaments,
            'categories' => SelectCategoryResource::collection(Category::orderBy('created_at', 'asc')->get()),
            'states' => SelectStateResource::collection(State::all()),
            'venues' => Venue::all(),
            'organizations' => Organization::with('state')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTournamentRequest $request)
    {




        $data = $request->validated();
        if ($data['action'] === 'publish') {

            $tournament = $this->service->createAndPublish($data);
            return redirect()
                ->route('tournaments.show', $tournament)
                ->with('success', 'Tournament published successfully.');
        } else {

            $tournament = $this->service->create($data);
            return redirect()
                ->back()
                ->with('success', 'Tournament created successfully and yet to be published.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tournament $tournament)
    {
        $tournament->load('venue');
        
     
        return inertia(
            'tournament/tournament-show',
            [
                'tournament' => $tournament,
                'competitions' => $tournament->competitions()->get()->map(function ($c) use ($tournament) {
                    $previousCompetition = collect();
                    if($tournament->tournament_type !== 'others' ){
                        $previousTournament = Tournament::query()
                        ->where('tournament_type', $tournament->tournament_type)
                        ->whereYear('starts_at', '<',  $tournament->starts_at)
                        ->orderByDesc('starts_at')
                        ->first();
                        $previousCompetition = $previousTournament?->competitions()
                        // ->where('category_id', $c->category_id)
                        ->where('competition_type', $c->competition_type)->with('rosters.organization.state')
                        ->first();
                        
                    }
                
                    return
                        array_merge(
                            $c->toArray(),
                            [
                                'can' => [
                                    'progress' => auth()->user()->can('progress', $c),
                                ],
                                'rosters' => RosterListResource::collection($c->rosters()->orderByDesc('submitted_at')->get()),
                                'standings' => $c->standings()->with('roster')->get(),
                                'results' => app(CompetitionResultService::class)->results($c),
                                'winner' => $c->winnerRoster()->with('organization.state')->first(),
                                'runner' => $c->runnerRoster()->with('organization.state')->first(),
                                'third_place' => $c->thirdPlaceRoster()->with('organization.state')->first(),
                                'third_place2' => $c->thirdPlace2Roster()->with('organization.state')->first(),
                                'previousCompetition' => $previousCompetition
                               
                            ]
                        );
                }),

                'registered_rosters' => $tournament->rosters()->where('status', '!=', RosterStatusEnum::DRAFT)->count(),
                'rosters' => $tournament->submittedRoster()
                    ->with('competition')
                    ->orderBy('created_at', 'desc')
                    ->get()->groupBy('competition.competition_type')->map(function ($rosters) {
                        return RosterListResource::collection($rosters);
                    }),
                // ->with(['competition', 'organization.state'])->orderBy('created_at')->get()),
                'approvedRosters' => $tournament->rosters()
                    ->where('status', RosterStatusEnum::APPROVED)
                    ->with('competition')
                    ->orderBy('created_at')
                    ->get()
                    ->groupBy('competition.competition_type'),
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tournament $tournament)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTournamentRequest $request, Tournament $tournament)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tournament $tournament)
    {
        //
    }
}
