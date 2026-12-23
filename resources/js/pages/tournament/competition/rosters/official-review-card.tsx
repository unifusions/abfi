export default function OfficialReviewCard({official}) {
    return (
        <div
        className="bg-surface-container-lowest p-4   border border-outline-variant/60 shadow-sm flex items-start gap-3">
        <img className="w-16 h-20 object-cover  border-2 border-primary bg-surface-container"
          data-alt="Headshot of veteran Indian baseball Head Coach in athletic navy team tracksuit, confident senior expression, high clarity lighting, neutral federation background."
          src={official?.profile_photo}/>
        <div className="min-w-0 flex-1">
          <span className="text-[10px] font-black uppercase tracking-wider text-secondary block">{official?.type}</span>
          <h4 className="font-headline font-bold text-sm text-primary truncate">{official?.name}</h4>
          <p className="text-[10px] text-on-surface-variant mt-0.5">Reg : <span
              className="font-mono font-bold text-primary">{official?.code} </span></p>
          {/* <p className="text-[10px] text-outline truncate">Phone: +91 98401 22910</p> */}
          {/* <div className="mt-2 text-[10px] text-emerald-700 font-bold flex items-center gap-1">
            <span className="material-symbols-outlined text-xs">verified</span> Certified Level A
          </div> */}
        
        </div>
      </div>
    )
}