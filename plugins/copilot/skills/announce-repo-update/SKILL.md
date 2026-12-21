---
name: announce-repo-update
description: >-
  Turn work in the current repository (a release, a changelog entry, merged pull
  requests or recent commits) into social media posts in SupaBird. Use when the
  user wants to announce a release, share a shipped feature or build in public.
  Don't use for writing release notes or changelog files themselves.
---

# Announce what shipped

## 1. Collect the facts

Ask which change to announce if it is not clear. Then read it from the repository: the release notes, the changelog entry, merged pull requests or the commit range.

Use only what you can point to. Do not add features, numbers, dates or performance claims that the repository does not show.

## 2. Keep private things private

A post is public. Never include secrets, tokens, internal URLs, customer names, employee names, unreleased plans or unfixed security problems. If the repository is private, ask the user whether this change may be announced before drafting.

## 3. Draft

Write one short post per network the user wants, each led by what the reader can now do, not by the implementation. Offer two angles when useful, for example "what is new" and "the problem it solves".

`write_in_my_style` rewrites a draft in the user's own voice. It uses credits, so say that and wait for a yes before calling it.

## 4. Approve, then schedule

Follow the `schedule-social-post` skill. In short: show the exact text, networks, date, time and time zone, wait for an explicit yes, and only then call `schedule_post`. Without a yes, give the drafts to the user and stop.
