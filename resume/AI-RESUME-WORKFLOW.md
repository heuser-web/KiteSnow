# The AI-refined resume: Kite does this part (about 30 minutes)

This is the one deliverable the kit deliberately does **not** finish for you. The assignment is
explicit:

> Do not ask AI to create or rewrite your resume for you. Instead, use it to identify specific
> changes ... make the changes to your resume yourself.

So the refined resume, and the reflection about it, have to come from a real ChatGPT session that
you run. That is also the only way the reflection can honestly describe "the prompts you used."

---

## 1. Finish the original first

Fill every yellow `((...))` marker in `resume-original.html`: email, phone, LinkedIn, high school
name, umpire league and start year. Then render it:

```bash
cd "/Users/romansmac/Kite Snow IS project"
python3 build/render.py pdf "file://$PWD/resume/resume-original.html" "$PWD/resume/kite-snow-resume.pdf"
```

Open the PDF and confirm it is one page and has no yellow left.

## 2. Pick one target role

Choose something specific. "Accounting" is too broad. Good options for a first-year accounting
major:

- **Accounting Intern (audit and tax) at a public accounting firm.** The classic path.
- **Staff Accountant Intern** at a Reno company.
- **Bookkeeping Assistant** at a small business. Fits the "own a business someday" goal.
- **Bank Teller / Financial Services Representative.** A customer-service-heavy finance role.

Write it down. You will use the exact title in your prompt, on the refined resume, and in the
reflection.

## 3. Run the prompts in ChatGPT

Open a new chat, upload `kite-snow-resume.pdf`, and start with this. Change the bracketed parts.

**Prompt 1: ask for suggestions, not a rewrite**

```
I'm a first-year accounting major at the University of Nevada, Reno. Attached is my resume.
I'm applying for [TARGET ROLE] at [TYPE OF EMPLOYER].

Do NOT rewrite my resume. Instead, give me a numbered list of specific changes I should make
myself, grouped under: wording, skills, experience descriptions, organization, and emphasis.
For each change, quote the line it applies to and explain why a recruiter for this role would
care. Keep it to my real experience; don't invent anything.
```

Then follow up based on what comes back. Two that usually help:

**Prompt 2: push for specifics**

```
For my umpire job, which of these bullets would an accounting recruiter find weakest, and what
kinds of details (numbers, scope, responsibilities) should I add to make it stronger?
Ask me questions if you need facts you don't have.
```

**Prompt 3: check the order**

```
Given the role, should Education or Experience come first, and is there anything on the resume
that takes space without helping me for this job?
```

**Save the whole chat.** Copy each prompt you actually sent into `my-prompts.txt` (create it next
to this file). The reflection needs them word for word.

## 4. Make the edits yourself

Open `resume-ai-refined.html`. It starts as an exact copy of your original. Make the changes you
agree with, typing them in yourself. A few things that should change:

- The `role` line under your name: put the target role there.
- Bullets that you reworded.
- Skills you reordered, added (only real ones), or removed.
- Any section you moved.

Skip suggestions you disagree with. That is part of the reflection too.

Render it:

```bash
python3 build/render.py pdf "file://$PWD/resume/resume-ai-refined.html" "$PWD/resume/kite-snow-resume-ai-refined.pdf"
```

The two PDFs should look **visibly different** when they sit on the page together.

## 5. Write the reflection (150 to 200 words)

Fill in the reflection section of `content/resume.html`. It must cover:

1. **The prompts you used.** Quote or paraphrase them.
2. **What changed** between the original and the refined version.
3. **What you learned** about prompt engineering and tailoring content for an audience.

Keep it as text on the page, never inside either PDF. Count the words before you publish
(paste it into any word counter). Under 150 or over 200 can cost points.

## Not allowed, so don't

- Pasting ChatGPT's rewritten bullets straight in.
- Asking it to "rewrite my resume for [role]."
- Writing a reflection about prompts you did not actually run.
