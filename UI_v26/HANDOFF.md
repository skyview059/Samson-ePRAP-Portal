# Genius Class Education â€” AI project handoff

## Start here
You are taking over an existing website design and prototype project. Act as a product designer and software development consultant. Continue from the latest requirements below, not from older specifications where they conflict. The owner wants to review and test the website before approving a developer handover. Do not claim production functionality or testing that has not occurred.

## Product and branding
Genius Class Education is a subscription-based clinical practical examination preparation platform for healthcare professionals. Branding: **GENIUS CLASS EDUCATION**, green and white interface, tagline **Be a genius, study anywhere, everywhere, anytime**. Retain the original approved PNG flowchart and visual prototype layout, colours, icons, typography, numbering and presentation style. The owner explicitly rejected changing the format because it makes comparison difficult. Make targeted edits only; use the original images as visual references, not a newly invented design.

## Latest authoritative requirements
### 1. Select the Examination
After login/registration, select a practical examination: MRCGP SCA, MRCP (practical pathway; confirm exact exam naming with owner), PLAB Part 2, Adult Nursing NMC OSCE, Mental Health NMC OSCE, Midwifery NMC OSCE. **Remove all theoretical examinations and question-bank pathways** from current scope, including PSA, MSRA, PLAB Part 1, ORE Part 1 and CBT. Older files mentioning theory are superseded.

### 2. Choose How You Would Like to Study
Display five modes. Conditional configuration occurs here, before case organisation.

- **Lecture:** immediately choose Text, Audio or Video. No roles or timers. Text uses six structured boxes: relevant patient information and history; diagnosis; explanation and analysis of diagnosis; patient-friendly explanation; management; general learning points about the topic, not merely the case. Audio narrates the same presentation slides. Video shows an AI lecturer alongside synchronised slides. Use the same underlying clinical content across formats.
- **Case-Based Discussion:** entirely self-paced, no reading countdown, timers or roles. Show scenario and questions on history, diagnosis/explanation and management. Support typed answers, dictation and recorded voice answers. Show own answer and model answer after submission; allow review. Persist progress in production.
- **AI Role-Play:** select Candidate, Patient or Examiner; assign remaining roles appropriately to AI. Editable reading/practice/feedback durations, defaults 3/12/10 minutes. Sequential stages, automatic transitions and early finish. Telephone or video consultation options. Production needs actual AI conversation, speech, transcript and feedback appropriate to role. Do not reveal examiner-only content to candidates during assessment.
- **Human Role-Play:** same role and timing settings as AI role-play. Display the case and appropriate role-specific information for practice with a friend. Local practice is sufficient for current prototype; networked partner matching is not an approved requirement.
- **How To:** preset read-only clinical communication skills library, including ICE (ideas, concerns, expectations), signposting, summarising, empathy, safety-netting and explaining management. These open directly without case selection. Only **How to Explain the Diagnosis** routes to date/subject and case selection, then displays the patient-friendly explanation from shared case data. No timers or roles.

### 3. Choose the Way You Want to Study
For case-linked modes, show exactly two choices: **According to Exam Date** and **Subject Wise**. Do not use â€œCase Reviewâ€ or â€œSubject wise studyingâ€. Select a date or subject, then show a filtered list headed **Choose the Case**. Filter by examination as well as date/subject in production. Clicking a case opens it immediately in the selected mode, retaining configuration. No redundant Start Studying confirmation or repeated mode-selection menu is needed.

### 4. Open Selected Case
Display only the selected case in the selected study mode. Do not show all five modes again on this page. At the bottom right of the case page, display three navigation buttons:

| Button | Behaviour |
|---|---|
| Choose Another Case | Return to the filtered case list; retain exam, study mode, lecture format, role, timing settings, date/subject and grouping. Clear case-specific transient state for a new attempt. |
| Change Mode of Study | Return to step 2 for the same examination; show mode choices only after this action. Apply conditional configuration again as needed. |
| Back to Main Menu | Return to examination selection (step 1). |

Preset How To notes without a case do not require Choose Another Case. Maintain ordinary Back/Main Menu controls elsewhere. Avoid accidental loss of saved work in production; confirm behaviour with owner if necessary.

## Other existing interface elements
Retain sidebar Saved Notes, My Subscriptions, Book a Mock; top toolbar My Account and Log Out. Existing prototypes contain account/subscription/booking previews, not functioning backend services. Preserve these elements in the full website unless owner instructs otherwise.

## Visual deliverables and review workflow
Owner wants the following in the same approved visual style: (1) interactive website testable directly in AI chat where supported; (2) complete website flowchart PNG, with telephone, video, lecture/presentation icons and all conditional paths; (3) step-by-step visual website prototype PNG; (4) editable standalone HTML/CSS/JS for developers; (5) downloadable developer package. Display visuals inline before download when possible. If the receiving AI cannot render interactive artifacts, provide a runnable HTML preview and explain limitation. Do not substitute an unrelated infographic. Owner approved the original visual format, not necessarily every subsequent implementation. Latest revisions were delivered but final owner acceptance and full browser verification are not established.

## Sample content used in prototypes
Illustrative cases: depression following bereavement (Sarah Mitchell, 42, husband died four months ago, six weeks of symptoms); menopause (Helen Carter, 51); type 2 diabetes (David Wilson, 55); hypertension (Michael Brown, 58); asthma (Emma Taylor, 29). The latest in-chat navigation preview also included anxiety consultation. Example subjects: Mental Health, Women's Health, Endocrinology, Cardiovascular, Respiratory. Example dates Julyâ€“November 2026 (latest simplified preview Septemberâ€“November). These are synthetic examples, not verified actual exam dates or official exam questions. Shared cases across exams are a prototype shortcut; production needs exam-specific content and clinical editorial approval.

## Existing artifacts to upload alongside this handoff
Latest archive: `Genius_Class_Revised.zip`, containing `01-website-flowchart.png`, `02-visual-prototype.png`, `index.html`, `REVISION.md`. Earlier original visual reference archive: `Genius_Class_Visual_and_HTML_Pack.zip`, containing original PNGs, earlier HTML, `DEVELOPER-SPEC.md` and `REVISION-V2.md`. Earlier developer packs also exist, but latest requirements here take precedence. The original images are useful for visual comparison. This Markdown file does not embed the binaries; upload the archives separately to the receiving AI. Do not assume ChatGPT sandbox links will work in another service.

## Development status and limitations
Several in-chat interactive prototypes were created, including a more extensive V3 and a simplified latest navigation preview. The latest preview demonstrates direct case opening and the three footer actions, with sample data, placeholder teaching content, non-running timer display and media previews. Earlier fuller prototypes included scripted replies, browser speech synthesis/dictation, local timers, notes and answer review. Exported HTML was derived from the earlier V2 rather than an exact export of V3. The latest PNGs were reported as direct edits of the original mockups. JavaScript syntax validation was reported; full browser, accessibility, clinical and security testing remain outstanding. No real AI service, live video avatar, authentication, persistent database, payments, subscription enforcement or booking backend has been established. Verify actual uploaded files and test rather than relying on prior claims.

## Proposed production development (not yet owner-approved architecture)
Responsive frontend (e.g. React/Next.js), API backend, PostgreSQL, private media storage, background transcription/feedback jobs, realtime voice gateway, hosted payments, email, admin CMS and audit logs. Keep provider secrets server-side. Use versioned case content, exam/date/subject associations, teaching sections, role-specific briefs, patient personas, questions/model answers, rubrics, attempts, timers, transcripts, feedback, notes, subscriptions and mock bookings. Admin should manage and publish content without code changes. Protect hidden patient/examiner data and enforce entitlements server-side. Use synthetic patient data, clinician review, UK GDPR assessment, appropriate recording consent and retention, secure storage, accessibility (target WCAG 2.2 AA), captions/transcripts and text fallback. Distinguish simulated feedback from official exam grading. Real video requires a suitable licensed avatar service. Prevent double bookings and duplicate payment processing. These are proposals, not fixed technology choices or commercial commitments.

## Acceptance checks for next iteration
- No theoretical exams or theory bank anywhere in current scope.
- Exam selection precedes mode selection; conditional settings precede case browsing.
- Lecture format selector works; all six content sections are present; no timers/roles.
- CBD is untimed and self-paced; answer submission and review work.
- Only role-play has role selection and editable 3/12/10 defaults; test stage transitions.
- How To preset notes bypass case selection; diagnosis explanation alone uses case data.
- Date/subject filters show available cases; clicking a case opens directly.
- Footer navigation appears bottom right, with the three exact actions; another case retains filters and settings; changing mode returns to step 2; main menu returns to step 1.
- No repeated mode menu inside an opened case. Preserve original visual design and numbering.
- Test desktop/mobile, keyboard access, microphone permission denial and state retention; clearly label simulated functionality.

## Open decisions
Confirm exact MRCP practical exam label, launch exam catalogue and case volume, final branding assets, exam-specific timing/rubrics, pricing, subscription and mock booking rules, AI voice/video providers, recording retention, hosting region, budget and launch date. Do not invent answers. Ask only when needed; otherwise continue from the existing prototype.

## Conversation history in brief
The owner first developed a medical/nursing exam website prototype, then corrected navigation so examination comes first, followed by mode, conditional settings, date/subject and case. They requested an in-chat testable website and a developer package. They requested a PNG overview; an unrelated inventory infographic was mistakenly generated and rejected. A proper original flowchart and four-stage visual prototype were subsequently supplied with HTML and specs. The owner liked the original flowchart format but corrected the final case navigation and removed all theoretical examinations. They explicitly rejected redesigned flowchart formats and asked to keep the original style. The latest response supplied a revised in-chat navigation preview and revised PNG/HTML archive. The current request is to transfer the project context to another AI service, not to introduce further design changes.

## Suggested first instruction to the receiving AI
Read this handoff and inspect the attached latest ZIP and original visual reference ZIP. Treat the latest requirements as authoritative. Continue from the existing design, preserving the approved visual format. Verify the latest implementation against the acceptance checks, identify discrepancies, and let me test the corrected interactive website before preparing final developer deliverables. Do not redesign or add features without my approval.