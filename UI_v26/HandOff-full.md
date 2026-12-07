# Genius Class Education — Comprehensive Project Handoff

**Purpose:** Transfer the project context to another AI assistant or development team (Claude, Gemini, Codex, etc.) so work can continue without repeating the discovery and design discussions.

**Document status:** Consolidated handoff based on the conversation and available project notes.  
**Product:** Genius Class Education  
**Tagline:** *Be a genius, study anywhere, everywhere, anytime.*

---

## 1. Instructions to the next AI

You are continuing an existing product-design and prototype project. Read this document before proposing changes.

**Most important instruction: preserve the owner's approved design.**

- The owner explicitly approved an earlier flowchart and visual-prototype presentation style.
- Do not redesign the flowchart, change its visual language, switch to a different layout, or reformat the explanation just to make it look newer.
- Preserve the original approved colours, typography, numbering, spacing, icon style, page composition and step-by-step visual presentation.
- Make only the changes explicitly listed in this handoff.
- If the original PNGs or HTML are supplied, inspect them and use them as the source of truth for visual matching.
- Do not claim an interactive feature, backend integration, browser test or export is complete unless it has actually been implemented and verified.
- The owner wants to see and test the website prototype in the conversation before approving the final developer handover.
- Do not move on to a different deliverable or redesign without the owner's confirmation when confirmation is requested.

The latest requirements in this document supersede older prototype behaviour where they conflict.

## 2. Project background and purpose

Genius Class Education is a digital learning and practical clinical examination preparation platform for healthcare professionals and students. It is intended to help candidates prepare for clinical/practical examinations through structured lectures, case-based learning, simulated consultations, practice with another person, and concise clinical communication guidance.

The website should be responsive and usable on desktop, tablet and mobile. The current work is at the requirements, visual-design and prototype stage. It is not yet a verified production system.

### Brand identity

- Name: **GENIUS CLASS EDUCATION**
- Tagline: **Be a genius, study anywhere, everywhere, anytime**
- Approved visual direction: green-and-white education/healthcare interface.
- Keep the established logo/title/header treatment and visual style from the approved prototype.
- Avoid unnecessarily large headings or a new visual theme.
- The owner values consistency between the flowchart, visual prototype and interactive website.

## 3. Current examination scope — practical examinations only

The first student journey step is **Select the Examination**.

The current scope includes practical/clinical examinations only:

1. MRCGP SCA
2. MRCP — confirm the exact practical examination naming and format with the owner before finalising catalogue labels.
3. PLAB Part 2
4. Adult Nursing NMC OSCE
5. Mental Health NMC OSCE
6. Midwifery NMC OSCE

The list is a working catalogue and may be refined by the owner.

### Explicit removal

Do not include a theoretical examination section or theoretical question-bank route. Remove these from the current scope and from navigation, diagrams, prototypes and developer specifications:

- MSRA
- PSA
- PLAB Part 1
- ORE Part 1
- CBT
- Any separate “Theoretical Examinations” panel or theory question bank

This was a specific later correction from the owner and is authoritative.

## 4. Approved high-level student journey

Keep the approved four-stage structure and numbering.

### Step 1 — Select the Examination

After login/registration, the student selects one practical examination from the available catalogue.

### Step 2 — Choose How You Would Like to Study

Show these five study modes, using the approved visual style:

1. Lecture
2. Case-Based Discussion
3. AI Role-Play
4. Human Role-Play
5. How To

The mode is selected before the student chooses a subject, exam date or case.

Some modes require additional configuration at this stage. Configuration is conditional and must not be shown for modes that do not need it.

### Step 3 — Choose the Way You Want to Study

For case-linked activities, show exactly these two pathways:

- **According to Exam Date**
- **Subject Wise**

Do not call these “Case Review” or “Subject wise studying”.

If the student chooses **According to Exam Date**, show the available exam dates for the selected examination. Selecting a date shows the cases available for that date.

If the student chooses **Subject Wise**, show the subjects for the selected examination. Selecting a subject shows the cases available for that subject.

The case list must be filtered by the selected examination and the chosen date or subject.

### Step 4 — Choose the Case / Open Selected Case

The case list should have a clear heading such as **Choose the Case**. Show the cases matching the selected date or subject.

When the student clicks a case:

- Open the case directly in the study mode selected in Step 2.
- Retain the selected examination, study mode, lecture format (where relevant), role configuration and timing settings.
- Do not show the five study modes again.
- Do not add an unnecessary repeated “choose how to study” page or redundant confirmation page.
- Display only the selected learning activity and its relevant case content.

The owner specifically corrected the earlier flow: first show the list of cases, then open the selected case. The opened case page must provide the navigation actions described below.

## 5. Required case-page navigation — important correction

On the opened case/learning page, place these three navigation actions at the **bottom right-hand side**:

1. **Choose Another Case**
   - Return to the case list for the current date or subject.
   - Preserve the selected examination, study mode, role assignments, timings, and date/subject filters.
   - Do not send the student back to the study-mode selector.
   - Allow the student to choose a different case.

2. **Change Mode of Study**
   - Return to Step 2, the study-mode selection page.
   - Keep the selected examination.
   - The student can choose a different mode.
   - Show only the relevant configuration for the newly selected mode.

3. **Back to Main Menu**
   - Return to Step 1, the examination selection page.

Do not display a repeated list of Lecture, Case-Based Discussion, AI Role-Play, Human Role-Play and How To on the case page. The student should see those options again only after clicking **Change Mode of Study**.

Keep these three controls in the same order, wording and bottom-right placement across case-linked activities. For a How To preset note that does not use a case, **Choose Another Case** is not applicable.

## 6. Study mode requirements

### 6.1 Lecture

After selecting **Lecture** in Step 2, immediately ask the student to choose the presentation format:

- Text
- Audio
- Video

Lecture does not need role assignment or practice/feedback timers.

All three formats should use the same structured clinical teaching content.

#### Required lecture content sections

Present the content in distinct, clearly labelled boxes or sections:

1. **Relevant Patient Information and History** — the case background, presenting complaint and relevant clinical history.
2. **Diagnosis** — the likely diagnosis and relevant differential diagnoses where appropriate.
3. **Explanation and Analysis of the Diagnosis** — clinical reasoning, evidence and why the diagnosis fits.
4. **Patient-Friendly Explanation** — how the candidate should explain the diagnosis to the patient in understandable language.
5. **Management** — appropriate assessment, treatment, shared decisions, follow-up and safety-netting.
6. **General Learning Points** — broader learning about the topic, not merely a repeat of the individual case. For example, general learning about depression for a depression case, or menopause for a menopause case.

#### Text format

- Show the six sections as readable content boxes.
- Support responsive reading and clear section hierarchy.

#### Audio format

- Narrate the same teaching content and follow the same logical sequence as the presentation.
- Include audio controls, progress and replay where supported.
- A text transcript should be available for accessibility and revision.

#### Video format

- Show an AI lecturer/presenter alongside a slide presentation.
- Slides should cover patient information and case notes, diagnosis, explanation/analysis, management and general learning points.
- The presenter should teach the same underlying content as the text and audio formats.
- This is a production integration requirement; a static prototype placeholder is not a functioning AI video teacher.

### 6.2 Case-Based Discussion

This mode is self-paced.

- No role assignment.
- No practice timer.
- No feedback timer.
- Do not force a timed reading stage. The student works at their own pace.
- Present the clinical scenario and questions in a clear sequence.

Core learning areas/questions:

1. History taking — what relevant history would you obtain?
2. Diagnosis and explanation — what is the likely diagnosis and how would you explain it?
3. Management — how would you assess and manage the patient?

Answer capabilities desired:

- Type an answer.
- Dictate an answer where browser/device support permits.
- Record a voice answer where microphone and recording support permits.
- Submit the answer.
- Review the student's submitted answer.
- Display a model answer or structured marking guidance.
- Move between questions and review completed answers.

The current prototype may use illustrative model answers. Production clinical answers and marking guidance need appropriate clinician/editorial review.

### 6.3 AI Role-Play

This mode simulates a clinical consultation with an AI patient or other assigned role.

It is one of only two modes that require role and timing configuration.

#### Role assignment

The role options are:

- Candidate
- Patient
- Examiner

The student selects/assigns the role arrangement. The system should allocate the other roles appropriately, including AI-controlled roles where required. The exact role-allocation rules and examiner behaviour should be confirmed during detailed product design.

#### Timing configuration

Show editable timing fields, with these initial defaults:

| Stage | Default |
|---|---:|
| Reading time | 3 minutes |
| Practice time | 12 minutes |
| Feedback time | 10 minutes |

The student must be able to type and change the values. These are defaults, not hard-coded values.

Expected consultation experience:

- Display the case notes and reading stage.
- Start the consultation after preparation.
- Provide the chosen consultation interface:
  - Telephone consultation
  - Video consultation
- Support the role selected by the student.
- Provide an end/finish action and manage stage transitions.
- Present feedback after the practice stage, according to the selected role and assessment design.

A prototype can demonstrate telephone/video layouts, but production requires a real AI conversation service, speech input/output, transcript handling and feedback engine. Do not represent a scripted demonstration as a live AI system.

### 6.4 Human Role-Play

This is for practising with a friend or another human participant.

It is the second mode that requires role and timing configuration.

- Use the same role options: Candidate, Patient, Examiner.
- Use the same editable default timings: Reading 3 minutes, Practice 12 minutes, Feedback 10 minutes.
- Display the case and the information appropriate to the assigned role.
- Make it easy for two or more people to use the case during practice.
- The owner said no extra AI-style functionality is needed here; the main purpose is to practise with a friend.

A local/shared-screen prototype is acceptable for demonstrating the case. Do not invent partner matching, video calling or other networking features as approved requirements. If those are proposed later, ask the owner first.

### 6.5 How To

This is a library of preset learning notes for clinical communication and consultation skills.

Examples include:

- How to explore ICE (Ideas, Concerns and Expectations).
- How to explain a diagnosis.
- How to signpost.
- How to summarise.
- How to demonstrate empathy.
- How to safety-net.
- How to explain management.
- Other useful consultation and communication techniques.

Most How To items open their preset notes directly. The student reads the prepared guidance. They do not need to choose a clinical case, assign roles or set timers.

#### Special exception: How to Explain the Diagnosis

This item is case-linked.

When selected:

1. Ask the student to choose the organisation route:
   - According to Exam Date, or
   - Subject Wise.
2. Show the relevant dates or subjects.
3. Show the matching cases.
4. Let the student choose a case.
5. Display the patient-friendly explanation of that selected case's diagnosis.

This explanation should be drawn from the shared case content so it remains consistent with the Lecture and Case-Based Discussion material.

## 7. Conditional configuration summary

This table is important for implementation.

| Study mode | Text/audio/video choice | Roles | Editable timers | Date/subject and case selection |
|---|---|---|---|---|
| Lecture | Yes — choose one | No | No | Yes |
| Case-Based Discussion | No | No | No | Yes |
| AI Role-Play | Telephone/video consultation choice | Yes | Yes | Yes |
| Human Role-Play | No AI media choice required | Yes | Yes | Yes |
| How To — preset skill | No | No | No | No |
| How To — Explain the Diagnosis | No | No | No | Yes |

For AI Role-Play, the telephone/video choice belongs to the consultation experience. It is not the Lecture Text/Audio/Video selector.

**No timers or roles for Lecture, Case-Based Discussion or How To.** The role/timing setup must only appear for AI Role-Play and Human Role-Play.

## 8. Flowchart and visual deliverables

The owner requested a complete visual explanation of the student journey, with suitable icons/images for:

- Telephone consultation.
- Video consultation.
- Lecture/presentation.
- Text, audio and video lecture formats.
- Role assignment and timers.
- Exam-date and subject selection.
- Case list and selected case.
- Final navigation actions.

Required deliverables:

1. **Complete website flowchart PNG** — all steps, branches, conditional settings and return paths.
2. **Step-by-step visual website prototype PNG** — the approved visual design, matching the flowchart.
3. **Interactive student journey prototype** — testable in the ChatGPT conversation where supported, or supplied as a runnable HTML preview.
4. **Standalone HTML version** — HTML, CSS and JavaScript that developers can inspect and use as a prototype/reference.
5. **Developer handover/specification** — functional requirements, page behaviour, data/content needs, conditional rules, acceptance criteria and known integrations.
6. **Downloadable package** — organised files with clear names and a README or handoff notes.

### Visual consistency instruction

The owner previously approved a particular flowchart and visual prototype style. They explicitly said that changing the presentation format makes comparison difficult. Therefore:

- Use the exact original PNGs as references when provided.
- Preserve their layout and visual language.
- Do not replace them with a new card-based flowchart, a different infographic, or a different numbering scheme.
- Correct only the requested content and navigation.
- Ensure the flowchart, visual prototype and HTML all describe the same journey.

## 9. Other website elements already present in the prototype

The earlier website prototype included:

- Header with Genius Class Education branding and tagline.
- My Account.
- Log Out.
- Saved Notes.
- My Subscriptions.
- Book a Mock.

Keep these elements in the broader website design unless the owner asks to remove or change them. The existence of these prototype screens does not mean the related account, subscription, booking or payment services have been implemented.

## 10. Sample clinical content used in prototypes

The prototypes used synthetic/example cases, including:

- Depression following bereavement — example patient Sarah Mitchell, age 42.
- Anxiety consultation.
- Menopause consultation.
- Newly diagnosed type 2 diabetes.
- Hypertension review.
- Poorly controlled asthma.

Example subject groupings included Mental Health, Women's Health, Endocrinology, Cardiovascular and Respiratory.

These are demonstration examples only. The names, ages, dates, scenarios and case availability are not official examination content or verified examination dates. Production content should be sourced, reviewed and approved by qualified clinical educators. Do not imply that sample cases are official or guaranteed to appear in an examination.

## 11. Prototype history and corrections

The following history explains why certain instructions are especially important.

1. An initial Genius Class Education prototype was created with practical and theoretical exam options, study modes, case scenarios and consultation practice.
2. The owner clarified the desired journey: examination selection first, study mode second, conditional roles/timings where applicable, then date/subject selection and case selection.
3. The owner expanded Lecture to include Text, Audio and Video formats and six structured teaching sections.
4. The owner clarified that only AI Role-Play and Human Role-Play need role and timing configuration. Lecture, Case-Based Discussion and How To do not.
5. The owner specified that How To should be a preset learning library, except How to Explain the Diagnosis, which must be linked to a selected case.
6. The owner asked for a complete flowchart, visual prototype, interactive website and HTML/developer package.
7. The owner corrected the final flow: show the case list first; when a case is chosen, open it directly in the selected mode.
8. The owner required three bottom-right navigation actions on the opened case: Choose Another Case, Change Mode of Study, Back to Main Menu. Do not repeat the study-mode menu on the opened case page.
9. The owner then removed all theoretical examinations. Practical examinations only are now in scope.
10. The owner explicitly asked that the original approved flowchart/visual presentation style remain unchanged. Make only the requested corrections.
11. A handoff summary was created for transfer to another AI. This document expands that summary into a more comprehensive specification.

## 12. Technical and developer notes

The owner is a developer with experience in PHP, MySQL, JavaScript, Laravel, CodeIgniter and Tauri. This is useful context when discussing implementation options, but no final production stack has been approved for this project in the conversation.

### Recommended implementation considerations (proposals, not approved decisions)

A production implementation should consider:

- Responsive web frontend.
- Secure backend/API and database.
- Admin content management for examinations, subjects, exam dates, cases and learning materials.
- Reusable case content shared across Lecture, Case-Based Discussion and How To diagnosis explanation.
- Separate role-specific case briefs and access controls for candidate, patient and examiner.
- Configurable timers stored per attempt/session.
- User progress, answers, voice recordings, transcripts and feedback where enabled.
- Media storage and delivery for audio/video.
- AI integration for role-play, speech and feedback.
- Authentication, subscriptions, payments and booking integrations if confirmed in scope.
- Logging, monitoring, backups and audit history.
- Accessibility, keyboard support, captions/transcripts and mobile usability.
- Privacy controls and explicit consent for audio/video recording.
- Clinical review and version control for medical/educational content.

The owner may choose Laravel/PHP or another stack. Do not treat any proposed framework, hosting, database or AI provider as a confirmed decision.

### Suggested content/data model areas

A developer may need entities/tables or equivalent domain models for:

- Examinations.
- Subjects.
- Exam dates/sessions.
- Cases/scenarios.
- Case-to-exam, case-to-subject and case-to-date relationships.
- Case history and patient information.
- Diagnosis and differential diagnosis.
- Clinical reasoning/explanation.
- Patient-friendly diagnosis explanation.
- Management and safety-netting.
- General topic learning points.
- Lecture text/audio/video assets.
- Case-based questions and model answers.
- How To skill notes.
- Patient personas and role-specific briefs.
- Role assignments.
- Timing configuration.
- Student attempts and progress.
- Written answers and voice submissions.
- Consultation transcripts and feedback.
- Saved notes.
- Subscription and mock-booking records, if those features are implemented.

These are design considerations, not a final database schema.

### Security and clinical safeguards

- Never expose examiner-only answers or confidential role briefs to the candidate before the appropriate stage.
- Protect patient/candidate data and audio/video recordings.
- Define recording consent, retention and deletion rules.
- Use synthetic patients in demonstrations.
- Have qualified clinicians review clinical content, model answers and feedback rubrics.
- Clearly distinguish practice feedback from official examination results.
- Keep AI/API secrets on the server side.
- Do not use real patient data in sample fixtures or prototypes.

## 13. Current status and known limitations

The conversation included several interactive prototypes and exported design artifacts. Their presence should not be confused with a complete production website.

Known limitations to verify in the supplied files:

- Some interactive previews used illustrative sample data rather than a complete examination/case database.
- Some AI patient interactions were scripted demonstrations, not a connected live AI service.
- Telephone/video layouts were prototype interfaces, not proof of working telephony or live video.
- Lecture audio/video may be represented by placeholders rather than final media.
- Account, subscription, booking and payment screens were not connected to production backends.
- A prior HTML export was described as derived from an earlier prototype version, so it may not exactly match the latest in-chat interactive prototype.
- A prior response reported JavaScript syntax validation for one exported HTML file; that does not establish complete browser, accessibility, functional, security or clinical testing.
- The latest revised PNGs were described as edits of the original visual mockups. Inspect the actual files before relying on that description.
- Final owner approval of the latest revised package has not been established.

The next AI/developer must inspect and test the actual supplied files and report discrepancies honestly.

## 14. Files to transfer with this handoff

The previous ChatGPT work referred to these artifacts:

### Latest revised package

`Genius_Class_Revised.zip`

Expected contents:

- `01-website-flowchart.png`
- `02-visual-prototype.png`
- `index.html`
- `REVISION.md`

### Earlier/original visual reference package

`Genius_Class_Visual_and_HTML_Pack.zip`

Expected to contain earlier/original PNG visual references, HTML, and developer notes such as:

- `DEVELOPER-SPEC.md`
- `REVISION-V2.md`

The exact contents should be checked. Upload both the latest revised package and the original visual reference package to the receiving AI, together with this `HandOff.md`.

**Important:** A Markdown file cannot carry the original PNG/HTML binaries by itself. Transfer the ZIP files separately. ChatGPT sandbox download links are not guaranteed to work in another AI service; download the files locally first and upload them there.

## 15. Acceptance checklist for the next prototype

Do not call the next iteration complete until these points are checked:

### Scope and sequence
- [ ] Only practical examinations are shown.
- [ ] No theoretical examination section or theory question bank remains.
- [ ] Step 1 is examination selection.
- [ ] Step 2 is the five study modes.
- [ ] Conditional configuration appears immediately after mode selection, only where relevant.
- [ ] Step 3 is According to Exam Date / Subject Wise for case-linked activities.
- [ ] Step 4 shows Choose the Case and opens the selected case directly.

### Mode-specific behaviour
- [ ] Lecture offers Text, Audio and Video.
- [ ] Lecture includes all six required content sections.
- [ ] Lecture has no roles or timers.
- [ ] Case-Based Discussion is self-paced and has no timers or roles.
- [ ] Case-Based Discussion supports answer submission and model-answer review.
- [ ] AI Role-Play supports role configuration and editable timing defaults.
- [ ] AI Role-Play offers telephone/video consultation interface.
- [ ] Human Role-Play supports roles, timings and role-specific case material.
- [ ] How To preset notes open directly without case selection.
- [ ] How to Explain the Diagnosis alone routes through date/subject and case selection.

### Final case navigation
- [ ] The opened case does not repeat the five study modes.
- [ ] Choose Another Case returns to the same filtered case list.
- [ ] Change Mode of Study returns to Step 2.
- [ ] Back to Main Menu returns to Step 1.
- [ ] The three buttons are at the bottom right and use the exact approved wording.

### Visual and technical quality
- [ ] Original approved visual design is preserved.
- [ ] Flowchart and website prototype match each other.
- [ ] HTML implements the same flow.
- [ ] Desktop and mobile layouts are checked.
- [ ] Browser microphone denial/unavailability has a graceful fallback.
- [ ] User selections and work are not unexpectedly lost during navigation.
- [ ] All simulated features are clearly identified as simulations.
- [ ] No unsupported claim of live AI/video/payment functionality is made.

## 16. Open questions — do not invent answers

The following need owner confirmation before final production scope is frozen:

1. Exact MRCP practical exam name/format to display.
2. Final list of examinations to launch with.
3. Number of cases per exam, subject and exam date.
4. Whether exam dates are manually managed by administrators or imported from an external source.
5. Exact role-allocation rules for Candidate, Patient and Examiner in each role-play mode.
6. Whether Human Role-Play is local/shared-screen only or needs remote participants.
7. Preferred AI voice, speech recognition, avatar/video and feedback providers.
8. Final clinical content, marking rubrics and clinician review workflow.
9. Whether Saved Notes, Subscriptions and Book a Mock are in the first release.
10. Subscription plans, prices, payment provider and booking rules.
11. Hosting, privacy jurisdiction, recording retention and launch budget/date.
12. Final production technology stack.

Ask the owner only for decisions that block the next step. Do not overwhelm them with a long questionnaire when a prototype correction can proceed without those answers.

## 17. Recommended next action

The next AI should:

1. Read this handoff.
2. Inspect both uploaded ZIP packages, especially the original approved PNGs and latest HTML.
3. Compare the latest HTML and visuals against the acceptance checklist.
4. Identify exactly what is correct, missing or inconsistent.
5. Make only the required corrections while preserving the approved design.
6. Present the corrected interactive website for the owner to test.
7. After the owner approves it, produce the matching flowchart PNG, visual prototype PNG, standalone HTML and developer specification/package.

### Suggested prompt to start the next AI session

> Read `HandOff.md` completely and inspect the attached Genius Class Education ZIP packages. Continue the existing project; do not redesign it. The original approved flowchart and visual prototype are the visual source of truth. Implement only the latest requirements in the handoff, especially practical examinations only, the correct study-mode sequence, conditional role/timing configuration, date/subject case filtering, and the three bottom-right case navigation buttons. First show me a corrected interactive website prototype that I can test. Do not prepare or declare the final developer package approved until I have reviewed and confirmed the prototype.

---

**End of handoff document.**
