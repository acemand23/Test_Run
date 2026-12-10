# "This Week at ATX Beach" — feed options

> Placeholder page live at `atxbeach_v5/thisweek.html` with hand-authored sample
> content. This doc captures the real-feed options so we can pick one later
> without re-inventing the thinking.

---

## What we want to show

- **The week ahead, Mon–Sun** — open play times, clinics, league nights,
  juniors camps, tournaments, DJ nights, happy hours.
- **One headliner** per week (e.g. "Saturday Doubles + DJ").
- **A way for members to subscribe** (weekly email / calendar subscribe).
- **Auto-refresh every Monday** without someone hand-editing HTML.
- **One source of truth** so the website, the WP site, Mailchimp, and Instagram
  pull from the same place.

---

## Options (ranked: easiest to hardest)

### A. Google Calendar (public, embedded or API-pulled) ⭐ recommended first pass
- **Who edits it:** Anyone on the team, in a UI they already know.
- **How we show it:** Either (1) a simple `<iframe>` embed of the calendar in
  week view, or (2) pull events via the Google Calendar API / public ICS and
  render them in our own flyer layout (what the placeholder already looks like).
- **Pros:** Zero-friction editing, free, instantly available, syncs to phones,
  can be "subscribed" by members.
- **Cons:** Default embed looks like a Google Calendar (not on-brand); custom
  rendering needs an API key or a server-side fetch of the ICS.
- **Effort:** Hours, not days.

### B. Weekly JSON file in the repo
- **Who edits it:** Whoever edits the website (us, for now).
- **How we show it:** A `thisweek.json` sits next to `thisweek.html`; the page
  loads it on open and renders the week.
- **Pros:** Zero infra, version-controlled, easy to preview a future week in a
  branch before it goes live, exact-on-brand.
- **Cons:** Requires a dev (or taught non-dev) to edit each week. No subscribe.
- **Effort:** ~1 hour to wire.

### C. Instagram feed (@atxbeach)
- **Who edits it:** Already being edited — ATX Beach posts there anyway.
- **How we show it:** Embed the latest 6–8 posts, or pull via Instagram Basic
  Display API and render as cards.
- **Pros:** Free content you're already making, visual, fresh.
- **Cons:** Not structured (no start/end times), captions aren't a calendar,
  Instagram embeds carry their own styling and can be laggy.
- **Effort:** Minutes for a plain embed; days to turn posts into a tidy calendar.

### D. Mailchimp campaign archive
- **Who edits it:** The person sending the weekly email.
- **How we show it:** Embed the latest campaign, or pull via the Mailchimp API.
- **Pros:** The weekly flyer *already exists* as the email — put it on the site
  automatically.
- **Cons:** Email layouts rarely look good when transplanted to a website; API
  needs a key.
- **Effort:** 1–2 hours.

### E. WordPress custom post type ("Weekly Flyer" or "Event")
- **Who edits it:** Anyone with WP admin access.
- **How we show it:** Fetch via the WP REST API (`/wp-json/wp/v2/events`) and
  render in our layout; the real atxbeach.com WP install is the source.
- **Pros:** On the same system LJ already uses, works for the live site too,
  can carry rich fields (title, time, link, photo, division, cost).
- **Cons:** Needs a WP dev to set up the custom post type + fields (ACF or
  similar). More up-front work.
- **Effort:** A day of WP work + ~2 hours on the beta to wire it up.

### F. Pull from booking systems' APIs (YourCourts / TeamUp / VolleyballLife)
- **Who edits it:** Nobody — reflects what's actually bookable / registered.
- **How we show it:** Hit each system's API, normalize to our card shape.
- **Pros:** Zero manual work, always correct, reflects real bookings.
- **Cons:** 3 different APIs (if they expose public read endpoints at all —
  many don't), auth & rate-limit headaches, doesn't cover social / DJ nights.
- **Effort:** Significant integration work, best as a later phase.

---

## Recommendation

**Start with A (Google Calendar) for speed**, and plan to migrate to E
(WordPress custom post type) once the live WP site is the source of truth.

Why: A gets us a real feed this week with zero dev lift; E is the
long-term "one source" answer and feeds everything (website, emails, event
pages). B (weekly JSON) is a fine tide-us-over if WP is still mid-rebuild.

C, D, F are complements — Instagram embed as *social proof*, Mailchimp
archive as *subscribe funnel*, booking-system pulls as *real-time price
and availability* on individual pages. Not substitutes for the feed itself.

---

## Open questions for later

- Who owns "the weekly flyer" content long-term? (Us? Jayden? LJ?)
- Does the weekly email already exist in Mailchimp? If yes, is it worth
  reverse-engineering so the email and the web page share one source?
- Do we want a public ICS so members can "add to Google Calendar"?
- Are weekly repeating things ("Open Play Mon 7–9") separate from one-off
  headliners ("Fit Fest 5K")? If yes, we probably need two lists.
