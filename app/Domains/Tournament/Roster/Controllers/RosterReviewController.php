<?php

namespace App\Domains\Tournament\Roster\Controllers;

use App\Domains\Tournament\Competition\Enums\CompetitionPhaseEnum;
use App\Domains\Tournament\Competition\Models\TournamentCompetition;
use App\Domains\Tournament\Models\Tournament;
use App\Domains\Tournament\Roster\Enums\RosterStatusEnum;
use App\Domains\Tournament\Roster\Events\RosterApproved;
use App\Domains\Tournament\Roster\Models\Roster;
use App\Domains\Tournament\Roster\Models\RosterPlayer;
use App\Domains\Tournament\Roster\Resources\RosterListResource;
use App\Domains\Tournament\Roster\Resources\RosterOfficialResource;
use App\Domains\Tournament\Roster\Resources\RosterPlayerResource;
use App\Domains\Tournament\Roster\Services\RosterPlayerService;
use App\Http\Controllers\Controller;
use DB;

class RosterReviewController extends Controller
{

    public function __construct(protected RosterPlayerService $service)
    {
    }

    public function competitionRosters(Tournament $tournament, TournamentCompetition $competition)
    {
        return inertia(
            'tournament/competition/rosters/roster-list',
            ['rosters' => RosterListResource::collection($competition->rosters)]
        );
    }
    public function review(Roster $roster)
    {
        $roster->load(['organization.state', 'competition.tournament.category']);
        return inertia('tournament/competition/rosters/roster-review', [
            'roster' => $roster,
            'roster_players' => RosterPlayerResource::collection(
                $roster->players
            ),
            'roster_officials' => RosterOfficialResource::collection($roster->officials),

        ]);
    }

    public function approvePlayer(Roster $roster, RosterPlayer $rosterPlayer)
    {

        $this->service->approvePlayer($rosterPlayer);
        return back()->with([
            'success' => "Roster Player {$rosterPlayer->player->player_code} has been approved"
        ]);
    }
    public function approve(Roster $roster)
    {

        $competition = $roster->competition;

        // if($this->isAllPlayerVerified($roster))

        DB::transaction(function () use ($roster) {

            $roster->update([
                'status' => RosterStatusEnum::APPROVED->value
            ]);

            event(new RosterApproved($roster));
            // RosterApproved::dispatch($roster);
        });



        // if ($competition->submittedRosters()->count() === $competition->approvedRosters()->count()) {
        //     $competition->phase = CompetitionPhaseEnum::VERIFICATION;
        //     $competition->save();
        // }

        return redirect()->route('tournaments.show', $roster->competition->tournament)->with([
            'success' => "Roster {$roster->name} has been approved"
        ]);
    }

    public function disapprove(Roster $roster)
    {
        $roster->update([
            'status' => RosterStatusEnum::DRAFT->value
        ]);

        return redirect()->route('rosters.index')->with([
            'success' => "Roster {$roster->name} has been rejected"
        ]);
    }

    protected function isAllPlayerVerified($roster)
    {
        $unverifiedPlayers = $roster->players
            ->where('is_approved', false);

        if ($unverifiedPlayers->isNotEmpty()) {
            return back()->with([
                'error' => 'All players in the roster must be approved before the roster can be approved.',
            ]);
        }
        return true;
    }
}
