<!-- Requires Bootstrap 5 CSS on the host page. Paste this entire snippet inside <body>. -->
<style>
  .pb-booking { --pb-navy:#05234b; --pb-blue:#0869ff; --pb-lime:#d2ff20; color:#202b3d; background:#edf4f9;}
  .pb-booking * { box-sizing:border-box; }
  .pb-booking .pb-hero { position:relative; overflow:hidden; background:var(--pb-navy); color:#fff; }
  .pb-booking .pb-hero::after { content:""; position:absolute; width:340px; height:180px; right:-80px; top:25px; transform:skew(-30deg); border:3px solid #3470a5; background:linear-gradient(90deg,transparent 49.5%,#3470a5 49.5%,#3470a5 50.5%,transparent 50.5%),linear-gradient(transparent 49%,#3470a5 49%,#3470a5 51%,transparent 51%); opacity:.45; pointer-events:none; }
  .pb-booking .pb-hero-content { position:relative; z-index:1; }
  .pb-booking .pb-eyebrow { font-size:1.05rem; font-weight:500; }
  .pb-booking .pb-eyebrow::before { content:""; display:inline-block; width:8px; height:22px; margin-right:14px; background:var(--pb-lime); transform:skew(-30deg); vertical-align:middle; }
  .pb-booking h2,.pb-booking h3 {  font-weight:500; text-transform:uppercase; letter-spacing:.025em; }
  .pb-booking h2 { max-width:1100px; font-size:clamp(2rem,3.7vw,3.6rem); line-height:1.12; }
  .pb-booking .pb-rule { width:76px; height:5px; background:var(--pb-lime); margin:18px 0; }
  .pb-booking .pb-intro { max-width:1100px; font-size:1.05rem; line-height:1.65; }
  .pb-booking .pb-card { position:relative; overflow:hidden; background:#fff; border:1px solid #b6c7da; border-radius:14px; box-shadow:0 8px 24px rgb(5 35 75 / 5%); }
  .pb-booking .pb-step::after { content:""; position:absolute; width:40px; height:34px; top:0; right:0; background:var(--pb-blue); transform:skew(-38deg) translateX(10px); }
  .pb-booking .pb-number { display:inline-flex; align-items:center; justify-content:center; width:66px; height:42px; background:var(--pb-lime); transform:skew(-28deg); margin:0 0 18px 7px; }
  .pb-booking .pb-number span { transform:skew(28deg); color:var(--pb-navy); }
  .pb-booking .pb-step h3 { font-size:1.5rem; color:var(--pb-navy); line-height:1.2; }
  .pb-booking p { line-height:1.6; }
  .pb-booking .pb-action { align-self:flex-start; display:inline-block; color:var(--pb-navy); border:2px solid var(--pb-blue); border-radius:0; padding:8px 18px; font-weight:700; text-decoration:none; transition:background .15s,color .15s; }
  .pb-booking .pb-action:hover { background:var(--pb-blue); color:#fff; }
  .pb-booking .pb-action:focus-visible { outline:3px solid var(--pb-navy); outline-offset:4px; }
  .pb-booking .pb-panel-heading { position:relative; overflow:hidden; padding:14px 26px; background:var(--pb-navy); color:#fff; }
  .pb-booking .pb-panel-heading::after { content:""; position:absolute; top:0; right:28px; width:14px; height:100%; transform:skew(-32deg); background:var(--pb-lime); box-shadow:-22px 0 0 var(--pb-blue); }
  .pb-booking .pb-panel-heading h3 { position:relative; z-index:1; margin:0; padding-right:50px; font-size:1.65rem; }
  .pb-booking .pb-checks { padding:0; margin:0; list-style:none; }
  .pb-booking .pb-checks li { position:relative; padding-left:39px; line-height:1.6; margin-bottom:18px; }
  .pb-booking .pb-checks li:last-child { margin-bottom:0; }
  .pb-booking .pb-checks li::before { content:"✓"; position:absolute; left:0; top:2px; display:flex; align-items:center; justify-content:center; width:24px; height:24px; border-radius:50%; background:var(--pb-blue); color:#fff; font-size:15px; font-weight:500; }
  @media(max-width:575.98px) { .pb-booking .pb-hero::after { opacity:.15; } .pb-booking .pb-panel-heading { padding:16px 20px; } }
</style>

<section class="pb-booking" aria-labelledby="pb-booking-title">
  <div class="pb-hero py-4 py-lg-5">
    <div class="container pb-hero-content">
      <div class="pb-eyebrow mb-3">Plan your next game</div>
      <h2 id="pb-booking-title" class="mb-0 text-white">BOOK A PICKLEBALL COURT OR JOIN OPEN PLAY</h2>
      <div class="pb-rule" aria-hidden="true"></div>
      <p class="pb-intro mb-0 text-white">Find nearby Pickleball Sites, compare their available Courts, and reserve a schedule that works for you.<br>You can rent a Court for your own group or register individually for an Open Play session hosted by a local Site.</p>
    </div>
  </div>

  <div class="container py-4 py-lg-5">
    <div class="row g-4">
      <div class="col-12 col-lg-4">
        <div class="pb-card pb-step h-100 p-4 d-flex flex-column">
          <div class="pb-number" aria-hidden="true"><span>1</span></div>
          <h3 class="mb-3">FIND THE RIGHT COURT</h3>
          <p class="mb-4">Search by location, date, and time to discover Courts that fit your plans. Each listing provides Site details, Court information, amenities, operating hours, pricing, and available schedules so you can compare before booking.</p>
          <!-- Replace this href with your Browse Courts page URL. -->
          <a href="{{ route('frontend.rooms') }}">{{ __('Browse Courts') }} <i class="far fa-long-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="pb-card pb-step h-100 p-4 d-flex flex-column">
          <div class="pb-number" aria-hidden="true"><span>2</span></div>
          <h3 class="mb-3">CHOOSE AN AVAILABLE SCHEDULE</h3>
          <p class="mb-4">Select a vacant time directly from the Court availability schedule. Your chosen Court, date, start time, duration, and calculated rental amount are carried into checkout and checked again before the reservation is finalized.</p>
          <!-- Replace this href with your Pickleball Sites page URL. -->
          <a href="{{ route('frontend.hotels') }}">{{ __('Explore Pickleball Sites') }} <i class="far fa-long-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="pb-card pb-step h-100 p-4 d-flex flex-column">
          <div class="pb-number" aria-hidden="true"><span>3</span></div>
          <h3 class="mb-3">CONFIRM WITH CONFIDENCE</h3>
          <p class="mb-4">Review the total and follow the payment instructions supplied by the Site. When paying through an available e-wallet, verify the recipient details and keep your transaction reference so the Site can identify and confirm your payment.</p>
          <!-- Replace this href with your Booking FAQs page URL. -->
          <a href="{{ route('faq') }}">{{ __('Read Booking FAQs') }} <i class="far fa-long-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-2">
      <div class="col-12 col-lg-7">
        <div class="pb-card h-100">
          <div class="pb-panel-heading text-white"><h3 class="text-white">NEW TO OPEN PLAY?</h3></div>
          <div class="p-4">
            <p>Open Play lets you join a scheduled group session without organizing a complete group or renting the whole Court. The hosting Site publishes the session time, category, price per player, and maximum number of participants. You register the players included in your booking, and the remaining capacity is checked again when checkout is completed.</p>
            <p class="mb-0">Some sessions may organize games by skill level or use a player-rotation format so participants can meet different partners and opponents. Read the session description before registering, enter accurate player information, and arrive early enough to check in with the organizer.</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="pb-card h-100">
          <div class="pb-panel-heading text-white"><h3 class="text-white">BEFORE YOU GO</h3></div>
          <div class="p-4">
            <ul class="pb-checks">
              <li>Confirm the Site address, Court number, and start time.</li>
              <li>Review equipment, footwear, and venue-specific rules.</li>
              <li>Keep your booking number and payment reference available.</li>
              <li>Contact the Site promptly if your plans change.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
