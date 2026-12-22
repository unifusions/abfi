<?php 
namespace  App\Domains\Tournament\Competition\Accreditation\Listeners;
 
use App\Domains\Tournament\Competition\Accreditation\Services\AccreditationService;
use App\Domains\Tournament\Roster\Events\RosterApproved;
 
class GenerateRosterIdCards
{
    public function __construct(
        protected AccreditationService $accreditationService
    ) {}

    public function handle(RosterApproved $event): void
    {
        $roster = $event->roster;
        $org = $roster->organization;
        $users = $org->users;
        
        $this->accreditationService->issueForRoster(
            $roster
        );
    }
}

 